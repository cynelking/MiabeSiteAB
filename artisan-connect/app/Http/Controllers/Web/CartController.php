<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Notifications\InAppNotification;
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

        $total = $items->sum(fn (CartItem $item) => ((float) $item->product?->price) * $item->quantity);

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:999'],
        ]);

        $item = CartItem::firstOrNew([
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
        ]);

        $item->quantity = ($item->exists ? $item->quantity : 0) + (int) ($data['quantity'] ?? 1);
        $item->save();

        return back()->with('status', 'Produit ajoute au panier.');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $cartItem->update(['quantity' => (int) $data['quantity']]);

        return back()->with('status', 'Panier mis a jour.');
    }

    public function remove(Request $request, CartItem $cartItem)
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);

        $cartItem->delete();

        return back()->with('status', 'Produit retire du panier.');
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
                return back()->withErrors(['cart' => 'Le panier est vide.']);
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

                $product->vendor?->notify(new InAppNotification(
                    'Nouvelle commande',
                    $user->name . ' a passe une commande contenant ' . $product->name . '.',
                    route('account'),
                    'order'
                ));

                $product->decrement('stock', $qty);
            }

            $order->update(['total' => $total]);
            CartItem::where('user_id', $user->id)->delete();

            return redirect()->route('cart.index')->with('status', 'Commande creee avec succes.');
        });
    }
}
