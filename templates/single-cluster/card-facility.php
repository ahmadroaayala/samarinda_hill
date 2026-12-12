<?php
/**
 * Name: Card for Facility
 * @package KarsaStart
 */

$facility = $args['facility'] ?? [];
if (empty($facility))
  return;
?>

<a
  href="<?= esc_url($facility['permalink']) ?>"
  class="group relative p-4 size-64 shrink-0 snap-start bg-surface-container flex flex-col justify-end rounded-xl overflow-hidden">

  <img
    class="absolute inset-0 size-full object-cover transition-transform group-hover:scale-105"
    src="<?= esc_url($facility['thumbnail_url']) ?>"
    alt=" <?= esc_attr($facility['title']) ?>">

  <div class="absolute inset-0 bg-linear-to-t from-overlay via-overlay/10 to-transparent"></div>

  <div class="relative z-10 flex flex-col gap-1">

    <h3 class="h4 text-on-overlay leading-tight"><?= esc_html($facility['title']) ?></h3>
    <p class="text-sm text-on-overlay/80 line-clamp-2"><?= esc_html($facility['excerpt']) ?></p>
  </div>
</a>