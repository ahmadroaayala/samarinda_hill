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
  class="py-12 md:py-16 <?= esc_attr($wrapper_class); ?>"
  x-data="kprSimulator()">
  <div class="container flex flex-col gap-6">

    <?php Helpers::component('showcase-header', [
      'title' => __('Simulasikan KPR', 'karsa_start'),
      'subtitle' => __('Cek estimasi pembiayaan kredit rumah dengan kalkulator KPR.', 'karsa_start')
    ]) ?>

    <div class="p-4 bg-surface-bright border border-outline-variant shadow-sm rounded-2xl overflow-hidden">

      <!-- INPUT -->
      <div class="flex flex-col gap-4">
        <h3 class=""><?= esc_html(__('Isi Rencana KPR', 'karsa_start')) ?></h3>

        <form class="flex flex-col gap-4 rounded-2xl">
          <!-- PRICE -->
          <!-- ASK USER IS PREDEFINED PRICE FORM OUR UNIT OR USER-DEFINED PRICE -->
          <div class="group flex flex-col xs:flex-row xs:items-center xs:justify-between gap-2 xs:gap-0">
            <label for="price" class="text-sm text-on-surface">
              <?= esc_html__('Harga Properti', 'karsa_start') ?>
            </label>
            <div
              class="border border-outline-variant group-hover:border-primary/60 rounded-lg overflow-hidden flex">
              <span
                class="flex items-center py-2 px-4 bg-surface-container font-semibold text-on-surface text-sm">Rp</span>
              <input
                id="price"
                type="text"
                inputmode="numeric"
                class="w-full py-2 px-4 focus:outline-none text-sm text-on-surface text-right"
                :value="formattedPrice"
                @input="onPriceInput($event)">
            </div>
          </div>

          <!-- DP -->
          <div class="group flex flex-col gap-4">
            <!-- DP: INPUT (PERCENTAGE) -->
            <div class="flex flex-col gap-2">
              <label for="dp" class="text-sm text-on-surface">
                <?= esc_html__('Uang Muka / DP (%)', 'karsa_start') ?>
              </label>

              <div class="flex flex-wrap gap-2">
                <div
                  class="border border-outline-variant group-hover:border-primary/60 text-sm rounded-lg overflow-hidden flex">
                  <input
                    id="dp"
                    type="number"
                    min="0"
                    max="90"
                    step="1"
                    x-model.number="dpPercent"
                    class="w-full py-2 px-4 focus:outline-none">
                  <span
                    class="flex items-center py-2 px-4 bg-surface-container font-semibold text-on-surface text-sm">%</span>
                </div>

                <div
                  class="border border-outline-variant group-hover:border-primary/60 rounded-lg overflow-hidden flex">
                  <span
                    class="flex items-center py-2 px-4 bg-surface-container font-semibold text-on-surface text-sm">Rp</span>
                  <input
                    id="price"
                    type="text"
                    inputmode="numeric"
                    class="w-full py-2 px-4 focus:outline-none text-sm text-on-surface text-right"
                    :value="formattedPrice"
                    @input="onPriceInput($event)">
                </div>
              </div>

            </div>
            <!-- DP: SLIDER (PERCENTAGE) -->
            <input
              type="range"
              min="0"
              max="90"
              step="5"
              x-model.number="dpPercent"
              aria-label="<?= esc_attr__('Slider persentase uang muka', 'karsa_start') ?>"
              class="w-full accent-primary cursor-pointer">

            <div class="flex justify-between text-xs text-on-surface-subtle tabular-nums">
              <span>0%</span>
              <span x-text="'Nominal DP: ' + formatRupiah(dpAmount)"></span>
              <span>90%</span>
            </div>
          </div>

          <!-- INSTALLMENT PRIODE -->
          <div class="flex flex-col gap-2">
            <div class="flex items-center justify-between">
              <span class="text-xs font-medium text-on-surface">
                <?= esc_html__('Jangka Waktu Cicilan (Tenor)', 'karsa_start') ?>
              </span>
              <span class="text-xs font-medium text-primary" x-text="tenor + ' Tahun'"></span>
            </div>

            <div class="grid grid-cols-4 gap-2">
              <template x-for="year in [10, 15, 20, 25]" :key="year">
                <button
                  type="button"
                  @click="tenor = year"
                  :class="tenor === year ? 'btn--neutral-inverse' : 'btn--neutral btn--outline'"
                  class="btn btn--sm w-full">
                  <span class="label" x-text="year + ' Thn'"></span>
                </button>
              </template>
            </div>
          </div>

          <!-- INTEREST TERM -->
          <!-- ASK IF FIXED UNTIL END OF INTALLMENT PRIODE -->
          <!-- IF FALSE: ASK HOW MUCH STEP THE INTEREST TERM, THEN FOR EACH STEP ASK INTEREST AND DURATION -->
        </form>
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