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
<section class="py-12 md:py-16 lg:py-20 <?= esc_attr($wrapper_class); ?>">
  <div class="container-wide site-grid gap-y-8">

    <?php Helpers::render('front-page/components/showcase-header', [
      'wrapper_class' => 'col-span-full sm:col-start-2 sm:col-span-6 md:col-start-3 md:col-span-8',
      'title' => __('Fasilitas lengkap untuk menunjang keseharian keluarga', 'karsa_start'),
      'subtitle' => __('Dari ruang terbuka hijau hingga area komunal, setiap sudut kawasan dirancang untuk mempererat kebersamaan tanpa perlu keluar kompleks.', 'karsa_start')
    ]); ?>

    <!-- Bento Grid Container -->
    <div class="col-span-full site-grid gap-4">

      <!-- Featured Card -->
      <a
        href="<?= esc_url($featured['permalink']); ?>"
        class="col-span-full <?= $has_side ? 'md:col-span-6' : 'md:col-span-12'; ?> group relative bg-surface-dark min-h-72 lg:min-h-128 flex flex-col justify-end p-5 md:p-6 rounded-xl overflow-hidden">

        <img
          src="<?= esc_url($featured['thumbnail_url']); ?>"
          alt="<?= esc_attr($featured['title']); ?>"
          loading="lazy"
          class="absolute inset-0 size-full object-cover transition-transform group-hover:scale-105">

        <div class="absolute inset-0 bg-linear-to-t from-overlay/80 to-transparent"></div>

        <div class="relative z-10 flex justify-between gap-4 md:gap-6">
          <div>
            <span class="badge badge--glass mb-4">
              <span class="label">
                <?= esc_html__('Fasilitas Utama', 'karsa_start'); ?>
              </span>
            </span>

            <h3 class="text-h4 text-on-overlay mb-2">
              <?= esc_html($featured['title']); ?>
            </h3>

            <?php if (!empty($featured['excerpt'])): ?>
              <p class="text-sm lg:text-base leading-[1.6] text-on-overlay/80 line-clamp-2">
                <?= esc_html($featured['excerpt']); ?>
              </p>
            <?php endif; ?>
          </div>

          <span class="btn btn--sm btn--glass self-center" aria-hidden="true">
            <i data-lucide="arrow-up-right" class="icon"></i>
          </span>
        </div>
      </a>

      <!-- Secondary Card -->
      <?php if ($has_side): ?>
        <div
          class="col-span-full md:col-span-6 grid gap-4 grid-cols-1 sm:grid-cols-2 md:grid-cols-1">
          <?php foreach ($secondary as $item): ?>
            <a
              href="<?= esc_url($item['permalink']); ?>"
              class="group relative p-5 md:p-6 min-h-48 sm:min-h-56 bg-surface-dark flex-1 flex flex-col justify-end  rounded-xl overflow-hidden">

              <img
                src="<?= esc_url($item['thumbnail_url']); ?>"
                alt="<?= esc_attr($item['title']); ?>"
                loading="lazy"
                class="absolute inset-0 size-full object-cover transition-transform group-hover:scale-105">

              <div class="absolute inset-0 bg-linear-to-t from-overlay/80 to-transparent"></div>

              <div class="relative z-10 flex items-end justify-between gap-4 md:gap-6">
                <div>
                  <h3 class="text-h5 text-on-overlay mb-1">
                    <?= esc_html($item['title']); ?>
                  </h3>

                  <?php if (!empty($item['excerpt'])): ?>
                    <p class="text-xs lg:text-sm leading-[1.6] text-on-overlay/80 line-clamp-2">
                      <?= esc_html($item['excerpt']); ?>
                    </p>
                  <?php endif; ?>
                </div>

                <span class="btn btn--sm btn--glass self-center" aria-hidden="true">
                  <i data-lucide="arrow-up-right" class="icon"></i>
                </span>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <?php Helpers::render(
      'front-page/components/showcase-footer',
      [
        'wrapper_class' => 'col-span-full',
        'archive_url' => $archive_url,
        'archive_url_label' => $archive_url_label
      ]
    ) ?>


  </div>
</section>