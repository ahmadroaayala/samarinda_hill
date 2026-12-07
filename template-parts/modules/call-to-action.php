<?php
/**
 * Module: Call to Action
 * @package KarsaStart
 */

use KarsaStart\Core\Helpers;

$cta_image_url = $args['thumbnail_url'] ?? Helpers::get_image_placeholder_url('fallback-2-undraw');
$whatsapp_url = 'https://wa.me/6281200000000?text=' . rawurlencode(__('Halo, saya ingin menjadwalkan kunjungan ke Marketing Gallery.', 'karsa_start'));
$maps_url = $args['maps_url'] ?? '#';
?>

<section class="py-16 medium:py-20 bg-primary-container text-on-primary-container">
  <div class="container grid gap-16 medium:gap-6 medium:grid-cols-[1fr_1fr] expanded:items-center">

    <div class="flex flex-col gap-6">
      <div class="flex flex-col gap-4">
        <div class="flex flex-col gap-1 expanded:gap-2">
          <h2>Survei Lokasi & Konsultasikan Rencana KPR Anda</h2>
          <p>Kunjungi Marketing Gallery untuk melihat unit contoh secara langsung dan dapatkan simulasi KPR sesuai
            kebutuhan
            Anda.</p>
        </div>

        <div class="flex flex-col expanded:flex-row expanded:flex-wrap gap-3">
          <a href="#" class="btn btn--primary">
            <i class="icon" data-lucide="calendar-plus"></i>
            <span class="label">Jadwalkan Kunjungan</span>
          </a>
          <a href="#" class="btn btn--primary btn--inverse">
            <i class="icon" data-lucide="map"></i>
            <span class="label">Lokasi Marketing Gallery</span>
          </a>
        </div>
      </div>

      <div class="flex gap-3 flex-col ">
        <div class="flex gap-3 items-center">
          <i class="size-5 text-on-primary-container" data-lucide="clock"></i>
          <div class="flex flex-col">
            <span class="font-semibold text-sm text-on-primary-container">
              <?= esc_html__('Jam Operasional', 'karsa_start') ?>
            </span>
            <span class="text-sm text-on-primary-container/80">
              <?= esc_html__('Setiap hari, 09.00 – 17.00 WITA', 'karsa_start') ?>
            </span>
          </div>
        </div>

        <div class="flex gap-3 items-center">
          <i class="size-5 text-on-primary-container" data-lucide="building-2"></i>
          <div class="flex flex-col">
            <span class="font-semibold text-sm text-on-primary-container">
              <?= esc_html__('Lokasi Gallery', 'karsa_start') ?>
            </span>
            <span class="text-sm text-on-primary-container/80">
              <?= esc_html__('Jl. Poros Utama Kav. 12, Samarinda', 'karsa_start') ?>
            </span>
          </div>
        </div>
      </div>
    </div>

    <?php if ($cta_image_url !== ''): ?>

      <div
        class="relative h-full min-h-64 bg-surface-container rounded-2xl overflow-hidden">
        <img
          src="<?= esc_url($cta_image_url) ?>"
          alt="<?= esc_attr__('Marketing Gallery dan Rumah Contoh', 'karsa_start') ?>"
          loading="lazy"
          class="w-full h-full object-cover">
      </div>

    <?php endif; ?>

  </div>
</section>