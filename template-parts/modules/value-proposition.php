<?php
/**
 * Module: Value Proposition
 * @package KarsaStart
 */

use KarsaStart\Core\Helpers;

$wrapper_class = $args['wrapper_class'] ?? 'bg-surface';
$img_url = $args['img_url'] ?? Helpers::get_image_placeholder_url('fallback-2-undraw');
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

<section class="py-12 medium:py-16 expanded:py-20 <?= esc_attr($wrapper_class) ?>">
  <div class="container">

    <div
      class="group relative w-full min-h-96 p-4 medium:p-6 flex flex-col justify-between rounded-4xl overflow-hidden bg-surface-container transition-colors">

      <!-- IMAGE (Durasi transisi diperlambat agar zoom terasa halus) -->
      <img
        class="absolute inset-0 size-full object-cover transition-transform group-hover:scale-105"
        src="<?= esc_url($img_url) ?>"
        alt="<?= esc_attr($title) ?>"
        loading="lazy"
        decoding="async">

      <!-- OVERLAY (Dibalik ke linear-to-t agar area teks & card di bawah gelap kontras) -->
      <div
        aria-hidden="true"
        class="absolute inset-0 bg-linear-to-t from-overlay/90 via-overlay/55 to-overlay/15 pointer-events-none">
      </div>

      <div class="relative z-10 flex flex-col gap-16 medium:gap-24 expanded:gap-28">
        <?php if (!empty($badge_label)): ?>
          <div>
            <span class="badge badge--glass">
              <span class="label"><?= esc_html($badge_label) ?></span>
            </span>
          </div>
        <?php endif; ?>

        <!-- CONTENT -->
        <div class="flex flex-col gap-6">

          <!-- TITLE AND SUBTITLE -->
          <div class="flex flex-col gap-2 max-w-2xl">
            <h2 class="font-serif text-on-overlay leading-tight">
              <?= esc_html($title) ?>
            </h2>

            <?php if (!empty($subtitle)): ?>
              <p class="text-sm medium:text-base text-on-overlay/85 leading-relaxed">
                <?= esc_html($subtitle) ?>
              </p>
            <?php endif; ?>
          </div>

          <!-- GRID -->
          <div class="grid gap-4 medium:gap-6 medium:grid-cols-2 large:grid-cols-4">
            <?php foreach ($highlights as $i => $highlight): ?>
              <?php Helpers::component('cards/card-value-proposition', [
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