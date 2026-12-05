<?php
/**
 * Module: KPR Simulator
 * @package KarsaStart
 */

use KarsaStart\Core\Helpers;

$wrapper_class = $args['wrapper_class'] ?? 'bg-surface';
$units = $args['items'] ?? [];

$input_wrapper_class = 'bg-surface-container flex items-center border border-outline-variant/60 rounded-lg overflow-hidden group-hover:border-outline focus-within:border-primary';
$input_text_class = 'bg-surface-container-lowest py-1.5 px-3 w-full outline-none font-medium text-sm tabular-nums';
$input_number_class = '[appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none bg-surface-container-lowest py-1.5 px-3 w-full outline-none font-medium text-sm tabular-nums';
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
      class="p-4 medium:p-6 bg-surface-container-lowest border border-outline-variant/40 shadow-sm rounded-4xl flex flex-col expanded:flex-row gap-4 medium:gap-6">

      <!-- INPUT -->
      <div
        class="w-full p-4 medium:p-6 border border-outline-variant flex flex-col gap-6 expanded:max-w-88 rounded-2xl">
        <h3 class="text-xl"><?= esc_html(__('Isi Rencana KPR', 'karsa_start')) ?></h3>

        <form @submit.prevent class="w-full flex flex-col gap-6">

          <!-- PRICE AND DP -->
          <div class="flex flex-col gap-4">

            <span class="font-semibold uppercase tracking-wider text-2xs text-primary">
              <?= esc_html__('Harga dan Uang Muka', 'karsa_start') ?>
            </span>

            <div class="flex flex-col gap-6">
              <!-- PRICE -->
              <div class="group input-group">
                <label for="price" class="input-group__label">
                  <?= esc_html__('Harga properti', 'karsa_start') ?>
                </label>

                <div class="input-wrapper max-w-48">
                  <span class="input-wrapper__label">
                    Rp
                  </span>
                  <input
                    id="price"
                    type="text"
                    inputmode="numeric"
                    class="input-text text-right"
                    :value="formattedPrice"
                    @input="onPriceInput($event)">
                </div>
              </div>

              <!-- DP -->
              <div class="flex flex-col gap-2">
                <!-- INPUT NUMBER -->
                <div class="group input-group">

                  <label for="dp" class="input-group__label">
                    <?= esc_html__('Uang muka / DP (%)', 'karsa_start') ?>
                  </label>

                  <div
                    class="input-wrapper w-24">
                    <input
                      id="dp"
                      type="number"
                      x-model.number="dpPercent"
                      class="input-number text-center">
                    <span
                      class="input-wrapper__label">
                      %
                    </span>
                  </div>

                </div>

                <!-- SLIDER -->
                <div class="flex flex-col gap-2">
                  <input
                    type="range"
                    id="dpSlider"
                    name="spSlider"
                    min="5"
                    max="90"
                    step="5"
                    class="input-slider"
                    x-model.number="dpPercent">

                  <div class="flex items-center justify-between font-medium text-xs text-on-surface-variant/60">
                    <span>5%</span>
                    <span x-text="formatRupiah(dpAmount)" class="font-medium text-sm text-on-surface tabular-nums">
                    </span>
                    <span>90%</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="border-b border-b-outline-variant/60"></div>

          <!-- SCHEME AND PRIODE -->
          <div class="flex flex-col gap-4">
            <span class="font-semibold uppercase tracking-wider text-2xs text-primary">
              <?= esc_html__('Skema bunga dan Tenor Cicilan', 'karsa_start') ?>
            </span>

            <div class="flex flex-col gap-6">
              <!-- SCHEME -->
              <div class="input-group flex-wrap">
                <span for="term" class="input-group__label">
                  <?= esc_html__('Skema bunga KPR', 'karsa_start') ?>
                </span>

                <div class="flex flex-wrap gap-2">
                  <button
                    type="button"
                    @click="scheme = 'fixed'"
                    :aria-pressed="isFixed.toString()"
                    :class="scheme === 'fixed' ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-low text-on-surface border-outline-variant/60 hover:text-on-surface hover:border-outline'"
                    class="py-1 px-2 rounded-lg border text-xs tabular-nums transition-colors cursor-pointer">
                    <?= esc_html__('Fix', 'karsa_start') ?>
                  </button>

                  <button
                    type="button"
                    @click="scheme = 'fixFloating'"
                    :aria-pressed="(!isFixed).toString()"
                    :class="scheme === 'fixFloating' ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-low text-on-surface border-outline-variant/60 hover:text-on-surface hover:border-outline'"
                    class="py-1 px-2 rounded-lg border text-xs tabular-nums transition-colors cursor-pointer">
                    <?= esc_html__('Fix dengan floating', 'karsa_start') ?>
                  </button>

                  <button
                    type="button"
                    @click="scheme = 'tiered'"
                    :aria-pressed="(!isFixed).toString()"
                    :class="scheme === 'tiered' ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-low text-on-surface border-outline-variant/60 hover:text-on-surface hover:border-outline'"
                    class="py-1 px-2 rounded-lg border text-xs tabular-nums transition-colors cursor-pointer">
                    <?= esc_html__('Berjenjang', 'karsa_start') ?>
                  </button>
                </div>
              </div>

              <div>
                <!-- IS FIXED -->
                <div x-show="scheme === 'fixed'" class="flex flex-col gap-2">
                  <div class="group input-group">
                    <label for="fixedRate" class="input-group__label">
                      <?= esc_html__('Bunga fix / tahun', 'karsa_start') ?>
                    </label>

                    <div class="input-wrapper w-24">
                      <input
                        id="fixedRate"
                        type="number"
                        min="0"
                        max="30"
                        step="0.1"
                        x-model.number="fixed.rate"
                        class="input-number text-center">
                      <span class="input-wrapper__label">
                        %
                      </span>
                    </div>
                  </div>
                </div>
                <!-- IS FIX WITH FLOATING  -->
                <!-- IS TIERED -->
              </div>

              <!-- PERIOD -->
              <div class="flex flex-col gap-2">
                <!-- INPUT -->
                <div class="group input-group">

                  <label for="period" class="input-group__label">
                    <?= esc_html__('Tenor KPR', 'karsa_start') ?>
                  </label>

                  <div
                    class="input-wrapper w-32">
                    <input
                      id="period"
                      type="number"
                      x-model.number="period"
                      class="input-number text-center">
                    <span
                      class="input-wrapper__label">
                      Tahun
                    </span>
                  </div>

                </div>
                <!-- SLIDER -->
                <div class="flex flex-col gap-2">
                  <input
                    type="range"
                    id="periodSlider"
                    name="periodSlider"
                    min="5"
                    max="30"
                    step="5"
                    class="input-slider"
                    x-model.number="period">
                </div>
              </div>
            </div>
          </div>

          <div class="border-b border-b-outline-variant/60"></div>

          <button class="btn btn--primary">
            <span class="label">Hitung Cicilan</span>
          </button>

        </form>
      </div>

      <!-- OUTPUT -->
      <div class="flex-1 p-4 medium:p-6 rounded-2xl">
        <h3 class="text-xl text-on-surface text-center">
          <?= esc_html(__('Hasil Angsuran/Bulan', 'karsa_start')) ?>
        </h3>
      </div>

    </div>

  </div>
</section>

<script>
  function kprSimulator(config = {}) {
    return {
      price: 100_000_000,
      dpPercent: 10,
      period: 15,
      isFixed: true,
      scheme: 'fixed',
      fixed: {
        rate: 10
      },
      fixFloating: {
        rate: 5,
        years: 5,
        floatingRate: 12
      },
      tiered: {
        steps: [
          { rate: 3.5, years: 5 },
          { rate: 8, years: 5 },
          { rate: 12, years: 5 }
        ]
      },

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