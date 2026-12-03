<?php
/**
 * Component: Card for Value Proposition
 * @package KarsaStart
 */
$icon = $args['icon'] ?? '';
$title = $args['title'] ?? __('Card title', 'karsa_start');
$description = $args['description'] ?? '';
?>

<div
  class="p-4 medium:p-6 flex flex-col gap-3 bg-surface-container-lowest/90 hover:bg-surface-container-lowest rounded-2xl hover:-translate-y-1 transition-transform">

  <?php if (!empty($icon)): ?>
    <div>
      <i data-lucide="<?= esc_attr($icon) ?>" class="text-primary size-7 stroke-[1.5]"></i>
    </div>
  <?php endif; ?>

  <div class="flex flex-col gap-1">
    <h3 class="text-base medium:text-lg font-medium leading-snug text-on-surface">
      <?= esc_html($title) ?>
    </h3>

    <?php if (!empty($description)): ?>
      <p class="text-sm text-on-surface-variant/80 leading-relaxed">
        <?= esc_html($description) ?>
      </p>
    <?php endif; ?>
  </div>

</div>