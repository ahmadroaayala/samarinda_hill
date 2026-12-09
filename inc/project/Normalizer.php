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


  // normalize posts
  private static function normalize_posts(
    mixed $posts,
    callable $callback,
    string $context = 'card',
    ?string $term_post_type = null
  ): array {
    if (!\is_array($posts) || empty($posts)) {
      return [];
    }

    $ids = array_values(array_filter(array_map([Helpers::class, 'resolve_id'], $posts)));
    if (!empty($ids)) {
      _prime_post_caches($ids, false, true);
      if ($term_post_type !== null) {
        update_object_term_cache($ids, $term_post_type);
      }
    }

    $items = array_map(static fn(mixed $post): array => $callback($post, $context), $posts);

    return array_values(array_filter($items));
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
  private static function resolve_location(int $post_id, string $address = ''): array
  {
    $terms = get_the_terms($post_id, 'location');
    $deepest_term = Taxonomy::get_deepest_term($terms);

    $location_raw = $deepest_term
      ? self::terms(Taxonomy::get_term_ancestry($deepest_term, 'bottom_up'), 'location')
      : [];

    $formatted_location = implode(', ', array_column($location_raw, 'name'));
    $full_address = implode(', ', array_filter([$address, $formatted_location]));

    return [
      'address' => $address,
      'full_address' => $full_address,
      'formatted_location' => $formatted_location,
      'location_raw' => $location_raw,
    ];
  }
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

    $address = (string) (get_field('address', $cluster_id) ?: '');

    $cluster = [
      ...$cluster,
      'locations' => self::resolve_location($cluster_id, $address),
    ];

    if ($context === 'card') {
      return $cluster;
    }

    $siteplan_id = (int) (get_field('cluster_siteplan', $cluster_id) ?: 0);
    $facility_ids = (array) (get_field('cluster_facility', $cluster_id) ?: []);

    return [
      ...$cluster,
      'google_maps_link' => (string) (get_field('google_maps_url', $cluster_id) ?: ''),
      'siteplan_image_url' => $siteplan_id > 0
        ? (string) (wp_get_attachment_image_url($siteplan_id, 'large') ?: '')
        : '',
      'facilities' => self::facilities($facility_ids),
      'features' => self::post_terms($cluster_id, 'cluster_feature'),
    ];
  }

  public static function clusters(mixed $posts, string $context = 'card'): array
  {
    return self::normalize_posts($posts, [self::class, 'cluster'], $context, 'cluster');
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
    return self::normalize_posts($posts, [self::class, 'unit'], $context, 'unit');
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
    return self::normalize_posts($posts, [self::class, 'facility'], $context);
  }
}