<?php
namespace App\Http\Controllers\User;

use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Http\Controllers\Controller;

class UserProductController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->get();
        $featuredProducts = Product::with(['category', 'images', 'promotion'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->whereHas('promotion', function($query) {
                $query->where('start_date', '<=', now())
                      ->where('end_date', '>=', now());
            })
            ->inRandomOrder()
            ->take(8)
            ->get();

        $products = Product::with(['category', 'images', 'promotion'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->filter(request(['search', 'category', 'min_price', 'max_price', 'sort']))
            ->paginate(12);

        return view('home', compact('categories', 'featuredProducts', 'products'));
    }





    public function allproducts()
    {
        $categories = Category::withCount('products')->get();
        $featuredProducts = Product::with(['category', 'images', 'promotion'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->whereHas('promotion', function($query) {
                $query->where('start_date', '<=', now())
                      ->where('end_date', '>=', now());
            })
            ->inRandomOrder()
            ->take(8)
            ->get();

        $products = Product::with(['category', 'images', 'promotion'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->filter(request(['search', 'category', 'min_price', 'max_price', 'sort']))
            ->paginate(12);

        return view('user.products.index', compact('categories', 'featuredProducts', 'products'));
    }
    public function show(Product $product)
    {
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with(['images', 'promotion'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->inRandomOrder()
            ->take(4)
            ->get();

        $product->load(['reviews.user', 'category']);

        return view('user.products.show', compact('product', 'relatedProducts'));
    }

    public function byCategory(Category $category)
{
    $products = $category->products()
        ->with(['mainImage', 'promotion'])
        ->filter(request(['search', 'min_price', 'max_price', 'sort']))
        ->paginate(12);

    $promoCount = $category->products()
        ->whereHas('promotion', fn($q) => $q->active())
        ->count();

    $relatedProducts = Product::where('category_id', $category->id)
        ->with('mainImage')
        ->inRandomOrder()
        ->take(4)
        ->get();

    return view('user.products.by_category', compact('category', 'products', 'promoCount', 'relatedProducts'));
}
}
