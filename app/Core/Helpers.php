<?php
declare(strict_types=1);

namespace KarsaStart\Core;

class Helpers
{
  public static function getIcon(string $name, string $class = ''): string
  {
    $path = get_theme_file_path("public/icons/{$name}.svg");

    if (!file_exists($path))
      return '';

    $svg = file_get_contents($path);

    if (!empty($class)) {
      $svg = preg_replace('/<svg /', '<svg class="' . esc_attr($class) . '" ', $svg, 1);
    }

    return $svg;
  }

  public static function getPublicImageUrl(string $name, string $format = 'webp'): string
  {
    return !isset($name) ? '' : get_theme_file_uri("public/images/{$name}.{$format}");
  }

  public static function render(string $path, array $args = []): void
  {
    $trimmed_path = ltrim($path, '/');
    get_template_part("views/{$trimmed_path}", null, $args);
  }

  public static function baseQueryArgs(string $post_type, array $args = []): array
  {
    $query_args = [
      'post_type' => $post_type,
      'post_status' => 'publish',
      'posts_per_page' => 6,
    ];
    $meta_query = [];

    // limit
    $limit = (int) ($args['limit'] ?? 0);
    if ($limit === -1 || $limit > 0) {
      $query_args['posts_per_page'] = $limit;
    }

    // sort
    $sort = \is_string($args['sort'] ?? null) ? $args['sort'] : 'date_desc';

    switch ($sort) {
      case 'price_asc':
      case 'price_desc':
        $meta_query['price_clause'] = [
          'key' => 'price',
          'type' => 'NUMERIC',
        ];
        $query_args['orderby'] = [
          'price_clause' => $sort === 'price_desc' ? 'DESC' : 'ASC',
          'title' => 'ASC',
        ];
        break;

      case 'title_asc':
      case 'title_desc':
        $query_args['orderby'] = [
          'title' => $sort === 'title_asc' ? 'ASC' : 'DESC',
        ];
        break;

      case 'date_desc':
      case 'date_asc':
      default:
        $query_args['orderby'] = [
          'date' => $sort === 'date_asc' ? 'ASC' : 'DESC',
        ];
        break;
    }

    if (!empty($meta_query)) {
      $query_args['meta_query'] = $meta_query;
    }

    return $query_args;

  }
}