<?php
/**
 * Componet: Card for Value Proposition
 * @package KarsaStart
 */

$icon = $args['icon'] ?? '';
$title = $args['title'] ?? __('Card title', 'karsa_start');
$description = $args['description'] ??
  __('Lorem ipsum dolor sit amet consectetur adipisicing elit. Ea maiores reiciendis nostrum.', 'karsa_start');
?>

<div
  class="p-4 flex flex-col gap-4 bg-glass border border-glass rounded-2xl overflow-hidden hover:bg-glass-hover transition-colors">

  <?php if (!empty($icon)): ?>
    <div class="inline-flex self-start items-center justify-center bg-primary-container size-12 rounded-2xl">
      <i data-lucide="<?= esc_attr($icon) ?>" class="size-6 text-primary"></i>
    </div>
  <?php endif ?>

  <div class="flex flex-col gap-1">
    <h3 class="text-base sm:text-lg leading-tight text-on-glass">
      <?= esc_html($title) ?>
    </h3>

    <?php if (!empty($icon)): ?>
      <p class="text-sm text-on-glass/80">
        <?= esc_html($description) ?>
      </p>
    <?php endif ?>
  </div>
</div>