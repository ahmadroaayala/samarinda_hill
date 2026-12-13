<?php
/**
 * View: Root Header
 * @package KarsaStart
 */

$nav_items = [
  [
    'url' => get_post_type_archive_link('cluster'),
    'label' => __('Cluster', 'karsa_start'),
    'active' => is_post_type_archive('cluster') || is_singular('cluster'),
  ],
  [
    'url' => get_post_type_archive_link('unit'),
    'label' => __('Unit', 'karsa_start'),
    'active' => is_post_type_archive('unit') || is_singular('unit'),
  ],
  [
    'url' => get_post_type_archive_link('facility'),
    'label' => __('Fasilitas', 'karsa_start'),
    'active' => is_post_type_archive('facility') || is_singular('facility'),
  ],

];

$has_hero = (bool) ($args['has_hero'] ?? is_front_page());

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="profile" href="https://gmpg.org/xfn/11">
  <link rel="pingback" href="<?php bloginfo('pingback_url'); ?>">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <div id="page" class="relative min-h-screen flex flex-col">

    <header
      x-data="floatingHeader(<?= $has_hero ? 'true' : 'false' ?>)"
      @scroll.window.passive="checkScroll()"
      @keydown.escape.window="open = false"
      :class="isTransparent
        ? 'bg-linear-to-b from-overlay/60 to-transparent border-none text-on-overlay'
        : 'bg-surface-container-lowest border-outline-variant text-on-surface shadow-sm'"
      class="<?= esc_attr($has_hero ? 'fixed' : 'sticky') ?> z-100 top-0 w-full border-b transition-colors">

      <div class="relative container h-16 flex items-center justify-between gap-4">

        <!-- Left: Brand -->
        <a href="<?= esc_url(home_url('/')) ?>" class="flex items-center gap-2.5 shrink-0">
          <span class="size-8 rounded-lg bg-primary text-on-primary flex items-center justify-center">
            <i data-lucide="home" class="size-4"></i>
          </span>
          <span class="font-semibold tracking-tight">Samarinda Hill</span>
        </a>

        <!-- Center: Desktop Nav -->
        <nav aria-label="<?= esc_attr__('Navigasi Utama', 'karsa_start') ?>"
          class="hidden expanded:flex items-center gap-2">
          <?php foreach ($nav_items as $item): ?>
            <a
              href="<?= esc_url($item['url']) ?>"
              @click="open = false"
              class="py-1 px-2 rounded-lg font-medium text-sm transition-all <?= $item['active'] ? ' text-primary bg-primary-container' : 'hover:bg-current/10' ?>">
              <?= esc_html($item['label']) ?>
            </a>
          <?php endforeach; ?>

        </nav>

        <!-- Right: Desktop CTA & Mobile Trigger -->
        <div class="flex items-center gap-2">
          <a href="<?= esc_url('#') ?>"
            class="hidden expanded:inline-flex btn btn--primary">
            <i data-lucide="calendar-plus" class="icon"></i>
            <span class="label"><?= esc_html__('Jadwalkan Survey', 'karsa_start') ?></span>
          </a>

          <button
            type="button"
            @click="open = !open"
            :aria-expanded="open"
            aria-label="<?= esc_attr__('Toggle menu', 'karsa_start') ?>"
            class="expanded:hidden size-10 rounded-lg flex items-center justify-center hover:bg-current/10 transition-colors cursor-pointer">
            <i x-show="!open" data-lucide="menu" class="size-5"></i>
            <i x-show="open" x-cloak data-lucide="x" class="size-5"></i>
          </button>
        </div>

        <!-- Mobile Dropdown Drawer -->
        <nav
          @click.outside="open = false"
          x-show="open"
          x-cloak
          x-transition.origin.top
          class="expanded:hidden absolute top-full inset-x-4 mt-2 p-4 medium:p-6 rounded-xl bg-surface-container-lowest text-on-surface border border-outline-variant shadow-lg">
          <div class="flex flex-col gap-4">
            <div class="flex flex-col gap-2">
              <?php foreach ($nav_items as $item): ?>
                <a
                  href="<?= esc_url($item['url']) ?>"
                  @click="open = false"
                  class="py-2 hover:px-4 rounded-lg font-medium text-sm transition-all <?= $item['active'] ? 'px-4 text-primary bg-primary-container' : 'hover:bg-surface-container' ?>">
                  <?= esc_html($item['label']) ?>
                </a>
              <?php endforeach; ?>
            </div>

            <div class="pt-6 border-t border-outline-variant">

              <a
                href="<?= esc_url('#') ?>"
                @click="open = false"
                class="btn btn--primary w-full justify-center">
                <i data-lucide="calendar-plus" class="size-4"></i>
                <span class="label">
                  <?= esc_html__('Jadwalkan Survey', 'karsa_start') ?>
                </span>
              </a>
            </div>
        </nav>

      </div>
    </header>

    <script>
      function floatingHeader(hasHero) {
        return {
          hasHero,
          open: false,
          scrolled: false,
          init() {
            this.checkScroll();
          },
          get isTransparent() {
            return this.hasHero && !this.scrolled;
          },
          checkScroll() {
            this.scrolled = window.scrollY > 16;
          },
        };
      }
    </script>

    <main id="content" class="flex-1 flex flex-col">