<?php
declare(strict_types=1);

namespace KarsaStart\Models;

use KarsaStart\Core\Helpers;
use WP_Query;

class PostModel
{
  public static function getMany(array $args = []): array
  {
    $query_args = Helpers::baseQueryArgs('post', $args);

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
    $category_terms = get_the_terms($id, 'category');
    $category = (!is_wp_error($category_terms)) && !empty($category_terms) ? [
      'id' => $category_terms[0]->term_id,
      'title' => $category_terms[0]->name,
      'permalink' => is_wp_error(get_term_link($category_terms[0])) ? '' : get_term_link($category_terms[0]),
    ] : [];

    $tag_terms = get_the_terms($id, 'post_tag');
    $tags = [];
    if (!is_wp_error($tag_terms) && !empty($tag_terms)) {
      foreach ($tag_terms as $tag) {
        $tag_link = get_term_link($tag);

        $tags[] = [
          'id' => $tag->term_id,
          'title' => $tag->name,
          'permalink' => is_wp_error($tag_link) ? '' : $tag_link,
        ];
      }
    }

    $author_id = (int) get_post_field('post_author', $id);

    return [
      'id' => $id,
      'title' => get_the_title($id),
      'excerpt' => get_the_excerpt($id),
      'permalink' => get_permalink($id) ?: '',
      'thumbnail_url' => get_the_post_thumbnail_url($id, 'medium_large') ?: '',
      'date' => get_the_date('', $id) ?: '',
      'author' => $author_id > 0 ? get_the_author_meta('display_name', $author_id) : '',
      'category' => $category,
      'tags' => $tags
    ];
  }
}
