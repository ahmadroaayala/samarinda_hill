<?php
/**
 * Module: Value Proposition
 * @package KarsaStart
 */

use KarsaStart\Core\Helpers;

$wrapper_class = $args['wrapper_class'] ?? 'bg-surface';
$img_url = $args['img_url'] ?? Helpers::get_image_placeholder_url('fallback-2-undraw');

$highlights = $args['highlights'] ?? [
  [
    'icon' => 'map-pin',
    'title' => 'Akses Strategis ke Pusat Aktivitas',
    'description' => 'Terhubung dengan jalan poros utama, memudahkan perjalanan harian menuju sekolah, rumah sakit, dan pusat belanja.'
  ],
  [
    'icon' => 'shield-check',
    'title' => 'Privasi dan Kontrol Akses 24 Jam',
    'description' => 'Sistem satu pintu dengan pencatatan tamu dan pemantauan CCTV untuk menjaga ketenangan lingkungan penghuni.'
  ],
  [
    'icon' => 'file-check-2',
    'title' => 'Legalitas SHM dan PBG Lengkap',
    'description' => 'Sertifikat Hak Milik dan Persetujuan Bangunan Gedung sudah pecah per kavling, siap proses KPR maupun tunai.'
  ],
  [
    'icon' => 'trees',
    'title' => 'Infrastruktur Rapi dan Bebas Banjir',
    'description' => 'Jalan lingkungan lebar dengan saluran drainase tertutup serta jaringan utilitas tertata rapi di seluruh kawasan.'
  ]
];
?>

<section class="py-12 md:py-16 <?= esc_attr($wrapper_class) ?>">
  <div class="container">

    <div
      class="group relative w-full min-h-96 p-4 sm:p-6 lg:p-8 flex flex-col shadow-sm rounded-2xl overflow-hidden bg-surface-bright transition-colors">

      <!-- IMAGE -->
      <img class="absolute inset-0 size-full object-cover transition-transform group-hover:scale-105"
        src="<?= esc_url($img_url) ?>"
        alt="<?= esc_attr(__('Value Proposition Image', 'karsa_start')) ?>"
        loading="lazy"
        decoding="async">

      <!-- OVERLAY -->
      <div aria-hidden=" true"
        class="absolute inset-0 bg-linear-to-t from-overlay/90 via-overlay/60 to-overlay/25 pointer-events-none">
      </div>

      <div class="relative z-10 flex flex-col gap-12 sm:gap-16 lg:gap-20">
        <!-- FLOATING BADGE -->
        <div>
          <span class="badge badge--glass">
            <span class="label">One-Gate System • Legalitas SHM Pecah</span>
          </span>
        </div>

        <!-- CONTENT -->
        <div class="flex flex-col gap-6">

          <!-- TITLE AND SUBTITLE -->
          <div class="flex flex-col gap-2 max-w-2xl">
            <h2 class="text-on-overlay leading-tight">
              <?= esc_html(__('Dirancang untuk ketenangan pulang dan kemudahan mobilitas', 'karsa_start')) ?>
            </h2>

            <p class="text-sm md:text-base text-on-overlay/80">
              <?= esc_html(__('Memadukan lingkungan bebas banjir, legalitas yang jelas, dan akses dekat ke berbagai fasilitas pendidikan, kesehatan, serta jalur utama kota.', 'karsa_start')) ?>
            </p>
          </div>

          <!-- GRID -->
          <div class="grid gap-4 xs:grid-cols-2 lg:grid-cols-4">
            <?php foreach ($highlights as $highlight): ?>
              <!-- CARD -->
              <?php Helpers::component('cards/card-value-proposition', [
                'icon' => $highlight['icon'],
                'title' => $highlight['title'],
                'description' => $highlight['description']
              ]) ?>
            <?php endforeach ?>
          </div>

        </div>
      </div>

    </div>

  </div>
</section>