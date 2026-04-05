<?php
namespace App\Http\Controllers;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use App\Services\TelegramService;

class OrderController extends Controller {

    public function checkout() {
        $cart = session('cart', []);
        if (empty($cart)) return redirect()->route('cart');
        $cartItems = [];
        $total = 0;
        foreach ($cart as $id => $item) {
            if (!isset($item['name'])) continue;
            $subtotal    = $item['price'] * $item['quantity'];
            $cartItems[] = [
                'id'       => $id,
                'name'     => $item['name'],
                'price'    => $item['price'],
                'quantity' => $item['quantity'],
                'image'    => $item['image'] ?? null,
                'subtotal' => $subtotal,
            ];
            $total += $subtotal;
        }
        return view('orders.checkout', compact('cart','cartItems','total'));
    }

    public function place(Request $request) {
        $request->validate([
            'first_name'     => 'required',
            'last_name'      => 'required',
            'email'          => 'required|email',
            'phone'          => 'required',
            'address'        => 'required',
            'city'           => 'required',
            'payment_method' => 'required',
        ]);

        $cart  = session('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            if (!isset($item['price'])) continue;
            $total += $item['price'] * $item['quantity'];
        }

        // លេខ order ខ្លី រាប់ពី 001
        $orderNumber = 'ORD-' . str_pad(Order::count() + 1, 3, '0', STR_PAD_LEFT);

        $order = Order::create([
            'user_id'        => Auth::id(),
            'order_number'   => $orderNumber,
            'first_name'     => $request->first_name,
            'last_name'      => $request->last_name,
            'email'          => $request->email,
            'phone'          => $request->phone,
            'address'        => $request->address,
            'city'           => $request->city,
            'total'          => $total,
            'payment_method' => $request->payment_method,
            'status'         => 'pending',
            'notes'          => $request->notes,
        ]);

        foreach ($cart as $id => $item) {
            if (!isset($item['name'])) continue;
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $id,
                'quantity'   => $item['quantity'],
                'price'      => $item['price'],
                'subtotal'   => $item['price'] * $item['quantity'],
            ]);
        }

        // Send Email
        try {
            Mail::send('emails.order', ['order'=>$order,'cart'=>$cart,'total'=>$total], function($m) use ($request,$order) {
                $m->to($request->email, $request->first_name.' '.$request->last_name)
                  ->subject('Order Confirmation - '.$order->order_number.' | Nest Mart');
            });
        } catch (\Exception $e) {}

        // Send Telegram
        try {
            $items = '';
            foreach ($cart as $item) {
                if (!isset($item['name'])) continue;
                $items .= "  • {$item['name']} x{$item['quantity']} = $".number_format($item['price']*$item['quantity'],2)."\n";
            }
            $message =
                "🛒 <b>NEW ORDER!</b>\n".
                "━━━━━━━━━━━━━━━\n".
                "📋 <b>Order:</b> {$order->order_number}\n".
                "👤 <b>Customer:</b> {$order->first_name} {$order->last_name}\n".
                "📧 <b>Email:</b> {$order->email}\n".
                "📞 <b>Phone:</b> {$order->phone}\n".
                "📍 <b>Address:</b> {$order->address}, {$order->city}\n".
                "━━━━━━━━━━━━━━━\n".
                "🛍️ <b>Items:</b>\n{$items}".
                "━━━━━━━━━━━━━━━\n".
                "💳 <b>Payment:</b> ".ucfirst($order->payment_method)."\n".
                "💰 <b>Total: $".number_format($total,2)."</b>\n".
                "⏰ <b>Time:</b> ".now()->format('d/m/Y H:i')."\n".
                "━━━━━━━━━━━━━━━\n".
                "✅ <b>Status: PENDING</b>";

            app(TelegramService::class)->send($message);
        } catch (\Exception $e) {}

        session()->forget('cart');
        return redirect()->route('order.show', $order->id)
               ->with('success','Order placed! Confirmation sent to '.$request->email);
    }

    public function index() {
        $orders = Order::where('user_id', Auth::id())->latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function show($id) {
        $order = Order::with('items.product')->where('user_id', Auth::id())->findOrFail($id);
        return view('orders.show', compact('order'));
    }
}