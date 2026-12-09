<?php
/**
 * View: Single Cluster
 * @package KarsaStart
 */

use KarsaStart\Core\Breadcrumb;
use KarsaStart\Core\Format;
use KarsaStart\Core\Helpers;
use KarsaStart\Project\Normalizer;

$cluster_id = get_queried_object_id();

$breadcrumb_items = Breadcrumb::single('cluster');

$unit_query = new WP_Query([
  'post_type' => 'unit',
  'post_status' => 'publish',
  'posts_per_page' => -1,
  'orderby' => 'title',
  'order' => 'ASC',
  'fields' => 'ids',
  'no_found_rows' => true,
  'update_post_term_cache' => false,
  'meta_query' => [
    [
      'key' => 'parent_cluster',
      'value' => $cluster_id,
      'compare' => '=',
    ],
  ],
]);
if (!empty($unit_query->posts)) {
  update_post_thumbnail_cache($unit_query);
}

$cluster = Normalizer::cluster($cluster_id, 'single');
$cluster['units'] = Normalizer::sort_by_price(Normalizer::units($unit_query->posts, 'card'), 'asc');

$prices = array_filter(array_map('intval', array_column($cluster['units'] ?? [], 'price')));
$min_price = !empty($prices) ? min($prices) : 0;

get_header();
?>

<div id="page" class="relative flex-1 py-6">
  <div
    class="fixed bottom-0 inset-x-0 z-40 expanded:hidden bg-surface-container p-4 medium:p-6 border-t border-outline-variant flex flex-col medium:flex-row medium:items-center medium:justify-between gap-3">

    <div class="flex flex-col">
      <span class="text-sm"><?= esc_html(__('Harga mulai dari', 'karsa_start')) ?></span>
      <span class="font-bold text-lg text-on-surface"><?= esc_html(Format::rupiah($min_price)) ?>
      </span>
    </div>

    <div class="flex flex-col medium:flex-row gap-3">
      <a class="btn btn--primary" href="#">
        <span class="label"><?= esc_html__('Lihat unit', 'karsa_start') ?></span>
      </a>

      <a class="btn btn--primary btn--outline" href="#">
        <span class="label"><?= esc_html__('Konsultasi', 'karsa_start') ?>
        </span>
      </a>
    </div>


  </div>

  <div class="flex flex-col gap-6">

    <!-- Breadcrumb -->
    <div class="container">
      <?php Helpers::component('breadcrumb', [
        'items' => $breadcrumb_items
      ]); ?>
    </div>

    <div
      class="aspect-4/3 medium:container medium:block medium:max-h-80 expanded:max-h-96 ">
      <img class="w-full h-full object-cover medium:rounded-2xl medium:overflow-hidden"
        src="<?= esc_url($cluster['thumbnail_url']) ?>"
        alt="<?= esc_attr($cluster['title']) ?>">
    </div>

    <div class="container expanded:grid expanded:gap-6 expanded:grid-cols-12">
      <div class="expanded:col-span-8 flex flex-col gap-6">

        <div class="flex flex-col gap-1">
          <h1><?= esc_html($cluster['title']) ?></h1>
          <p><?= esc_html($cluster['excerpt']) ?></p>
        </div>

      </div>

      <div
        class="expanded:col-span-4 medium:self-start hidden expanded:flex flex-col gap-3 bg-surface-container p-6 rounded-2xl overflow-hidden">

        <div class="flex flex-col">
          <span class="text-sm">
            <?= esc_html(__('Harga mulai dari', 'karsa_start')) ?>
          </span>
          <span class="font-bold text-lg text-on-surface">
            <?= esc_html(Format::rupiah($min_price)) ?>
          </span>
        </div>


        <div>
          <a class="btn btn--primary" href="#">
            <span class="label">
              <?= esc_html__('Lihat unit', 'karsa_start') ?>
            </span>
          </a>

          <a class="btn btn--primary btn--outline" href="#">
            <span class="label">
              <?= esc_html__('Konsultasi', 'karsa_start') ?>
            </span>
          </a>
        </div>


      </div>
    </div>


  </div>

  <?php get_footer();