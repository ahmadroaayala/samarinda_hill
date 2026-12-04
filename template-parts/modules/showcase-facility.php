<?php
/**
 * Module: Showcase for Facility
 * @package KarsaStart
 */

use KarsaStart\Core\Helpers;

$wrapper_class = $args['wrapper_class'] ?? 'bg-surface';
$archive_url = $args['archive_url'] ?? null;
$archive_url_label = $args['archive_url_label'] ?? __('Lihat semua fasilitas', 'karsa_start');
$facilities = $args['items'] ?? [];

if (empty($facilities))
  return;

$featured = $facilities[0];
$secondary = array_slice($facilities, 1, 2);
$has_side = !empty($secondary);
?>
<section class="py-12 medium:py-16 expanded:py-20 <?= esc_attr($wrapper_class); ?>">
  <div class="container">
    <div class="flex flex-col gap-6">
      <?php Helpers::component('showcase-header', [
        'title' => __('Fasilitas lengkap untuk menunjang keseharian keluarga', 'karsa_start'),
        'subtitle' => __('Dari ruang terbuka hijau hingga area komunal, setiap sudut kawasan dirancang untuk mempererat kebersamaan tanpa perlu keluar kompleks.', 'karsa_start')
      ]); ?>

      <!-- Bento Grid Container -->
      <div class="grid grid-cols-1 medium:grid-cols-12 gap-4 medium:gap-6">

        <!-- Featured Card -->
        <a
          href="<?= esc_url($featured['permalink']); ?>"
          class="group relative overflow-hidden rounded-2xl bg-surface-container min-h-72 medium:min-h-96 flex flex-col justify-end p-4 medium:p-6 medium:col-span-12 <?= $has_side ? 'expanded:col-span-8' : 'expanded:col-span-12'; ?>">
          <img
            src="<?= esc_url($featured['thumbnail_url']); ?>"
            alt="<?= esc_attr($featured['title']); ?>"
            loading="lazy"
            class="absolute inset-0 size-full object-cover transition-transform group-hover:scale-105">

          <div class="absolute inset-0 bg-linear-to-t from-overlay/80 via-overlay/40 to-transparent"></div>

          <div class="relative z-10 flex items-end justify-between gap-4">
            <div class="flex flex-col gap-2 max-w-lg">
              <span class="badge badge--glass">
                <span class="label">
                  <?= esc_html__('Fasilitas Utama', 'karsa_start'); ?>
                </span>
              </span>

              <div class="flex flex-col gap-2">
                <h3 class="text-on-overlay">
                  <?= esc_html($featured['title']); ?>
                </h3>

                <?php if (!empty($featured['excerpt'])): ?>
                  <p class="text-sm/relaxed text-on-overlay/80 line-clamp-2">
                    <?= esc_html($featured['excerpt']); ?>
                  </p>
                <?php endif; ?>
              </div>
            </div>

            <span class="btn btn--pill btn--glass shrink-0" aria-hidden="true">
              <i data-lucide="arrow-up-right" class="icon"></i>
            </span>
          </div>
        </a>

        <!-- Secondary Card -->
        <?php if ($has_side): ?>
          <div
            class="medium:col-span-12 expanded:col-span-4 grid gap-4 medium:gap-6 medium:grid-cols-2 expanded:grid-cols-1">
            <?php foreach ($secondary as $item): ?>
              <a
                href="<?= esc_url($item['permalink']); ?>"
                class="group relative overflow-hidden rounded-2xl bg-surface-container min-h-36 medium:min-h-48 flex-1 flex flex-col justify-end p-4 medium:p-6">
                <img
                  src="<?= esc_url($item['thumbnail_url']); ?>"
                  alt="<?= esc_attr($item['title']); ?>"
                  loading="lazy"
                  class="absolute inset-0 size-full object-cover transition-transform group-hover:scale-105">

                <div class="absolute inset-0 bg-linear-to-t from-overlay/85 via-overlay/30 to-transparent"></div>

                <div class="relative z-10 flex items-end justify-between gap-4">
                  <div class="flex flex-col gap-1">
                    <h3 class="text-on-overlay text-base sm:text-lg lg:text-xl leading-tight">
                      <?= esc_html($item['title']); ?>
                    </h3>

                    <?php if (!empty($item['excerpt'])): ?>
                      <p class="text-xs/relaxed text-on-overlay/80 line-clamp-2">
                        <?= esc_html($item['excerpt']); ?>
                      </p>
                    <?php endif; ?>
                  </div>

                  <span class="btn btn--pill btn--glass shrink-0" aria-hidden="true">
                    <i data-lucide="arrow-up-right" class="icon"></i>
                  </span>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <?php Helpers::component(
        'showcase-footer',
        ['archive_url' => $archive_url, 'archive_url_label' => $archive_url_label]
      ) ?>

    </div>
  </div>
</section>