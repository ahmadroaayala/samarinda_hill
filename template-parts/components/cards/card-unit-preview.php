<?php

use KarsaStart\Core\Format;
/**
 * Component: Card Unit Preview
 * @package KarsaStart
 */

$unit = $args['unit'] ?? [];

if (empty($unit))
  return;


?>

<article
  class="group shrink-0 h-full w-72 md:w-auto flex flex-col rounded-2xl overflow-hidden bg-surface-bright border border-outline-subtle hover:border-primary/60 transition-colors">

  <div class="aspect-4/3 object-cover rounded-2xl overflow-hidden">
    <img class="size-full object-cover transition-transform group-hover:scale-105"
      src="<?= esc_url($unit['thumbnail_url']) ?>"
      alt=" <?= esc_attr($unit['title']) ?>">
  </div>

  <div class="p-4 lg:p-6 flex flex-col gap-4">
    <h3 class="text-lg sm:text-xl lg:text-2xl">
      <?= esc_html($unit['title']) ?>
    </h3>

    <?php $specs = $unit['specs'] ?? [];
    if (!empty(array_filter($specs))): ?>
      <div class="flex gap-3 flex-wrap">
        <?php if (!empty($specs['land_area'])): ?>
          <span class="badge badge--primary">
            <i data-lucide="maximize-2" class="icon"></i>
            <span class="label">
              <?= esc_html($specs['land_area']) ?> M<sup>2</sup>
            </span>
          </span>
        <?php endif; ?>

        <?php if (!empty($specs['building_area'])): ?>
          <span class="badge badge--primary">
            <i data-lucide="home" class="icon"></i>
            <span class="label">
              <?= esc_html($specs['building_area']) ?> M<sup>2</sup>
            </span>
          </span>
        <?php endif; ?>

        <?php if (!empty($specs['bedrooms'])): ?>
          <span class="badge badge--primary">
            <i data-lucide="bed-double" class="icon"></i>
            <span class="label">
              <?= esc_html($specs['bedrooms'] . ' ' . __('KT', 'karsa_start')); ?>
            </span>
          </span>
        <?php endif; ?>

        <?php if (!empty($specs['bathrooms'])): ?>
          <span class="badge badge--primary">
            <i data-lucide="bath" class="icon"></i>
            <span class="label">
              <?= esc_html($specs['bathrooms'] . ' ' . __('KM', 'karsa_start')); ?>
            </span>
          </span>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <p class="flex flex-col">
      <span class="text-sm text-on-surface-subtle">
        <?= esc_html__('Harga', 'karsa_start'); ?>
      </span>
      <span class="font-bold text-base sm:text-lg lg:text-xl text-primary">
        <?= esc_html__(Format::rupiah($unit['price'])); ?>
      </span>
    </p>
  </div>
</article>