<?php
/**
 * Katalog produk KIK (Kreatif, Inovatif, Kewirausahaan) lintas jurusan SMK:
 * - TKR: Kerajinan Besi (Rak Sepatu, Tempat Sampah)
 * - TITL: Mesin Pencacah Rumput Listrik
 * - DKV: Kaos Sablon DTF & Merchandise
 */

declare(strict_types=1);

function get_products(): array
{
    return [
        [
            'id'             => 1,
            'slug'           => 'rak-sepatu-besi-minimalis',
            'sku'            => 'KIK-TKR-01',
            'name'           => 'Rak Sepatu Besi Minimalis 3 Susun',
            'department'     => 'TKR',
            'category_label' => 'Kerajinan Besi',
            'price'          => 245000,
            'compare_price'  => 290000,
            'stock'          => 14,
            'badge'          => 'Terlaris',
            'image'          => 'images/product-rak-sepatu.jpg',
            'short_desc'     => 'Rak sepatu 3 susun berbahan besi hollow 20x20 mm dengan sambungan las MIG rapi dan cat duco matte anti karat.',
            'description'    => 'Dirancang dan difabrikasi langsung oleh siswa kelas XII TKR pada modul Kewirausahaan (KIK). Menggunakan rangka besi hollow galvanis berketebalan 1,2 mm dengan teknik pengelasan presisi dan penghalusan gerinda rata, memberikan kesan bersih untuk hunian minimalis, kos, maupun ruang kantor.',
            'variants'       => ['Matte Black', 'Charcoal Gray', 'Putih Industrial'],
            'variant_label'  => 'Pilihan Finishing',
            'specs'          => [
                'Material Rangka' => 'Besi Hollow Galvanis 20×20 mm (tebal 1,2 mm)',
                'Kapasitas'       => '9–12 Pasang Sepatu Dewasa (3 Susun)',
                'Dimensi (P×L×T)' => '75 × 28 × 60 cm',
                'Finishing'       => 'Epoxy Primer + Cat Duco Matte Anti Karat',
                'Kaki Rak'        => 'Sepatu Karet Anti-Slip Pelindung Lantai',
                'Unit Produksi'   => 'Bengkel Pengelasan Jurusan TKR',
            ],
            'highlights'     => [
                'Beban tahan hingga 45 kg per rak',
                'Sambungan las halus tanpa sudut tajam',
                'Siap pakai tanpa perlu perakitan ulang',
            ],
            'featured'       => true,
        ],
        [
            'id'             => 2,
            'slug'           => 'tempat-sampah-besi-perforated',
            'sku'            => 'KIK-TKR-02',
            'name'           => 'Tempat Sampah Besi Industrial 30L',
            'department'     => 'TKR',
            'category_label' => 'Kerajinan Besi',
            'price'          => 185000,
            'compare_price'  => null,
            'stock'          => 18,
            'badge'          => 'Tahan Cuaca',
            'image'          => 'images/product-tempat-sampah.jpg',
            'short_desc'     => 'Tempat sampah kombinasi plat besi & perforated mesh 30 liter, kokoh untuk teras, taman, dan area sekolah.',
            'description'    => 'Solusi pengelolaan kebersihan yang estetis dan berumur panjang karya jurusan TKR. Memadukan bodi plat besi berlubang (perforated steel) agar sirkulasi udara terjaga dan tidak mudah berbau, lengkap dengan ring penjepit kantong plastik di bagian dalam.',
            'variants'       => ['Charcoal Matte (30L)', 'Hitam Doft (30L)', 'Olive Industrial (30L)'],
            'variant_label'  => 'Warna & Ukuran',
            'specs'          => [
                'Material Utama'  => 'Plat Besi 1,0 mm + Perforated Mesh',
                'Volume'          => '30 Liter',
                'Dimensi'         => 'Diameter 30 cm × Tinggi 58 cm',
                'Pelapis'         => 'Anti Karat Zinc Chromate + Matte Coating',
                'Fitur Tambahan'  => 'Ring Pengunci Kantong Sampah & Kaki Karet',
                'Unit Produksi'   => 'Bengkel Fabrikasi Logam TKR',
            ],
            'highlights'     => [
                'Tahan benturan dan tidak mudah pecah seperti plastik',
                'Desain berlubang mencegah lembap & bau berlebih',
                'Cocok untuk indoor, teras, maupun outdoor beratap',
            ],
            'featured'       => true,
        ],
        [
            'id'             => 3,
            'slug'           => 'mesin-pencacah-rumput-listrik',
            'sku'            => 'KIK-TITL-01',
            'name'           => 'Mesin Pencacah Rumput Listrik 1.5 HP',
            'department'     => 'TITL',
            'category_label' => 'Mesin Tepat Guna',
            'price'          => 1850000,
            'compare_price'  => 2100000,
            'stock'          => 5,
            'badge'          => 'Unggulan KIK',
            'image'          => 'images/product-mesin-pencacah.jpg',
            'short_desc'     => 'Mesin pencacah rumput gajah & limbah organik bertenaga motor listrik 1.5 HP dengan sistem proteksi MCB aman.',
            'description'    => 'Karya inovasi tepat guna siswa jurusan TITL untuk mendukung peternak lokal dan pengolah kompos. Menggunakan dinamo motor listrik gulungan tembaga murni yang dirangkai dengan saklar pengaman MCB overload, corong stainless higienis, serta 4 mata pisau baja HSS yang mudah dilepas-asang untuk diasah.',
            'variants'       => ['Motor 1.5 HP (1100W) — 220V', 'Motor 1 HP (750W) — 220V'],
            'variant_label'  => 'Kapasitas Daya',
            'specs'          => [
                'Penggerak'       => 'Motor Listrik Induksi 1 Phase 220V / 50Hz',
                'Kapasitas Cacah' => '± 250–350 kg rumput per jam',
                'Jumlah Pisau'    => '4 Mata Pisau Baja HSS (Bisa Diasah)',
                'Sistem Keamanan' => 'MCB Proteksi Arus Lebih & Pelindung V-Belt',
                'Material Corong' => 'Stainless Steel + Rangka Siku Besi 40×40',
                'Unit Produksi'   => 'Laboratorium Mesin Listrik Jurusan TITL',
            ],
            'highlights'     => [
                'Suara halus, bebas asap bahan bakar, cocok dekat permukiman',
                'Dilengkapi MCB pengaman korsleting & beban berlebih',
                'Garansi servis & pengecekan instalasi 6 bulan di sekolah',
            ],
            'featured'       => true,
        ],
        [
            'id'             => 4,
            'slug'           => 'mesin-pencacah-kompos-mini',
            'sku'            => 'KIK-TITL-02',
            'name'           => 'Mesin Pencacah Rumput & Kompos Mini Portable',
            'department'     => 'TITL',
            'category_label' => 'Mesin Tepat Guna',
            'price'          => 1290000,
            'compare_price'  => null,
            'stock'          => 7,
            'badge'          => 'Hemat Listrik',
            'image'          => 'images/product-mesin-mini.jpg',
            'short_desc'     => 'Varian ringkas 550W untuk kebutuhan kebun rumah tangga, urban farming, dan bank sampah sekolah.',
            'description'    => 'Versi ringkas dan mudah dipindahkan dari seri pencacah TITL. Dirancang khusus untuk daya listrik rumah tangga 900 VA ke atas agar tetap stabil tanpa membuat MCB rumah turun. Ideal untuk mencacah rumput taman, daun kering, serta bahan pupuk kompos organik.',
            'variants'       => ['Slate Gray (550W)', 'Brushed Steel (550W)'],
            'variant_label'  => 'Varian Bodi',
            'specs'          => [
                'Daya Listrik'    => '550 Watt / 220V (Aman untuk listrik 900 VA)',
                'Kecepatan Putar' => '2.800 RPM Direct-Drive Efisien',
                'Kapasitas Cacah' => '± 100–140 kg per jam',
                'Berat Unit'      => '± 16 kg dengan handle jinjing ergonomis',
                'Safety Switch'   => 'Saklar Push-Button Waterproof + Thermal Fuse',
                'Unit Produksi'   => 'Workshop Rekayasa Listrik TITL',
            ],
            'highlights'     => [
                'Ringkas, muat di bagasi mobil atau pojok gudang taman',
                'Konsumsi daya rendah hanya 550W',
                'Hasil cacahan seragam 1–2 cm siap kompos',
            ],
            'featured'       => false,
        ],
        [
            'id'             => 5,
            'slug'           => 'kaos-sablon-dtf-minimalis',
            'sku'            => 'KIK-DKV-01',
            'name'           => 'Kaos Sablon DTF Heavyweight Cotton 24s',
            'department'     => 'DKV',
            'category_label' => 'Apparel & Sablon DTF',
            'price'          => 95000,
            'compare_price'  => 115000,
            'stock'          => 36,
            'badge'          => 'Desain Orisinal',
            'image'          => 'images/product-kaos-dtf.jpg',
            'short_desc'     => 'Kaos katun combed 24s potongan modern dengan sablon Direct-to-Film (DTF) tajam, lentur, dan tidak mudah retak.',
            'description'    => 'Koleksi apparel perdana studio kreatif siswa DKV. Mengusung grafis tipografi dan geometris minimalis yang dicetak menggunakan printer DTF tinta CMYK+White berkualitas tinggi dan dipress dua tahap agar menempel kuat ke serat katun combed 24s yang sejuk dan jatuh rapi saat dipakai.',
            'variants'       => ['Off-White — Size M', 'Off-White — Size L', 'Off-White — Size XL', 'Custom Desain Sekolah'],
            'variant_label'  => 'Ukuran & Varian',
            'specs'          => [
                'Bahan Kain'      => '100% Cotton Combed 24s Premium (185 gsm)',
                'Teknik Cetak'    => 'Sablon DTF High-Res + Double Heat Press Matte',
                'Karakter Cetak'  => 'Warna pekat, elastis, tahan cuci mesin',
                'Jahitan'         => 'Rantai pundak rapi & rib leher 2,2 cm kokoh',
                'Bonus Kemasan'   => 'Zip-lock frosted pouch + Thank You Card DKV',
                'Unit Produksi'   => 'Studio Cetak & Grafis Jurusan DKV',
            ],
            'highlights'     => [
                'Menerima order satuan maupun custom kelas/komunitas',
                'Tinta DTF ramah kulit dan tidak lengket saat disetrika balik',
                'Free konsultasi mockup desain dari tim DKV',
            ],
            'featured'       => true,
        ],
        [
            'id'             => 6,
            'slug'           => 'paket-merchandise-dkv',
            'sku'            => 'KIK-DKV-02',
            'name'           => 'Paket Merchandise DKV (Tote Bag, Tumbler & Stiker)',
            'department'     => 'DKV',
            'category_label' => 'Merchandise Kreatif',
            'price'          => 120000,
            'compare_price'  => 145000,
            'stock'          => 24,
            'badge'          => 'Bundle Hemat',
            'image'          => 'images/product-merch-dkv.jpg',
            'short_desc'     => 'Paket lengkap tote bag kanvas DTF, tumbler stainless matte 500 ml, dan 4 stiker vinyl die-cut anti air.',
            'description'    => 'Bundling merchandise paling diminati untuk kebutuhan seminar, kado kelulusan, maupun penggunaan harian pelajar dan mahasiswa. Dikurasi oleh tim DKV dengan palet warna monokrom modern agar serasi dipakai ke sekolah, kampus, atau ruang kerja.',
            'variants'       => ['Edisi Monokrom Studio', 'Edisi Grafis Nusantara', 'Custom Logo Komunitas'],
            'variant_label'  => 'Edisi Desain',
            'specs'          => [
                'Tote Bag'        => 'Kanvas Marsoto Tebal 35×40 cm + Sablon DTF',
                'Tumbler'         => 'Stainless Steel Double-Wall 500 ml (Tahan Panas/Dingin)',
                'Stiker Pack'     => '4 pcs Vinyl Laminasi Doft Die-Cut Anti Air',
                'Packaging'       => 'Box Kraft Minimalis Siap Hadiah',
                'Waktu Custom'    => '2–3 Hari Kerja untuk Order Custom Logo',
                'Unit Produksi'   => 'Unit Kreatif & Merchandising DKV',
            ],
            'highlights'     => [
                'Hemat Rp 25.000 dibanding pembelian item terpisah',
                'Tumbler menjaga suhu minuman hingga 8–10 jam',
                'Stiker vinyl tahan gores untuk laptop & botol minum',
            ],
            'featured'       => true,
        ],
    ];
}

function find_product_by_slug(string $slug): ?array
{
    foreach (get_products() as $product) {
        if ($product['slug'] === $slug) {
            return $product;
        }
    }
    return null;
}

function find_product_by_id(int $id): ?array
{
    foreach (get_products() as $product) {
        if ($product['id'] === $id) {
            return $product;
        }
    }
    return null;
}
