<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  body { font-family: Arial, sans-serif; background:#f4f6f9; margin:0; padding:0; }
  .wrap { max-width:600px; margin:30px auto; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,.08); }
  .header { background:#3BB77E; padding:30px; text-align:center; color:#fff; }
  .header h1 { margin:0; font-size:1.6rem; }
  .header p { margin:6px 0 0; opacity:.9; font-size:14px; }
  .body { padding:30px; }
  .order-num { background:#f0fdf4; border:1px solid #bbf7d0; border-radius:8px; padding:14px 20px; margin-bottom:24px; }
  .order-num span { font-size:1.1rem; font-weight:700; color:#3BB77E; }
  table { width:100%; border-collapse:collapse; margin-bottom:20px; }
  th { background:#f8f9fa; padding:10px 12px; text-align:left; font-size:12px; text-transform:uppercase; color:#6b7280; }
  td { padding:12px; border-bottom:1px solid #f0f0f0; font-size:14px; }
  .total-row td { font-weight:700; font-size:1rem; color:#3BB77E; border-bottom:none; }
  .info-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:24px; }
  .info-box { background:#f8f9fa; border-radius:8px; padding:14px; }
  .info-box h4 { margin:0 0 8px; font-size:13px; text-transform:uppercase; color:#6b7280; }
  .info-box p { margin:0; font-size:14px; color:#253D4E; line-height:1.6; }
  .footer { background:#f8f9fa; padding:20px; text-align:center; color:#6b7280; font-size:12px; border-top:1px solid #f0f0f0; }
  .btn { display:inline-block; background:#3BB77E; color:#fff; padding:12px 28px; border-radius:8px; text-decoration:none; font-weight:700; margin:10px 0; }
  .status-badge { background:#FEF3C7; color:#92400E; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:600; }
</style>
</head>
<body>
<div class="wrap">

  <div class="header">
    <h1>🛒 Nest Mart & Grocery</h1>
    <p>Thank you for your order!</p>
  </div>

  <div class="body">
    <p style="font-size:16px;color:#253D4E">
      Hi <strong><?php echo e($order->first_name); ?> <?php echo e($order->last_name); ?></strong>,
    </p>
    <p style="color:#6b7280;font-size:14px">
      We've received your order and it's being processed. You'll receive another update when it ships.
    </p>

    <div class="order-num">
      Order Number: <span><?php echo e($order->order_number); ?></span>
      &nbsp;&nbsp;
      <span class="status-badge"><?php echo e(ucfirst($order->status)); ?></span>
    </div>

    <h3 style="color:#253D4E;margin-bottom:12px">Order Items</h3>
    <table>
      <thead>
        <tr>
          <th>Product</th>
          <th>Qty</th>
          <th>Price</th>
          <th>Subtotal</th>
        </tr>
      </thead>
      <tbody>
        <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(!isset($item['name'])): ?> <?php continue; ?> <?php endif; ?>
        <tr>
          <td><?php echo e($item['name']); ?></td>
          <td>× <?php echo e($item['quantity']); ?></td>
          <td>$<?php echo e(number_format($item['price'],2)); ?></td>
          <td>$<?php echo e(number_format($item['price']*$item['quantity'],2)); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <tr>
          <td colspan="2" style="border-bottom:none"></td>
          <td style="border-top:2px solid #f0f0f0;font-weight:600">Shipping</td>
          <td style="border-top:2px solid #f0f0f0;color:#3BB77E;font-weight:600">Free</td>
        </tr>
        <tr class="total-row">
          <td colspan="2"></td>
          <td>Total</td>
          <td>$<?php echo e(number_format($total,2)); ?></td>
        </tr>
      </tbody>
    </table>

    <div class="info-grid">
      <div class="info-box">
        <h4>📦 Shipping Address</h4>
        <p>
          <?php echo e($order->first_name); ?> <?php echo e($order->last_name); ?><br>
          <?php echo e($order->address); ?><br>
          <?php echo e($order->city); ?><br>
          <?php echo e($order->phone); ?>

        </p>
      </div>
      <div class="info-box">
        <h4>💳 Payment</h4>
        <p>
          Method: <strong><?php echo e(ucfirst($order->payment_method)); ?></strong><br>
          Date: <?php echo e($order->created_at->format('M d, Y h:i A')); ?><br>
          Amount: <strong style="color:#3BB77E">$<?php echo e(number_format($order->total,2)); ?></strong>
        </p>
      </div>
    </div>

    <div style="text-align:center;margin-top:20px">
      <p style="color:#6b7280;font-size:13px">Questions about your order?</p>
      <p style="color:#6b7280;font-size:13px">📧 support@nestmart.com &nbsp;|&nbsp; 📞 1900-888</p>
    </div>
  </div>

  <div class="footer">
    <p>© <?php echo e(date('Y')); ?> Nest Mart & Grocery. All rights reserved.</p>
    <p>123 Market St, New York, NY 10001</p>
  </div>

</div>
</body>
</html><?php /**PATH D:\nest-grocery-laravel\nest-grocery\resources\views/emails/order.blade.php ENDPATH**/ ?>