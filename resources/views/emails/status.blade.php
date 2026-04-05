<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  body { font-family: Arial, sans-serif; background:#f4f6f9; margin:0; padding:0; }
  .wrap { max-width:600px; margin:30px auto; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,.08); }
  .header { background:#3BB77E; padding:30px; text-align:center; color:#fff; }
  .header h1 { margin:0; font-size:1.6rem; }
  .body { padding:30px; }
  .status-box { text-align:center; padding:30px; background:#f0fdf4; border-radius:12px; margin:20px 0; }
  .status-emoji { font-size:4rem; }
  .status-text { font-size:1.5rem; font-weight:800; color:#3BB77E; margin-top:10px; }
  .info-box { background:#f8f9fa; border-radius:8px; padding:16px; margin-bottom:16px; }
  .footer { background:#f8f9fa; padding:20px; text-align:center; color:#6b7280; font-size:12px; }
</style>
</head>
<body>
<div class="wrap">
  <div class="header">
    <h1>🛒 Nest Mart & Grocery</h1>
    <p>Your order status has been updated</p>
  </div>
  <div class="body">
    <p style="font-size:16px;color:#253D4E">
      Hi <strong>{{ $order->first_name }} {{ $order->last_name }}</strong>,
    </p>
    <p style="color:#6b7280">Your order status has been updated.</p>

    <div class="status-box">
      <div class="status-emoji">{{ $statusEmoji }}</div>
      <div class="status-text">{{ ucfirst($newStatus) }}</div>
    </div>

    <div class="info-box">
      <p style="margin:0;font-size:14px">
        <strong>Order Number:</strong> {{ $order->order_number }}<br>
        <strong>Total:</strong> ${{ number_format($order->total,2) }}<br>
        <strong>Payment:</strong> {{ ucfirst($order->payment_method) }}<br>
        <strong>Updated:</strong> {{ now()->format('M d, Y h:i A') }}
      </p>
    </div>

    @if($newStatus == 'shipped')
    <div style="background:#EFF6FF;border-radius:8px;padding:16px;text-align:center">
      <p style="margin:0;color:#1D4ED8;font-weight:600">🚚 Your order is on the way!</p>
      <p style="margin:6px 0 0;color:#6b7280;font-size:13px">Please prepare to receive your package.</p>
    </div>
    @elseif($newStatus == 'delivered')
    <div style="background:#F0FDF4;border-radius:8px;padding:16px;text-align:center">
      <p style="margin:0;color:#15803D;font-weight:600">✅ Order delivered successfully!</p>
      <p style="margin:6px 0 0;color:#6b7280;font-size:13px">Thank you for shopping with Nest Mart!</p>
    </div>
    @elseif($newStatus == 'cancelled')
    <div style="background:#FEF2F2;border-radius:8px;padding:16px;text-align:center">
      <p style="margin:0;color:#DC2626;font-weight:600">❌ Order has been cancelled.</p>
      <p style="margin:6px 0 0;color:#6b7280;font-size:13px">Contact us if you have any questions.</p>
    </div>
    @endif

    <p style="color:#6b7280;font-size:13px;margin-top:20px;text-align:center">
      📧 support@nestmart.com &nbsp;|&nbsp; 📞 1900-888
    </p>
  </div>
  <div class="footer">
    <p>© {{ date('Y') }} Nest Mart & Grocery. All rights reserved.</p>
  </div>
</div>
</body>
</html>