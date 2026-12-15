<?php
/**
 * Main Router & Entry Point (Vercel Serverless & Local PHP/XAMPP).
 */

declare(strict_types=1);

require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/data/products.php';

$route = current_route();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// JSON API: Health check
if ($route === '/api/health') {
    json_response([
        'status'  => 'ok',
        'app'     => APP_NAME,
        'php'     => PHP_VERSION,
        'env'     => getenv('VERCEL') ? 'vercel' : 'local',
    ]);
}

// JSON API: Katalog produk
if ($route === '/api/products') {
    $dept = strtoupper(trim((string) ($_GET['dept'] ?? '')));
    $query = mb_strtolower(trim((string) ($_GET['q'] ?? '')));
    $products = get_products();

    $filtered = array_values(array_filter($products, static function (array $item) use ($dept, $query): bool {
        if ($dept !== '' && $dept !== 'ALL' && $item['department'] !== $dept) {
            return false;
        }
        if ($query !== '') {
            $haystack = mb_strtolower($item['name'] . ' ' . $item['short_desc'] . ' ' . $item['department'] . ' ' . $item['category_label']);
            return str_contains($haystack, $query);
        }
        return true;
    }));

    json_response([
        'count' => count($filtered),
        'items' => $filtered,
    ]);
}

// Home / Katalog Utama
if ($route === '/') {
    $activeDept = strtoupper(trim((string) ($_GET['jurusan'] ?? 'ALL')));
    if (!in_array($activeDept, ['ALL', 'TKR', 'TITL', 'DKV'], true)) {
        $activeDept = 'ALL';
    }
    $searchQuery = trim((string) ($_GET['q'] ?? ''));

    render_view('home', [
        'pageTitle'   => APP_NAME . ' — E-Commerce Produk KIK SMK',
        'activeNav'   => 'home',
        'departments' => get_departments(),
        'products'    => get_products(),
        'activeDept'  => $activeDept,
        'searchQuery' => $searchQuery,
    ]);
    exit;
}

// Detail Produk: /produk/{slug}
if (preg_match('#^/produk/([a-z0-9\-]+)$#', $route, $matches)) {
    $product = find_product_by_slug($matches[1]);
    if ($product === null) {
        http_response_code(404);
        render_view('404', [
            'pageTitle' => 'Produk Tidak Ditemukan — ' . APP_NAME,
            'activeNav' => 'home',
        ]);
        exit;
    }

    $related = array_values(array_filter(get_products(), static function (array $p) use ($product): bool {
        return $p['id'] !== $product['id'];
    }));

    render_view('product', [
        'pageTitle'   => $product['name'] . ' — ' . APP_NAME,
        'activeNav'   => 'home',
        'product'     => $product,
        'departments' => get_departments(),
        'related'     => array_slice($related, 0, 3),
    ]);
    exit;
}

// Checkout & Proses Invoice
if ($route === '/checkout') {
    if ($method === 'POST') {
        $customerName  = trim((string) ($_POST['customer_name'] ?? ''));
        $customerPhone = trim((string) ($_POST['customer_phone'] ?? ''));
        $customerEmail = trim((string) ($_POST['customer_email'] ?? ''));
        $shippingType  = trim((string) ($_POST['shipping_type'] ?? 'pickup'));
        $address       = trim((string) ($_POST['address'] ?? ''));
        $paymentMethod = trim((string) ($_POST['payment_method'] ?? 'qris'));
        $notes         = trim((string) ($_POST['notes'] ?? ''));
        $cartRaw       = (string) ($_POST['cart_payload'] ?? '[]');

        $decodedCart = json_decode($cartRaw, true);
        if (!is_array($decodedCart)) {
            $decodedCart = [];
        }

        // Validasi item & hitung ulang harga di sisi server agar aman
        $verifiedItems = [];
        $subtotal = 0;

        foreach ($decodedCart as $entry) {
            $id = (int) ($entry['id'] ?? 0);
            $qty = max(1, min(99, (int) ($entry['qty'] ?? 1)));
            $variant = trim((string) ($entry['variant'] ?? ''));

            $product = find_product_by_id($id);
            if ($product === null) {
                continue;
            }
            if ($variant === '' || !in_array($variant, $product['variants'], true)) {
                $variant = $product['variants'][0];
            }

            $lineTotal = $product['price'] * $qty;
            $subtotal += $lineTotal;

            $verifiedItems[] = [
                'id'         => $product['id'],
                'sku'        => $product['sku'],
                'name'       => $product['name'],
                'department' => $product['department'],
                'variant'    => $variant,
                'price'      => $product['price'],
                'qty'        => $qty,
                'line_total' => $lineTotal,
                'image'      => $product['image'],
            ];
        }

        $errors = [];
        if ($customerName === '') {
            $errors[] = 'Nama lengkap pemesan wajib diisi.';
        }
        if ($customerPhone === '') {
            $errors[] = 'Nomor WhatsApp aktif wajib diisi.';
        }
        if ($shippingType !== 'pickup' && $address === '') {
            $errors[] = 'Alamat pengiriman wajib diisi untuk metode kurir/ekspedisi.';
        }
        if (count($verifiedItems) === 0) {
            $errors[] = 'Keranjang belanja masih kosong. Silakan pilih produk terlebih dahulu.';
        }

        if (count($errors) > 0) {
            render_view('checkout', [
                'pageTitle' => 'Checkout — ' . APP_NAME,
                'activeNav' => 'checkout',
                'errors'    => $errors,
                'old'       => [
                    'customer_name'  => $customerName,
                    'customer_phone' => $customerPhone,
                    'customer_email' => $customerEmail,
                    'shipping_type'  => $shippingType,
                    'address'        => $address,
                    'payment_method' => $paymentMethod,
                    'notes'          => $notes,
                ],
            ]);
            exit;
        }

        $shippingCosts = [
            'pickup'     => 0,
            'local'      => 20000,
            'expedition' => 45000,
        ];
        $shippingLabels = [
            'pickup'     => 'Ambil Langsung di Unit Produksi SMK',
            'local'      => 'Kurir Lokal Sekolah (Area Kota)',
            'expedition' => 'Ekspedisi Kargo Darat / Reguler',
        ];
        $paymentLabels = [
            'qris'     => 'QRIS Unit Produksi SMK',
            'transfer' => 'Transfer Bank Sekolah (BRI / BCA)',
            'cod'      => 'Bayar Tunai di Ruang KIK SMK',
        ];

        $shippingFee = $shippingCosts[$shippingType] ?? 0;
        $grandTotal = $subtotal + $shippingFee;
        $invoiceCode = 'KIK-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));

        render_view('invoice', [
            'pageTitle'     => 'Nota ' . $invoiceCode . ' — ' . APP_NAME,
            'activeNav'     => 'checkout',
            'invoiceCode'   => $invoiceCode,
            'createdAt'     => date('d M Y, H:i') . ' WIB',
            'customerName'  => $customerName,
            'customerPhone' => $customerPhone,
            'customerEmail' => $customerEmail,
            'shippingType'  => $shippingType,
            'shippingLabel' => $shippingLabels[$shippingType] ?? $shippingLabels['pickup'],
            'address'       => $address !== '' ? $address : STORE_ADDRESS,
            'paymentLabel'  => $paymentLabels[$paymentMethod] ?? $paymentLabels['qris'],
            'notes'         => $notes,
            'items'         => $verifiedItems,
            'subtotal'      => $subtotal,
            'shippingFee'   => $shippingFee,
            'grandTotal'    => $grandTotal,
        ]);
        exit;
    }

    render_view('checkout', [
        'pageTitle' => 'Checkout — ' . APP_NAME,
        'activeNav' => 'checkout',
        'errors'    => [],
        'old'       => [],
    ]);
    exit;
}

// Halaman Tentang Proyek KIK
if ($route === '/tentang') {
    render_view('about', [
        'pageTitle'   => 'Tentang Proyek KIK — ' . APP_NAME,
        'activeNav'   => 'about',
        'departments' => get_departments(),
    ]);
    exit;
}

// 404 Fallback
http_response_code(404);
render_view('404', [
    'pageTitle' => 'Halaman Tidak Ditemukan — ' . APP_NAME,
    'activeNav' => '',
]);
