<?php

namespace App\Http\Controllers\Web;

use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function artisan(User $artisan)
    {
        abort_unless(($artisan->role?->value ?? $artisan->role) === UserRole::Artisan->value, 404);

        $artisan->load(['artisanProfile', 'services' => fn ($query) => $query->where('is_active', true)->orderBy('name')]);
        $bookingCount = Booking::query()->where('artisan_id', $artisan->id)->count();

        return view('artisans.show', compact('artisan', 'bookingCount'));
    }

    public function vendor(User $vendor)
    {
        abort_unless(($vendor->role?->value ?? $vendor->role) === UserRole::Vendor->value, 404);

        $vendor->load([
            'vendorProfile',
            'products' => fn ($query) => $query->where('is_active', true)->orderByDesc('id'),
        ]);

        return view('vendors.show', compact('vendor'));
    }

    public function product(Product $product)
    {
        $product->load(['vendor.vendorProfile', 'favorites']);

        return view('products.show', compact('product'));
    }
}
