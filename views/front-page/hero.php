<?php
/**
 * Module: Hero in Front Page
 * @package KarsaStart
 */

use KarsaStart\Core\Format;

$items = $args['items'] ?? [];
$total_clusters = (int) ($args['total_clusters'] ?? 0);

if (empty($items)) {
  return;
}

$total_items = count($items);
?>

<section
  id="hero-main"
  class="relative min-h-[88svh] pt-28 md:pt-32 pb-12 md:pb-16 flex items-center">
  <!-- Container  -->
  <div class="container-wide site-grid items-center gap-y-10 lg:gap-x-12">

    <!-- Left: Editorial Narrative -->
    <div class="col-span-full md:col-span-7">
      <!-- Naration -->
      <div>
        <span class="badge badge--primary mb-4">
          <i data-lucide="map-pin" class="icon"></i>
          <span class="label">
            <?= esc_html__('Kawasan Hunian Terpadu • Samarinda', 'karsa-start') ?>
          </span>
        </span>

        <h1 class="mb-4 max-w-2xl">
          <?= esc_html__('Ruang Tumbuh Nyaman untuk Setiap Fase Keluarga', 'karsa-start') ?>
        </h1>

        <p class="text-on-surface-variant leading-relaxed max-w-xl mb-8">
          <?= esc_html__('Menyatukan hunian tropis kontemporer dengan taman tematik, jalur jogging track, dan sistem keamanan satu pintu 24 jam dalam satu kawasan terpadu.', 'karsa-start') ?>
        </p>
      </div>
      <!-- Naration End -->

      <!-- Primary & Secondary Actions -->
      <div class="flex flex-col sm:flex-row items-center gap-3 mb-10">
        <a href="#showcase-cluster" class="btn btn--primary self-stretch sm:self-start">
          <span class="label">
            <?= esc_html__('Jelajahi Cluster', 'karsa-start') ?>
          </span>
          <i data-lucide="arrow-right" class="icon"></i>
        </a>
        <a href="#kpr-simulator" class="btn btn--neutral self-stretch sm:self-start">
          <span class="label">
            <?= esc_html__('Hitung Simulasi KPR', 'karsa-start') ?>
          </span>
        </a>
      </div>
      <!-- Primary & Secondary Actions end -->

      <!-- Trust Strip -->
      <div class="pt-6 border-t border-outline-variant grid grid-cols-3 gap-6 max-w-lg">
        <div>
          <p class="text-h6">
            <?= esc_html($total_clusters > 0 ? $total_clusters : $total_items) ?>
            <?= esc_html($total_clusters > 0 ? __('Cluster', 'karsa-start') : __('Tipe Unit', 'karsa-start')) ?>
          </p>
          <p class="text-xs text-on-surface-variant mt-0.5">
            <?= esc_html__('Lingkungan tertata rapi', 'karsa-start') ?>
          </p>
        </div>

        <div>
          <p class="text-h6">
            <?= esc_html__('SHM & PBG', 'karsa-start') ?>
          </p>
          <p class="text-xs text-on-surface-variant mt-0.5">
            <?= esc_html__('Legalitas siap KPR', 'karsa-start') ?>
          </p>
        </div>

        <div>
          <p class="text-h6">
            <?= esc_html__('24 Jam', 'karsa-start') ?>
          </p>
          <p class="text-xs text-on-surface-variant mt-0.5">
            <?= esc_html__('One-gate security', 'karsa-start') ?>
          </p>
        </div>
      </div>
      <!-- Trust Strip end -->
    </div>
    <!-- Left: Editorial Narrative end -->


    <!-- Right: Unit Spotlight Card -->
    <?php if (!empty($items)): ?>
      <div
        x-data="cardSlider(<?= (int) $total_items ?>)"
        class="col-span-full md:col-span-5 justify-self-center">

        <?php foreach ($items as $index => $item): ?>
          <article
            x-show="index === <?= (int) $index ?>"
            <?= $index > 0 ? 'style="display: none;"' : '' ?>
            class="group w-full max-w-88 bg-surface-light border border-outline-variant/60 shadow-md rounded-xl overflow-hidden">

            <!-- Thumbnail -->
            <a
              href="<?= esc_url($item['permalink']) ?>"
              class="block relative aspect-4/3 bg-surface-dark overflow-hidden">
              <img
                class="size-full object-cover transition-transform group-hover:scale-105"
                src="<?= esc_url($item['thumbnail_url']) ?>"
                alt="<?= esc_attr($item['title']) ?>"
                <?= $index === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>
                decoding="async">
            </a>

            <div class="p-5 flex flex-col gap-3">
              <!-- Content -->
              <div>
                <p class="text-xs font-medium uppercase tracking-wide text-on-surface-variant mb-1.5">
                  <?= esc_html__('Unit Unggulan', 'karsa-start') ?>
                </p>

                <div class="flex items-baseline justify-between gap-3">
                  <h2 class="text-h4">
                    <?= esc_html($item['title']) ?>
                  </h2>
                  <p class="text-sm font-semibold text-primary shrink-0">
                    <?= Format::rupiah($item['price']) ?>
                  </p>
                </div>
              </div>

              <!-- Action & Controls Footer -->
              <div class="flex gap-4 pt-4 border-t border-outline-variant/60">
                <a href="<?= esc_url($item['permalink']) ?>" class="btn btn--primary btn--sm shrink flex-1">
                  <span class="label">
                    <?= esc_html__('Lihat Detail Unit', 'karsa-start') ?>
                  </span>
                </a>

                <?php if ($total_items > 1): ?>
                  <div class="flex items-center gap-1.5 shrink-0">
                    <button
                      type="button"
                      x-on:click="prev()"
                      aria-label="<?= esc_attr__('Unit sebelumnya', 'karsa-start') ?>"
                      class="btn btn--sm btn--neutral btn--outline">
                      <i data-lucide="chevron-left" class="icon"></i>
                    </button>

                    <span class="min-w-10 text-center text-xs font-medium text-on-surface-variant tabular-nums">
                      <span x-text="index + 1" class="text-on-surface">1</span>/<?= esc_html((string) $total_items) ?>
                    </span>

                    <button
                      type="button"
                      x-on:click="next()"
                      aria-label="<?= esc_attr__('Unit berikutnya', 'karsa-start') ?>"
                      class="btn btn--sm btn--neutral btn--outline">
                      <i data-lucide="chevron-right" class="icon"></i>
                    </button>
                  </div>
                <?php endif; ?>
              </div>
            </div>

          </article>
        <?php endforeach; ?>

      </div>
    <?php endif ?>

  </div>
</section>