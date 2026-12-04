<?php
/**
 * Module: Showcase Unit
 * @package KarsaStart
 */
use KarsaStart\Core\Helpers;

$wrapper_class = $args['wrapper_class'] ?? 'bg-surface';
$archive_url = $args['archive_url'] ?? null;
$archive_url_label = $args['archive_url_label'] ?? __('Lihat semua unit', 'karsa_start');
$units = $args['items'] ?? [];

if (empty($units))
  return;

?>

<section class="py-12 medium:py-16 expanded:py-20 <?= esc_attr($wrapper_class); ?>">
  <div class="container">
    <div class="flex flex-col gap-6">

      <?php Helpers::component('showcase-header', [
        'title' => __('Temukan tipe hunian yang pas untuk kebutuhan keluarga Anda', 'karsa_start'),
        'subtitle' => __('Mulai dari rumah pertama yang ringkas hingga hunian lebih luas, pilih spesifikasi dan kisaran harga yang paling sesuai.', 'karsa_start')
      ]); ?>

      <div
        class="flex gap-4 medium:gap-6 overflow-x-auto scroll-smooth snap-x snap-mandatory scrollbar-none medium:grid medium:grid-cols-2  expanded:grid-cols-3">
        <?php if (!empty($units)):
          foreach ($units as $unit): ?>
            <a href="<?= esc_url($unit['permalink']) ?>" class="block">
              <?php Helpers::component('cards/card-unit-preview', ['unit' => $unit]); ?>
            </a>
          <?php endforeach; ?>
        <?php else: ?>
          <?php Helpers::component('empty-state'); ?>
        <?php endif; ?>
      </div>

      <?php Helpers::component(
        'showcase-footer',
        [
          'archive_url' => $archive_url,
          'archive_url_label' => $archive_url_label,
          'button_variant' => 'btn--primary btn--tonal'
        ]
      ) ?>

    </div>
  </div>
</section>