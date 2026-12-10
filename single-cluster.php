<?php
/**
 * View: Single Cluster
 * @package KarsaStart
 */

use KarsaStart\Core\Breadcrumb;
use KarsaStart\Core\Format;
use KarsaStart\Core\Helpers;
use KarsaStart\Project\Normalizer;

$cluster_id = get_queried_object_id();

$breadcrumb_items = Breadcrumb::single('cluster');

$unit_query = new WP_Query([
  'post_type' => 'unit',
  'post_status' => 'publish',
  'posts_per_page' => -1,
  'orderby' => 'title',
  'order' => 'ASC',
  'fields' => 'ids',
  'no_found_rows' => true,
  'update_post_term_cache' => false,
  'meta_query' => [
    [
      'key' => 'parent_cluster',
      'value' => $cluster_id,
      'compare' => '=',
    ],
  ],
]);

if (!empty($unit_query->posts)) {
  update_post_thumbnail_cache($unit_query);
}

$cluster = Normalizer::cluster($cluster_id, 'single');
$cluster['units'] = Normalizer::sort_by_price(Normalizer::units($unit_query->posts, 'card'), 'asc');

$prices = array_filter(array_map('intval', array_column($cluster['units'] ?? [], 'price')));
$min_price = !empty($prices) ? min($prices) : 0;

get_header();
?>

<div id="page" class="relative flex-1 pt-6 pb-40 medium:pb-28 expanded:pb-6">
  <div class="flex flex-col gap-6">

    <!-- Breadcrumb -->
    <div class="container">
      <?php Helpers::component('breadcrumb', [
        'items' => $breadcrumb_items,
      ]); ?>
    </div>

    <!-- Hero Image -->
    <div class="aspect-4/3 medium:container medium:block medium:max-h-80 expanded:max-h-96">
      <img
        class="w-full h-full object-cover medium:rounded-2xl medium:overflow-hidden"
        src="<?= esc_url($cluster['thumbnail_url']) ?>"
        alt="<?= esc_attr($cluster['title']) ?>">
    </div>

    <!-- Main Content + Single Responsive CTA Card -->
    <div class="container expanded:grid expanded:gap-6 expanded:grid-cols-12">

      <!-- Left Column: Content -->
      <div class="expanded:col-span-8 flex flex-col gap-8">

        <div class="flex flex-col gap-3">
          <div class="flex flex-col gap-1">
            <h1><?= esc_html($cluster['title']) ?></h1>

            <span class="text-sm text-on-surface-variant/80">
              <?= esc_html__($cluster['locations']['formatted_location']) ?>
            </span>

          </div>

          <p><?= esc_html($cluster['excerpt']) ?></p>

          <?php if (!empty($cluster['features'])): ?>
            <div class="flex flex-wrap gap-3 mt-3">
              <?php foreach ($cluster['features'] as $feature): ?>

                <span class="badge badge--secondary">
                  <span class="label"><?= esc_html__($feature['name']) ?></span>
                </span>

              <?php endforeach; ?>
            </div>
          <?php endif; ?>

        </div>

        <?php if (!empty($cluster['units'])): ?>
          <div class="flex flex-col gap-4">
            <h2><?= esc_html__('Unit yang ditawarkan', 'karsa_start') ?></h2>

            <div
              class="flex gap-4 overflow-x-auto scroll-smooth snap-x snap-mandatory scrollbar-none large:grid large:grid-cols-3">
              <?php foreach ($cluster['units'] as $unit): ?>
                <a href="<?= esc_url($unit['permalink']) ?>" class="block">
                  <article class="shrink-0 flex flex-col gap-2 w-64 large:w-auto">
                    <div class="aspect-4/3 object-cover rounded-2xl overflow-hidden">
                      <img class="size-full object-cover transition-transform group-hover:scale-105"
                        src="<?= esc_url($unit['thumbnail_url']) ?>"
                        alt=" <?= esc_attr($unit['title']) ?>">
                    </div>

                    <div class="px-1 flex flex-col gap-2">
                      <div class="flex flex-col">
                        <h4>
                          <?= esc_html($unit['title']) ?>
                        </h4>
                        <span class="text-xs"><?= esc_html(Format::rupiah($unit['price'])) ?></span>
                      </div>

                      <?php $specs = $unit['specs']; ?>
                      <?php if (!empty($specs)): ?>

                        <div class="flex gap-1.5 flex-wrap">
                          <?php if (!empty($specs['land_area'])): ?>
                            <span class="shrink-0 flex items-center gap-1">
                              <span class="text-xs">LT</span>
                              <span class="font-medium text-xs">
                                <?= esc_html($specs['land_area']) ?> M<sup>2</sup>
                              </span>
                            </span>
                          <?php endif; ?>

                          <?php if (!empty($specs['building_area'])): ?>
                            <span class="shrink-0 flex items-center gap-1">
                              <span class="text-xs">LB</span>
                              <span class="font-medium text-xs">
                                <?= esc_html($specs['building_area']) ?> M<sup>2</sup>
                              </span>
                            </span>
                          <?php endif; ?>

                          <?php if (!empty($specs['bedrooms'])): ?>
                            <span class="shrink-0 flex items-center gap-1">
                              <span class="text-xs">KT</span>
                              <span class="font-medium text-xs">
                                <?= esc_html($specs['bedrooms']); ?>
                              </span>
                            </span>
                          <?php endif; ?>

                          <?php if (!empty($specs['bathrooms'])): ?>
                            <span class="shrink-0 flex items-center gap-1">
                              <span class="text-xs">KM</span>
                              <span class="font-medium text-xs">
                                <?= esc_html($specs['bathrooms']); ?>
                              </span>
                            </span>
                          <?php endif; ?>
                        </div>
                      <?php endif; ?>
                      <!-- <?php if (!empty($specs)): ?>

                  <div class="flex gap-2 flex-wrap">
                    <?php if (!empty($specs['land_area'])): ?>
                    <span class="shrink-0 flex items-center gap-1.5">
                      <i data-lucide="maximize-2" class="size-3"></i>
                      <span class="text-xs">
                        <?= esc_html($specs['land_area']) ?> M<sup>2</sup>
                      </span>
                    </span>
                    <?php endif; ?>

                    <?php if (!empty($specs['building_area'])): ?>
                    <span class="shrink-0 flex items-center gap-1.5">
                      <i data-lucide="home" class="size-3.5"></i>
                      <span class="text-xs">
                        <?= esc_html($specs['building_area']) ?> M<sup>2</sup>
                      </span>
                    </span>
                    <?php endif; ?>

                    <?php if (!empty($specs['bedrooms'])): ?>
                    <span class="shrink-0 flex items-center gap-1.5">
                      <i data-lucide="bed-double" class="size-3.5"></i>
                      <span class="text-xs">
                        <?= esc_html($specs['bedrooms'] . ' ' . __('KT', 'karsa_start')); ?>
                      </span>
                    </span>
                    <?php endif; ?>

                    <?php if (!empty($specs['bathrooms'])): ?>
                    <span class="shrink-0 flex items-center gap-1.5">
                      <i data-lucide="bath" class="size-3.5"></i>
                      <span class="text-xs">
                        <?= esc_html($specs['bathrooms'] . ' ' . __('KM', 'karsa_start')); ?>
                      </span>
                    </span>
                    <?php endif; ?>
                  </div>
                  <?php endif; ?> -->
                    </div>
                  </article>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

      </div>

      <!-- Right Column (Desktop) / Floating Bottom Bar (Mobile & Medium) -->
      <aside
        class="fixed bottom-0 inset-x-0 z-40 expanded:static expanded:inset-auto expanded:z-auto expanded:col-span-4 expanded:self-start bg-surface-container-lowest p-4 medium:p-6 border-t border-outline-variant expanded:border-0 expanded:rounded-2xl flex flex-col medium:flex-row medium:items-center medium:justify-between expanded:flex-col expanded:items-stretch expanded:justify-start gap-3">
        <div class="flex flex-col">
          <span class="text-sm">
            <?= esc_html__('Harga mulai dari', 'karsa_start') ?>
          </span>
          <span class="font-bold text-lg text-on-surface">
            <?= esc_html(Format::rupiah($min_price)) ?>
          </span>
        </div>

        <div class="flex flex-col medium:flex-row expanded:flex-col gap-3">
          <a class="btn btn--primary" href="#daftar-unit">
            <span class="label"><?= esc_html__('Lihat unit', 'karsa_start') ?></span>
          </a>

          <a class="btn btn--primary btn--outline" href="#">
            <span class="label"><?= esc_html__('Konsultasi', 'karsa_start') ?></span>
          </a>
        </div>
      </aside>

    </div>

  </div>
</div>

<?php
get_footer();