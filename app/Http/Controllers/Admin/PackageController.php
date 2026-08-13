<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::with('category')->latest()->get();
        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.packages.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'required|numeric',
            'qty'         => 'required|integer',
            // Allows images, docs, and archives up to 10MB
            'image1'      => 'required|file|mimes:jpeg,png,jpg,pdf,doc,docx,zip,rar,xls,xlsx|max:10240',
            'image2'      => 'nullable|file|mimes:jpeg,png,jpg,pdf,doc,docx,zip,rar,xls,xlsx|max:10240',
            'image3'      => 'nullable|file|mimes:jpeg,png,jpg,pdf,doc,docx,zip,rar,xls,xlsx|max:10240',
            'image4'      => 'nullable|file|mimes:jpeg,png,jpg,pdf,doc,docx,zip,rar,xls,xlsx|max:10240',
            'image5'      => 'nullable|file|mimes:jpeg,png,jpg,pdf,doc,docx,zip,rar,xls,xlsx|max:10240',
        ]);

        $data = $request->all();

        for ($i = 1; $i <= 5; $i++) {
            if ($request->hasFile("image$i")) {
                $file = $request->file("image$i");
                // Added uniqid() to prevent filename collisions
                $newName = time() . "_" . uniqid() . "_pkg$i." . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/packages'), $newName);
                $data["image$i"] = "uploads/packages/" . $newName;
            }
        }

        Package::create($data);
        return redirect()->route('backend.packages.index')->with('success', 'New Package added successfully!');
    }

    public function edit(string $id)
    {
        $package = Package::findOrFail($id);
        $categories = Category::all();
        return view('admin.packages.edit', compact('package', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $package = Package::findOrFail($id);

        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'required|numeric',
            'qty'         => 'required|integer',
            // In update, image1 is nullable because they might not want to change it
            'image1'      => 'nullable|file|mimes:jpeg,png,jpg,pdf,doc,docx,zip,rar,xls,xlsx|max:10240',
            'image2'      => 'nullable|file|mimes:jpeg,png,jpg,pdf,doc,docx,zip,rar,xls,xlsx|max:10240',
            'image3'      => 'nullable|file|mimes:jpeg,png,jpg,pdf,doc,docx,zip,rar,xls,xlsx|max:10240',
            'image4'      => 'nullable|file|mimes:jpeg,png,jpg,pdf,doc,docx,zip,rar,xls,xlsx|max:10240',
            'image5'      => 'nullable|file|mimes:jpeg,png,jpg,pdf,doc,docx,zip,rar,xls,xlsx|max:10240',
        ]);

        $data = $request->all();

        for ($i = 1; $i <= 5; $i++) {
            if ($request->hasFile("image$i")) {
                // Delete old file if it exists
                if ($package->{"image$i"} && File::exists(public_path($package->{"image$i"}))) {
                    File::delete(public_path($package->{"image$i"}));
                }

                $file = $request->file("image$i");
                $newName = time() . "_" . uniqid() . "_pkg$i." . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/packages'), $newName);
                $data["image$i"] = "uploads/packages/" . $newName;
            }
        }

        $package->update($data);
        return redirect()->route('backend.packages.index')->with('success', 'Package updated successfully!');
    }

    public function destroy(string $id)
    {
        $package = Package::findOrFail($id);

        for ($i = 1; $i <= 5; $i++) {
            if ($package->{"image$i"} && File::exists(public_path($package->{"image$i"}))) {
                File::delete(public_path($package->{"image$i"}));
            }
        }

        $package->delete();
        return back()->with('success', 'Package and all associated files deleted.');
    }
}
