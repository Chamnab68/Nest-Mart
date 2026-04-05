<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller {

    public function index() {
        $cart = session('cart', []);
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request) {
        $product = Product::findOrFail($request->product_id);
        $cart    = session('cart', []);
        $id      = $request->product_id;
        $qty     = max(1, intval($request->quantity ?? 1));

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $qty;
        } else {
            $cart[$id] = [
                'name'     => $product->name,
                'price'    => $product->price,
                'quantity' => $qty,
                'image'    => $product->image ?? null,
            ];
        }
        session(['cart' => $cart]);
        return response()->json([
            'success' => true,
            'count'   => array_sum(array_column($cart, 'quantity')),
        ]);
    }

    public function update(Request $request) {
        $cart = session('cart', []);
        $id   = $request->product_id;
        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = max(1, intval($request->quantity));
            session(['cart' => $cart]);
        }
        return response()->json([
            'success' => true,
            'count'   => array_sum(array_column($cart, 'quantity')),
        ]);
    }

    public function remove(Request $request) {
        $cart = session('cart', []);
        unset($cart[$request->product_id]);
        session(['cart' => $cart]);
        return response()->json([
            'success' => true,
            'count'   => array_sum(array_column($cart, 'quantity')),
        ]);
    }
}