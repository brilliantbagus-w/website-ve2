<?php
/**
 * Konfigurasi utama aplikasi E-Commerce KIK SMK.
 * Mendukung environment Vercel (serverless) dan XAMPP / PHP built-in server.
 */

declare(strict_types=1);

define('APP_NAME', 'KARYA KIK');
define('APP_SUBTITLE', 'SMK Karya Mandiri • XII RPL Ujian Praktik');
define('APP_TAGLINE', 'Karya Inovatif Jurusan SMK, Dikurasi untuk Kebutuhan Nyata.');
define('APP_DESCRIPTION', 'Platform e-commerce resmi produk Kreatif, Inovatif & Kewirausahaan (KIK) karya siswa SMK jurusan TKR, TITL, dan DKV. Dirancang & dibangun oleh XII RPL.');
define('STORE_WHATSAPP', '6281234567890'); // Ganti dengan nomor WhatsApp admin KIK sekolah
define('STORE_EMAIL', 'kik.market@smkkaryamandiri.sch.id');
define('STORE_ADDRESS', 'Lab Technopark & Unit Produksi SMK, Jl. Pendidikan No. 12');

/**
 * Menghitung base path secara otomatis:
 * - Di Vercel atau `php -S` -> '' (root domain)
 * - Di XAMPP subdirectory (misal /website-billy) -> '/website-billy'
 */
function detect_base_path(): string
{
    if (getenv('VERCEL') || getenv('VERCEL_ENV')) {
        return '';
    }

    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');

    if ($scriptName === '' || str_starts_with($scriptName, '/api/')) {
        return '';
    }

    $dir = rtrim(dirname($scriptName), '/');
    if ($dir === '' || $dir === '.' || $dir === '/') {
        return '';
    }

    return $dir;
}

define('BASE_PATH', detect_base_path());

/**
 * Metadata jurusan mitra produksi KIK.
 */
function get_departments(): array
{
    return [
        'TKR' => [
            'code'        => 'TKR',
            'name'        => 'Teknik Kendaraan Ringan',
            'short'       => 'Kerajinan Besi & Las',
            'description' => 'Produk furnitur besi las presisi, finishing powder-coat tahan karat, kokoh untuk rumah dan ruang publik.',
            'accent'      => '#18181B',
            'badge_bg'    => '#F4F4F5',
            'badge_text'  => '#18181B',
        ],
        'TITL' => [
            'code'        => 'TITL',
            'name'        => 'Teknik Instalasi Tenaga Listrik',
            'short'       => 'Mesin & Rekayasa Listrik',
            'description' => 'Mesin tepat guna bertenaga motor listrik hemat daya dengan proteksi MCB standar keselamatan bengkel.',
            'accent'      => '#047857',
            'badge_bg'    => '#ECFDF5',
            'badge_text'  => '#065F46',
        ],
        'DKV' => [
            'code'        => 'DKV',
            'name'        => 'Desain Komunikasi Visual',
            'short'       => 'Sablon DTF & Merchandise',
            'description' => 'Apparel sablon DTF resolusi tinggi dan merchandise grafis orisinal karya desainer muda DKV.',
            'accent'      => '#B45309',
            'badge_bg'    => '#FFFBEB',
            'badge_text'  => '#92400E',
        ],
    ];
}
