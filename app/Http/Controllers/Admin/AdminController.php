<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Services\TelegramService;

class AdminController extends Controller
{
    // ✅ Dashboard
    public function dashboard()
    {
        $stats = [
            'products'       => Product::count(),
            'categories'     => Category::count(),
            'orders'         => Order::count(),
            'users'          => User::count(),
            'revenue'        => Order::where('status', '!=', 'cancelled')->sum('total'),
            'pending_orders' => Order::where('status', 'pending')->count(),
        ];

        $recent_orders = Order::with('user')->latest()->take(8)->get();
        $top_products  = Product::orderBy('views', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_orders', 'top_products'));
    }

    // ✅ Products List
    public function products(Request $request)
    {
        $query = Product::with('category');

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $products   = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    // ✅ Create Product Form
    public function productCreate()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    // ✅ Store Product
    public function productStore(Request $request)
    {
        $request->validate([
            'name'        => 'required',
            'price'       => 'required|numeric',
            'category_id' => 'required',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'name'              => $request->name,
            'slug'              => Str::slug($request->name) . '-' . uniqid(),
            'description'       => $request->description,
            'short_description' => $request->short_description,
            'price'             => $request->price,
            'old_price'         => $request->old_price ?: null,
            'stock'             => $request->stock ?? 0,
            'category_id'       => $request->category_id,
            'brand'             => $request->brand,
            'badge'             => $request->badge,
            'image'             => $imagePath,
            'is_active'         => $request->boolean('is_active', true),
            'is_featured'       => $request->boolean('is_featured'),
            'condition'         => $request->condition ?? 'new',
            'rating'            => 0,
            'reviews_count'     => 0,
        ]);

        return redirect()->route('admin.products')->with('success', 'Product created successfully!');
    }

    // ✅ Edit Product
    public function productEdit($id)
    {
        $product    = Product::findOrFail($id);
        $categories = Category::all();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    // ✅ Update Product
    public function productUpdate(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required',
            'price'       => 'required|numeric',
            'category_id' => 'required',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $product = Product::findOrFail($id);
        $imagePath = $product->image;

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'name'              => $request->name,
            'description'       => $request->description,
            'short_description' => $request->short_description,
            'price'             => $request->price,
            'old_price'         => $request->old_price ?: null,
            'stock'             => $request->stock ?? 0,
            'category_id'       => $request->category_id,
            'brand'             => $request->brand,
            'badge'             => $request->badge,
            'image'             => $imagePath,
            'is_active'         => $request->boolean('is_active', true),
            'is_featured'       => $request->boolean('is_featured'),
            'condition'         => $request->condition ?? 'new',
        ]);

        return redirect()->route('admin.products')->with('success', 'Product updated!');
    }

    // ✅ Delete Product
    public function productDelete($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return back()->with('success', 'Product deleted!');
    }

    // ✅ Categories
    public function categories()
    {
        $categories = Category::withCount('products')->latest()->paginate(15);
        return view('admin.categories.index', compact('categories'));
    }

    public function categoryStore(Request $request)
    {
        $request->validate(['name' => 'required']);

        Category::create([
            'name'      => $request->name,
            'slug'      => Str::slug($request->name) . '-' . uniqid(),
            'icon'      => $request->icon,
            'is_active' => true,
        ]);

        return back()->with('success', 'Category created!');
    }

    public function categoryDelete($id)
    {
        Category::findOrFail($id)->delete();
        return back()->with('success', 'Category deleted!');
    }

    // ✅ Orders
    public function orders(Request $request)
    {
        $query = Order::with('user');

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function orderShow($id)
    {
        $order = Order::with('items.product', 'user')->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function orderUpdateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled'
        ]);

        $order = Order::findOrFail($id);
        $oldStatus = $order->status;

        $order->update(['status' => $request->status]);

        // ✅ Telegram + Email (safe try catch)
        try {
            app(TelegramService::class)->send("Order {$order->order_number} updated to {$request->status}");
        } catch (\Exception $e) {}

        try {
            Mail::send('emails.status', [
                'order'     => $order,
                'newStatus' => $request->status,
            ], function ($m) use ($order) {
                $m->to($order->email)->subject('Order Status Updated');
            });
        } catch (\Exception $e) {}

        return back()->with('success', 'Order status updated!');
    }

    // ✅ Users
    public function users()
    {
        $users = User::withCount('orders')->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }
}