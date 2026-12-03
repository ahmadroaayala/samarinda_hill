<?php
/**
 * Component: Card Cluster Preview
 * @package KarsaStart
 */

$cluster = $args['cluster'] ?? [];

if (empty($cluster))
  return;

?>

<article class="group shrink-0 h-full w-72 expanded:w-auto flex flex-col">
  <div class="relative aspect-4/3 object-cover rounded-2xl overflow-hidden">
    <img class="size-full object-cover transition-transform group-hover:scale-105"
      src="<?= esc_url($cluster['thumbnail_url']) ?>"
      alt="<?= esc_attr($cluster['title']) ?>">

    <div class="absolute z-10 bottom-2 left-2">
      <span class="badge badge--secondary">
        <span
          class="label">
          <?= esc_html(count($cluster['units']) . ' ' . __('unit rumah', 'karsa_start')) ?>
        </span>
      </span>
    </div>

  </div>

  <div class="flex gap-4 p-4 medium:p-6 px-1 medium:px-2">
    <div class="flex flex-col gap-1">
      <h3 class="text-lg medium:text-xl expanded:text-2xl">
        <?= esc_html($cluster['title']) ?>
      </h3>
      <p class="text-sm expanded:text-base text-on-surface-subtle leading-relaxed line-clamp-3">
        <?= esc_html($cluster['excerpt']) ?>
      </p>
    </div>
    <div class="self-center">
      <a href="<?= esc_url($cluster['permalink']) ?>" class="btn btn--pill btn--secondary btn--outline">
        <i data-lucide="arrow-right" class="icon "></i>
      </a>
    </div>
  </div>
</article>