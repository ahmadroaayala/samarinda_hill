<?php
/**
 * Module: Showcase Unit in Front Page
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

<section class="py-12 md:py-16 lg:py-20 <?= esc_attr($wrapper_class); ?>">
  <div class="container-wide site-grid gap-y-8">

    <?php Helpers::render('front-page/components/showcase-header', [
      'wrapper_class' => 'col-span-full sm:col-start-2 sm:col-span-6 md:col-start-3 md:col-span-8',
      'title' => __('Temukan tipe hunian yang pas untuk kebutuhan keluarga Anda', 'karsa_start'),
      'subtitle' => __('Mulai dari rumah pertama yang ringkas hingga hunian lebih luas, pilih spesifikasi dan kisaran harga yang paling sesuai.', 'karsa_start')
    ]); ?>

    <div
      class="col-span-full flex gap-4 overflow-x-auto scroll-smooth snap-x snap-mandatory scrollbar-none ">
      <?php foreach ($units as $unit): ?>
        <?php Helpers::render('front-page/components/card-unit', ['unit' => $unit]); ?>
      <?php endforeach; ?>
    </div>

    <?php Helpers::render(
      'front-page/components/showcase-footer',
      [
        'wrapper_class' => 'col-span-full',
        'archive_url' => $archive_url,
        'archive_url_label' => $archive_url_label,
        'button_variant' => 'btn--primary btn--outline'
      ]
    ) ?>

  </div>
  </div>
</section>