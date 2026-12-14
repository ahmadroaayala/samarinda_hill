<?php
/**
 * Component: Card Cluster Preview
 * @package KarsaStart
 */

$cluster = $args['cluster'] ?? [];

if (empty($cluster))
  return;

?>

<a href="<?= esc_url($cluster['permalink']) ?>"
  class="group shrink-0 h-full w-72 md:w-auto flex flex-col gap-4">
  <div class="relative aspect-4/3 object-cover rounded-xl overflow-hidden">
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
    <div>
      <h3 class="text-h5 mb-1">
        <?= esc_html($cluster['title']) ?>
      </h3>
      <p class="text-sm/[1.6] line-clamp-3">
        <?= esc_html($cluster['excerpt']) ?>
      </p>
    </div>
    <div class="self-center">
      <button type="button" class="btn btn--sm btn--neutral btn--outline">
        <i data-lucide="arrow-right" class="icon "></i>
      </button>
    </div>
  </div>
</a>