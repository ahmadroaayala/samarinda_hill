<?php
/**
 * Component: Empty State
 * @package KarsaStart
 */

$icon = $args['icon'] ?? 'building-2';
$title = $args['title'] ?? __('Belum ada data tersedia', 'karsa_start');
$wrapper_class = $args['wrapper_class'] ?? '';
?>

<div
  class="w-full col-span-full flex flex-col gap-2 items-center justify-center text-center px-6 py-12 md:py-16 rounded-2xl border border-outline-subtle shadow-sm bg-surface-container <?= esc_attr($wrapper_class) ?>">
  <?php if (!empty($icon)): ?>
    <div class="size-12 rounded-full bg-outline-subtle flex items-center justify-center text-on-surface-variant">
      <i data-lucide="<?= esc_attr($icon) ?>" class="size-6 stroke-2"></i>
    </div>
  <?php endif; ?>

  <div class="flex flex-col gap-1.5">
    <h3 class="text-lg sm:text-xl">
      <?= esc_html($title) ?>
    </h3>
  </div>

</div>