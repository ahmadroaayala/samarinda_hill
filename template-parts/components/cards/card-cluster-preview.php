<?php
/**
 * Component: Card Cluster Preview
 * @package KarsaStart
 */

$cluster = $args['cluster'] ?? [];

if (empty($cluster))
  return;

?>

<article class="group shrink-0 h-full w-72 md:w-auto flex flex-col gap-4">
  <div class="relative aspect-4/3 object-cover rounded-2xl overflow-hidden">
    <img class="size-full object-cover transition-transform group-hover:scale-105"
      src="<?= esc_url($cluster['thumbnail_url']) ?>"
      alt="<?= esc_attr($cluster['title']) ?>">

    <div class="absolute z-10 bottom-2 left-2">
      <span class="badge badge--glass">
        <span
          class="label">
          <?= esc_html(count($cluster['units']) . ' ' . __('unit rumah', 'karsa_start')) ?>
        </span>
      </span>
    </div>

  </div>

  <div class="flex gap-4 px-1">
    <div class="flex flex-col gap-1">
      <h3 class="text-lg sm:text-xl lg:text-2xl">
        <?= esc_html($cluster['title']) ?>
      </h3>
      <p class="text-sm lg:text-base text-on-surface-subtle line-clamp-3">
        <?= esc_html($cluster['excerpt']) ?>
      </p>
    </div>
    <div class="self-center pr-1">
      <a href="<?= esc_url($cluster['permalink']) ?>" class="btn btn--pill btn--neutral btn--outline">
        <i data-lucide="arrow-right" class="icon "></i>
      </a>
    </div>
  </div>
</article>