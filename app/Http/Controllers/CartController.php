<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class CartController extends Controller
{
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'integer', 'min:1'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $product = Product::query()->findOrFail($request->product_id);
        $qty = (int) ($request->input('quantity', 1));

        // Session cart format:
        // cart = [ productId => ['qty' => int] ]
        $cart = session('cart', []);
        $id = (string) $product->id;

        if (!isset($cart[$id])) {
            $cart[$id] = ['qty' => 0];
        }

        $cart[$id]['qty'] += $qty;

        // Optional stock cap if stock column exists
        if (isset($product->stock) && is_numeric($product->stock)) {
            $cart[$id]['qty'] = min((int) $cart[$id]['qty'], (int) $product->stock);
        }

        session(['cart' => $cart]);

        // If request is AJAX, return JSON
        if ($request->wantsJson()) {
            $cartCount = array_sum(array_map(fn($item) => (int) ($item['qty'] ?? 0), $cart));
            return response()->json([
                'ok' => true,
                'cart_count' => $cartCount,
            ]);
        }

        return Redirect::to(route('shop'));
    }

    public function index(Request $request)
    {
        $cart = session('cart', []);
        $productIds = array_keys($cart);

        $products = Product::query()
            ->with('category')
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        $items = [];
        $total = 0;

        foreach ($cart as $id => $row) {
            $product = $products->get((int) $id);
            if (!$product) {
                continue;
            }

            $qty = (int) ($row['qty'] ?? 0);
            $subtotal = $product->price * $qty;
            $total += $subtotal;

            $items[] = [
                'product' => $product,
                'qty' => $qty,
                'subtotal' => $subtotal,
            ];
        }

        $cartCount = array_sum(array_map(fn($item) => (int) ($item['qty'] ?? 0), $cart));

        return view('cart', [
            'items' => $items,
            'total' => $total,
            'cart_count' => $cartCount,
        ]);
    }

    public function clear(Request $request)
    {
        session()->forget('cart');

        if ($request->wantsJson()) {
            return response()->json(['ok' => true, 'cart_count' => 0]);
        }

        return Redirect::to(route('cart.index'));
    }
}

