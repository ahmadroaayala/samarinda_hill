<?php
/**
 * Module: Showcase Cluster
 * @package KarsaStart
 */

$archive_url = $args['archive_url'] ?? '';
$archive_url_label = $args['archive_url_label'] ?? __('Lihat lebih banyak', 'karsa_start');

$button_variant = $args['button_variant'] ?? 'btn--secondary btn--tonal';

if (!isset($archive_url))
  return;
?>

<div class="flex justify-center pt-4">
  <a href="<?= esc_url($archive_url); ?>" class="btn <?= esc_attr($button_variant) ?>">
    <span class="label">
      <?= esc_html($archive_url_label); ?>
    </span>
    <i data-lucide="arrow-right" class="icon"></i>
  </a>
</div>