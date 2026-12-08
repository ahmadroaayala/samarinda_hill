<?php
/**
 * Component: Card Cluster in Archive
 * @package KarsaStart
 */

use KarsaStart\Core\Format;

$cluster = $args['cluster'] ?? [];
$min_price = (float) ($args['min_price'] ?? 0);
$location = $cluster['locations']['formatted_location'] ?? '';

if (empty($cluster)) {
  return;
}
?>

<article
  class="group h-full flex flex-col rounded-2xl overflow-hidden bg-surface-container border border-outline-variant/60 transition-all duration-300 hover:border-outline-variant hover:shadow-md">

  <!-- Cluster Image -->
  <a
    href="<?= esc_url($cluster['permalink']) ?>"
    class="relative block aspect-4/3 overflow-hidden bg-surface-container">
    <img
      loading="lazy"
      class="w-full h-full object-cover transition-transform group-hover:scale-105"
      src="<?= esc_url($cluster['thumbnail_url']) ?>"
      alt="<?= esc_attr($cluster['title']) ?>">
  </a>

  <!-- Card Body -->
  <div class="p-4 medium:p-6 flex flex-col flex-1 justify-between gap-4">
    <!-- Cluster Info -->
    <div class="flex flex-col gap-3">
      <div class="flex flex-col gap-1">
        <h2
          class="text-lg medium:text-xl group-hover:text-primary transition-colors line-clamp-1">
          <a href="<?= esc_url($cluster['permalink']) ?>">
            <?= esc_html($cluster['title']) ?>
          </a>
        </h2>

        <?php if ($location !== ''): ?>

          <span class="truncate text-xs text-on-surface-variant/80"><?= esc_html($location) ?></span>

        <?php endif; ?>
      </div>

      <?php if (!empty($cluster['excerpt'])): ?>
        <p class="text-sm text-on-surface-variant leading-relaxed line-clamp-3">
          <?= esc_html($cluster['excerpt']) ?>
        </p>
      <?php endif; ?>
    </div>

    <!-- Card Footer: Price & Action -->
    <div class="pt-4 border-t border-outline-variant/60 flex items-end justify-between gap-3">
      <div class="flex flex-col">
        <span class="text-xs">
          <?= esc_html__('Harga mulai dari', 'karsa_start') ?>
        </span>
        <span class="text-lg medium:text-xl font-bold text-primary">
          <?= $min_price > 0
            ? esc_html(Format::rupiah($min_price))
            : esc_html__('Hubungi Kami', 'karsa_start') ?>
        </span>
      </div>

      <a
        href="<?= esc_url($cluster['permalink']) ?>"
        aria-label="<?= esc_attr(sprintf(__('Lihat detail %s', 'karsa_start'), $cluster['title'])) ?>"
        class="btn btn--pill btn--primary btn--tonal">
        <i data-lucide="arrow-up-right" aria-hidden="true" class="icon"></i>
      </a>
    </div>
  </div>
</article>