<?php
/**
 * Name: Card for Unit
 * @package KarsaStart
 */

use KarsaStart\Core\Format;

$unit = $args['unit'] ?? [];
if (empty($unit))
  return;

$specs = $unit['specs'] ?? [];
?>

<a
  href="<?= esc_url($unit['permalink']) ?>"
  class="group relative p-4 size-64 shrink-0 snap-start bg-surface-container flex flex-col justify-end rounded-xl overflow-hidden">

  <img
    class="absolute inset-0 size-full object-cover transition-transform group-hover:scale-105"
    src="<?= esc_url($unit['thumbnail_url']) ?>"
    alt="<?= esc_attr($unit['title']) ?>">

  <div class="absolute inset-0 bg-linear-to-t from-overlay via-overlay/10 to-transparent"></div>

  <div class="relative z-10 flex flex-col gap-2">
    <div class="flex flex-col">
      <h3 class="h4 text-on-overlay"><?= esc_html($unit['title']) ?></h3>
      <span class="text-on-overlay/90 text-sm"><?= esc_html(Format::rupiah($unit['price'])) ?></span>
    </div>

    <?php if (!empty($specs)): ?>
      <div class="flex gap-2 flex-wrap text-on-overlay">
        <?php if (!empty($specs['land_area'])): ?>
          <span class="shrink-0 flex items-baseline gap-1">
            <span class="text-xs">LT</span>
            <span class="font-medium text-sm">
              <?= esc_html($specs['land_area']) ?> M<sup>2</sup>
            </span>
          </span>
        <?php endif; ?>

        <?php if (!empty($specs['building_area'])): ?>
          <span class="shrink-0 flex items-baseline gap-1">
            <span class="text-xs">LB</span>
            <span class="font-medium text-sm">
              <?= esc_html($specs['building_area']) ?> M<sup>2</sup>
            </span>
          </span>
        <?php endif; ?>

        <?php if (!empty($specs['bedrooms'])): ?>
          <span class="shrink-0 flex items-baseline gap-1">
            <span class="font-medium text-sm">
              <?= esc_html($specs['bedrooms']) ?>
            </span>
            <span class="text-xs">KT</span>
          </span>
        <?php endif; ?>

        <?php if (!empty($specs['bathrooms'])): ?>
          <span class="shrink-0 flex items-baseline gap-1">
            <span class="font-medium text-sm">
              <?= esc_html($specs['bathrooms']) ?>
            </span>
            <span class="text-xs">KM</span>
          </span>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>

</a>