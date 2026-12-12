<?php
namespace KarsaStart\Core;

class Helpers
{
  public static function get_icon(string $name, string $class = ''): string
  {

    $path = get_theme_file_path("public/icons/{$name}.svg");


    if (!file_exists($path)) {
      return '';
    }

    $svg = file_get_contents($path);

    if (!empty($class)) {
      $svg = preg_replace('/<svg /', '<svg class="' . esc_attr($class) . '" ', $svg, 1);
    }

    return $svg;
  }

  public static function get_image_placeholder_url(string $name): string
  {
    if (!isset($name))
      return '';

    return get_theme_file_uri("public/images/{$name}.webp");
  }

  private static function render(string $path, array $args = []): void
  {
    $clean_path = ltrim($path, '/');
    get_template_part("template-parts/{$clean_path}", null, $args);
  }

  public static function component(string $name, array $args = []): void
  {
    self::render("components/{$name}", $args);
  }

  public static function module(string $name, array $args = []): void
  {
    self::render("modules/{$name}", $args);
  }

  public static function view(string $name, array $args = []): void
  {
    self::render("views/{$name}", $args);
  }

  public static function template(string $path, array $args = []): void
  {
    $clean_path = ltrim($path, '/');
    get_template_part("templates/{$clean_path}", null, $args);
  }

  // is valid post
  public static function resolve_post(mixed $post): ?\WP_Post
  {
    if ($post instanceof \WP_Post) {
      return $post;
    }

    if (is_numeric($post) && (int) $post > 0) {
      $resolved = get_post((int) $post);
      return $resolved instanceof \WP_Post ? $resolved : null;
    }

    return null;
  }

  // extract id 
  public static function resolve_id(mixed $item): int
  {
    return match (true) {
      $item instanceof \WP_Post => $item->ID,
      $item instanceof \WP_Term => $item->term_id,
      \is_array($item) => (int) ($item['ID'] ?? $item['id'] ?? $item['term_id'] ?? 0),
      is_numeric($item) => (int) $item,
      default => 0,
    };
  }

  public static function shift_headings(string $html, int $levels = 1): string
  {
    return preg_replace_callback(
      '/<(\/?)h([1-6])\b([^>]*)>/i',
      static function (array $matches) use ($levels): string {
        $new_level = min(6, max(1, (int) $matches[2] + $levels));
        return "<{$matches[1]}h{$new_level}{$matches[3]}>";
      },
      $html
    );
  }
}