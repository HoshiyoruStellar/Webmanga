<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    private function categories(): array
    {
        return ['Ramen', 'Sushi', 'Platters', 'Drinks'];
    }

    public function index(Request $request)
    {
        $activeCategory = $request->query('category', 'Ramen');

        $filteredProducts = Product::when($activeCategory, function ($query, $activeCategory) {
            return $query->where('category', $activeCategory);
        })->orderBy('title')->get();

        return view('shop.index', [
            'products' => $filteredProducts,
            'categories' => $this->categories(),
            'activeCategory' => $activeCategory,
        ]);
    }

    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        return view('shop.show', ['product' => $product]);
    }
}

