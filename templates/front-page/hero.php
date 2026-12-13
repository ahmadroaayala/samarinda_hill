<?php
/**
 * Module: Hero
 * @package KarsaStart
 */

use KarsaStart\Core\Format;

$items = $args['items'] ?? [];

$slides = [];
foreach ($items as $cluster) {
  $cid = (string) ($cluster['id'] ?? '');
  $cluster_title = (string) ($cluster['title'] ?? '');

  foreach ($cluster['units'] ?? [] as $unit) {
    $slides[] = [
      'cluster_id' => $cid,
      'cluster_title' => $cluster_title,
      'unit' => $unit,
    ];
  }
}

if (empty($slides)) {
  return;
}

$cluster_map = array_column($slides, 'cluster_id');
?>

<section
  id="hero-main"
  class="relative min-h-[88svh] pt-32 pb-20 flex flex-col overflow-hidden justify-center"
  x-data='backgroundSlider(<?= htmlspecialchars(wp_json_encode($cluster_map), ENT_QUOTES, 'UTF-8') ?>)'>

  <!-- Background Cluster Images -->
  <?php foreach ($items as $c_id => $cluster): ?>
    <img
      src="<?= esc_url($cluster['thumbnail_url']) ?>"
      alt="<?= esc_attr($cluster['title']) ?>"
      :class="activeCluster === '<?= esc_js((string) $cluster['id']) ?>' ? 'opacity-100 scale-100' : 'opacity-0 scale-105'"
      <?= $c_id === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>
      decoding="async"
      class="absolute inset-0 size-full object-cover object-center pointer-events-none transition-all">
  <?php endforeach; ?>

  <!-- Directional Scrim: Gelap di belakang teks, terang di sisi arsitektur -->
  <div
    aria-hidden="true"
    class="absolute inset-0 bg-linear-to-b from-overlay/80 via-overlay/60 to-overlay/80 expanded:bg-linear-to-r expanded:from-overlay/80 expanded:via-overlay/50 expanded:to-overlay/20 pointer-events-none">
  </div>

  <div class="relative z-10 container grid grid-cols-1 expanded:grid-cols-12 gap-8 items-center">

    <!-- Left Column: Editorial Headline + CTAs + Trust Points -->
    <div class="expanded:col-span-7">
      <div
        class="badge badge--glass mb-4">
        <i data-lucide="map-pin" class="icon"></i>
        <span class="label">
          <?= esc_html__('Kawasan Hunian Terpadu • Samarinda', 'karsa_start') ?>
        </span>
      </div>

      <h1
        class="max-w-2xl text-on-overlay text-3xl medium:text-4xl expanded:text-5xl leading-tight expanded:leading-[1.125] mb-2">
        <?= esc_html__('Ruang Tumbuh Nyaman untuk Setiap Fase Keluarga', 'karsa_start') ?>
      </h1>

      <p class="max-w-2xl text-on-overlay/80 text-base medium:text-lg mb-4">
        <?= esc_html__('Menyatukan hunian tropis kontemporer dengan taman tematik, jalur jogging track, dan sistem keamanan satu pintu 24 jam dalam satu kawasan terpadu.', 'karsa_start') ?>
      </p>

      <!-- Primary & Secondary Actions -->
      <div class="flex flex-wrap items-center gap-4 mb-8">
        <a href="#showcase-cluster" class="btn btn--inverse">
          <span class="label"><?= esc_html__('Jelajahi Cluster', 'karsa_start') ?></span>
          <i data-lucide="arrow-right" class="icon"></i>
        </a>
        <a href="#kpr-simulator" class="btn btn--inverse btn--outline">
          <span class="label"><?= esc_html__('Hitung Simulasi KPR', 'karsa_start') ?></span>
        </a>
      </div>

      <!-- Trust Strip -->
      <div class="py-4 border-t border-on-overlay/20 grid grid-cols-3 gap-4 max-w-lg text-on-overlay">
        <div>
          <p class="h4"><?= esc_html(count($items)) ?>
            <?= esc_html__('Cluster', 'karsa_start') ?>
          </p>
          <p class="text-xs text-on-overlay/80"><?= esc_html__('Lingkungan tertata rapi', 'karsa_start') ?></p>
        </div>

        <div>
          <p class="h4"><?= esc_html__('SHM & PBG', 'karsa_start') ?></p>
          <p class="text-xs text-on-overlay/80"><?= esc_html__('Legalitas siap KPR', 'karsa_start') ?></p>
        </div>

        <div>
          <p class="h4"><?= esc_html__('24 Jam', 'karsa_start') ?></p>
          <p class="text-xs text-on-overlay/80"><?= esc_html__('One-gate security', 'karsa_start') ?></p>
        </div>
      </div>
    </div>

    <!-- Right Column: Interactive Unit Spotlight Card -->
    <div class="expanded:col-span-5 items-center">
      <div class="w-full max-w-64 mx-auto flex flex-col gap-4 items-center">

        <?php foreach ($slides as $i => $slide):
          $unit = $slide['unit'];
          ?>
          <article
            x-show="index === <?= (int) $i ?>"
            <?= $i > 0 ? 'style="display: none;"' : '' ?>
            class="p-2 group w-full bg-glass hover:bg-glass-hover border border-glass-outline-variant hover:border-glass-outline backdrop-blur-md shadow-xl transition-colors rounded-xl overflow-hidden">
            <div
              x-on:click="next()"
              title="<?= esc_attr__('Klik untuk unit berikutnya', 'karsa_start') ?>"
              class="relative aspect-4/3 rounded-lg overflow-hidden cursor-pointer bg-surface-container">
              <img
                class="size-full object-cover transition-transform group-hover:scale-105"
                src="<?= esc_url($unit['thumbnail_url']) ?>"
                alt="<?= esc_attr($unit['title']) ?>">

              <?php if ($slide['cluster_title'] !== ''): ?>
                <div class="absolute top-2 left-2">
                  <span class="badge badge--glass">
                    <span class="label"><?= esc_html($slide['cluster_title']) ?></span>
                  </span>
                </div>
              <?php endif; ?>
            </div>

            <div class="p-2">

              <h2 class="h4 font-bold text-on-glass">
                <?= esc_html($unit['title']) ?>
              </h2>

              <p class="text-sm text-on-glass mb-2">
                <?= Format::rupiah($unit['price']) ?>
              </p>

              <a href="<?= esc_url($unit['permalink']) ?>" class="btn btn--primary btn--tonal w-full justify-center">
                <span class="label"><?= esc_html__('Lihat Detail Unit', 'karsa_start') ?></span>
              </a>
            </div>
          </article>
        <?php endforeach; ?>

        <!-- Slider Controls -->

        <div class="flex items-center gap-2">
          <button
            type="button"
            x-on:click="prev()"
            aria-label="<?= esc_attr__('Unit sebelumnya', 'karsa_start') ?>"
            class="btn btn--sm btn--glass">
            <i data-lucide="chevron-left" class="icon"></i>
          </button>

          <div class="min-w-12 inline-flex items-center justify-center gap-1.5 text-xs font-medium tabular-nums">
            <span x-text="index + 1" class="text-on-overlay">1</span>
            <span class="text-on-overlay/40">/</span>
            <span class="text-on-overlay/65">
              <?= esc_html(count($slides)) ?>
            </span>
          </div>

          <button
            type="button"
            x-on:click="next()"
            aria-label="<?= esc_attr__('Unit berikutnya', 'karsa_start') ?>"
            class="btn btn--sm btn--glass">
            <i data-lucide="chevron-right" class="icon"></i>
          </button>
        </div>

      </div>


    </div>

  </div>
</section>

<script>
  function backgroundSlider(clusterMap = []) {
    return {
      clusterMap,
      index: 0,
      get activeCluster() {
        return this.clusterMap[this.index] || "";
      },
      next() {
        if (!this.clusterMap.length) return;
        this.index = (this.index + 1) % this.clusterMap.length;
      },
      prev() {
        if (!this.clusterMap.length) return;
        this.index = (this.index - 1 + this.clusterMap.length) % this.clusterMap.length;
      },
    };
  }
</script>