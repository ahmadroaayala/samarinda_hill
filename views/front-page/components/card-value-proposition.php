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
  class="p-5 md:p-6 flex flex-col gap-3 bg-surface-light rounded-xl shadow-sm border border-outline-variant/40 hover:-translate-y-1 transition-transform">

  <?php if (!empty($icon)): ?>
    <div>
      <i data-lucide="<?= esc_attr($icon) ?>" class="text-primary size-7 stroke-[1.5]"></i>
    </div>
  <?php endif; ?>

  <div class="flex flex-col gap-1">
    <h3 class="text-h5">
      <?= esc_html($title) ?>
    </h3>

    <?php if (!empty($description)): ?>
      <p class="text-sm/[1.6] text-on-surface-variant/80">
        <?= esc_html($description) ?>
      </p>
    <?php endif; ?>
  </div>

</div>