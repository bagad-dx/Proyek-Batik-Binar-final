<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $__env->yieldContent('title', 'BATIK BINAR - Warisan Batik Indramayu'); ?></title>
  <meta name="description" content="Backend Batik Binar - Warisan Batik Indramayu Untuk Generasi Masa Kini">
  <?php echo $__env->make('layouts.theme-css', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <link rel="icon" type="image/png" href="<?php echo e(asset('assets/logo-batik-binar.png')); ?>">
  <style>
    .backend-main { padding: 0 0 60px; min-height: 70vh; }
    .main-pad { padding-top: 130px; }
    .role-pill { display:inline-block; padding:2px 12px; border-radius:9999px; font-size:.75rem; font-weight:700; background:var(--color-primary-light); color:var(--color-primary); }
    .role-pill.admin { background:#E1F2FE; color:#0D70B9; }
    .role-pill.superadmin { background:#FEE2E2; color:#B91C1C; }
    .flash-box { margin-bottom:18px; padding:12px 18px; border-radius:16px; font-size:.9rem; }
    .flash-success { background:#ECFDF5; border:1px solid #6EE7B7; color:#065F46; }
    .flash-error { background:#FEF2F2; border:1px solid #FCA5A5; color:#991B1B; }
    .backend-table { width:100%; border-collapse:collapse; font-size:.9rem; }
    .backend-table th { text-align:left; padding:10px 12px; background:var(--color-primary-light); color:var(--color-primary); }
    .backend-table td { padding:10px 12px; border-top:1px solid var(--color-border-light); vertical-align:top; }
    .backend-card { background:var(--color-card-bg); border:1px solid var(--color-border-light); border-radius:var(--radius-lg); box-shadow:var(--shadow-md); padding:24px; }
    .backend-actions { display:flex; gap:10px; flex-wrap:wrap; margin:18px 0; }
    /* ===== Area ribbon: pembeda panel (satu tema royal blue website) ===== */
    .area-ribbon { color:#fff; font-size:.82rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; }
    .area-ribbon .container { display:flex; align-items:center; gap:10px; padding-top:10px; padding-bottom:10px; }
    .area-ribbon.admin { background:linear-gradient(90deg, var(--color-primary-dark), var(--color-accent)); }
    .area-ribbon.superadmin { background:linear-gradient(90deg, var(--color-primary-dark), var(--color-accent)); }
    .area-ribbon .dot { width:9px; height:9px; border-radius:50%; background:#fff; box-shadow:0 0 0 4px rgba(255,255,255,.25); }
    /* ===== Satu tema: tidak ada override marun, samakan warna website ===== */
    /* ===== Tema ADMIN: biru royal bawaan frontend + aksen sian ===== */
    body.theme-admin .site-header { border-bottom:3px solid var(--color-accent); }
    .login-badge { display:inline-block; padding:4px 14px; border-radius:9999px; font-size:.75rem; font-weight:800; letter-spacing:.1em; margin-bottom:10px; }
    .login-badge.admin { background:#E1F2FE; color:#0D70B9; }
    .login-badge.superadmin { background:#FEE2E2; color:#B91C1C; }
    /* ===== Tema ADMIN/SUPERADMIN: ruang ekstra untuk ribbon di header fixed ===== */
    body.theme-admin .main-pad, body.theme-superadmin .main-pad { padding-top: 158px; }
    .site-header .area-ribbon { margin-top: 10px; }
    .area-ribbon .container { flex-wrap: wrap; row-gap: 4px; }
    @media (max-width: 640px) {
      .area-ribbon { font-size: .7rem; letter-spacing: .06em; }
      body.theme-admin .main-pad, body.theme-superadmin .main-pad { padding-top: 172px; }
    }
  </style>
</head>
<body>
  
  <?php if(session('web_token')): ?>
  <script>try{localStorage.setItem('binar_token', <?php echo json_encode(session('web_token'), 15, 512) ?>);localStorage.removeItem('binar_user');}catch(e){}</script>
  <?php endif; ?>
  
  <?php if(request()->routeIs('home')): ?>
  <div class="splash-screen" id="splashScreen">
    <div class="splash-ripple-bg"></div>
    <div class="splash-content">
      <div class="splash-logo-wrapper">
        <img src="<?php echo e(asset('assets/logo-batik-binar.png')); ?>" alt="Logo Resmi Batik Binar" class="splash-logo-img">
      </div>
      <p class="splash-tagline">“Melestarikan Warisan, Menghidupkan Budaya”</p>
      <div class="splash-progress-bar"><div class="splash-progress-fill"></div></div>
      <button class="splash-skip-btn" id="splashSkipBtn" type="button">Lewati & Masuk &rarr;</button>
    </div>
  </div>
  <?php endif; ?>
  <header class="site-header" id="siteHeader">
    <div class="container nav-container">
      <a href="<?php echo e(route('home')); ?>" class="brand-logo" aria-label="Beranda Batik Binar">
        <img src="<?php echo e(asset('assets/logo-batik-binar.png')); ?>" alt="Batik Binar" class="brand-logo-img">
        <div class="brand-logo-text">
          <span class="brand-name">BATIK BINAR</span>
          <span class="brand-tag">Dermayon Heritage</span>
        </div>
      </a>
      <nav>
        <ul class="nav-menu" id="navMenu">
          <li><a href="<?php echo e(route('home')); ?>#beranda" class="nav-link <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">Home</a></li>
          <li><a href="<?php echo e(route('home')); ?>#tentang" class="nav-link">Tentang</a></li>
          <li><a href="<?php echo e(route('home')); ?>#proses" class="nav-link">Proses</a></li>
          <li><a href="<?php echo e(route('koleksi.index')); ?>" class="nav-link <?php echo e(request()->routeIs('koleksi.*') ? 'active' : ''); ?>">Koleksi</a></li>
          <li><a href="<?php echo e(route('home')); ?>#galeri" class="nav-link">Galeri</a></li>
          <li><a href="<?php echo e(route('profile.page')); ?>" class="nav-link <?php echo e(request()->routeIs('profile.page') ? 'active' : ''); ?>">Profil</a></li>
          <li><a href="<?php echo e(route('shop.index')); ?>" class="nav-link <?php echo e(request()->routeIs('shop.*', 'user.checkout', 'user.checkout.*', 'user.catalog', 'user.orders.*') ? 'active' : ''); ?>">Belanja</a></li>
        </ul>
      </nav>
      <div class="nav-actions">
        <?php if(auth()->guard()->check()): ?>
          <a href="<?php echo e(route('user.orders.index')); ?>" class="nav-icon-btn" aria-label="Notifikasi" title="Notifikasi" style="position:relative;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
            <?php if(!empty($unreadNotif)): ?><span class="nb-cart-count" style="position:absolute;top:-4px;right:-4px;"><?php echo e($unreadNotif); ?></span><?php endif; ?>
          </a>
          <?php
            $navAv = auth()->user()->avatar;
            $navAvUrl = $navAv ? (str_starts_with($navAv, 'http') ? $navAv : asset('storage/'.$navAv)) : null;
          ?>
          <a href="<?php echo e(route('user.dashboard')); ?>" title="Dashboard saya" style="display:inline-flex;align-items:center;gap:8px;">
            <?php if($navAvUrl): ?><img src="<?php echo e($navAvUrl); ?>" alt="" style="width:38px;height:38px;border-radius:50%;object-fit:cover;border:2px solid #fff;box-shadow:0 4px 12px rgba(21,42,136,.25);">
            <?php else: ?><span style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#152A88,#1687D9);color:#fff;font-weight:800;display:inline-flex;align-items:center;justify-content:center;font-size:1rem;border:2px solid #fff;box-shadow:0 4px 12px rgba(21,42,136,.25);"><?php echo e(strtoupper(substr(auth()->user()->name ?? auth()->user()->username ?? '?', 0, 1))); ?></span><?php endif; ?>
            <b style="font-size:.88rem;"><?php echo e(auth()->user()->name); ?></b>
          </a>
          <form method="POST" action="<?php echo e(route('logout')); ?>" style="display:inline"><?php echo csrf_field(); ?>
            <button type="submit" class="btn-pill btn-pill-royal" style="padding:8px 18px; font-size:.85rem;"><span>Logout</span></button>
          </form>
        <?php else: ?>
          <a href="<?php echo e(route('login')); ?>" class="btn-pill btn-pill-blue" style="padding:8px 18px; font-size:.88rem;">
            <span>Login</span>
            <div class="btn-arrow-circle" style="width:22px;height:22px;">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </div>
          </a>
        <?php endif; ?>
      </div>
      <button class="menu-toggle-btn" id="menuToggleBtn" aria-label="Buka menu navigasi" type="button"><span></span><span></span><span></span></button>
    </div>
  </header>
  <div class="mobile-backdrop" id="mobileBackdrop"></div>

  <main class="backend-main">
    <?php if (! empty(trim($__env->yieldContent('fullwidth')))): ?>
      <?php echo $__env->yieldContent('fullwidth'); ?>
      <div class="container main-pad">
        <?php if(session('success')): ?><div class="flash-box flash-success"><?php echo e(session('success')); ?></div><?php endif; ?>
        <?php if(session('error')): ?><div class="flash-box flash-error"><?php echo e(session('error')); ?></div><?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
      </div>
    <?php else: ?>
    <div class="container main-pad">
      <?php if(session('success')): ?><div class="flash-box flash-success"><?php echo e(session('success')); ?></div><?php endif; ?>
      <?php if(session('error')): ?><div class="flash-box flash-error"><?php echo e(session('error')); ?></div><?php endif; ?>
      <?php if($errors->any()): ?>
        <div class="flash-box flash-error"><ul style="margin-left:18px;list-style:disc;"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
      <?php endif; ?>
      <?php echo $__env->yieldContent('content'); ?>
    </div>
    <?php endif; ?>
  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="footer-top-grid">
        <div class="footer-brand">
          <img src="<?php echo e(asset('assets/logo-batik-binar.png')); ?>" alt="Batik Binar Logo">
          <p><?php echo e(site_content('footer_tentang', 'Platform resmi pelestarian dan perwujudan modern batik pesisir Dermayon, Indramayu. Menghidupkan kembali teknik complongan dan motif maritim autentik.')); ?></p>
        </div>
        <div class="footer-col">
          <h4>Navigasi</h4>
          <ul class="footer-links-list">
            <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
            <li><a href="<?php echo e(route('koleksi.index')); ?>">Koleksi</a></li>
            <li><a href="<?php echo e(route('user.catalog')); ?>">Belanja</a></li>
            <li><a href="<?php echo e(route('user.orders.index')); ?>">Pesanan Saya</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Akses Akun</h4>
          <ul class="footer-links-list">
            <li><a href="<?php echo e(route('login')); ?>">Masuk (Login)</a></li>
            <li><a href="<?php echo e(route('register')); ?>">Pendaftaran Akun</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Sentra & Kontak</h4>
          <div class="footer-contact-row"><span><?php echo e(site_content('kontak_alamat', 'Sentra Batik Paoman, Jl. Kopral Yahya No.120, Paoman, Kec. Indramayu, Kabupaten Indramayu, Jawa Barat 45211')); ?></span></div>
          <div class="footer-contact-row"><span><?php echo e(site_content('kontak_email', 'halo@batikbinar.id')); ?></span></div>
          <div class="footer-contact-row"><span><?php echo e(site_content('kontak_telepon', '+62 821-2345-6789')); ?></span></div>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2026 Batik Binar Indonesia. Seluruh hak cipta dilindungi.</p>
      </div>
    </div>
  </footer>
  <?php echo $__env->make('components.chat-widget', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <script src="<?php echo e(asset('script.js')); ?>?v=<?php echo e(filemtime(public_path('script.js'))); ?>"></script>
</body>
</html>
<?php /**PATH C:\laragon\www\Proyek-Batik-Binar-final\backend\resources\views\layouts\app.php ENDPATH**/ ?>