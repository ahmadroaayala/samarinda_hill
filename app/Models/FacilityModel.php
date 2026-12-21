<?php
declare(strict_types=1);
namespace KarsaStart\Models;

use KarsaStart\Core\Helpers;
use WP_Query;

class FacilityModel
{
  public static function getMany(array $args = []): array
  {
    $query_args = Helpers::baseQueryArgs('facility', $args);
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
      'id' => $id,
      'title' => get_the_title($id),
      'permalink' => get_permalink($id),
      'thumbnail_url' => get_the_post_thumbnail_url($id, 'medium_large') ?: '',
      'excerpt' => get_the_excerpt($id)
    ];
  }
}