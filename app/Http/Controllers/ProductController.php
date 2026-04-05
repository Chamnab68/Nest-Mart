<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller {
    public function index(Request $request) {
        $query = Product::with('category')->where('is_active',true);
        if ($request->category) $query->whereHas('category', fn($q)=>$q->where('slug',$request->category));
        if ($request->min_price) $query->where('price','>=',$request->min_price);
        if ($request->max_price) $query->where('price','<=',$request->max_price);
        if ($request->q) $query->where('name','like','%'.$request->q.'%');
        match($request->sort ?? 'latest') {
            'price_asc' => $query->orderBy('price','asc'),
            'price_desc' => $query->orderBy('price','desc'),
            'popular' => $query->orderBy('views','desc'),
            default => $query->latest(),
        };
        $products = $query->paginate(12)->withQueryString();
        $categories = Category::withCount('products')->get();
        return view('products.index', compact('products','categories'));
    }
    public function show($slug) {
        $product = Product::with(['category','reviews.user'])->where('slug',$slug)->where('is_active',true)->firstOrFail();
        $product->increment('views');
        $relatedProducts = Product::where('category_id',$product->category_id)->where('id','!=',$product->id)->take(4)->get();
        return view('products.show', compact('product','relatedProducts'));
    }
    public function category($slug) {
        $category = Category::where('slug',$slug)->firstOrFail();
        $products = Product::where('category_id',$category->id)->where('is_active',true)->paginate(12);
        return view('products.category', compact('category','products'));
    }
}
