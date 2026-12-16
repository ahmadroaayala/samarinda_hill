<?php
declare(strict_types=1);

namespace KarsaStart\Models;

use WP_Query;

class UnitModel
{
  public static function getByCluster(int $cluster_id, $limit = 6, string $order = 'ASC'): array
  {
    $order = strtoupper($order) === 'DESC' ? 'DESC' : 'ASC';

    $query = new WP_Query([
      'post_type' => 'unit',
      'post_status' => 'publish',
      'posts_per_page' => $limit,
      'no_found_rows' => true,
      'meta_query' => [
        [
          'key' => 'availability_status',
          'value' => 'ready',
          'compare' => '=',
        ],
        [
          'key' => 'parent_cluster',
          'value' => $cluster_id,
          'compare' => '=',
        ],
        'price_clause' => [
          'key' => 'price',
          'type' => 'NUMERIC',
        ],
      ],
      'orderby' => [
        'price_clause' => $order,
        'title' => 'ASC',
      ],
    ]);

    if (!$query->have_posts()) {
      return [];
    }

    $items = [];
    while ($query->have_posts()) {
      $query->the_post();
      $data = self::normalize(get_the_ID());
      $items[] = $data;
    }
    wp_reset_postdata();

    return $items;
  }

  private static function normalize(int $id): array
  {
    return [
      'cluster_id' => get_field('parent_cluster', $id),
      'id' => $id,
      'title' => get_the_title($id),
      'permalink' => get_permalink($id),
      'thumbnail_url' => get_the_post_thumbnail_url($id, 'medium_large') ?: '',
      'price' => get_field('price', $id) ?: 0,
    ];
  }
}