<?php
/** @var array $product */
/** @var array $departments */
/** @var array $related */

$deptInfo = $departments[$product['department']] ?? null;
$deptClass = 'dept-' . strtolower($product['department']);
?>

<section class="page-section">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= e(url('/')) ?>">Beranda</a>
      <span aria-hidden="true">/</span>
      <a href="<?= e(url('/?jurusan=' . $product['department'] . '#katalog')) ?>"><?= e($product['department']) ?></a>
      <span aria-hidden="true">/</span>
      <span><?= e($product['name']) ?></span>
    </nav>

    <div class="product-detail-grid">
      <div class="detail-gallery">
        <div class="detail-img-frame">
          <img src="<?= e(asset($product['image'])) ?>" alt="<?= e($product['name']) ?>">
          <?php if (!empty($product['badge'])): ?>
            <span class="product-badge"><?= e($product['badge']) ?></span>
          <?php endif; ?>
        </div>
        <div class="detail-provenance">
          <div>
            <small>Kode SKU</small>
            <strong><?= e($product['sku']) ?></strong>
          </div>
          <div>
            <small>Unit Produksi</small>
            <strong><?= e($deptInfo ? $deptInfo['name'] : $product['department']) ?></strong>
          </div>
        </div>
      </div>

      <div class="detail-info">
        <span class="dept-pill <?= e($deptClass) ?>"><?= e($product['department']) ?> • <?= e($product['category_label']) ?></span>
        <h1 class="detail-title"><?= e($product['name']) ?></h1>

        <div class="detail-price-row">
          <strong class="detail-price"><?= e(format_rupiah($product['price'])) ?></strong>
          <?php if (!empty($product['compare_price'])): ?>
            <span class="price-compare"><?= e(format_rupiah($product['compare_price'])) ?></span>
          <?php endif; ?>
          <span class="detail-stock-pill">Stok tersedia: <?= (int) $product['stock'] ?> unit</span>
        </div>

        <p class="detail-desc"><?= e($product['description']) ?></p>

        <?php if (!empty($product['highlights'])): ?>
          <ul class="highlight-list">
            <?php foreach ($product['highlights'] as $highlight): ?>
              <li><?= e($highlight) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <div class="detail-selector-block">
          <label class="selector-label"><?= e($product['variant_label']) ?></label>
          <div class="variant-options" id="variantOptions">
            <?php foreach ($product['variants'] as $idx => $variant): ?>
              <button
                type="button"
                class="variant-pill <?= $idx === 0 ? 'is-selected' : '' ?>"
                data-variant="<?= e($variant) ?>"
              >
                <?= e($variant) ?>
              </button>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="detail-buy-row">
          <div class="qty-stepper" aria-label="Jumlah pesanan">
            <button type="button" id="qtyDecrease" aria-label="Kurangi jumlah">&minus;</button>
            <input type="number" id="detailQtyInput" value="1" min="1" max="<?= (int) $product['stock'] ?>" aria-label="Jumlah">
            <button type="button" id="qtyIncrease" aria-label="Tambah jumlah">+</button>
          </div>

          <button
            type="button"
            class="btn btn-primary btn-lg"
            id="detailAddToCartBtn"
            data-product-id="<?= (int) $product['id'] ?>"
            data-product-name="<?= e($product['name']) ?>"
            data-product-price="<?= (int) $product['price'] ?>"
            data-product-dept="<?= e($product['department']) ?>"
            data-product-variant="<?= e($product['variants'][0]) ?>"
            data-product-image="<?= e(asset($product['image'])) ?>"
            data-product-slug="<?= e($product['slug']) ?>"
          >
            Tambah ke Keranjang
          </button>

          <button
            type="button"
            class="btn btn-secondary btn-lg"
            id="detailBuyNowBtn"
          >
            Beli Langsung
          </button>
        </div>

        <div class="specs-card">
          <h2>Spesifikasi Teknis</h2>
          <dl class="specs-list">
            <?php foreach ($product['specs'] as $label => $value): ?>
              <div class="specs-row">
                <dt><?= e($label) ?></dt>
                <dd><?= e($value) ?></dd>
              </div>
            <?php endforeach; ?>
          </dl>
        </div>
      </div>
    </div>

    <?php if (count($related) > 0): ?>
      <div class="related-section">
        <div class="section-header">
          <div>
            <span class="section-kicker">Eksplorasi Lainnya</span>
            <h2 class="section-title">Produk KIK Jurusan Lain</h2>
          </div>
          <a href="<?= e(url('/#katalog')) ?>" class="text-link">Lihat semua katalog &rarr;</a>
        </div>

        <div class="product-grid">
          <?php foreach ($related as $item): ?>
            <article class="product-card">
              <a href="<?= e(url('produk/' . $item['slug'])) ?>" class="product-media">
                <img src="<?= e(asset($item['image'])) ?>" alt="<?= e($item['name']) ?>" loading="lazy">
              </a>
              <div class="product-body">
                <div class="product-meta-row">
                  <span class="dept-pill dept-<?= e(strtolower($item['department'])) ?>"><?= e($item['department']) ?> • <?= e($item['category_label']) ?></span>
                </div>
                <h3 class="product-title">
                  <a href="<?= e(url('produk/' . $item['slug'])) ?>"><?= e($item['name']) ?></a>
                </h3>
                <div class="product-footer">
                  <strong class="price-current"><?= e(format_rupiah($item['price'])) ?></strong>
                  <a href="<?= e(url('produk/' . $item['slug'])) ?>" class="btn btn-sm btn-secondary">Detail</a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>
