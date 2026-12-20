<?php
/**
 * Module: KPR Simulator
 * @package KarsaStart
 */

use KarsaStart\Core\Helpers;

$wrapper_class = $args['wrapper_class'] ?? 'bg-surface';

$raw_units = $args['items'] ?? [];

$unit_options = !empty($raw_units) ? array_map(static fn($unit) => [
  'id' => $unit['id'],
  'title' => $unit['title'],
  'price' => $unit['price']
], $raw_units) : [];

$simulator_config = wp_json_encode([
  'units' => $unit_options,
]);
?>

<section
  class="py-12 md:py-16 lg:py-20 <?= esc_attr($wrapper_class); ?>"
  x-data="kprSimulator(<?= esc_attr($simulator_config); ?>)">
  <div class="container-wide site-grid gap-y-8">

    <?php Helpers::render('front-page/components/showcase-header', [
      'wrapper_class' => 'col-span-full sm:col-start-2 sm:col-span-6 md:col-start-3 md:col-span-8',
      'title' => __('Simulasikan KPR', 'karsa-start'),
      'subtitle' => __('Cek estimasi pembiayaan kredit rumah dengan kalkulator KPR.', 'karsa-start')
    ]); ?>

    <!-- INPUT-OUTPUT CONTAINER -->
    <div class="col-span-full kpr-simulator">

      <!-- INPUT -->
      <div class="form-wrapper">
        <h3 class="wrapper__title"><?= esc_html__('Isi Rencana KPR', 'karsa-start') ?></h3>

        <form @submit.prevent class="form">

          <!-- PRICE AND DP -->
          <div class="form-section">
            <span class="form-section__title">
              <?= esc_html__('Harga dan Uang Muka', 'karsa-start') ?>
            </span>

            <div class="form-list">
              <?php if (!empty($unit_options)): ?>
                <!-- UNIT PRESET -->
                <div class="group form-group">
                  <label for="unitPreset" class="form-group__label">
                    <?= esc_html__('Tipe unit', 'karsa-start') ?>
                  </label>

                  <div class="input-wrapper option relative">
                    <select
                      id="unitPreset"
                      class="input select pr-6"
                      x-model="selectedUnitId"
                      @change="onUnitChange()">
                      <option value="" class="option">
                        <?= esc_html__('Input manual', 'karsa-start') ?>
                      </option>
                      <?php foreach ($unit_options as $unit): ?>
                        <option
                          value="<?= esc_attr($unit['id']) ?>"
                          class="option">
                          <?= esc_html($unit['title']) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>

                    <i
                      data-lucide="chevron-down"
                      aria-hidden="true"
                      class="size-4 pointer-events-none absolute right-3 top-1/2 -translate-y-1/2">
                    </i>
                  </div>
                </div>
              <?php endif; ?>

              <!-- PRICE -->
              <div class="group form-group">
                <label for="price" class="form-group__label">
                  <?= esc_html__('Harga', 'karsa-start') ?>
                </label>

                <div class="input-wrapper price">
                  <span class="input-wrapper__label">Rp</span>
                  <input
                    id="price"
                    type="text"
                    inputmode="numeric"
                    class="input text-number"
                    :value="formattedPrice"
                    @input="onPriceInput($event)">
                </div>
              </div>

              <!-- DP -->
              <div class="flex flex-col gap-3">
                <div class="group form-group">
                  <label for="dp" class="form-group__label">
                    <?= esc_html__('Uang muka', 'karsa-start') ?>
                  </label>

                  <div class="input-wrapper percent">
                    <input
                      id="dp"
                      type="number"
                      min="0"
                      max="90"
                      step="1"
                      class="input number"
                      x-model.number="dpPercent"
                      @change="dpPercent = clamp(dpPercent, 0, 90)">
                    <span class="input-wrapper__label">%</span>
                  </div>
                </div>

                <!-- SLIDER -->
                <div class="slider-wrapper">

                  <input
                    type="range"
                    id="dpSlider"
                    aria-label="<?= esc_attr__('Persentase uang muka', 'karsa-start') ?>"
                    min="0"
                    max="90"
                    step="5"
                    class="slider"
                    x-model.number="dpPercent">

                  <div class="slider-info">
                    <span class="label-value">0%</span>
                    <span x-text="formatRupiah(dpAmount)"
                      class="current-value"></span>
                    <span class="label-value">90%</span>
                  </div>
                </div>

              </div>
            </div>
          </div>

          <div class="separator"></div>

          <!-- SCHEME AND PERIOD -->
          <div class="form-section">
            <span class="form-section__title">
              <?= esc_html__('Skema bunga dan Tenor Cicilan', 'karsa-start') ?>
            </span>

            <div class="form-list">
              <div
                class="scheme"
                role="group"
                aria-label="<?= esc_attr__('Skema bunga KPR', 'karsa-start') ?>">

                <button
                  type="button"
                  class="btn-scheme"
                  x-transition
                  :class="scheme === 'fixed' ? 'btn-scheme--active':''"
                  :aria-pressed="(scheme === 'fixed').toString()"
                  @click="scheme='fixed'">
                  <?= esc_html__('Fix', 'karsa-start') ?>
                </button>

                <button
                  type="button"
                  class="btn-scheme"
                  x-transition
                  :class="scheme === 'tiered' ? 'btn-scheme--active':''"
                  :aria-pressed="(scheme === 'tiered').toString()"
                  @click="scheme = 'tiered'">
                  <?= esc_html__('Berjenjang', 'karsa-start') ?>
                </button>
              </div>

              <!-- SCHEME: FIX / FIX & FLOATING -->
              <div x-show="scheme === 'fixed'" class="active-scheme">
                <!-- Fix interest -->
                <div class="group form-group">
                  <label for="fixedRate" class="form-group__label">
                    <?= esc_html__('Bunga fix', 'karsa-start') ?>
                  </label>
                  <div class="input-wrapper percent">
                    <input
                      id="fixedRate"
                      type="number"
                      min="0"
                      max="30"
                      step="0.1"
                      class="input number"
                      x-model.number="fixed.rate"
                      @change="fixed.rate = clamp(fixed.rate, 0, 30)">
                    <span class="input-wrapper__label">%</span>
                  </div>
                </div>

                <!-- Fix period -->
                <div class="group form-group">
                  <label for="fixedPeriod" class="form-group__label">
                    <?= esc_html__('Masa bunga fix', 'karsa-start') ?>
                  </label>
                  <div class="input-wrapper year">
                    <input
                      id="fixedPeriod"
                      type="number"
                      min="1"
                      :max="period"
                      step="1"
                      class="input number"
                      x-model.number="fixed.years"
                      @change="fixed.years = clamp(fixed.years, 1, period)">
                    <span class="input-wrapper__label">
                      <?= esc_html__('Tahun', 'karsa-start') ?>
                    </span>
                  </div>
                </div>

                <!-- Floating interest -->
                <div x-show="fixed.years < period" class="group form-group">
                  <label for="floatingRate" class="form-group__label">
                    <?= esc_html__('Bunga floating', 'karsa-start') ?>
                  </label>
                  <div class="input-wrapper percent">
                    <input
                      id="floatingRate"
                      type="number"
                      min="0"
                      max="30"
                      step="0.1"
                      class="input number"
                      x-model.number="fixed.floatingRate"
                      @change="fixed.floatingRate = clamp(fixed.floatingRate, 0, 30)">
                    <span class="input-wrapper__label">%</span>
                  </div>
                </div>
              </div>

              <!-- SCHEME: TIERED -->
              <div x-show="scheme === 'tiered'" style="display: none;" class="active-scheme">
                <template x-for="(step, index) in tiered.steps" :key="index">
                  <div class="step">
                    <div class="step-header">
                      <span class="step-header__title" x-text="`Tahap ${index + 1}`"></span>
                      <button type="button" x-show="tiered.steps.length > 1" @click="removeTierStep(index)"
                        class="step-header__btn">
                        <?= esc_html__('Hapus', 'karsa-start') ?>
                      </button>
                    </div>

                    <div class="step-content">
                      <div class="group flex flex-col gap-1">
                        <label :for="`tier-rate-${index}`" class="text-2xs text-on-surface-variant">
                          <?= esc_html__('Bunga / tahun', 'karsa-start') ?>
                        </label>
                        <div class="input-wrapper w-full">
                          <input
                            :id="`tier-rate-${index}`"
                            type="number"
                            min="0"
                            max="30"
                            step="0.1"
                            class="input number"
                            x-model.number="step.rate"
                            @change="step.rate = clamp(step.rate, 0, 30)">
                          <span class="input-wrapper__label">%</span>
                        </div>
                      </div>

                      <div class="group flex flex-col gap-1">
                        <label :for="`tier-years-${index}`" class="text-2xs text-on-surface-variant">
                          <?= esc_html__('Durasi', 'karsa-start') ?>
                        </label>
                        <div class="input-wrapper w-full">
                          <input
                            :id="`tier-years-${index}`"
                            type="number"
                            min="1"
                            :max="period"
                            step="1"
                            class="input number"
                            x-model.number="step.years"
                            @change="step.years = clamp(step.years, 1, period)">
                          <span class="input-wrapper__label">
                            <?= esc_html__('Tahun', 'karsa-start') ?>
                          </span>
                        </div>
                      </div>
                    </div>
                  </div>
                </template>

                <button
                  type="button"
                  x-show="tiered.steps.length < 5 && tieredUsedYears < period"
                  @click="addTierStep()"
                  class="py-2 px-4 rounded-lg border border-dashed border-outline-variant hover:border-primary text-xs font-medium text-primary transition-colors cursor-pointer">
                  + <?= esc_html__('Tambah tahap', 'karsa-start') ?>
                </button>

                <div x-show="tieredUsedYears < period"
                  class="group form-group pt-2 border-t border-outline-variant/40">
                  <div class="flex flex-col">
                    <label for="tieredFloatingRate" class="form-group__label">
                      <?= esc_html__('Bunga floating', 'karsa-start') ?>
                    </label>
                    <span
                      class="text-2xs text-on-surface-variant tabular-nums"
                      x-text="`Sisa ${period - tieredUsedYears} tahun`">
                    </span>
                  </div>

                  <div class="input-wrapper w-24">
                    <input
                      id="tieredFloatingRate"
                      type="number"
                      min="0"
                      max="30"
                      step="0.1"
                      class="input number"
                      x-model.number="tiered.floatingRate"
                      @change="tiered.floatingRate = clamp(tiered.floatingRate, 0, 30)">
                    <span class="input-wrapper__label">%</span>
                  </div>
                </div>
              </div>

              <!-- PERIOD -->
              <div class="flex flex-col gap-3">
                <div class="group form-group">
                  <label for="period" class="form-group__label">
                    <?= esc_html__('Tenor KPR', 'karsa-start') ?>
                  </label>

                  <div class="input-wrapper year">
                    <input
                      id="period"
                      type="number"
                      min="5"
                      max="30"
                      step="1"
                      class="input number"
                      x-model.number="period"
                      @change="onPeriodChange()">
                    <span class="input-wrapper__label">
                      <?= esc_html__('Tahun', 'karsa-start') ?>
                    </span>
                  </div>
                </div>

                <!-- SLIDER -->
                <div class="slider-wrapper">
                  <input
                    type="range"
                    id="periodSlider"
                    aria-label="<?= esc_attr__('Tenor KPR dalam tahun', 'karsa-start') ?>"
                    min="5"
                    max="30"
                    step="1"
                    class="slider"
                    x-model.number="period"
                    @input="onPeriodChange()">

                  <div class="slider-info">
                    <span class="label-value">5 Tahun</span>
                    <span x-text="period + ' tahun'" class="current-value"></span>
                    <span class="label-value">30 Tahun</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </form>
      </div>

      <!-- OUTPUT -->
      <div class="result-wrapper">
        <h3 class="wrapper__title">
          <?= esc_html(__('Hasil Simulasi', 'karsa-start')) ?>
        </h3>

        <!-- Review -->
        <div class="review review-simulation">
          <h4 class="review__title">
            <?= esc_html__('Ringkasan pembiayaan', 'karsa-start') ?>
          </h4>

          <ul class="review__lists">
            <!-- Price -->
            <li class="review__list">
              <span class="review__list-label"><?= esc_html__('Harga properti', 'karsa-start'); ?></span>
              <span class="review__list-value" x-text="formatRupiah(price)"></span>
            </li>

            <!-- DP -->
            <li class="review__list">
              <span class="review__list-label">
                <?= esc_html__('Uang muka ', 'karsa-start'); ?>(<span x-text="formatPercent(dpPercent)"></span>)
              </span>
              <span class="review__list-value" x-text="'- ' + formatRupiah(dpAmount)"></span>
            </li>

            <!-- Principal -->
            <li class="review__list">
              <span class="review__list-label"><?= esc_html__('Pokok pinjaman', 'karsa-start') ?></span>
              <span class="review__list-value" x-text="formatRupiah(principalAmount)"></span>
            </li>

            <!-- Period -->
            <li class="review__list">
              <span class="review__list-label"><?= esc_html__('Jangka waktu cicilan', 'karsa-start') ?></span>
              <span class="review__list-value" x-text="`${period} tahun (${totalMonth} bulan)`"></span>
            </li>

            <!-- Scheme -->
            <li class="review__list">
              <span class="review__list-label"><?= esc_html__('Skema suku bunga', 'karsa-start') ?></span>

              <span
                class="review__list-value"
                x-show="scheme === 'fixed'"
                x-text="fixedScheme.fixPeriod.years < period
                  ? `Fix ${formatPercent(fixedScheme.fixPeriod.rate)} (${fixedScheme.fixPeriod.years} tahun) + floating ${formatPercent(fixedScheme.floatingPeriod.rate)}`
                  : `Fix ${formatPercent(fixedScheme.fixPeriod.rate)} (${fixedScheme.fixPeriod.years} tahun)`">
              </span>

              <span
                class="review__list-value"
                x-show="scheme === 'tiered'"
                x-text="`Berjenjang (${tieredScheme.steps.length} tahap)`">
              </span>
            </li>
          </ul>

          <div class="review__result">
            <span class="review__result-label"><?= esc_html__('Total pembayaran', 'karsa-start') ?></span>
            <span class="review__result-value" x-text="formatRupiah(activeTotalPayment)"></span>
          </div>
        </div>

        <!-- Installment -->
        <div class="review review-installment">
          <h4 class="review__title">
            <?= esc_html__('Simulasi cicilan', 'karsa-start') ?>
          </h4>

          <!-- Fixed -->
          <ul class="review__lists" x-show="scheme === 'fixed'">
            <li class="review__list">
              <div class="list-info">
                <span class="list-info__period" x-text="`Tahun 1 s/d tahun ke-${fixedScheme.fixPeriod.years}`"></span>
                <span class="list-info__interest" x-text="`Bunga ${formatPercent(fixedScheme.fixPeriod.rate)}`"></span>
              </div>
              <span x-text="formatRupiah(fixedScheme.fixPeriod.monthlyPayment)"
                class="list-info__monthly-payment"></span>
            </li>
            <li x-show="fixedScheme.fixPeriod.years < period" class="review__list">
              <div class="list-info">
                <span class="list-info__period"
                  x-text="`Tahun ${fixedScheme.fixPeriod.years + 1} s/d tahun ke-${period}`"></span>
                <span class="list-info__interest"
                  x-text="`Bunga ${formatPercent(fixedScheme.floatingPeriod.rate)}`"></span>
              </div>
              <span x-text="formatRupiah(fixedScheme.floatingPeriod.monthlyPayment)"
                class="list-info__monthly-payment"></span>
            </li>
          </ul>

          <!-- Tiered -->
          <ul class="review__lists" x-show="scheme === 'tiered'">
            <template x-for="(step, index) in tieredScheme.steps" :key="index">
              <li class="review__list">
                <div class="list-info">
                  <span
                    class="list-info__period"
                    x-text="step.startYear === step.endYear
                      ? `Tahun ke-${step.startYear}`
                      : `Tahun ${step.startYear} s/d tahun ke-${step.endYear}`">
                  </span>
                  <span
                    class="list-info__interest"
                    x-text="`${step.label} • Bunga ${formatPercent(step.rate)}`">
                  </span>
                </div>
                <span x-text="formatRupiah(step.monthlyPayment)" class="list-info__monthly-payment"></span>
              </li>
            </template>
          </ul>

        </div>

        <!-- First payment estimation -->
        <div class="review review-simulation">
          <h4 class="review__title">
            <?= esc_html__('Estimasi pembayaran cicilan pertama', 'karsa-start') ?>
          </h4>

          <ul class="review__lists">
            <li class="review__list">
              <span class="review__list-label"><?= esc_html__('Uang muka', 'karsa-start') ?></span>
              <span x-text="formatRupiah(dpAmount)" class="review__list-value"></span>
            </li>

            <li class="review__list">
              <span class="review__list-label"><?= esc_html__('Cicilan pertama', 'karsa-start') ?></span>
              <span x-text="formatRupiah(activeFirstMonthlyPayment)" class="review__list-value"></span>
            </li>

            <li class="review__list">
              <span class="review__list-label"><?= esc_html__('Estimasi biaya lainnya (6%)', 'karsa-start') ?></span>
              <span x-text="formatRupiah(principalAmount * 0.06)" class="review__list-value"></span>
            </li>
          </ul>

          <div class="review__result">
            <span class="review__result-label">
              <?= esc_html__('Estimasi pembayaran pertama', 'karsa-start') ?>
            </span>
            <span
              class="review__result-value"
              x-text="formatRupiah(dpAmount + activeFirstMonthlyPayment + (principalAmount * 0.06))">
            </span>
          </div>
        </div>

        <div class="flex justify-center my-auto">
          <a href="#" class="btn btn--primary">
            <i class="icon" data-lucide="phone"></i>
            <span class="label"><?= esc_html(__('Konsultasi KPR', 'karsa-start')) ?></span>
          </a>
        </div>
      </div>
      <!-- END OUTPUT -->

    </div>

  </div>
</section>