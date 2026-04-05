<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller {

    public function index() {
        $ids      = session('wishlist', []);
        $wishlist = Product::with('category')->whereIn('id', $ids)->get();
        return view('wishlist.index', compact('wishlist'));
    }

    public function toggle(Request $request) {
        $id       = $request->product_id;
        $wishlist = session('wishlist', []);

        if (in_array($id, $wishlist)) {
            $wishlist = array_values(array_filter($wishlist, fn($i) => $i != $id));
            $added    = false;
        } else {
            $wishlist[] = $id;
            $added      = true;
        }

        session(['wishlist' => $wishlist]);

        return response()->json([
            'success' => true,
            'added'   => $added,
            'count'   => count($wishlist),
        ]);
    }
}