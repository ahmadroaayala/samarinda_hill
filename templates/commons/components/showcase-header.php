<?php
/**
 * Component: Showcase Header
 * @package KarsaStart
 */

$wrapper_class = $args['wrapper_class'] ?? '';
$title = $args['title'] ?? __('Judul', 'karsa_start');
$subtitle = $args['subtitle'] ?? '';

?>
<div class="text-center <?= esc_attr($wrapper_class) ?>">
  <h2 class="mb-2">
    <?= esc_html($title); ?>
  </h2>

  <?php if (isset($subtitle)): ?>
    <p class="">
      <?= esc_html($subtitle); ?>
    </p>
  <?php endif; ?>
</div>