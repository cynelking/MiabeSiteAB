<?php

namespace App\Http\Controllers\Web;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $artisans = collect();
        $vendors = collect();
        $products = collect();
        $posts = collect();

        if ($q !== '') {
            $artisans = User::query()
                ->where('role', UserRole::Artisan->value)
                ->where(function ($query) use ($q) {
                    $query->where('name', 'like', "%{$q}%")
                        ->orWhereHas('artisanProfile', function ($sub) use ($q) {
                            $sub->where('category', 'like', "%{$q}%")
                                ->orWhere('bio', 'like', "%{$q}%")
                                ->orWhere('address', 'like', "%{$q}%");
                        });
                })
                ->with('artisanProfile')
                ->take(6)
                ->get();

            $vendors = User::query()
                ->where('role', UserRole::Vendor->value)
                ->where(function ($query) use ($q) {
                    $query->where('name', 'like', "%{$q}%")
                        ->orWhereHas('vendorProfile', function ($sub) use ($q) {
                            $sub->where('shop_name', 'like', "%{$q}%")
                                ->orWhere('description', 'like', "%{$q}%")
                                ->orWhere('address', 'like', "%{$q}%");
                        });
                })
                ->with('vendorProfile')
                ->take(6)
                ->get();

            $products = Product::query()
                ->where('is_active', true)
                ->where(function ($query) use ($q) {
                    $query->where('name', 'like', "%{$q}%")
                        ->orWhere('description', 'like', "%{$q}%");
                })
                ->with('vendor.vendorProfile')
                ->take(8)
                ->get();

            $posts = Post::query()
                ->where('caption', 'like', "%{$q}%")
                ->with('author')
                ->take(6)
                ->get();
        }

        return view('search.index', compact('q', 'artisans', 'vendors', 'products', 'posts'));
    }
}
