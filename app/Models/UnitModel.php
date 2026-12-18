<?php
declare(strict_types=1);

namespace KarsaStart\Models;

use KarsaStart\Core\Helpers;
use WP_Query;

class UnitModel
{
  public static function getMany(array $args = []): array
  {
    $query_args = Helpers::baseQueryArgs('unit', $args);
    $meta_query = $query_args['meta_query'] ?? [];

    // in a cluster
    $cluster_id = (int) ($args['cluster_id'] ?? 0);
    if ($cluster_id > 0) {
      $meta_query[] = [
        'key' => 'parent_cluster',
        'value' => $cluster_id,
      ];
    }

    // status
    $status = $args['status'] ?? '';
    if (!empty($status)) {
      $meta_query[] = [
        'key' => 'availability_status',
        'value' => $status,
        'compare' => '=',
      ];
    }

    // Update meta_query
    if (!empty($meta_query)) {
      $query_args['meta_query'] = $meta_query;
    }

    $query = new WP_Query($query_args);

    if (empty($query->posts)) {
      return [];
    }

    $items = [];
    foreach ($query->posts as $item) {
      $data = self::normalize($item->ID);
      $items[] = $data;
    }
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
      'specs' => [
        'land_area' => get_field('land_area', $id),
        'building_area' => get_field('building_area', $id),
        'bedrooms' => get_field('bedrooms', $id),
        'bathrooms' => get_field('bathrooms', $id),
      ]
    ];
  }
}