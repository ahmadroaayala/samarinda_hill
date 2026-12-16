<?php
declare(strict_types=1);

namespace KarsaStart\Models;

use WP_Query;

class ClusterModel
{
  private static ?array $navCache = null;
  public static function getNavList(): array
  {
    if (self::$navCache !== null) {
      return self::$navCache;
    }

    $query = new WP_Query([
      'post_type' => 'cluster',
      'posts_per_page' => -1,
      'post_status' => 'publish',
      'orderby' => [
        'menu_order' => 'ASC',
        'title' => 'ASC'
      ],
      'no_found_rows' => true,
      'update_post_term_cache' => false,
    ]);

    if (!$query->have_posts()) {
      self::$navCache = [];
      return self::$navCache;
    }

    $items = [];
    while ($query->have_posts()) {
      $query->the_post();
      $id = get_the_ID();

      $items[] = [
        'id' => $id,
        'title' => get_the_title($id),
        'permalink' => (string) get_permalink($id),
      ];
    }
    wp_reset_postdata();

    self::$navCache = $items;

    return self::$navCache;
  }

  public static function getWithUnits(int $limit = 3, int $units_per_cluster = 3): array
  {
    $query = new WP_Query([
      'post_type' => 'cluster',
      'post_status' => 'publish',
      'posts_per_page' => $limit,
      'orderby' => 'title',
      'order' => 'ASC',
      'no_found_rows' => true,
    ]);

    if (!$query->have_posts()) {
      return [];
    }

    $items = [];
    while ($query->have_posts()) {
      $query->the_post();
      $data = self::normalize(get_the_ID());
      $data['units'] = UnitModel::getByCluster($data['id'], $units_per_cluster);
      $items[] = $data;
    }

    wp_reset_postdata();

    return $items;
  }

  private static function normalize(int $id): array
  {
    return [
      'id' => $id,
      'title' => get_the_title($id),
      'permalink' => get_the_permalink($id),
      'excerpt' => has_excerpt($id) ? get_the_excerpt($id) : '',
      'thumbnail_url' => get_the_post_thumbnail_url($id, 'large') ?: '',
    ];
  }
}