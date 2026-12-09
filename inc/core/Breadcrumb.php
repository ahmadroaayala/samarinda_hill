<?php
namespace KarsaStart\Core;

class Breadcrumb
{
  // append term ancestors and the term itself into $items
  private static function append_term_hierarchy(array &$items, \WP_Term $term, bool $link_self = false): void
  {

    $ancestry = Taxonomy::get_term_ancestry($term, 'top_down');
    $last_index = array_key_last($ancestry);

    foreach ($ancestry as $index => $item) {
      $is_self = ($index === $last_index);
      $url = null;

      if (!$is_self || $link_self) {
        $link = get_term_link($item);
        $url = !is_wp_error($link) ? $link : null;
      }

      $items[] = [
        'label' => $item->name,
        'url' => $url,
      ];
    }


  }

  // compose breadcrumb items for an CPT archive page
  public static function archive(
    string $post_type, // CPT: 'product'
    array $taxonomies = [], // Taxonomies: ['brand', 'category']
    array $labels = [] // Labels: ['root' => 'Product', 'all' => 'All Product']
  ): array {

    $items = [];
    $post_type_obj = get_post_type_object($post_type); // is valid CPT
    $archive_url = get_post_type_archive_link($post_type) ?: null; // return the CPT's url

    // $labels format
    $root_label = $labels['root'] ?? ($post_type_obj->labels?->name ?? ucfirst($post_type));
    $all_label = $labels['all'] ?? sprintf(__('Semua %s', 'karsa_start'), mb_strtolower($root_label));

    // is current page is desired CPT
    if (is_post_type_archive($post_type)) {
      $items[] = [
        'label' => $all_label,
        'url' => null,
      ];

      return $items;
    }

    // is current page a valid taxonomy archive
    if (!empty($taxonomies) && is_tax($taxonomies)) {
      if ($archive_url) {
        $items[] = [
          'label' => $root_label,
          'url' => $archive_url,
        ];
      }

      // the taxonomy / term object
      $term = get_queried_object();
      if ($term instanceof \WP_Term) {
        self::append_term_hierarchy($items, $term, false);
      }
    }

    return $items;
  }

  // compose breadcrumb items for an CPT single page
  public static function single(
    string $post_type, // CPT: 'product'
    string $taxonomy = '', // Primary taxonomy: 'product-category'
    string|array $labels = '' // Label string 'Produk' or ['root' => 'Produk']
  ): array {
    $items = [];
    $post_type_obj = get_post_type_object($post_type);
    $archive_url = get_post_type_archive_link($post_type) ?: null;

    // resolve root label (supports both string and ['root' => '...'] like archive)
    $custom_root = is_array($labels) ? ($labels['root'] ?? '') : $labels;
    $root_label = $custom_root !== '' ? $custom_root : ($post_type_obj->labels?->name ?? ucfirst($post_type));

    if (!is_singular($post_type)) {
      return $items;
    }

    // add CPT archive root
    if ($archive_url) {
      $items[] = [
        'label' => $root_label,
        'url' => $archive_url,
      ];
    }

    // add primary taxonomy hierarchy (parent -> child)
    if ($taxonomy !== '') {
      $terms = get_the_terms(get_the_ID() ?: 0, $taxonomy);
      $primary_term = Taxonomy::get_deepest_term($terms);

      if ($primary_term instanceof \WP_Term) {
        self::append_term_hierarchy($items, $primary_term, true);
      }
    }

    // add current post title
    $items[] = [
      'label' => get_the_title(),
      'url' => null,
    ];

    return $items;
  }
}
