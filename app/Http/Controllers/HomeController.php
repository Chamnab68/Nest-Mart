<?php
namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Product;
use App\Models\Newsletter;
use Illuminate\Http\Request;

class HomeController extends Controller {

    public function index() {
        $categories     = Category::withCount('products')->where('is_active', true)->get();
        $popularProducts = Product::with('category')
                            ->where('is_active', true)
                            ->latest()
                            ->get();
        $newProducts    = Product::with('category')
                            ->where('is_active', true)
                            ->latest()
                            ->take(4)
                            ->get();
        return view('home.index', compact('categories', 'popularProducts', 'newProducts'));
    }

    public function about() {
        return view('home.about');
    }

    public function contact() {
        return view('home.contact');
    }

    public function subscribe(Request $request) {
        $request->validate(['email' => 'required|email']);
        Newsletter::firstOrCreate(['email' => $request->email]);
        return back()->with('success', 'Subscribed successfully!');
    }
}