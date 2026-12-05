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
      class=" p-4 medium:p-6 bg-surface-container-lowest border border-outline-variant/40 shadow-sm rounded-4xl flex flex-col expanded:flex-row gap-4 medium:gap-6">

      <!-- INPUT -->
      <div
        class="expanded:sticky expanded:top-20 self-start w-full p-4 medium:p-6 border border-outline-variant flex flex-col gap-6 expanded:max-w-88 rounded-2xl">
        <h3 class="text-xl text-center"><?= esc_html(__('Isi Rencana KPR', 'karsa_start')) ?></h3>

        <form @submit.prevent class="w-full flex flex-col gap-6">

          <!-- PRICE AND DP -->
          <div class="flex flex-col gap-2">

            <span class="font-semibold uppercase tracking-wider text-2xs text-primary">
              <?= esc_html__('Harga dan Uang Muka', 'karsa_start') ?>
            </span>

            <div class="flex flex-col gap-4">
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

                  <div class="input-wrapper w-24">
                    <input
                      id="dp"
                      type="number"
                      x-model.number="dpPercent"
                      class="input-number text-center">
                    <span class="input-wrapper__label">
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
          <div class="flex flex-col gap-2">
            <span class="font-semibold uppercase tracking-wider text-2xs text-primary">
              <?= esc_html__('Skema bunga dan Tenor Cicilan', 'karsa_start') ?>
            </span>

            <div class="flex flex-col gap-4">
              <!-- SCHEME -->
              <div class="input-group flex-wrap">
                <span class="input-group__label">
                  <?= esc_html__('Skema bunga KPR', 'karsa_start') ?>
                </span>

                <div class="flex flex-wrap gap-2">
                  <button
                    type="button"
                    @click="scheme = 'fixed'"
                    :aria-pressed="(scheme === 'fixed').toString()"
                    :class="scheme === 'fixed' ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-low text-on-surface border-outline-variant/60 hover:text-on-surface hover:border-outline'"
                    class="py-1 px-2 rounded-lg border text-xs tabular-nums transition-colors cursor-pointer">
                    <?= esc_html__('Fix', 'karsa_start') ?>
                  </button>

                  <button
                    type="button"
                    @click="scheme = 'fixFloating'"
                    :aria-pressed="(scheme === 'fixFloating').toString()"
                    :class="scheme === 'fixFloating' ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-low text-on-surface border-outline-variant/60 hover:text-on-surface hover:border-outline'"
                    class="py-1 px-2 rounded-lg border text-xs tabular-nums transition-colors cursor-pointer">
                    <?= esc_html__('Fix dengan floating', 'karsa_start') ?>
                  </button>

                  <button
                    type="button"
                    @click="scheme = 'tiered'"
                    :aria-pressed="(scheme === 'tiered').toString()"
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
                <!-- IS FIX WITH FLOATING -->
                <!-- IS TIERED -->
              </div>

              <!-- PERIOD -->
              <div class="flex flex-col gap-2">
                <!-- INPUT -->
                <div class="group input-group">

                  <label for="period" class="input-group__label">
                    <?= esc_html__('Tenor KPR', 'karsa_start') ?>
                  </label>

                  <div class="input-wrapper w-32">
                    <input
                      id="period"
                      type="number"
                      x-model.number="period"
                      class="input-number text-center">
                    <span class="input-wrapper__label">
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

        </form>
      </div>
      <!-- END INPUT -->

      <!-- OUTPUT -->

      <div class="w-full pt-4 medium:pt-6 flex flex-col gap-6">
        <h3 class="text-xl text-center">
          <?= esc_html(__('Hasil Simulasi', 'karsa_start')) ?>
        </h3>

        <!-- Review -->
        <div
          class="border border-outline-variant p-4 medium:p-6 flex flex-col gap-3 rounded-2xl">
          <h4 class="text-base">
            <?= esc_html__('Ringkasan pembiayaan', 'karsa_start') ?>
          </h4>

          <ul class="flex flex-col gap-1 text-sm">
            <!-- Price -->
            <li class="flex items-center justify-between gap-2">
              <span class="text-on-surface-variant truncate">
                <?= esc_html__('Harga properti', 'karsa_start') ?>
              </span>
              <span class="font-medium text-on-surface tabular-nums" x-text="formatRupiah(price)">
              </span>
            </li>
            <!-- DP -->
            <li class="flex items-center justify-between gap-2">
              <span class="text-on-surface-variant truncate">
                <?= esc_html__('Uang muka / DP', 'karsa_start') ?>
                <span class="text-xs" x-text="'(' + dpPercent + '%)'"></span>
              </span>

              <span class="shrink-0 font-medium text-on-surface tabular-nums"
                x-text="'- ' + formatRupiah(dpAmount)"></span>
            </li>
            <!-- Principal -->
            <li class="flex items-center justify-between gap-2">
              <span class="text-on-surface-variant truncate">
                <?= esc_html__('Pokok Pinjaman', 'karsa_start') ?>
              </span>

              <span class="shrink-0 font-medium text-on-surface tabular-nums"
                x-text="formatRupiah(principalAmount)"></span>
            </li>
            <!-- Period -->
            <li class="flex items-center justify-between gap-2">
              <span class="text-on-surface-variant truncate">
                <?= esc_html(__('Jangka waktu cicilan', 'karsa_start')) ?>
              </span>
              <span
                class="shrink-0 font-medium text-on-surface text-right tabular-nums"
                x-text="`${period} tahun (${period * 12} bulan)`">
              </span>
            </li>
            <!-- Scheme -->
            <li class="flex items-center justify-between gap-2">
              <span
                class="text-on-surface-variant truncate">
                <?= esc_html(__('Skema suku bunga', 'karsa_start')) ?>
              </span>
              <span class="shrink-0 font-medium text-on-surface tabular-nums" x-text="schemeLabel"></span>
            </li>
          </ul>

          <div class="flex items-center justify-between gap-2 pt-3 border-t border-outline-variant/60 text-sm">
            <span class=" font-medium text-on-surface">
              <?= esc_html(__('Total pinjaman', 'karsa_start')); ?>
            </span>
            <span
              class="shrink-0 font-semibold text-primary tabular-nums"
              x-text="formatRupiah(totalLoan)"></span>
          </div>

        </div>

        <!-- Installment -->
        <div class="bg-primary-container p-4 medium:p-6 flex flex-col gap-3 rounded-2xl">
          <h4 class="text-base text-on-primary-container">
            <?= esc_html__('Simulasi cicilan', 'karsa_start') ?>
          </h4>


          <ul x-show="scheme === 'fixed'">
            <li class="flex gap-3 items-center">
              <span aria-hidden="true" class="size-1.5 rounded-full bg-on-primary-container shrink-0"></span>
              <div class="flex-1 flex gap-2 items-center justify-between">
                <div class="flex flex-col ">
                  <p class="text-xs text-on-primary-container/60">
                    <?= esc_html(__('Tahun 1 s/d tahun ke ', 'karsa_start')) ?>
                    <span x-text="period"></span>
                  </p>
                  <p class="font-medium text-sm text-on-primary-container/80">
                    <?= esc_html(__('Bunga', 'karsa_start')) ?>
                    <span x-text="fixed.rate + '%'"></span>
                  </p>
                </div>
                <span
                  x-text="formatRupiah(totalLoan/(period * 12))"
                  class="font-semibold text-sm text-on-primary-container tabular-nums"></span>
              </div>
            </li>
          </ul>

          <!-- Fix with floating -->
          <div x-show="scheme === 'fixFloating'">
            fix floation
          </div>

          <!-- Tiered -->
          <div x-show="scheme === 'tiered'">
            tiered
          </div>
        </div>

        <!-- First payment estimation -->
        <div
          class="border border-outline-variant p-4 medium:p-6 flex flex-col gap-3 rounded-2xl">
          <h4 class="text-base">
            <?= esc_html__('Estimasi pembayaran cicilan pertama', 'karsa_start') ?>
          </h4>

          <ul class="flex flex-col gap-2">
            <li class="flex gap-3 items-center">
              <span aria-hidden="true" class="size-1 rounded-full bg-on-surface shrink-0"></span>
              <div class="flex-1 flex gap-2 items-center justify-between">
                <p class="text-sm text-on-surface-variant">
                  <?= esc_html(__('Uang muka', 'karsa_start')) ?>
                </p>
                <span
                  x-text="formatRupiah(dpAmount)"
                  class="font-medium text-sm text-on-surface tabular-nums"></span>
              </div>
            </li>

            <li class="flex gap-3 items-center">
              <span aria-hidden="true" class="size-1 rounded-full bg-on-surface shrink-0"></span>
              <div class="flex-1 flex gap-2 items-center justify-between">
                <p class="text-sm text-on-surface-variant">
                  <?= esc_html(__('Cicilan pertama', 'karsa_start')) ?>
                </p>
                <span
                  x-text="formatRupiah(totalLoan/(period * 12))"
                  class="font-medium text-sm text-on-surface tabular-nums"></span>
              </div>
            </li>

            <li class="flex gap-3 items-center">
              <span aria-hidden="true" class="size-1 rounded-full bg-on-surface shrink-0"></span>
              <div class="flex-1 flex gap-2 items-center justify-between">
                <p class="text-sm text-on-surface-variant">
                  <?= esc_html(__('Estimasi biaya lainnya', 'karsa_start')) ?>
                </p>
                <span
                  x-text="formatRupiah(totalLoan*(fixed.rate/100))"
                  class="font-medium text-sm text-on-surface tabular-nums"></span>
              </div>
            </li>
          </ul>

          <div class="flex items-center justify-between gap-2 pt-3 border-t border-outline-variant/60 text-sm">
            <span class="font-medium text-on-surface">
              <?= esc_html(__('Estimasi pembayaran pertama', 'karsa_start')); ?>
            </span>
            <span
              class="shrink-0 font-semibold text-primary tabular-nums"
              x-text="formatRupiah(dpAmount+(totalLoan/(period * 12))+(totalLoan*(fixed.rate/100)))"></span>
          </div>
        </div>

      </div>

      <!-- END OUTPUT -->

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

      get schemeLabel() {
        if (this.scheme === 'fixed') {
          return `Fix ${this.fixed.rate}% / tahun`;
        }

        if (this.scheme === 'fixFloating') {
          const fixYears = Math.min(Math.max(1, Number(this.fixFloating.years) || 1), this.period);
          return `Fix ${this.fixFloating.rate}% (${fixYears} tahun) + Floating ${this.fixFloating.floatingRate}%`;
        }

        if (this.scheme === 'tiered') {
          return `Berjenjang (${this.tiered.steps.length} tahap)`;
        }

        return '-';
      },

      // DP
      get dpAmount() {
        return Math.round(this.price * (Math.min(100, Math.max(0, this.dpPercent)) / 100));
      },

      // Installment
      get principalAmount() {
        return this.price - this.dpAmount;
      },

      // Total Loan
      get totalLoan() {
        return this.principalAmount + (this.principalAmount * (this.fixed.rate / 100));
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