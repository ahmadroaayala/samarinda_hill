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

<section class="py-12 medium:py-16 expanded:py-20 <?= esc_attr($wrapper_class); ?>">
  <div class="container flex flex-col gap-6">

    <?php Helpers::component('showcase-header', [
      'title' => __('Cluster pilihan untuk tumbuh bersama keluarga', 'karsa_start'),
      'subtitle' => __('Kawasan hunian asri dengan suasana aman untuk menemani setiap langkah keluargamu.', 'karsa_start')
    ]); ?>

    <div
      class="flex gap-4 medium:gap-6 overflow-x-auto scroll-smooth snap-x snap-mandatory scrollbar-none expanded:grid expanded:grid-cols-3">
      <?php if (!empty($clusters)):
        foreach ($clusters as $cluster): ?>
          <?php Helpers::component('cards/card-cluster-preview', ['cluster' => $cluster]); ?>
        <?php endforeach; ?>
      <?php else: ?>
        <?php Helpers::component('empty-state'); ?>
      <?php endif; ?>
    </div>

    <?php Helpers::component(
      'showcase-footer',
      ['archive_url' => $archive_url, 'archive_url_label' => $archive_url_label]
    ) ?>

  </div>
</section>