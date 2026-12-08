<?php
namespace KarsaStart\Core;

use WP_Error;

class Taxonomy
{
  // GET DEEPEST TERM
  public static function get_deepest_term(array|false|WP_Error $terms): ?\WP_Term
  {
    if (empty($terms) || is_wp_error($terms)) {
      return null;
    }

    $deepest = null;
    $max_depth = -1;

    foreach ($terms as $term) {
      if (!$term instanceof \WP_Term) {
        continue;
      }

      $depth = \count(get_ancestors($term->term_id, $term->taxonomy, 'taxonomy'));

      if ($depth > $max_depth) {
        $max_depth = $depth;
        $deepest = $term;
      }
    }

    return $deepest;
  }
  // GET ALL TEM
  public static function get_term_ancestry(\WP_Term $term, string $hierarchy = 'top_down'): array
  {
    $ancestor_ids = get_ancestors($term->term_id, $term->taxonomy, 'taxonomy');

    if (empty($ancestor_ids)) {
      return [$term];
    }

    if ($hierarchy === 'top_down') {
      $ancestor_ids = array_reverse($ancestor_ids);
    }

    $ancestors = get_terms([
      'taxonomy' => $term->taxonomy,
      'include' => $ancestor_ids,
      'hide_empty' => false,
      'orderby' => 'include',
    ]);

    if (is_wp_error($ancestors) || empty($ancestors)) {
      return [$term];
    }

    return $hierarchy === 'top_down'
      ? [...$ancestors, $term]
      : [$term, ...$ancestors];
  }
  // FORMAT TERM INTO SINGLE SENTENCE
  public static function format_term_ancestry(
    \WP_Term $term,
    string $hierarchy = 'top_down',
    string $separator = ', ',
    ?int $limit = null
  ): string {
    $ancestry = self::get_term_ancestry($term, $hierarchy);

    if ($limit !== null && $limit > 0) {
      $ancestry = $hierarchy === 'top_down'
        ? \array_slice($ancestry, -$limit)
        : \array_slice($ancestry, 0, $limit);
    }

    $names = array_map(
      static fn(\WP_Term $item): string => $item->name,
      $ancestry
    );

    return implode($separator, $names);
  }
}
