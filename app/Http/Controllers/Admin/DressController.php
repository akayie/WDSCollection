<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Dress;
use App\Models\Category;
use Illuminate\Support\Facades\File;

class DressController extends Controller
{
    public function index()
    {
        $dresses = Dress::with('category')->orderBy('id', 'DESC')->paginate(15);
        return view('admin.dresses.index', compact('dresses'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.dresses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'category_id'   => 'required|exists:categories,id',
            'rental_price'  => 'required|numeric|min:0',
            'discount'      => 'nullable|numeric|min:0',
            'size'          => 'required',
            'gender'        => 'required|in:male,female,unisex',
            'quantity'      => 'required|integer|min:1',
            'image'         => 'nullable|file|max:5120',
            'detail_image1' => 'nullable|file|max:5120',
            'detail_image2' => 'nullable|file|max:5120',
            'description'   => 'nullable|string',
        ]);

        $data = $request->except(['image', 'detail_image1', 'detail_image2', '_token']);
        $dress = Dress::create($data);

        $imageFields = ['image', 'detail_image1', 'detail_image2'];

        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                // Using uniqid() ensures no two files share the same name
                $fileName = time() . '_' . uniqid() . '_' . $field . '.' . $request->$field->extension();
                $request->$field->move(public_path('images/dresses/'), $fileName);
                $dress->$field = "/images/dresses/" . $fileName;
            }
        }

        $dress->save();
        return redirect()->route('backend.dresses.index')->with('success', 'Dress created successfully!');
    }

    public function edit(string $id)
    {
        $dress = Dress::findOrFail($id);
        $categories = Category::all();
        return view('admin.dresses.edit', compact('dress', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'category_id'   => 'required|exists:categories,id',
            'rental_price'  => 'required|numeric|min:0',
            'discount'      => 'nullable|numeric|min:0',
            'gender'        => 'required|in:male,female,unisex',
            'image'         => 'nullable|file|max:5120',
            'detail_image1' => 'nullable|file|max:5120',
            'detail_image2' => 'nullable|file|max:5120',
        ]);

        $dress = Dress::findOrFail($id);
        $dress->update($request->except(['image', 'detail_image1', 'detail_image2']));

        $imageFields = ['image', 'detail_image1', 'detail_image2'];

        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                // Delete old file if it exists
                if ($dress->$field && File::exists(public_path($dress->$field))) {
                    File::delete(public_path($dress->$field));
                }

                $fileName = time() . '_' . uniqid() . '_' . $field . '.' . $request->$field->extension();
                $request->$field->move(public_path('images/dresses/'), $fileName);
                $dress->$field = "/images/dresses/" . $fileName;
            }
        }

        $dress->save();
        return redirect()->route('backend.dresses.index')->with('success', 'Dress updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $dress = Dress::findOrFail($id);

        // Delete all associated files
        $imageFields = ['image', 'detail_image1', 'detail_image2'];
        foreach ($imageFields as $field) {
            if ($dress->$field && File::exists(public_path($dress->$field))) {
                File::delete(public_path($dress->$field));
            }
        }

        $dress->delete();
        return redirect()->route('backend.dresses.index')->with('success', 'Dress and files deleted.');
    }
}
