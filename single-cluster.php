<?php
/**
 * Name: Single Cluster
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

<div id="page" class="relative flex-1">

  <!-- Breadcrumb -->
  <div class="container">
    <?php Helpers::component('breadcrumb', [
      'items' => $breadcrumb_items,
      'wrapper_class' => 'py-4'
    ]); ?>
  </div>

  <!-- Hero Image -->
  <?php Helpers::component('hero-image', [
    'url' => $cluster['thumbnail_url'],
    'alt' => $cluster['title']
  ]); ?>

  <div class="mt-6 expanded:mt-8 container">
    <!-- Main Content + Single Responsive CTA Card -->
    <div
      class="relative grid gap-8 grid-cols-1 medium:grid-cols-12">

      <!-- Content -->
      <div class="min-w-0 medium:col-span-7 expanded:col-span-8 flex flex-col gap-8">

        <!-- Basic Info -->
        <?php Helpers::template('single-cluster/basic-info', [
          'title' => $cluster['title'],
          'location' => $cluster['locations']['full_address'],
          'excerpt' => $cluster['excerpt'],
          'features' => $cluster['features'],
        ]); ?>

        <!-- Description -->
        <?php if (get_the_content()):
          Helpers::template('single-cluster/description');
        endif; ?>

        <!-- Units -->
        <?php Helpers::template('single-cluster/showcase-unit', [
          'units' => $cluster['units'],
          'wrapper_class' => 'mb-4'
        ]); ?>

        <!-- Facilities -->
        <?php Helpers::template('single-cluster/showcase-facility', ['facilities' => $cluster['facilities']]); ?>

      </div>

      <!-- Floating Bottom Bar (Mobile & Medium) -->
      <aside
        class="min-w-0 medium:col-span-5 expanded:col-span-4 medium:self-start sticky z-100 bottom-4 medium:bottom-auto medium:top-24">
        <?php Helpers::template('single-cluster/card-cta', [
          'price' => $min_price,
        ]) ?>
      </aside>

    </div>
  </div>


</div>

<?php
get_footer();