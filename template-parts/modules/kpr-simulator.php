<?php
/**
 * Module: KPR Simulator
 * @package KarsaStart
 */

use KarsaStart\Core\Helpers;

$wrapper_class = $args['wrapper_class'] ?? 'bg-surface';
$units = $args['items'] ?? [];
?>

<section
  class="py-12 medium:py-16 expanded:py-20 <?= esc_attr($wrapper_class); ?>"
  x-data="kprSimulator()">
  <div class="container flex flex-col gap-6">

    <?php Helpers::component('showcase-header', [
      'title' => __('Simulasikan KPR', 'karsa_start'),
      'subtitle' => __('Cek estimasi pembiayaan kredit rumah dengan kalkulator KPR.', 'karsa_start')
    ]) ?>

    <div
      class="p-4 medium:p-6 bg-surface-container-lowest border border-outline-variant/40 shadow-sm rounded-4xl flex flex-col expanded:flex-row gap-6">

      <!-- INPUT -->
      <div
        class="p-4 medium:p-6 bg-surface-container flex flex-col gap-4 w-full expanded:max-w-88 rounded-2xl">
        <h3 class="text-xl"><?= esc_html(__('Isi Rencana KPR', 'karsa_start')) ?></h3>

        <form @submit.prevent class="flex flex-col gap-4">
          <!-- PRICE -->
          <div class="flex flex-col gap-2">
            <label for="price" class="text-sm  text-on-surface">
              <?= esc_html__('Harga Properti', 'karsa_start') ?>
            </label>

            <div
              class="flex rounded-lg overflow-hidden bg-surface-container-lowest border border-outline-variant hover:border-outline focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20 transition-colors">
              <span
                class="flex items-center px-4 py-2 bg-surface-container-low border-r border-outline-variant/60 font-semibold text-on-surface-variant text-xs select-none">
                Rp
              </span>
              <input
                id="price"
                type="text"
                inputmode="numeric"
                class="w-full px-4 py-2 bg-transparent focus:outline-none text-sm text-on-surface text-right tabular-nums"
                :value="formattedPrice"
                @input="onPriceInput($event)">
            </div>
          </div>

          <!-- DP -->
          <!-- INSTALLMENT PERIOD -->
          <!-- INTEREST TERM -->
        </form>
      </div>

      <!-- OUTPUT -->
      <div class="flex-1 p-4 medium:p-6 rounded-2xl">
        <h3 class="text-xl text-on-surface"><?= esc_html(__('Hasil Simulasi KPR', 'karsa_start')) ?></h3>
      </div>

    </div>

  </div>
</section>

<script>
  function kprSimulator(config = {}) {
    return {
      price: 100_000_000,
      dpPercent: 10,
      tenor: 15,
      isFixed: true,
      fixedRate: 6.5,
      stepCount: 2,
      steps: [
        { rate: 4.5, years: 3 },
        { rate: 10.5, years: 12 },
      ],

      // PRICE
      get formattedPrice() {
        return this.price > 0 ? new Intl.NumberFormat('id-ID').format(this.price) : '';
      },

      onPriceInput(event) {
        const digits = parseInt(event.target.value.replace(/\D+/g, ''), 10) || 0;
        this.price = digits;
        event.target.value = this.formattedPrice;
      },

      // DP
      get dpAmount() {
        return Math.round(this.price * (Math.min(100, Math.max(0, this.dpPercent)) / 100));
      },

      // Format
      formatRupiah(val) {
        return new Intl.NumberFormat('id-ID', {
          style: 'currency',
          currency: 'IDR',
          maximumFractionDigits: 0,
        }).format(Math.round(val || 0));
      },
    }
  }
</script>