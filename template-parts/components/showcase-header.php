<?php
/**
 * Component: Showcase Header
 * @package KarsaStart
 */

$title = $args['title'] ?? __('Judul', 'karsa_start');
$subtitle = $args['subtitle'] ?? '';

?>
<div class="flex flex-col gap-3 text-center">
  <h2 class="max-w-sm medium:max-w-md expanded:max-w-xl mx-auto">
    <?= esc_html($title); ?>
  </h2>

  <?php if (isset($subtitle)): ?>
    <p class="max-w-2xl mx-auto text-base text-on-surface-subtle">
      <?= esc_html($subtitle); ?>
    </p>
  <?php endif; ?>
</div>