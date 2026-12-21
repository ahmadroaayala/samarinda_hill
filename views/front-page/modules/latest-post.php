<?php
/**
 * Module: Latest Post in Front Page
 * @package KarsaStart
 */

use KarsaStart\Core\Helpers;

$wrapper_class = $args['wrapper_class'] ?? 'bg-surface';

$archive_url = $args['archive_url'] ?? '';
$archive_url_label = $args['archive_url_label'] ?? __('Lihat lebih banyak', 'karsa-start');

$posts = $args['posts'] ?? [];

if (empty($posts))
  return;

?>

<section class="py-12 md:py-16 lg:py-20 <?= esc_attr($wrapper_class); ?>">
  <div class="container-wide">

    <div class="mb-8 flex flex-col sm:flex-row gap-2 sm:items-baseline sm:justify-between">
      <h2><?= esc_html__('Artikel terbaru', 'karsa-start') ?></h2>

      <a class="group inline-flex gap-1.5 items-center text-on-surface hover:text-primary transition-colors"
        href="<?= esc_url($archive_url) ?>">
        <span
          class="font-medium text-sm border-b border-b-outline hover:border-b-primary">
          <?= esc_html($archive_url_label) ?>
        </span>
        <i class="size-3.5 stroke-[1.75] group-hover:translate-x-1 transition-transform" data-lucide="arrow-right"></i>
      </a>
    </div>

    <div
      class="flex gap-4 overflow-x-auto scroll-smooth snap-x snap-mandatory scrollbar-none md:grid md:grid-cols-3 md:gap-6 md:overflow-visible md:snap-none">

      <?php foreach ($posts as $article):
        $thumbnail_url = ($article['thumbnail_url'] ?? '')
          ?: Helpers::getPublicImageUrl('fallback-2-undraw'); ?>
        <a class="group shrink-0 w-72 md:w-full flex flex-col gap-4"
          href="<?= esc_url($article['permalink']); ?>">

          <div class="relative aspect-4/3 rounded-xl overflow-hidden">
            <img class="size-full object-cover group-hover:scale-105 transition-transform"
              src="<?= esc_url($thumbnail_url); ?>"
              alt="<?= esc_attr($article['title']) ?>">

            <span class="absolute top-2.5 left-2.5 badge badge--glass">
              <span class="label"><?= esc_html($article['category']['title']); ?></span>
            </span>
          </div>

          <div class="flex-1 px-1 flex flex-col gap-2">
            <h3 class="text-h5 line-clamp-2 group-hover:text-primary transition-colors">
              <?= esc_html($article['title']); ?>
            </h3>

            <span class="text-sm"><?= esc_html($article['date']); ?></span>
          </div>

        </a>
      <?php endforeach; ?>

    </div>

  </div>
</section>