<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? APP_NAME) ?></title>
  <meta name="description" content="<?= e(APP_DESCRIPTION) ?>">
  <link rel="icon" type="image/svg+xml" href="<?= e(asset('favicon.svg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
  <script>
    window.APP_CONFIG = {
      basePath: <?= json_encode(BASE_PATH) ?>,
      checkoutUrl: <?= json_encode(url('checkout')) ?>,
      whatsapp: <?= json_encode(STORE_WHATSAPP) ?>
    };
  </script>
</head>
<body>
  <div class="announcement-bar">
    <div class="container announcement-inner">
      <span>Ujian Praktik Kelulusan XII RPL — Platform KIK Lintas Jurusan SMK</span>
      <span class="announcement-sep" aria-hidden="true">•</span>
      <span>TKR • TITL • DKV</span>
    </div>
  </div>

  <header class="site-header" id="siteHeader">
    <div class="container header-inner">
      <a href="<?= e(url('/')) ?>" class="brand" aria-label="Beranda <?= e(APP_NAME) ?>">
        <span class="brand-mark" aria-hidden="true">K</span>
        <span class="brand-text">
          <strong><?= e(APP_NAME) ?></strong>
          <small>SMK Showcase</small>
        </span>
      </a>

      <nav class="main-nav" aria-label="Navigasi utama">
        <a href="<?= e(url('/')) ?>" class="nav-link <?= ($activeNav ?? '') === 'home' ? 'is-active' : '' ?>">Katalog</a>
        <a href="<?= e(url('/')) ?>#jurusan" class="nav-link">Jurusan</a>
        <a href="<?= e(url('tentang')) ?>" class="nav-link <?= ($activeNav ?? '') === 'about' ? 'is-active' : '' ?>">Tentang KIK</a>
        <a href="<?= e(url('checkout')) ?>" class="nav-link <?= ($activeNav ?? '') === 'checkout' ? 'is-active' : '' ?>">Checkout</a>
      </nav>

      <div class="header-actions">
        <button type="button" class="cart-trigger" id="openCartBtn" aria-label="Buka keranjang belanja">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <path d="M16 10a4 4 0 0 1-8 0"></path>
          </svg>
          <span class="cart-label">Keranjang</span>
          <span class="cart-badge" id="cartCountBadge">0</span>
        </button>

        <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Menu" aria-expanded="false">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <line x1="4" y1="7" x2="20" y2="7"></line>
            <line x1="4" y1="12" x2="20" y2="12"></line>
            <line x1="4" y1="17" x2="20" y2="17"></line>
          </svg>
        </button>
      </div>
    </div>

    <div class="mobile-nav" id="mobileNav" hidden>
      <div class="container mobile-nav-inner">
        <a href="<?= e(url('/')) ?>" class="mobile-nav-link">Katalog Produk</a>
        <a href="<?= e(url('/')) ?>#jurusan" class="mobile-nav-link">Kolaborasi Jurusan</a>
        <a href="<?= e(url('tentang')) ?>" class="mobile-nav-link">Tentang Proyek KIK</a>
        <a href="<?= e(url('checkout')) ?>" class="mobile-nav-link">Checkout</a>
      </div>
    </div>
  </header>

  <main class="site-main">
