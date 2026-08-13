<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\{Dress, Package, Category};
use Illuminate\Http\Request;
use Carbon\Carbon;

class FrontController extends Controller
{
    public function index()
    {
        $dresses = Dress::where('quantity', '>', 0)->latest()->limit(8)->get();
        $packages = Package::where('qty', '>', 0)->latest()->limit(4)->get();
        return view('front.home', compact('dresses', 'packages'));
    }

    /**
     * This is the method your error log was missing.
     * It handles the main "Dresses" page and all filters.
     */
    public function dress(Request $request)
    {
        $query = Dress::with('category')->where('quantity', '>', 0);

        // 1. Handle the text search ('boy', 'L', 'Red')
        if ($request->filled('search')) {
            $this->applySearchLogic($query, $request->search);
        }

        // 2. Handle the explicit dropdown filters from your new UI
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        if ($request->filled('size')) {
            $query->where('size', $request->size);
        }

        if ($request->filled('color')) {
            $query->where('color', 'LIKE', "%{$request->color}%");
        }

        $dresses = $query->latest()->get();

        // Pass a default category object for the UI title if needed
        $category = null;

        return view('front.dress1', compact('dresses', 'category'));
    }

    public function showCategory(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        if (in_array($id, [3, 4, 5])) {
            $packages = Package::where('category_id', $id)->where('qty', '>', 0)->latest()->get();
            return view("front.package{$id}", compact('packages', 'category'));
        }

        $query = Dress::where('category_id', $id)->where('quantity', '>', 0);

        if ($request->filled('search')) {
            $this->applySearchLogic($query, $request->search);
        }

        $dresses = $query->latest()->get();
        return view("front.dress{$id}", compact('dresses', 'category'));
    }

    /**
     * Strict Search Logic: Fixes the issue where 'boy' showed everything.
     */
    private function applySearchLogic($query, $searchText)
    {
        $search = strtolower(trim($searchText));

        $genderMap = [
            'boy'   => 'male',
            'man'   => 'male',
            'girl'  => 'female',
            'woman' => 'female'
        ];

        return $query->where(function($q) use ($search, $genderMap) {
            $mappedGender = null;

            foreach ($genderMap as $keyword => $dbValue) {
                if (str_contains($search, $keyword)) {
                    $mappedGender = $dbValue;
                    break;
                }
            }

            if ($mappedGender) {
                // If a gender keyword is found, strictly filter by that gender only
                $q->where('gender', $mappedGender);
            } else {
                // Otherwise, search across text fields
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('size', 'LIKE', "%{$search}%")
                  ->orWhere('color', 'LIKE', "%{$search}%");
            }
        });
    }

    public function dress_detail($id)
    {
        $dress = Dress::with(['category', 'bookings'])->findOrFail($id);
        $latestBooking = $dress->bookings()->whereIn('status', ['pending', 'confirmed'])->latest('return_date')->first();
        $isReturned = !$latestBooking || Carbon::today()->gt(Carbon::parse($latestBooking->return_date));

        $related_dresses = Dress::where('category_id', $dress->category_id)->where('id', '!=', $id)->where('quantity', '>', 0)->limit(4)->get();

        return view('front.dress_detail', compact('dress', 'related_dresses', 'isReturned', 'latestBooking'));
    }
    public function package()
    {
        // Fetch the packages from the database
        $packages = Package::latest()->get();

        // Pass the packages to your view
        return view('front.package', compact('packages'));
    }
public function package_detail($id)
{
    $package = Package::findOrFail($id);

    // လက်ရှိကြည့်နေတဲ့ package ရဲ့ category နဲ့တူပြီး သူ့ကို မပါဝင်စေဘဲ ၄ ခု ယူခြင်း
    $related_packages = Package::where('category_id', $package->category_id)
                                ->where('id', '!=', $id)
                                ->where('status', 'available')
                                ->take(4)
                                ->get();

    return view('front.package_detail', compact('package', 'related_packages'));
}
    public function thanks() { return view('front.thanks'); }

    /**
     * Display the About Us page with Faculty data.
     */
    public function about()
    {
        // Defining the faculty data here makes it easy to update in the future
        $faculty = [
            ['name' => 'Akayie Kyaw', 'role' => '3CS-16', 'img' => '102.jpg'],
            ['name' => 'Yati Shwe', 'role' => '3CS-7', 'img' => '105.jpg'],
            ['name' => 'Yamin Hlaing', 'role' => '3CS-17', 'img' => '104.jpg'],
            ['name' => ' May Swan Yee Htet', 'role' => '3CS-19', 'img' => '106.jpg'],
            ['name' => 'Aye Aye Thant', 'role' => '3CS-21', 'img' => '103.jpg'],
        ];

        return view('front.about', compact('faculty'));
    }
}
