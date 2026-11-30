<?php
/**
 * View: Root Front Page
 * @package KarsaStart
 */

use KarsaStart\Core\Helpers;
use KarsaStart\Project\Normalizer;

// CLUSTER QUERY
$cluster_query = new WP_Query([
  'post_type' => 'cluster',
  'post_status' => 'publish',
  'posts_per_page' => 3,
  'orderby' => 'title',
  'order' => 'ASC',
  'fields' => 'ids',
  'no_found_rows' => true,
]);
$cluster_ids = $cluster_query->posts;

// UNIT QUERY
$unit_ids = [];
if (!empty($cluster_ids)) {
  $unit_query = new WP_Query(
    [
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
          'key' => 'availability_status',
          'value' => 'ready',
          'compare' => '=',
        ],
        [
          'key' => 'parent_cluster',
          'value' => $cluster_ids,
          'compare' => 'IN',
        ],
      ],
    ]
  );
  $unit_ids = $unit_query->posts;
}

// FACILITY QUERY
$facility_query = new WP_Query([
  'post_type' => 'facility',
  'post_status' => 'publish',
  'posts_per_page' => 3,
  'orderby' => 'title',
  'order' => 'ASC',
  'fields' => 'ids',
  'no_found_rows' => true,
  'update_post_term_cache' => false,
]);
$facility_ids = $facility_query->posts;

// SET CACHE
foreach ([$cluster_query, $unit_query, $facility_query] as $query) {
  if (!empty($query->posts)) {
    update_post_thumbnail_cache($query);
  }
}

// DATA ASSIGNMENT
$cluster_items = Normalizer::units_by_cluster($cluster_ids, $unit_ids, 'minimal');
$unit_items = array_slice(
  Normalizer::sort_by_price(Normalizer::units($unit_ids, 'card'), 'asc'),
  0,
  6
);
$facility_items = Normalizer::facilities($facility_ids);

get_header();
?>

<!-- HERO MODULE -->
<?php
Helpers::module('hero-main', [
  'items' => $cluster_items
]);
?>

<!-- CLUSTER MODULE -->
<?php
Helpers::module('showcase-cluster', [
  'archive_url' => get_post_type_archive_link('cluster'),
  'items' => $cluster_items
]);
?>

<!-- UNIT MODULE -->
<?php
Helpers::module('showcase-unit', [
  'archive_url' => get_post_type_archive_link('unit'),
  'items' => $unit_items
]);
?>

<!-- FACILITY MODULE -->
<!-- <?php
Helpers::module('showcase-facility', [
  'archive_url' => get_post_type_archive_link('facility'),
  'archive_url_label' => __('Lihat semua fasilitas', 'karsa_start'),
  'title' => __('Fasilitas', 'karsa_start'),
  'items' => $facility_items
]);
// ?> -->

<?php get_footer();