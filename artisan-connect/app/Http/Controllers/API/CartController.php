<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $items = CartItem::query()
            ->where('user_id', $request->user()->id)
            ->with('product.vendor.vendorProfile')
            ->orderByDesc('id')
            ->get();

        return response()->json(['items' => $items]);
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:999'],
        ]);

        $quantity = (int) ($data['quantity'] ?? 1);
        $userId = $request->user()->id;

        $item = CartItem::firstOrNew([
            'user_id' => $userId,
            'product_id' => $data['product_id'],
        ]);
        $item->quantity = ($item->exists ? $item->quantity : 0) + $quantity;
        $item->save();

        return response()->json(['item' => $item->load('product')], 201);
    }

    public function update(Request $request, CartItem $cartItem)
    {
        if ($cartItem->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $cartItem->update(['quantity' => (int) $data['quantity']]);

        return response()->json(['item' => $cartItem->load('product')]);
    }

    public function remove(Request $request, CartItem $cartItem)
    {
        if ($cartItem->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $cartItem->delete();

        return response()->json(['message' => 'Removed']);
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'delivery_address' => ['nullable', 'string', 'max:255'],
            'delivery_phone' => ['nullable', 'string', 'max:50'],
        ]);

        $user = $request->user();

        return DB::transaction(function () use ($user, $data) {
            $items = CartItem::query()
                ->where('user_id', $user->id)
                ->with('product')
                ->lockForUpdate()
                ->get();

            if ($items->isEmpty()) {
                return response()->json(['message' => 'Cart is empty'], 422);
            }

            $order = Order::create([
                'client_id' => $user->id,
                'status' => 'placed',
                'total' => 0,
                'delivery_address' => $data['delivery_address'] ?? null,
                'delivery_phone' => $data['delivery_phone'] ?? null,
                'payment_method' => 'cod',
            ]);

            $total = 0;

            foreach ($items as $item) {
                $product = $item->product;
                if (!$product || !$product->is_active) {
                    continue;
                }

                $qty = min($item->quantity, (int) $product->stock);
                if ($qty <= 0) {
                    continue;
                }

                $unit = (float) $product->price;
                $line = $unit * $qty;
                $total += $line;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'vendor_id' => $product->vendor_id,
                    'unit_price' => $unit,
                    'quantity' => $qty,
                    'line_total' => $line,
                ]);

                $product->decrement('stock', $qty);
            }

            $order->update(['total' => $total]);
            CartItem::where('user_id', $user->id)->delete();

            return response()->json([
                'order' => $order->load('items.product'),
            ], 201);
        });
    }
}
