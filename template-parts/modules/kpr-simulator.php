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
      class="p-4 medium:p-6 bg-surface-container-lowest border border-outline-variant/40 shadow-sm rounded-4xl flex flex-col expanded:flex-row">

      <!-- INPUT -->
      <div
        class="w-full p-4 medium:p-6 border border-outline-variant flex flex-col gap-6 expanded:max-w-80 rounded-2xl">
        <h3 class="text-xl"><?= esc_html(__('Isi Rencana KPR', 'karsa_start')) ?></h3>

        <form @submit.prevent class="w-full flex flex-col gap-6">
          <!-- PRICE -->
          <div class="group flex flex-row items-center justify-between gap-2">
            <label for="price" class="font-medium text-sm">
              <?= esc_html__('Harga properti', 'karsa_start') ?>
            </label>

            <div
              class="<?= esc_attr($input_wrapper_class) ?>">
              <span
                class="inline-flex py-1.5 px-3 font-medium text-sm text-on-surface-variant">
                Rp
              </span>
              <input
                id="price"
                type="text"
                inputmode="numeric"
                class="<?= esc_attr($input_text_class) ?> text-right"
                :value="formattedPrice"
                @input="onPriceInput($event)">
            </div>
          </div>

          <div class="border-b border-b-outline-variant/60"></div>

          <!-- DP -->
          <div class="flex flex-col gap-4">
            <!-- INPUT NUMBER -->
            <div class="group flex flex-row items-center justify-between gap-2">

              <label for="dp" class="font-medium text-sm">
                <?= esc_html__('Uang muka / DP (%)', 'karsa_start') ?>
              </label>

              <div
                class="w-24 <?= esc_attr($input_wrapper_class) ?>">
                <input
                  id="dp"
                  type="number"
                  x-model.number="dpPercent"
                  class="<?= esc_attr($input_number_class) ?> text-center">
                <span
                  class="inline-flex py-1.5 px-3 font-medium text-sm text-on-surface-variant">
                  %
                </span>
              </div>

            </div>

            <!-- SLIDER -->
            <div class="flex flex-col gap-4">
              <input
                type="range"
                id="dpSlider"
                name="spSlider"
                min="5"
                max="90"
                step="5"
                class="w-full accent-primary cursor-pointer"
                x-model.number="dpPercent">

              <div class="flex items-center justify-between">
                <span class="font-medium text-xs text-on-surface-variant/60">5%</span>
                <span x-text="formatRupiah(dpAmount)" class="font-medium text-sm text-primary tabular-nums">
                </span>
                <span class="font-medium text-xs text-on-surface-variant/60">90%</span>
              </div>
            </div>
          </div>

          <div class="border-b border-b-outline-variant/60"></div>

          <!-- INSTALLMENT PERIOD -->
          <div class="flex flex-col gap-4">
            <div class="group flex flex-row items-center justify-between gap-4">
              <label for="period" class="font-medium text-sm">
                <?= esc_html__('Jangka waktu KPR', 'karsa_start') ?>
              </label>

              <div
                class="w-32 <?= esc_attr($input_wrapper_class) ?>">
                <input
                  id="period"
                  type="number"
                  min="5"
                  max="30"
                  x-model.number="tenor"
                  class="<?= esc_attr($input_number_class) ?> text-center">
                <span
                  class="inline-flex py-1.5 px-3 font-medium text-sm text-on-surface-variant select-none">
                  <?= esc_html__('Tahun', 'karsa_start') ?>
                </span>
              </div>

            </div>

            <!-- QUICK PRESETS -->
            <div class="flex flex-wrap gap-3">
              <template x-for="year in [10, 15, 20, 25]" :key="year">
                <button
                  type="button"
                  @click="tenor = year"
                  x-text=" year + ' Tahun'"
                  :aria-pressed="(tenor === year).toString()"
                  :class="tenor === year 
                  ? 'bg-primary text-on-primary border-primary' 
                  : 'bg-surface-container text-on-surface-variant border-outline-variant/60 hover:text-on-surface hover:border-outline'"
                  class="py-1 px-2 rounded-lg border font-medium text-xs tabular-nums transition-colors cursor-pointer ">
                </button>
              </template>
            </div>
          </div>

          <div class="border-b border-b-outline-variant/60"></div>

          <!-- INTEREST TERM -->
          <div class="flex flex-col gap-4">
            <div class="group flex flex-col gap-2">

              <div class="flex gap-2 flex-col">
                <span for="term" class="font-medium text-sm">
                  <?= esc_html__('Skema bunga KPR', 'karsa_start') ?>
                </span>

                <div
                  class="flex gap-2">
                  <button
                    type="button"
                    @click="isFixed = true"
                    :aria-pressed="isFixed.toString()"
                    :class="isFixed ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container text-on-surface-variant border-outline-variant/60 hover:text-on-surface hover:border-outline'"
                    class="py-1 px-2 rounded-lg border font-medium text-xs tabular-nums transition-colors cursor-pointer">
                    <?= esc_html__('Fix', 'karsa_start') ?>
                  </button>

                  <button
                    type="button"
                    @click="isFixed = false"
                    :aria-pressed="(!isFixed).toString()"
                    :class="!isFixed ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container text-on-surface-variant border-outline-variant/60 hover:text-on-surface hover:border-outline'"
                    class="py-1 px-2 rounded-lg border font-medium text-xs tabular-nums transition-colors cursor-pointer">
                    <?= esc_html__('Berjenjang', 'karsa_start') ?>
                  </button>
                </div>
              </div>

              <div x-show="isFixed" class="flex items-center justify-between">
                <label for="fixedRate" class="font-medium text-sm">
                  <?= esc_html__('Suku bunga / tahun', 'karsa_start') ?>
                </label>

                <div
                  class="w-24 <?= esc_attr($input_wrapper_class) ?>">
                  <input
                    id="fixedRate"
                    type="number"
                    min="0"
                    max="30"
                    step="0.1"
                    x-model.number="fixedRate"
                    class="<?= esc_attr($input_number_class) ?> text-center">
                  <span class="inline-flex py-1.5 px-3 font-medium text-sm select-none">
                    %
                  </span>
                </div>
              </div>

              <div x-show="!isFixed"></div>
            </div>





          </div>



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