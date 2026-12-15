<?php
/** @var array $departments */
?>

<section class="page-section">
  <div class="container about-container">
    <div class="page-heading">
      <span class="section-kicker">Ujian Praktik Kelulusan XII RPL</span>
      <h1 class="section-title">Menghubungkan Karya Bengkel &amp; Studio SMK ke Pasar Digital</h1>
      <p class="section-lead">
        Website <strong><?= e(APP_NAME) ?></strong> dibangun sebagai proyek akhir mata pelajaran Kreatif, Inovatif, dan Kewirausahaan (KIK) siswa kelas XII Rekayasa Perangkat Lunak (RPL).
      </p>
    </div>

    <div class="about-grid">
      <article class="about-card">
        <h2>Latar Belakang Proyek</h2>
        <p>
          Banyak produk unggulan siswa SMK seperti rak besi las, mesin pencacah rumput, hingga kaos sablon DTF hanya dipasarkan di lingkungan internal sekolah. Melalui platform e-commerce ini, jurusan RPL berperan sebagai pengembang solusi digital agar karya jurusan lain memiliki etalase modern yang kredibel dan mudah diakses masyarakat umum.
        </p>
      </article>

      <article class="about-card">
        <h2>Arsitektur Teknologi</h2>
        <ul class="highlight-list">
          <li><strong>PHP Native (PHP 8+):</strong> Tanpa ketergantungan framework berat, menggunakan arsitektur router bersih, validasi harga di sisi server, dan pemisahan data serta tampilan.</li>
          <li><strong>Desain Minimalis Modern:</strong> Antarmuka responsif berbasis CSS Grid &amp; Flexbox, palet monokrom bersih, serta interaksi keranjang cepat tanpa reload.</li>
          <li><strong>Siap GitHub &amp; Vercel:</strong> Dilengkapi konfigurasi <code>vercel.json</code> (runtime <code>vercel-php</code>), routing aset statis <code>/public</code>, serta kompatibel penuh dengan Apache XAMPP lokal.</li>
        </ul>
      </article>
    </div>

    <div class="about-depts">
      <h2>Mitra Jurusan &amp; Produk Unggulan</h2>
      <div class="dept-grid">
        <?php foreach ($departments as $code => $dept): ?>
          <a href="<?= e(url('/?jurusan=' . $code . '#katalog')) ?>" class="dept-card">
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
  </div>
</section>
