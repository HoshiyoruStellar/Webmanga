<?php

namespace App\Http\Controllers;

use App\Helpers\ImageHelper;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->paginate(10);

        return view('backend.v_product.index', compact('products'));
    }

    public function create()
    {
        return view('backend.v_product.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|integer|min:0',
            'category' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $fileName = date('YmdHis') . '_' . uniqid() . '.' . $extension;
            ImageHelper::uploadAndResize($file, 'storage/img-product', $fileName, 600, 600);
            $validated['image'] = $fileName;
        }

        $validated['slug'] = strtolower(str_replace(' ', '-', $validated['title']));
        $validated['tags'] = [];
        $validated['addons'] = [];

        Product::create($validated);

        return redirect()->route('backend.product.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('backend.v_product.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|integer|min:0',
            'category' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                $oldImage = public_path('storage/img-product/' . $product->image);
                if (file_exists($oldImage)) {
                    unlink($oldImage);
                }
            }

            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $fileName = date('YmdHis') . '_' . uniqid() . '.' . $extension;
            ImageHelper::uploadAndResize($file, 'storage/img-product', $fileName, 600, 600);
            $validated['image'] = $fileName;
        }

        $validated['slug'] = strtolower(str_replace(' ', '-', $validated['title']));

        $product->update($validated);

        return redirect()->route('backend.product.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            $oldImage = public_path('storage/img-product/' . $product->image);
            if (file_exists($oldImage)) {
                unlink($oldImage);
            }
        }

        $product->delete();

        return redirect()->route('backend.product.index')->with('success', 'Menu berhasil dihapus.');
    }
}
