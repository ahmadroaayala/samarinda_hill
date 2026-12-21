<?php
/**
 * Module: Call to Action
 * @package KarsaStart
 */

$wa_message = $args['wa_message'] ?? __('Halo, saya ingin menjadwalkan kunjungan ke Marketing Gallery.', 'karsa-start');
$whatsapp_url = $args['whatsapp_url'] ?? ('https://wa.me/6281200000000?text=' . rawurlencode($wa_message));
$maps_url = ($args['maps_url'] ?? '') ?: '#';
$is_maps_ext = str_starts_with($maps_url, 'http');

?>

<section class="py-16 md:py-24 bg-primary-container">
  <div class="container-content">

    <div class="text-center space-y-4 mb-8">
      <h2
        class=" font-bold text-h1 text-on-primary-container">
        <?= esc_html__('Survei Lokasi & Konsultasikan Rencana KPR Anda', 'karsa-start') ?>
      </h2>

      <p class="font-normal text-h5/[1.6] text-on-primary-container/80">
        <?= esc_html__('Kunjungi Marketing Gallery untuk melihat unit contoh secara langsung dan dapatkan simulasi KPR sesuai kebutuhan Anda.', 'karsa-start') ?>
      </p>
    </div>

    <div class="text-center space-y-4 mb-8">
      <div class="flex flex-col sm:flex-row sm:justify-center gap-4">
        <a href="#" class="btn btn--primary self-stretch">
          <span class="label">
            <?= esc_html__('Jadwalkan Kunjungan', 'karsa-start') ?>
          </span>
        </a>

        <a href="#" class="btn btn--primary btn--outline self-stretch">
          <span class="label">
            <?= esc_html__('Petunjuk Arah', 'karsa-start') ?>
          </span>
        </a>
      </div>

      <p class="text-xs text-on-primary-container/80">
        <?= esc_html(__('Tanpa kewajiban booking • Respons cepat via WhatsApp', 'karsa-start')) ?>
      </p>
    </div>

    <div
      class="justify-self-center flex flex-col sm:flex-row items-center gap-y-3 gap-x-6 pt-6 border-t border-primary/20 text-sm">

      <span class="inline-flex items-center gap-2 tabular-nums text-on-primary-container">
        <i data-lucide="clock" aria-hidden="true" class="size-4 shrink-0"></i>
        <span>
          <?= esc_html(__('Setiap hari, 09.00 – 17.00 WITA', 'karsa-start')) ?>
        </span>
      </span>

      <span class="inline-flex items-center gap-2 tabular-nums text-on-primary-container">
        <i data-lucide="building-2" aria-hidden="true" class="size-4 shrink-0"></i>
        <span>
          <?= esc_html(__('Jl. Poros Utama Kav. 12, Samarinda', 'karsa-start')) ?>
        </span>
      </span>

    </div>

  </div>
</section>