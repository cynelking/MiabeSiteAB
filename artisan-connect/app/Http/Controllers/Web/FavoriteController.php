<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user()->load([
            'postFavorites.post.author',
            'productFavorites.product.vendor.vendorProfile',
        ]);

        $postFavorites = $user->postFavorites()->with('post.author')->latest()->get();
        $productFavorites = $user->productFavorites()->with('product.vendor.vendorProfile')->latest()->get();

        return view('favorites.index', compact('postFavorites', 'productFavorites'));
    }
}
