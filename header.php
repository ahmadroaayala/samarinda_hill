<?php
/**
 * Name: Root Header
 * File Name: header.php
 * @package KarsaStart
 */

$nav_items = [
  [
    'permalink' => get_post_type_archive_link('cluster'),
    'title' => __('Cluster', 'karsa_start'),
    'active' => is_post_type_archive('cluster') || is_singular('cluster'),
  ],
  [
    'permalink' => get_post_type_archive_link('unit'),
    'title' => __('Unit', 'karsa_start'),
    'active' => is_post_type_archive('unit') || is_singular('unit'),
  ],
  [
    'permalink' => get_post_type_archive_link('facility'),
    'title' => __('Fasilitas', 'karsa_start'),
    'active' => is_post_type_archive('facility') || is_singular('facility'),
  ],

];

$has_hero = $args['has_hero'] ?? false;

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="profile" href="https://gmpg.org/xfn/11">
  <link rel="pingback" href="<?php bloginfo('pingback_url'); ?>">
  <?php wp_head(); ?>

  <script>
    (function () {
      try {
        const saved = localStorage.getItem('theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        const isDark = saved ? saved === 'dark' : prefersDark;
        document.documentElement.classList.toggle('dark', isDark);
      } catch (e) { }
    })();
  </script>
</head>

<body <?php body_class(); ?>>
  <div id="page" class="relative min-h-screen flex flex-col">

    <header
      id="header"
      x-data="headerMenu(<?= $has_hero ? 'true' : 'false' ?>)"
      @scroll.window.passive="checkScroll()"
      @keydown.escape.window="open = false"
      :class="scrolled ? 'bg-surface-light': 'bg-surface'"
      class="<?= esc_attr($has_hero ? 'fixed' : 'sticky') ?> z-100 top-0 w-full border-b border-b-outline-variant transition-colors text-on-surface">

      <div class="relative container-wide h-16 flex items-center justify-between gap-4">

        <!-- Left: Brand -->
        <a href="<?= esc_url(home_url('/')) ?>" class="flex items-center gap-2.5 shrink-0">
          <span class="size-8 rounded-lg bg-primary text-on-primary flex items-center justify-center">
            <i data-lucide="home" class="size-4"></i>
          </span>
          <span class="font-semibold tracking-tight">Samarinda Hill</span>
        </a>

        <!-- Center: Desktop Nav -->
        <nav aria-label="<?= esc_attr__('Navigasi Utama', 'karsa_start') ?>"
          class="hidden md:flex items-center gap-2">
          <?php foreach ($nav_items as $item): ?>
            <a
              href="<?= esc_url($item['permalink']) ?>"
              @click="open = false"
              class="py-2 px-4 rounded-lg font-medium text-sm transition-all <?= $item['active'] ? ' text-primary bg-primary-container' : 'hover:bg-current/10' ?>">
              <?= esc_html($item['title']) ?>
            </a>
          <?php endforeach; ?>

        </nav>

        <!-- Right: Desktop CTA & Mobile Trigger -->
        <div class="flex items-center gap-4">
          <a href="<?= esc_url('#') ?>"
            class="hidden md:inline-flex btn btn--primary btn--outline">
            <i data-lucide="calendar-plus" class="icon"></i>
            <span class="label"><?= esc_html__('Jadwalkan Survey', 'karsa_start') ?></span>
          </a>

          <button
            type="button"
            x-data="switchTheme"
            x-on:click="toggle()"
            :aria-pressed="isDark.toString()"
            class="cursor-pointer size-10 bg-transparent hover:bg-surface-dark border border-outline-variant rounded-full inline-flex items-center justify-center">
            <span class="inline-flex dark:hidden">
              <i data-lucide="moon" class="size-4.5"></i>
            </span>
            <span class="hidden dark:inline-flex">
              <i data-lucide="sun" class="size-4.5"></i>
            </span>
          </button>

          <button
            type="button"
            @click="open = !open"
            :aria-expanded="open"
            aria-label="<?= esc_attr__('Toggle menu', 'karsa_start') ?>"
            class="md:hidden size-10 rounded-lg flex items-center justify-center hover:bg-current/10 transition-colors cursor-pointer">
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
          class="md:hidden absolute inset-x-4 top-full p-6 rounded-xl bg-surface-light text-on-surface border border-outline-varient shadow-lg">
          <div class="flex flex-col gap-4">
            <div class="flex flex-col gap-2">
              <?php foreach ($nav_items as $item): ?>
                <a
                  href="<?= esc_url($item['permalink']) ?>"
                  @click="open = false"
                  class="py-2 hover:px-4 rounded-lg transition-all <?= $item['active'] ? 'px-4 text-primary bg-primary-container' : 'hover:bg-surface-dark' ?>">
                  <?= esc_html($item['title']) ?>
                </a>
              <?php endforeach; ?>
            </div>

            <a
              href="<?= esc_url('#') ?>"
              @click="open = false"
              class="btn btn--primary w-full justify-center">
              <i data-lucide="calendar-plus" class="size-4"></i>
              <span class="label">
                <?= esc_html__('Jadwalkan Survey', 'karsa_start') ?>
              </span>
            </a>

        </nav>

      </div>
    </header>

    <main id="content" class="flex-1 flex flex-col">