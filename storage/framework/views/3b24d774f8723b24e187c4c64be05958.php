<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<title><?php echo $__env->yieldContent('title','Admin'); ?> - Nest Mart</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<style>
:root{--sidebar:240px;--green:#3BB77E;--dark:#253D4E;}
body{font-family:'Segoe UI',sans-serif;background:#f4f6f9;}
.sidebar{width:var(--sidebar);min-height:100vh;background:var(--dark);position:fixed;top:0;left:0;z-index:100;display:flex;flex-direction:column;}
.sidebar-brand{padding:20px 18px;border-bottom:1px solid rgba(255,255,255,.1);color:#fff;font-size:1.2rem;font-weight:700;text-decoration:none;display:flex;align-items:center;gap:10px;}
.sidebar-brand span{font-size:1.5rem;}
.sidebar-menu{padding:16px 0;flex:1;}
.sidebar-menu a{display:flex;align-items:center;gap:10px;padding:10px 20px;color:rgba(255,255,255,.75);text-decoration:none;font-size:14px;transition:all .2s;}
.sidebar-menu a:hover,.sidebar-menu a.active{color:#fff;background:rgba(255,255,255,.1);border-left:3px solid var(--green);}
.sidebar-menu a i{width:16px;text-align:center;}
.sidebar-menu .menu-title{padding:12px 20px 4px;font-size:10px;text-transform:uppercase;color:rgba(255,255,255,.4);letter-spacing:1px;}
.main-content{margin-left:var(--sidebar);min-height:100vh;display:flex;flex-direction:column;}
.topbar{background:#fff;border-bottom:1px solid #e5e7eb;padding:12px 24px;display:flex;align-items:center;justify-content:space-between;}
.topbar-title{font-weight:700;font-size:1.1rem;color:var(--dark);}
.topbar-right{display:flex;align-items:center;gap:16px;}
.content-area{padding:24px;flex:1;}
.stat-card{background:#fff;border-radius:12px;padding:20px;display:flex;align-items:center;gap:16px;box-shadow:0 1px 4px rgba(0,0,0,.06);}
.stat-icon{width:52px;height:52px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.4rem;flex-shrink:0;}
.stat-val{font-size:1.6rem;font-weight:800;line-height:1;}
.stat-lbl{font-size:12px;color:#6b7280;margin-top:3px;}
.card{border:none;border-radius:12px;box-shadow:0 1px 4px rgba(0,0,0,.06);}
.card-header{background:#fff;border-bottom:1px solid #f0f0f0;padding:14px 20px;font-weight:700;border-radius:12px 12px 0 0!important;}
.badge-pending{background:#FEF3C7;color:#92400E;}
.badge-processing{background:#DBEAFE;color:#1E40AF;}
.badge-shipped{background:#EDE9FE;color:#5B21B6;}
.badge-delivered{background:#D1FAE5;color:#065F46;}
.badge-cancelled{background:#FEE2E2;color:#991B1B;}
.table th{font-size:12px;text-transform:uppercase;color:#6b7280;font-weight:600;border-bottom:2px solid #f0f0f0;}
.table td{font-size:13px;vertical-align:middle;}
.btn-green{background:var(--green);color:#fff;border:none;}
.btn-green:hover{background:#29a06b;color:#fff;}
</style>
</head>
<body>

<div class="sidebar">
  <a href="<?php echo e(route('admin.dashboard')); ?>" class="sidebar-brand">
    <span>🛒</span> Nest Admin
  </a>
  <div class="sidebar-menu">
    <div class="menu-title">Main</div>
    <a href="<?php echo e(route('admin.dashboard')); ?>" class="<?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
      <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
    <div class="menu-title">Catalog</div>
    <a href="<?php echo e(route('admin.products')); ?>" class="<?php echo e(request()->routeIs('admin.products*') ? 'active' : ''); ?>">
      <i class="fas fa-box"></i> Products
    </a>
    <a href="<?php echo e(route('admin.categories')); ?>" class="<?php echo e(request()->routeIs('admin.categories*') ? 'active' : ''); ?>">
      <i class="fas fa-tags"></i> Categories
    </a>
    <div class="menu-title">Sales</div>
    <a href="<?php echo e(route('admin.orders')); ?>" class="<?php echo e(request()->routeIs('admin.orders*') ? 'active' : ''); ?>">
      <i class="fas fa-shopping-bag"></i> Orders
    </a>
    <a href="<?php echo e(route('admin.users')); ?>" class="<?php echo e(request()->routeIs('admin.users*') ? 'active' : ''); ?>">
      <i class="fas fa-users"></i> Users
    </a>
    <div class="menu-title">Site</div>
    <a href="<?php echo e(route('home')); ?>" target="_blank">
      <i class="fas fa-external-link-alt"></i> View Store
    </a>
  </div>
  <div style="padding:16px 20px;border-top:1px solid rgba(255,255,255,.1);">
    <div style="color:rgba(255,255,255,.7);font-size:13px;margin-bottom:8px;">
      <i class="fas fa-user-circle me-2"></i><?php echo e(Auth::user()->name); ?>

    </div>
    <form action="<?php echo e(route('logout')); ?>" method="POST">
      <?php echo csrf_field(); ?>
      <button class="btn btn-sm w-100" style="background:rgba(255,255,255,.1);color:#fff;border:none;">
        <i class="fas fa-sign-out-alt me-1"></i> Logout
      </button>
    </form>
  </div>
</div>

<div class="main-content">
  <div class="topbar">
    <div class="topbar-title"><?php echo $__env->yieldContent('page-title','Dashboard'); ?></div>
    <div class="topbar-right">
      <?php if(session('success')): ?>
      <div class="alert alert-success py-1 px-3 mb-0 small"><?php echo e(session('success')); ?></div>
      <?php endif; ?>
      <?php if(session('error')): ?>
      <div class="alert alert-danger py-1 px-3 mb-0 small"><?php echo e(session('error')); ?></div>
      <?php endif; ?>
      <span class="text-muted small"><?php echo e(now()->format('M d, Y')); ?></span>
    </div>
  </div>
  <div class="content-area">
    <?php echo $__env->yieldContent('content'); ?>
  </div>
</div>

<?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\nest-grocery-laravel\nest-grocery\resources\views/admin/layouts/app.blade.php ENDPATH**/ ?>