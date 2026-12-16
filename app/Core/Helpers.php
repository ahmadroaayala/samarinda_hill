<?php
// Path: app/Core/Helpers.php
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

  public static function view(string $path, string|null $name = null, array $args = []): void
  {
    $trimmed_path = ltrim($path, '/');
    get_template_part("views/{$trimmed_path}", $name, $args);
  }
}