<?php
/**
 * Module: Showcase for Unit
 * @package KarsaStart
 */

use KarsaStart\Core\Helpers;

$wrapper_class = $args['wrapper_class'] ?? '';
$units = $args['units'] ?? [];

if (empty($units))
  return;
?>

<section
  id="units"
  x-data="horizontalSlider"
  class="flex flex-col gap-4 scroll-mt-24 <?= esc_attr($wrapper_class) ?>">
  <div class="flex items-center justify-between gap-4">
    <h2><?= esc_html__('Unit yang ditawarkan', 'karsa_start') ?></h2>

    <div
      x-show="canScrollLeft || canScrollRight"
      x-cloak
      class="flex items-center gap-2 shrink-0">
      <button
        type="button"
        @click="scrollByCard(-1)"
        :disabled="!canScrollLeft"
        aria-label="<?= esc_attr__('Geser unit ke kiri', 'karsa_start') ?>"
        class="btn btn--sm btn--secondary btn--tonal">
        <i data-lucide="chevron-left" class="icon"></i>
      </button>

      <button
        type="button"
        @click="scrollByCard(1)"
        :disabled="!canScrollRight"
        aria-label="<?= esc_attr__('Geser unit ke kanan', 'karsa_start') ?>"
        class="btn btn--sm btn--secondary btn--tonal">
        <i data-lucide="chevron-right" class="icon"></i>
      </button>
    </div>
  </div>

  <div
    x-ref="track"
    @scroll.passive="updateScrollState()"
    class="flex gap-4 overflow-x-auto scroll-smooth snap-x snap-mandatory scrollbar-none rounded-xl">
    <?php foreach ($units as $unit): ?>
      <?php Helpers::template('single-cluster/card-unit', ['unit' => $unit]); ?>
    <?php endforeach; ?>
  </div>
</section>