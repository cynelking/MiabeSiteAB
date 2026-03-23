<?php

namespace App\Http\Controllers\Web;

use App\Enums\BookingStatus;
use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AdminHighlight;
use App\Models\Booking;
use App\Models\Order;
use App\Models\Post;
use App\Models\Product;
use App\Models\PromotionRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'users' => User::count(),
            'suspended_users' => User::where('is_suspended', true)->count(),
            'products' => Product::count(),
            'posts' => Post::count(),
            'orders' => Order::count(),
            'bookings' => Booking::count(),
            'highlights' => AdminHighlight::where('is_active', true)->count(),
            'promotion_requests' => PromotionRequest::where('status', 'pending')->count(),
        ];

        $recentUsers = User::latest()->take(8)->get();
        $recentPosts = Post::with('author')->latest()->take(6)->get();
        $recentOrders = Order::with('client')->latest()->take(6)->get();
        $recentBookings = Booking::with(['client', 'artisan'])->latest()->take(6)->get();
        $recentPromotionRequests = PromotionRequest::with('user')->latest()->take(6)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentPosts', 'recentOrders', 'recentBookings', 'recentPromotionRequests'));
    }

    public function users()
    {
        $users = User::query()->latest()->paginate(16);

        return view('admin.users', compact('users'));
    }

    public function updateUser(Request $request, User $user)
    {
        abort_if($request->user()->is($user), 422, 'Vous ne pouvez pas modifier votre propre compte administrateur ici.');

        $data = $request->validate([
            'role' => ['required', Rule::in(array_map(fn (UserRole $role) => $role->value, UserRole::cases()))],
            'is_suspended' => ['nullable', 'boolean'],
        ]);

        $user->update([
            'role' => $data['role'],
            'is_suspended' => $request->boolean('is_suspended'),
        ]);

        return back()->with('status', 'Utilisateur mis a jour.');
    }

    public function content()
    {
        $products = Product::with('vendor')->latest()->paginate(10, ['*'], 'products_page');
        $posts = Post::with('author')->latest()->paginate(10, ['*'], 'posts_page');
        $orders = Order::with('client')->latest()->paginate(10, ['*'], 'orders_page');
        $bookings = Booking::with(['client', 'artisan'])->latest()->paginate(10, ['*'], 'bookings_page');

        return view('admin.content', compact('products', 'posts', 'orders', 'bookings'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        $data = $request->validate([
            'is_active' => ['nullable', 'boolean'],
        ]);

        $product->update([
            'is_active' => array_key_exists('is_active', $data) ? (bool) $data['is_active'] : $request->boolean('is_active'),
        ]);

        return back()->with('status', 'Produit mis a jour.');
    }

    public function destroyPost(Post $post)
    {
        $post->delete();

        return back()->with('status', 'Publication supprimee.');
    }

    public function updateOrder(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_map(fn (OrderStatus $status) => $status->value, OrderStatus::cases()))],
        ]);

        $order->update([
            'status' => $data['status'],
        ]);

        return back()->with('status', 'Commande mise a jour.');
    }

    public function updateBooking(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_map(fn (BookingStatus $status) => $status->value, BookingStatus::cases()))],
        ]);

        $booking->update([
            'status' => $data['status'],
        ]);

        return back()->with('status', 'Demande de devis mise a jour.');
    }
}
