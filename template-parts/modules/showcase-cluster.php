<?php


/**
 * Module: Showcase Cluster
 * @package KarsaStart
 */

use KarsaStart\Core\Helpers;

$wrapper_class = $args['wrapper_class'] ?? '';
$archive_url = $args['archive_url'] ?? null;
$archive_url_label = $args['archive_url_label'] ?? __('Lihat semua cluster', 'karsa_start');
$clusters = $args['items'] ?? [];

if (empty($clusters))
  return;

?>

<section class="py-12 md:py-16 bg-surface-bright">
  <div class="container flex flex-col gap-6">

    <div class="content-container flex flex-col gap-1 text-center">
      <h2 class="leading-snug">
        <?= esc_html__('Cluster pilihan untuk tumbuh bersama keluarga', 'karsa_start') ?>
      </h2>

      <p class="text-base text-on-surface-subtle">
        <?= esc_html__('Kawasan hunian asri dengan suasana aman untuk menemani setiap langkah keluargamu.', 'karsa_start') ?>
      </p>
    </div>

    <div
      class="flex gap-4 overflow-x-auto scroll-smooth snap-x snap-mandatory scrollbar-none md:grid md:grid-cols-3">
      <?php if (!empty($clusters)):
        foreach ($clusters as $cluster): ?>
          <?php Helpers::component('cards/card-cluster-preview', ['cluster' => $cluster]); ?>
        <?php endforeach; ?>
      <?php else: ?>
        <?php Helpers::component('empty-state'); ?>
      <?php endif; ?>
    </div>

    <?php if (isset($archive_url)): ?>
      <div class="flex justify-center py-2">
        <a href="<?= esc_url($archive_url); ?>" class="btn btn--neutral">
          <span class="label"><?= esc_html($archive_url_label); ?></span>
          <i data-lucide="arrow-right" class="icon"></i>
        </a>
      </div>
    <?php endif; ?>

  </div>
</section>