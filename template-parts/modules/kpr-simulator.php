<?php
/**
 * Module: KPR Simulator
 * @package KarsaStart
 */

use KarsaStart\Core\Helpers;

$wrapper_class = $args['wrapper_class'] ?? 'bg-surface';
$units = $args['items'] ?? [];
?>

<section class="py-12 md:py-16 <?= esc_attr($wrapper_class); ?>">
  <div class="container flex flex-col gap-6">

    <?php Helpers::component('showcase-header', [
      'title' => __('Simulasikan KPR', 'karsa_start'),
      'subtitle' => __('Cek estimasi pembiayaan kredit rumah dengan kalkulator KPR.', 'karsa_start')
    ]) ?>

    <div class="p-4 bg-surface-bright border border-outline-variant shadow-sm rounded-2xl overflow-hidden">
      <div>
        <h3><?= esc_html(__('Isi Rencana KPR', 'karsa_start')) ?></h3>

        <form action="">

          <!-- PRICE -->
          <div class="flex flex-col gap-1">
            <label for="price"><?= esc_html(__('Harga Rumah', 'karsa_start')) ?></label>
            <div class="flex items-center">
              <span>Rp</span>
              <input type="text" name="price" id="price">
            </div>
          </div>

          <!-- DP -->

        </form>
      </div>

    </div>

  </div>
</section>