<?php
/**
 * Module: Value Proposition
 * @package KarsaStart
 */

use KarsaStart\Core\Helpers;

$wrapper_class = $args['wrapper_class'] ?? 'bg-surface';
$img_url = $args['img_url'] ?? Helpers::getPublicImageUrl('fallback-2-undraw');
$badge_label = $args['badge'] ?? __('One-Gate System • Legalitas SHM Pecah', 'karsa_start');
$title = $args['title'] ?? __('Dirancang untuk ketenangan pulang dan kemudahan mobilitas', 'karsa_start');
$subtitle = $args['subtitle'] ?? __('Memadukan lingkungan bebas banjir, legalitas yang jelas, dan akses dekat ke berbagai fasilitas pendidikan, kesehatan, serta jalur utama kota.', 'karsa_start');

$highlights = $args['highlights'] ?? [
  [
    'icon' => 'map-pin',
    'title' => 'Akses Strategis ke Pusat Aktivitas',
    'description' => 'Terhubung dengan jalan poros utama, memudahkan perjalanan harian menuju sekolah, rumah sakit, dan pusat belanja.',
  ],
  [
    'icon' => 'shield-check',
    'title' => 'Privasi dan Kontrol Akses 24 Jam',
    'description' => 'Sistem satu pintu dengan pencatatan tamu dan pemantauan CCTV untuk menjaga ketenangan lingkungan penghuni.',
  ],
  [
    'icon' => 'file-check-2',
    'title' => 'Legalitas SHM dan PBG Lengkap',
    'description' => 'Sertifikat Hak Milik dan Persetujuan Bangunan Gedung sudah pecah per kavling, siap proses KPR maupun tunai.',
  ],
  [
    'icon' => 'trees',
    'title' => 'Infrastruktur Rapi dan Bebas Banjir',
    'description' => 'Jalan lingkungan lebar dengan saluran drainase tertutup serta jaringan utilitas tertata rapi di seluruh kawasan.',
  ],
];
?>

<section class="py-12 md:py-16 lg:py-20 <?= esc_attr($wrapper_class) ?>">
  <div class="container-wide">

    <div class="mb-8 site-grid gap-2 sm:gap-5 md:gap-8 items-end">
      <h2 class="col-span-full sm:col-span-4 md:col-span-7 lg:col-span-6 text-on-surface ">
        <?= esc_html($title) ?>
      </h2>

      <?php if (!empty($subtitle)): ?>
        <p class="col-span-full sm:col-span-4 md:col-span-5 lg:col-span-6 text-on-surface-variant">
          <?= esc_html($subtitle) ?>
        </p>
      <?php endif; ?>
    </div>

    <div class="site-grid">
      <img
        class="col-span-full md:col-span-4 lg:col-span-4 aspect-4/3 sm:aspect-video size-full object-cover rounded-xl overflow-hidden"
        src="<?= esc_url($img_url) ?>"
        alt="<?= esc_attr($title) ?>"
        loading="lazy"
        decoding="async">

      <div
        class="col-span-full md:col-span-8 lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
        <?php foreach ($highlights as $i => $highlight): ?>

          <?php Helpers::render('front-page/components/card-value-proposition', [
            'icon' => $highlight['icon'] ?? '',
            'title' => $highlight['title'] ?? '',
            'description' => $highlight['description'] ?? '',
          ]) ?> <?php endforeach; ?>
      </div>

    </div>

  </div>
</section>

<?php return; ?>
<section class="py-12 md:py-16 lg:py-20 <?= esc_attr($wrapper_class) ?>">
  <div class="container-wide">

    <div
      class="group relative w-full min-h-96 p-4 md:p-6 xl:p-8 flex flex-col justify-between rounded-xl overflow-hidden bg-surface-dark transition-colors">

      <img
        class="absolute inset-0 size-full object-cover transition-transform group-hover:scale-105"
        src="<?= esc_url($img_url) ?>"
        alt="<?= esc_attr($title) ?>"
        loading="lazy"
        decoding="async">

      <div
        aria-hidden="true"
        class="absolute inset-0 bg-linear-to-b from-overlay/60  to-transparent pointer-events-none">
      </div>

      <div class="relative z-10 flex flex-col gap-16 medium:gap-24 expanded:gap-28">
        <?php if (!empty($badge_label)): ?>
          <div>
            <span class="badge badge--glass">
              <span class="label">
                <?= esc_html($badge_label) ?>
              </span>
            </span>
          </div>
        <?php endif; ?>

        <!-- CONTENT -->
        <div class="site-grid gap-y-8">

          <!-- TITLE AND SUBTITLE -->
          <div class="col-span-full md:col-span-6 lg:col-span-8 ">
            <h2 class="text-on-overlay mb-2">
              <?= esc_html($title) ?>
            </h2>

            <?php if (!empty($subtitle)): ?>
              <p class="text-base text-on-overlay/80">
                <?= esc_html($subtitle) ?>
              </p>
            <?php endif; ?>
          </div>

          <!-- GRID -->
          <div class="col-span-full grid gap-4 md:grid-cols-2 lg:grid-cols-4">
            <?php foreach ($highlights as $i => $highlight): ?>
              <?php Helpers::template('front-page/card-value-proposition', [
                'icon' => $highlight['icon'] ?? '',
                'title' => $highlight['title'] ?? '',
                'description' => $highlight['description'] ?? '',
              ]) ?>
            <?php endforeach; ?>
          </div>

        </div>
      </div>

    </div>

  </div>
</section>