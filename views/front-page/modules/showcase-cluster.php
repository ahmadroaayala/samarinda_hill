<?php
/**
 * Module: Showcase Cluster
 * @package KarsaStart
 */

use KarsaStart\Core\Helpers;

$wrapper_class = $args['wrapper_class'] ?? 'bg-surface';
$archive_url = $args['archive_url'] ?? '';
$archive_url_label = $args['archive_url_label'] ?? __('Lihat semua cluster', 'karsa_start');
$clusters = $args['items'] ?? [];

if (empty($clusters))
  return;
?>

<section class="py-12 md:py-16 lg:py-20 <?= esc_attr($wrapper_class); ?>">
  <div class="container-wide site-grid gap-y-8">

    <?php Helpers::render('front-page/components/showcase-header', [
      'title' => __('Cluster pilihan untuk tumbuh bersama keluarga', 'karsa_start'),
      'subtitle' => __('Kawasan hunian asri dengan suasana aman untuk menemani setiap langkah keluargamu.', 'karsa_start'),
      'wrapper_class' => 'col-span-full sm:col-start-2 sm:col-span-6 md:col-start-3 md:col-span-8 lg:col-start-4 lg:col-span-6'
    ]); ?>

    <div
      class="col-span-full flex gap-4 overflow-x-auto scroll-smooth snap-x snap-mandatory scrollbar-none md:site-grid md:grid-cols-3">
      <?php if (!empty($clusters)):
        foreach ($clusters as $cluster): ?>
          <?php Helpers::render('front-page/components/card-cluster', ['cluster' => $cluster]); ?>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <?php Helpers::render(
      'front-page/components/showcase-footer',
      [
        'archive_url' => $archive_url,
        'archive_url_label' => $archive_url_label,
        'wrapper_class' => 'col-span-full mt-4',
      ]
    ) ?>

  </div>
</section>