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

    <!-- INPUT-OUTPUT CONTAINER -->
    <div
      class="p-4 medium:p-6 bg-surface-container-lowest border border-outline-variant/40 shadow-sm rounded-4xl grid expanded:grid-cols-[auto_1fr] gap-4 medium:gap-6">

      <!-- INPUT -->
      <div
        class="min-w-0 expanded:sticky expanded:top-20 self-start p-4 medium:p-6 border border-outline-variant flex flex-col gap-6 rounded-2xl">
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
                    :value="formatRupiah(price)"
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
                    <input id="dp" type="number" x-model.number="dpPercent" class="input-number text-center">
                    <span class="input-wrapper__label">%</span>
                  </div>
                </div>

                <!-- SLIDER -->
                <div class="flex flex-col gap-2">
                  <input type="range" id="dpSlider" name="spSlider" min="5" max="90" step="5" class="input-slider"
                    x-model.number="dpPercent">

                  <div class="flex items-center justify-between font-medium text-xs text-on-surface-variant/60">
                    <span>5%</span>
                    <span x-text="formatRupiah(dpAmount)"
                      class="font-medium text-sm text-on-surface tabular-nums"></span>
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
            <!-- SCHEME -->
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
                @click="scheme = 'tiered'"
                :aria-pressed="(scheme === 'tiered').toString()"
                :class="scheme === 'tiered' ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-low text-on-surface border-outline-variant/60 hover:text-on-surface hover:border-outline'"
                class="py-1 px-2 rounded-lg border text-xs tabular-nums transition-colors cursor-pointer">
                <?= esc_html__('Berjenjang', 'karsa_start') ?>
              </button>
            </div>

            <div class="flex flex-col gap-4">

              <!-- IS FIXED -->
              <div x-show="scheme === 'fixed'" class="flex flex-col gap-4">
                <div class="group input-group">
                  <label for="fixedRate" class="input-group__label">
                    <?= esc_html__('Bunga fix', 'karsa_start') ?>
                  </label>

                  <div class="input-wrapper w-24">
                    <input
                      id="fixedRate" type="number" min="0" max="30" step="0.1"
                      x-model.number="fixed.rate"
                      class="input-number text-center">
                    <span class="input-wrapper__label">%</span>
                  </div>
                </div>

                <div class="group input-group">
                  <label for="fixedRatePeriod" class="input-group__label">
                    <?= esc_html__('Masa bunga fix', 'karsa_start') ?>
                  </label>
                  <div class="input-wrapper w-32">
                    <input id="fixedRatePeriod" type="number" x-model.number="fixed.years"
                      class="input-number text-center">
                    <span class="input-wrapper__label">Tahun</span>
                  </div>
                </div>

                <div class="group input-group">
                  <label for="floatingRate" class="input-group__label">
                    <?= esc_html__('Bunga floating', 'karsa_start') ?>
                  </label>

                  <div class="input-wrapper w-24">
                    <input
                      id="floatingRate" type="number" min="0" max="30" step="0.1"
                      x-model.number="fixed.floatingRate"
                      class="input-number text-center">
                    <span class="input-wrapper__label">%</span>
                  </div>
                </div>
              </div>

              <!-- IS TIERED -->


              <!-- PERIOD -->
              <div class="flex flex-col gap-2">
                <!-- INPUT -->
                <div class="group input-group">

                  <label for="period" class="input-group__label">
                    <?= esc_html__('Tenor KPR', 'karsa_start') ?>
                  </label>

                  <div class="input-wrapper w-32">
                    <input id="period" type="number" x-model.number="period" class="input-number text-center">
                    <span class="input-wrapper__label">Tahun</span>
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
                    step="1"
                    class="input-slider"
                    x-model.number="period">
                </div>
                <div class="flex items-center justify-between font-medium text-xs text-on-surface-variant/60">
                  <span>5 Tahun</span>
                  <span x-text="period + ' tahun'"
                    class="font-medium text-sm text-on-surface tabular-nums"></span>
                  <span>30 Tahun</span>
                </div>
              </div>


            </div>

          </div>

        </form>
      </div>
      <!-- END INPUT -->

      <!-- OUTPUT -->
      <div class="min-w-0 pt-4 medium:pt-6 flex flex-col gap-6">
        <h3 class="text-xl text-center">
          <?= esc_html(__('Hasil Simulasi', 'karsa_start')) ?>
        </h3>

        <!-- Review -->
        <div class="card-simulation-review">
          <h4 class="text-base">
            <?= esc_html__('Ringkasan pembiayaan', 'karsa_start') ?>
          </h4>

          <ul class="lists">
            <!-- Price -->
            <li class="list">
              <span class="label"><?= esc_html__('Harga properti', 'karsa_start'); ?></span>
              <span class="value" x-text="formatRupiah(price)"></span>
            </li>

            <!-- DP -->
            <li class="list">
              <span class="label">
                <?= esc_html__('Uang muka ', 'karsa_start'); ?>(<span x-text="formatPercent(fixed.rate)"></span>)
              </span>
              <span class="value" x-text="'- ' + formatRupiah(dpAmount)"></span>
            </li>

            <!-- Principal -->
            <li class="list">
              <span class="label"><?= esc_html__('Pokok pinjaman', 'karsa_start') ?></span>
              <span class="value" x-text="formatRupiah(principalAmount)"></span>
            </li>

            <!-- Period -->
            <li class="list">
              <span class="label"><?= esc_html(__('Jangka waktu cicilan', 'karsa_start')) ?></span>
              <span class="value" x-text="`${period} tahun (${totalMonth} bulan)`"></span>
            </li>

            <!-- Scheme -->
            <li class="list">
              <span class="label"><?= esc_html(__('Skema suku bunga', 'karsa_start')) ?></span>
              <span
                x-show="scheme==='fixed'"
                class="value"
                x-text="formatPercent(fixedScheme.rate)+' / tahun'"></span>

              <span
                x-show="scheme==='fixFloating'"
                class="value"
                x-text="
                `Fix ${formatPercent(fixFloatingScheme.fixPeriod.rate)} (${fixFloatingScheme.fixPeriod.years} tahun) + floating ${formatPercent(fixFloatingScheme.floatingPeriod.rate)}`
                "></span>
            </li>
          </ul>

          <div x-show="scheme==='fixed'" class="result">
            <span class=" label"><?= esc_html(__('Total pinjaman', 'karsa_start')); ?></span>
            <span class="value" x-text="formatRupiah(fixedScheme.totalPayment)"></span>
          </div>

          <div x-show="scheme==='fixFloating'" class="result">
            <span class=" label"><?= esc_html(__('Total pinjaman', 'karsa_start')); ?>
            </span>
            <span class="value" x-text="formatRupiah(fixFloatingScheme.totalPayment)"></span>
          </div>

        </div>

        <!-- Installment -->
        <div class="card-installment-review">
          <h4 class="text-base text-on-primary-container">
            <?= esc_html__('Simulasi cicilan', 'karsa_start') ?>
          </h4>

          <ul class="lists" x-show="scheme === 'fixed'">
            <li class="list">
              <div class="info">
                <span class="period">
                  <?= esc_html(__('Tahun 1 s/d tahun ke ', 'karsa_start')) ?><span x-text="period"></span>
                </span>
                <span class="interest">
                  <?= esc_html(__('Bunga ', 'karsa_start')) ?><span x-text="formatPercent(fixed.rate)"></span>
                </span>
              </div>
              <span x-text="formatRupiah(totalLoan/totalMonth)" class="monthly-payment"></span>
            </li>
          </ul>


          <!-- Tiered -->
          <div x-show="scheme === 'tiered'">
            tiered
          </div>
        </div>

        <!-- First payment estimation -->
        <div
          class="card-simulation-review">
          <h4 class="text-base">
            <?= esc_html__('Estimasi pembayaran cicilan pertama', 'karsa_start') ?>
          </h4>

          <ul class="lists">
            <li class="list">
              <span class="label"><?= esc_html(__('Uang muka', 'karsa_start')) ?></span>
              <span x-text="formatRupiah(dpAmount)" class="value"></span>
            </li>

            <li class="list">
              <span class="label">
                <?= esc_html(__('Cicilan pertama', 'karsa_start')) ?>
              </span>
              <span x-text="formatRupiah(totalLoan/(totalMonth))"
                class="value"></span>
            </li>

            <li class="list">
              <span class="label">
                <?= esc_html(__('Estimasi biaya lainnya (6%)', 'karsa_start')) ?>
              </span>
              <span x-text="formatRupiah(totalLoan*(6/100))"
                class="value"></span>
            </li>
          </ul>

          <div class="result">
            <span class="label">
              <?= esc_html(__('Estimasi pembayaran pertama', 'karsa_start')); ?>
            </span>
            <span
              class="value"
              x-text="formatRupiah(dpAmount+(totalLoan/totalMonth)+(totalLoan*(6/100)))"></span>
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
      scheme: 'fixed',

      fixed: {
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

      get dpAmount() {
        return Math.round(this.price * (Math.min(100, Math.max(0, this.dpPercent)) / 100));
      },
      get principalAmount() { return this.price - this.dpAmount; },

      get fixedScheme() {
        const rate = Number(this.fixed.rate) || 0;
        const totalMonths = this.period * 12;
        const monthlyPayment = this.calculateAnnuity(
          this.principalAmount,
          rate,
          totalMonths
        );

        return {
          rate,
          years: this.period,
          totalMonth: totalMonths,
          monthlyPayment,
          totalPayment: monthlyPayment * totalMonths,
        };
      },
      get fixFloatingScheme() {
        const fixRate = this.fixFloating.rate || 0;
        const floatingRate = this.fixFloating.floatingRate || 0;

        const fixYears = this.fixFloating.years;
        const floatingYears = this.period - fixYears;

        const totalMonths = this.period * 12;
        const fixMonths = fixYears * 12;
        const floatingMonths = floatingYears * 12;

        // Fix period monthly payment
        const fixMonthlyPayment = this.calculateAnnuity(
          this.principalAmount,
          fixRate,
          totalMonths
        );
        // Remaning principal after fix period
        const remainingPrincipal = this.calculateRemainingPrincipal(
          this.principalAmount,
          fixRate,
          totalMonths,
          fixMonths
        );
        // Floating period monthly payment
        const floatingMonthlyPayment = floatingMonths > 0
          ? this.calculateAnnuity(remainingPrincipal, floatingRate, floatingMonths)
          : 0;

        return {
          fixPeriod: {
            rate: fixRate,
            years: fixYears,
            totalMonth: fixMonths,
            monthlyPayment: fixMonthlyPayment,
          },
          floatingPeriod: {
            rate: floatingRate,
            years: floatingYears,
            totalMonth: floatingMonths,
            remainingPrincipal,
            monthlyPayment: floatingMonthlyPayment,
          },
          totalPayment: (fixMonthlyPayment * fixMonths) + (floatingMonthlyPayment * floatingMonths)
        };
      },
      get tieredScheme() { },

      calculateAnnuity(principal, annualRate, months) {
        if (months <= 0 || principal <= 0) return 0;

        const monthlyRate = (annualRate / 100) / 12;
        if (monthlyRate === 0) return principal / months;

        const factor = Math.pow(1 + monthlyRate, months);
        return principal * ((monthlyRate * factor) / (factor - 1));
      },

      calculateRemainingPrincipal(principal, annualRate, totalMonths, paidMonths) {
        if (paidMonths <= 0) return principal;
        if (paidMonths >= totalMonths || principal <= 0) return 0;

        const monthlyRate = (annualRate / 100) / 12;
        if (monthlyRate === 0) {
          return principal * (1 - paidMonths / totalMonths);
        }

        const factorTotal = Math.pow(1 + monthlyRate, totalMonths);
        const factorPaid = Math.pow(1 + monthlyRate, paidMonths);

        return principal * ((factorTotal - factorPaid) / (factorTotal - 1));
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

      get principalAmount() { return this.price - this.dpAmount; },

      get totalLoan() { return this.principalAmount + (this.principalAmount * (this.fixed.rate / 100)); },

      get totalMonth() { return this.period * 12 },

      formatPercent(val) { return `${val}%` },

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