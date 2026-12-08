<?php
namespace KarsaStart\Project;

use KarsaStart\Core\Helpers;
use KarsaStart\Core\Taxonomy;

class Normalizer
{
  private static function fallback_image(): string
  {
    static $url = null;
    return $url ??= Helpers::get_image_placeholder_url('fallback-2-undraw');
  }

  // TAXONOMY AND TERMS
  // normalize a term
  public static function term(mixed $term, string $taxonomy = ''): array
  {
    if (is_numeric($term) && (int) $term > 0) {
      $term = get_term((int) $term, $taxonomy);
    }

    if (!($term instanceof \WP_Term)) {
      return [];
    }

    $link = get_term_link($term);

    return [
      'id' => $term->term_id,
      'name' => $term->name,
      'slug' => $term->slug,
      'taxonomy' => $term->taxonomy,
      'count' => $term->count,
      'permalink' => is_wp_error($link) ? '' : $link,
    ];
  }

  // list of normalized terms
  public static function terms(mixed $terms, string $taxonomy = ''): array
  {
    if (!\is_array($terms) || empty($terms)) {
      return [];
    }

    $normalized = array_map(
      static fn(mixed $item): array => self::term($item, $taxonomy),
      $terms
    );

    return array_values(array_filter($normalized));
  }

  //  get and normalize all terms from a post
  public static function post_terms(mixed $post, string $taxonomy): array
  {
    $post_id = Helpers::resolve_id($post);

    if ($post_id <= 0) {
      return [];
    }

    return self::terms(get_the_terms($post_id, $taxonomy), $taxonomy);
  }

  // CPT
  // CLUSTER
  public static function cluster(mixed $post, string $context = 'card'): array
  {
    $post_obj = Helpers::resolve_post($post);

    if (!$post_obj || $post_obj->post_type !== 'cluster') {
      return [];
    }

    $cluster_id = $post_obj->ID;

    $cluster = [
      'id' => $cluster_id,
      'title' => get_the_title($post_obj),
      'excerpt' => has_excerpt($post_obj) ? get_the_excerpt($post_obj) : '',
      'permalink' => get_the_permalink($post_obj),
      'thumbnail_url' => (string) (get_the_post_thumbnail_url($post_obj, 'large') ?: self::fallback_image()),
      'units' => []
    ];

    if ($context === 'minimal') {
      return $cluster;
    }

    $locations_term = get_the_terms($cluster_id, 'location');
    $deepest_location = Taxonomy::get_deepest_term($locations_term);
    $location_ancestry = self::terms(Taxonomy::get_term_ancestry($deepest_location, 'bottom_up'), 'location');
    $format_location = Taxonomy::format_term_ancestry($deepest_location, 'bottom_up');

    $address = get_field('address', $cluster_id) ?? '';


    if ($context === 'card') {
      return [
        ...$cluster,
        'locations' => [
          'address' => $address,
          'full_address' => "{$address}, {$format_location}",
          'formatted_location' => $format_location,
          'location_raw' => $location_ancestry,
        ]
      ];
    }

    return [
      ...$cluster
    ];
  }

  public static function clusters(mixed $posts, string $context = 'card'): array
  {
    if (empty($posts)) {
      return [];
    }

    $cluster_ids = array_values(array_filter(array_map([Helpers::class, 'resolve_id'], $posts)));
    if (!empty($cluster_ids)) {
      _prime_post_caches($cluster_ids, false, true);
      update_object_term_cache($cluster_ids, 'cluster');
    }

    $items = array_map(
      static fn(mixed $post): array => self::cluster($post, $context),
      $posts
    );

    return array_values(array_filter($items));
  }
  // UNIT
  public static function unit(mixed $post, string $context = 'card'): array
  {
    $post_obj = Helpers::resolve_post($post);

    if (!$post_obj || $post_obj->post_type !== 'unit') {
      return [];
    }

    $unit_id = $post_obj->ID;
    $cluster_id = get_field('parent_cluster', $unit_id);

    $unit = [
      'id' => $unit_id,
      'title' => get_the_title($post_obj),
      'permalink' => get_permalink($post_obj),
      'thumbnail_url' => get_the_post_thumbnail_url($post_obj, 'medium_large') ?: self::fallback_image(),
      'price' => get_field('price', $unit_id) ?: 0,
      'cluster_id' => $cluster_id,
    ];

    if ($context === 'minimal') {
      return $unit;
    }

    $cluster_post = $cluster_id > 0 ? Helpers::resolve_post($cluster_id) : null;

    if ($context === 'card') {
      return [
        ...$unit,
        'cluster_title' => $cluster_post ? get_the_title($cluster_post) : '',
        'cluster_permalink' => $cluster_post ? (string) get_the_permalink($cluster_post) : '',
        'availability_status' => (string) (get_field('availability_status', $unit_id) ?: 'ready'),
        'specs' => [
          'land_area' => (int) (get_field('land_area', $unit_id) ?: 0),
          'building_area' => (int) (get_field('building_area', $unit_id) ?: 0),
          'bedrooms' => (int) (get_field('bedrooms', $unit_id) ?: 0),
          'bathrooms' => (int) (get_field('bathrooms', $unit_id) ?: 0),
        ],
      ];
    }

    return [
      ...$unit
    ];
  }

  public static function units(array $posts, string $context = 'card'): array
  {
    if (empty($posts)) {
      return [];
    }

    $unit_ids = array_values(array_filter(array_map([Helpers::class, 'resolve_id'], $posts)));
    if (!empty($unit_ids)) {
      _prime_post_caches($unit_ids, false, true);
    }

    $items = array_map(
      static fn(mixed $post): array => self::unit($post, $context),
      $posts
    );

    return array_values(array_filter($items));
  }

  public static function sort_by_price(array $units, string $order = 'asc'): array
  {
    $is_desc = strtolower($order) === 'desc';

    usort($units, static function (array $a, array $b) use ($is_desc): int {
      $price_a = (int) ($a['price'] ?? 0);
      $price_b = (int) ($b['price'] ?? 0);

      if ($price_a <= 0 && $price_b <= 0) {
        return 0;
      }
      if ($price_a <= 0) {
        return 1;
      }
      if ($price_b <= 0) {
        return -1;
      }

      return $is_desc ? ($price_b <=> $price_a) : ($price_a <=> $price_b);
    });

    return $units;
  }

  // CLUSTER and UNIT
  public static function units_by_cluster(
    array $cluster_posts,
    array $unit_posts,
    string $context = 'card'
  ): array {
    $clusters = self::clusters($cluster_posts, $context);

    if (empty($clusters)) {
      return [];
    }

    $units = self::sort_by_price(self::units($unit_posts, $context));

    $grouped_units = [];
    foreach ($units as $unit) {
      $cid = $unit['cluster_id'] ?? 0;
      if ($cid > 0) {
        $grouped_units[$cid][] = $unit;
      }
    }

    foreach ($clusters as &$cluster) {
      $cluster['units'] = $grouped_units[$cluster['id']] ?? [];
    }
    unset($cluster);

    return $clusters;
  }
  // FACILITY
  //  A facility post
  public static function facility(mixed $post, string $context = 'card'): array
  {
    $post_obj = Helpers::resolve_post($post);

    if (!$post_obj) {
      return [];
    }

    $facility = [
      'id' => $post_obj->ID,
      'title' => get_the_title($post_obj),
      'permalink' => get_the_permalink($post_obj),
      'thumbnail_url' => get_the_post_thumbnail_url($post_obj, 'large') ?: self::fallback_image(),
      'excerpt' => get_the_excerpt($post_obj)
    ];

    if ($context === 'minimal') {
      return $facility;
    }


    return $facility;
  }

  // List of facilities
  public static function facilities(mixed $posts, string $context = 'card'): array
  {
    if (!\is_array($posts) || empty($posts)) {
      return [];
    }

    $ids = array_values(array_filter(array_map([Helpers::class, 'resolve_id'], $posts)));
    if (!empty($ids)) {
      _prime_post_caches($ids, false, true);
    }

    $normalized = array_map(
      static fn(mixed $item): array => self::facility($item, $context),
      $posts
    );

    return array_values(array_filter($normalized));
  }
}