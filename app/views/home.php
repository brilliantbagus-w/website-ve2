<?php
/** @var array $departments */
/** @var array $products */
/** @var string $activeDept */
/** @var string $searchQuery */
?>

<section class="hero-section">
  <div class="container hero-grid">
    <div class="hero-content">
      <div class="eyebrow">
        <span class="dot-live" aria-hidden="true"></span>
        Ujian Praktik Kelulusan XII RPL • Materi KIK
      </div>
      <h1 class="hero-title">
        Karya Vokasi Berkualitas, Siap Pakai untuk Harian &amp; Usaha.
      </h1>
      <p class="hero-subtitle">
        Platform e-commerce resmi yang dikembangkan jurusan <strong>RPL</strong> untuk memasarkan produk Kreatif, Inovatif &amp; Kewirausahaan (KIK) lintas jurusan: kerajinan besi <strong>TKR</strong>, mesin pencacah rumput <strong>TITL</strong>, serta kaos sablon DTF &amp; merchandise <strong>DKV</strong>.
      </p>
      <div class="hero-actions">
        <a href="#katalog" class="btn btn-primary">Jelajahi Katalog</a>
        <a href="<?= e(url('tentang')) ?>" class="btn btn-secondary">Tentang Proyek KIK</a>
      </div>

      <div class="hero-metrics">
        <div class="metric-item">
          <strong>3 Jurusan</strong>
          <span>Unit Produksi Aktif</span>
        </div>
        <div class="metric-item">
          <strong><?= count($products) ?> Produk</strong>
          <span>Kurasi Siap Jual</span>
        </div>
        <div class="metric-item">
          <strong>Garansi QC</strong>
          <span>Lolos Uji Bengkel SMK</span>
        </div>
      </div>
    </div>

    <div class="hero-showcase" aria-label="Sorotan produk unggulan">
      <a href="<?= e(url('produk/rak-sepatu-besi-minimalis')) ?>" class="showcase-card showcase-main">
        <div class="showcase-img-wrap">
          <img src="<?= e(asset('images/product-rak-sepatu.jpg')) ?>" alt="Rak Sepatu Besi Minimalis TKR" loading="eager">
        </div>
        <div class="showcase-meta">
          <span class="dept-pill">TKR • Kerajinan Besi</span>
          <strong>Rak Sepatu Besi 3 Susun</strong>
          <span><?= e(format_rupiah(245000)) ?></span>
        </div>
      </a>

      <div class="showcase-stack">
        <a href="<?= e(url('produk/mesin-pencacah-rumput-listrik')) ?>" class="showcase-card showcase-mini">
          <div class="showcase-img-wrap">
            <img src="<?= e(asset('images/product-mesin-pencacah.jpg')) ?>" alt="Mesin Pencacah Rumput Listrik TITL" loading="eager">
          </div>
          <div class="showcase-meta">
            <span class="dept-pill dept-titl">TITL</span>
            <strong>Mesin Pencacah 1.5 HP</strong>
            <span><?= e(format_rupiah(1850000)) ?></span>
          </div>
        </a>

        <a href="<?= e(url('produk/kaos-sablon-dtf-minimalis')) ?>" class="showcase-card showcase-mini">
          <div class="showcase-img-wrap">
            <img src="<?= e(asset('images/product-kaos-dtf.jpg')) ?>" alt="Kaos Sablon DTF Minimalis DKV" loading="eager">
          </div>
          <div class="showcase-meta">
            <span class="dept-pill dept-dkv">DKV</span>
            <strong>Kaos Sablon DTF 24s</strong>
            <span><?= e(format_rupiah(95000)) ?></span>
          </div>
        </a>
      </div>
    </div>
  </div>
</section>

<section class="section-departments" id="jurusan">
  <div class="container">
    <div class="section-header">
      <div>
        <span class="section-kicker">Kolaborasi Lintas Kompetensi</span>
        <h2 class="section-title">Unit Produksi Mitra KIK</h2>
      </div>
      <p class="section-lead">Setiap produk dibuat langsung di bengkel dan studio praktik sekolah dengan pendampingan guru produktif.</p>
    </div>

    <div class="dept-grid">
      <?php foreach ($departments as $code => $dept): ?>
        <a href="<?= e(url('/?jurusan=' . $code . '#katalog')) ?>" class="dept-card" data-filter-jump="<?= e($code) ?>">
          <div class="dept-card-top">
            <span class="dept-code"><?= e($dept['code']) ?></span>
            <span class="dept-arrow" aria-hidden="true">&rarr;</span>
          </div>
          <h3><?= e($dept['name']) ?></h3>
          <p class="dept-short"><?= e($dept['short']) ?></p>
          <p class="dept-desc"><?= e($dept['description']) ?></p>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section-catalog" id="katalog">
  <div class="container">
    <div class="catalog-toolbar">
      <div>
        <span class="section-kicker">Etalase Resmi</span>
        <h2 class="section-title">Katalog Produk KIK</h2>
      </div>

      <div class="catalog-controls">
        <div class="filter-pills" role="tablist" aria-label="Filter jurusan">
          <button type="button" class="filter-pill <?= $activeDept === 'ALL' ? 'is-active' : '' ?>" data-dept="ALL">Semua</button>
          <button type="button" class="filter-pill <?= $activeDept === 'TKR' ? 'is-active' : '' ?>" data-dept="TKR">TKR • Besi</button>
          <button type="button" class="filter-pill <?= $activeDept === 'TITL' ? 'is-active' : '' ?>" data-dept="TITL">TITL • Mesin</button>
          <button type="button" class="filter-pill <?= $activeDept === 'DKV' ? 'is-active' : '' ?>" data-dept="DKV">DKV • Sablon &amp; Merch</button>
        </div>

        <div class="search-box">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
          </svg>
          <input
            type="search"
            id="catalogSearchInput"
            value="<?= e($searchQuery) ?>"
            placeholder="Cari rak sepatu, pencacah, kaos DTF..."
            aria-label="Cari produk KIK"
          >
        </div>
      </div>
    </div>

    <div class="product-grid" id="productGrid">
      <?php foreach ($products as $product): ?>
        <?php
          $matchesDept = ($activeDept === 'ALL' || $product['department'] === $activeDept);
          $matchesQuery = true;
          if ($searchQuery !== '') {
              $haystack = mb_strtolower($product['name'] . ' ' . $product['short_desc'] . ' ' . $product['department'] . ' ' . $product['category_label']);
              $matchesQuery = str_contains($haystack, mb_strtolower($searchQuery));
          }
          $isHidden = !($matchesDept && $matchesQuery);
          $deptClass = 'dept-' . strtolower($product['department']);
        ?>
        <article
          class="product-card"
          data-dept="<?= e($product['department']) ?>"
          data-search="<?= e(mb_strtolower($product['name'] . ' ' . $product['short_desc'] . ' ' . $product['department'] . ' ' . $product['category_label'])) ?>"
          <?= $isHidden ? 'hidden' : '' ?>
        >
          <a href="<?= e(url('produk/' . $product['slug'])) ?>" class="product-media">
            <img src="<?= e(asset($product['image'])) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
            <?php if (!empty($product['badge'])): ?>
              <span class="product-badge"><?= e($product['badge']) ?></span>
            <?php endif; ?>
          </a>

          <div class="product-body">
            <div class="product-meta-row">
              <span class="dept-pill <?= e($deptClass) ?>"><?= e($product['department']) ?> • <?= e($product['category_label']) ?></span>
              <span class="stock-label">Stok <?= (int) $product['stock'] ?></span>
            </div>

            <h3 class="product-title">
              <a href="<?= e(url('produk/' . $product['slug'])) ?>"><?= e($product['name']) ?></a>
            </h3>

            <p class="product-excerpt"><?= e($product['short_desc']) ?></p>

            <div class="product-footer">
              <div class="price-group">
                <strong class="price-current"><?= e(format_rupiah($product['price'])) ?></strong>
                <?php if (!empty($product['compare_price'])): ?>
                  <span class="price-compare"><?= e(format_rupiah($product['compare_price'])) ?></span>
                <?php endif; ?>
              </div>

              <div class="card-actions">
                <button
                  type="button"
                  class="btn btn-sm btn-primary add-to-cart-btn"
                  data-product-id="<?= (int) $product['id'] ?>"
                  data-product-name="<?= e($product['name']) ?>"
                  data-product-price="<?= (int) $product['price'] ?>"
                  data-product-dept="<?= e($product['department']) ?>"
                  data-product-variant="<?= e($product['variants'][0]) ?>"
                  data-product-image="<?= e(asset($product['image'])) ?>"
                  data-product-slug="<?= e($product['slug']) ?>"
                >
                  + Keranjang
                </button>
              </div>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="empty-catalog" id="emptyCatalogState" hidden>
      <p>Tidak ditemukan produk yang cocok dengan pencarian Anda.</p>
      <button type="button" class="btn btn-secondary btn-sm" id="resetCatalogFilterBtn">Tampilkan Semua Produk</button>
    </div>
  </div>
</section>

<section class="section-process">
  <div class="container">
    <div class="process-box">
      <div class="process-header">
        <span class="section-kicker">Transparan &amp; Terstruktur</span>
        <h2 class="section-title">Cara Pemesanan Produk KIK</h2>
      </div>
      <div class="process-steps">
        <div class="process-step">
          <span class="step-num">01</span>
          <h3>Pilih Produk &amp; Varian</h3>
          <p>Pilih karya TKR, TITL, atau DKV beserta warna, ukuran, atau kapasitas motor sesuai kebutuhan Anda.</p>
        </div>
        <div class="process-step">
          <span class="step-num">02</span>
          <h3>Checkout &amp; Terbit Nota</h3>
          <p>Isi data pemesan dan pilih pengambilan langsung di sekolah atau pengiriman lokal. Sistem otomatis menerbitkan nomor nota resmi.</p>
        </div>
        <div class="process-step">
          <span class="step-num">03</span>
          <h3>Konfirmasi &amp; Penyerahan</h3>
          <p>Kirim nota ke WhatsApp Unit Produksi untuk verifikasi pembayaran QRIS/transfer dan penjadwalan serah terima.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section-faq">
  <div class="container faq-layout">
    <div>
      <span class="section-kicker">Informasi Tambahan</span>
      <h2 class="section-title">Pertanyaan Umum</h2>
      <p class="section-lead">Detail seputar garansi bengkel, pemesanan custom DTF, hingga dukungan pengiriman mesin pencacah.</p>
    </div>

    <div class="faq-list">
      <details class="faq-item" open>
        <summary>Apakah produk kerajinan besi TKR dan mesin TITL bergaransi?</summary>
        <p>Ya. Setiap rak sepatu, tempat sampah besi, dan mesin pencacah rumput telah melewati Quality Control guru produktif dan memiliki garansi perbaikan pengelasan atau pengecekan kelistrikan selama 6 bulan di bengkel SMK.</p>
      </details>
      <details class="faq-item">
        <summary>Bisakah memesan kaos sablon DTF atau merchandise DKV dengan desain custom?</summary>
        <p>Tentu. Pada halaman detail produk DKV, pilih varian <em>Custom Desain Sekolah/Komunitas</em> lalu tuliskan detail pesanan di catatan checkout. Tim DKV akan membantu pengecekan resolusi file sebelum cetak.</p>
      </details>
      <details class="faq-item">
        <summary>Bagaimana pengiriman untuk mesin pencacah rumput yang berukuran besar?</summary>
        <p>Anda dapat mengambil unit langsung di Unit Produksi SMK (gratis ongkir sekaligus demo pengoperasian), atau menggunakan kurir lokal sekolah dan ekspedisi kargo darat.</p>
      </details>
    </div>
  </div>
</section>
