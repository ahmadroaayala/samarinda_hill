<?php
/**
 * Module: KPR Simulator
 * @package KarsaStart
 */

use KarsaStart\Core\Helpers;

$wrapper_class = $args['wrapper_class'] ?? 'bg-surface';
$raw_units = $args['items'] ?? [];
$unit_options = [];
foreach ($raw_units as $index => $unit) {
  if ($unit instanceof \WP_Post) {
    $id = (string) $unit->ID;
    $title = get_the_title($unit);
    $raw_price = get_post_meta($unit->ID, '_unit_price', true);
    if ($raw_price === '') {
      $raw_price = get_post_meta($unit->ID, 'price', true);
    }
  } elseif (is_array($unit)) {
    $id = (string) ($unit['id'] ?? $index);
    $title = $unit['title'] ?? ($unit['name'] ?? '');
    $raw_price = $unit['price'] ?? 0;
  } else {
    continue;
  }
  $numeric_price = (int) preg_replace('/\D+/', '', (string) $raw_price);
  if ($title !== '' && $numeric_price > 0) {
    $unit_options[] = [
      'id' => $id,
      'title' => wp_strip_all_tags($title),
      'price' => $numeric_price,
    ];
  }
}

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
      'title' => __('Simulasikan KPR', 'karsa_start'),
      'subtitle' => __('Cek estimasi pembiayaan kredit rumah dengan kalkulator KPR.', 'karsa_start')
    ]); ?>

    <!-- INPUT-OUTPUT CONTAINER -->
    <div
      class="col-span-full rounded-xl overflow-clip grid md:grid-cols-[20rem_1fr] gap-4 md:gap-6 p-5 md:p-6 bg-surface border border-outline-variant/40">

      <!-- INPUT -->
      <div
        class="min-w-0 md:sticky md:top-16 self-start py-5 md:py-6 flex flex-col gap-6">
        <h3 class="text-h4 text-center"><?= esc_html__('Isi Rencana KPR', 'karsa_start') ?></h3>

        <form @submit.prevent class="w-full flex flex-col gap-6">

          <!-- PRICE AND DP -->
          <div class="flex flex-col gap-4">
            <span class="font-semibold uppercase tracking-wider text-2xs text-primary">
              <?= esc_html__('Harga dan Uang Muka', 'karsa_start') ?>
            </span>

            <div class="flex flex-col gap-4">
              <?php if (!empty($unit_options)): ?>
                <!-- UNIT PRESET -->
                <div class="group input-group">
                  <label for="unitPreset" class="input-group__label">
                    <?= esc_html__('Tipe unit', 'karsa_start') ?>
                  </label>

                  <div class="input-wrapper relative max-w-48">
                    <select
                      id="unitPreset"
                      class="input-text w-full appearance-none bg-transparent pr-8 cursor-pointer truncate"
                      x-model="selectedUnitId"
                      @change="onUnitChange()">
                      <option value="" class="bg-surface-container-lowest text-on-surface">
                        <?= esc_html__('Input manual', 'karsa_start') ?>
                      </option>
                      <?php foreach ($unit_options as $unit): ?>
                        <option
                          value="<?= esc_attr($unit['id']) ?>"
                          class="bg-surface-container-lowest text-on-surface">
                          <?= esc_html($unit['title']) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>

                    <i
                      data-lucide="chevron-down"
                      aria-hidden="true"
                      class="size-4 text-on-surface-variant group-focus-within:text-primary pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 transition-colors">
                    </i>
                  </div>
                </div>
              <?php endif; ?>
              <!-- PRICE -->
              <div class="group input-group">
                <label for="price" class="input-group__label">
                  <?= esc_html__('Harga', 'karsa_start') ?>
                </label>

                <div class="input-wrapper max-w-48">
                  <span class="input-wrapper__label">Rp</span>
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
                <div class="group input-group">
                  <label for="dp" class="input-group__label">
                    <?= esc_html__('Uang muka', 'karsa_start') ?>
                  </label>

                  <div class="input-wrapper w-24">
                    <input
                      id="dp"
                      type="number"
                      min="0"
                      max="90"
                      step="1"
                      class="input-number text-center"
                      x-model.number="dpPercent"
                      @change="dpPercent = clamp(dpPercent, 0, 90)">
                    <span class="input-wrapper__label">%</span>
                  </div>
                </div>

                <!-- SLIDER -->
                <div class="flex flex-col gap-2">
                  <input
                    type="range"
                    id="dpSlider"
                    aria-label="<?= esc_attr__('Persentase uang muka', 'karsa_start') ?>"
                    min="0"
                    max="90"
                    step="5"
                    class="input-slider"
                    x-model.number="dpPercent">

                  <div class="flex items-center justify-between font-medium text-xs text-on-surface-variant/60">
                    <span>0%</span>
                    <span x-text="formatRupiah(dpAmount)"
                      class="font-medium text-sm text-on-surface tabular-nums"></span>
                    <span>90%</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="border-b border-b-outline-variant/60"></div>

          <!-- SCHEME AND PERIOD -->
          <div class="flex flex-col gap-4">
            <span class="font-semibold uppercase tracking-wider text-2xs text-primary">
              <?= esc_html__('Skema bunga dan Tenor Cicilan', 'karsa_start') ?>
            </span>

            <div class="flex flex-col gap-4">
              <!-- SCHEME -->
              <div class="flex flex-wrap gap-2" role="group"
                aria-label="<?= esc_attr__('Skema bunga KPR', 'karsa_start') ?>">
                <button
                  type="button"
                  class="py-1 px-2.5 rounded-lg border text-xs tabular-nums transition-colors cursor-pointer"
                  :class="scheme === 'fixed' ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-low text-on-surface border-outline-variant/60 hover:border-outline'"
                  :aria-pressed="(scheme === 'fixed').toString()"
                  @click="scheme='fixed'">
                  <?= esc_html__('Fix', 'karsa_start') ?>
                </button>

                <button
                  type="button"
                  class="py-1 px-2.5 rounded-lg border text-xs tabular-nums transition-colors cursor-pointer"
                  :class="scheme === 'tiered' ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-low text-on-surface border-outline-variant/60 hover:border-outline'"
                  :aria-pressed="(scheme === 'tiered').toString()"
                  @click="scheme = 'tiered'">
                  <?= esc_html__('Berjenjang', 'karsa_start') ?>
                </button>
              </div>

              <!-- SCHEME: FIX / FIX & FLOATING -->
              <div x-show="scheme === 'fixed'" class="flex flex-col gap-4">
                <!-- Fix interest -->
                <div class="group input-group">
                  <label for="fixedRate" class="input-group__label">
                    <?= esc_html__('Bunga fix', 'karsa_start') ?>
                  </label>
                  <div class="input-wrapper w-24">
                    <input
                      id="fixedRate"
                      type="number"
                      min="0"
                      max="30"
                      step="0.1"
                      class="input-number text-center"
                      x-model.number="fixed.rate"
                      @change="fixed.rate = clamp(fixed.rate, 0, 30)">
                    <span class="input-wrapper__label">%</span>
                  </div>
                </div>

                <!-- Fix period -->
                <div class="group input-group">
                  <label for="fixedPeriod" class="input-group__label">
                    <?= esc_html__('Masa bunga fix', 'karsa_start') ?>
                  </label>
                  <div class="input-wrapper w-32">
                    <input
                      id="fixedPeriod"
                      type="number"
                      min="1"
                      :max="period"
                      step="1"
                      class="input-number text-center"
                      x-model.number="fixed.years"
                      @change="fixed.years = clamp(fixed.years, 1, period)">
                    <span class="input-wrapper__label">
                      <?= esc_html__('Tahun', 'karsa_start') ?>
                    </span>
                  </div>
                </div>

                <!-- Floating interest -->
                <div x-show="fixed.years < period" class="group input-group">
                  <label for="floatingRate" class="input-group__label">
                    <?= esc_html__('Bunga floating', 'karsa_start') ?>
                  </label>
                  <div class="input-wrapper w-24">
                    <input
                      id="floatingRate"
                      type="number"
                      min="0"
                      max="30"
                      step="0.1"
                      class="input-number text-center"
                      x-model.number="fixed.floatingRate"
                      @change="fixed.floatingRate = clamp(fixed.floatingRate, 0, 30)">
                    <span class="input-wrapper__label">%</span>
                  </div>
                </div>
              </div>

              <!-- SCHEME: TIERED -->
              <div x-show="scheme === 'tiered'" style="display: none;" class="flex flex-col gap-3">
                <template x-for="(step, index) in tiered.steps" :key="index">
                  <div
                    class="p-4 rounded-xl bg-surface-container-low border border-outline-variant/60 flex flex-col gap-2">
                    <div class="flex items-center justify-between gap-2">
                      <span class="font-semibold text-xs text-on-surface" x-text="`Tahap ${index + 1}`"></span>
                      <button type="button" x-show="tiered.steps.length > 1" @click="removeTierStep(index)"
                        class="text-2xs font-medium text-error hover:underline cursor-pointer">
                        <?= esc_html__('Hapus', 'karsa_start') ?>
                      </button>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                      <div class="group flex flex-col gap-1">
                        <label :for="`tier-rate-${index}`" class="text-2xs text-on-surface-variant">
                          <?= esc_html__('Bunga / tahun', 'karsa_start') ?>
                        </label>
                        <div class="input-wrapper w-full">
                          <input
                            :id="`tier-rate-${index}`"
                            type="number"
                            min="0"
                            max="30"
                            step="0.1"
                            class="input-number text-center"
                            x-model.number="step.rate"
                            @change="step.rate = clamp(step.rate, 0, 30)">
                          <span class="input-wrapper__label">%</span>
                        </div>
                      </div>

                      <div class="group flex flex-col gap-1">
                        <label :for="`tier-years-${index}`" class="text-2xs text-on-surface-variant">
                          <?= esc_html__('Durasi', 'karsa_start') ?>
                        </label>
                        <div class="input-wrapper w-full">
                          <input
                            :id="`tier-years-${index}`"
                            type="number"
                            min="1"
                            :max="period"
                            step="1"
                            class="input-number text-center"
                            x-model.number="step.years"
                            @change="step.years = clamp(step.years, 1, period)">
                          <span class="input-wrapper__label">
                            <?= esc_html__('Thn', 'karsa_start') ?>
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
                  class="py-1.5 px-3 rounded-lg border border-dashed border-outline-variant hover:border-primary text-xs font-medium text-primary transition-colors cursor-pointer">
                  + <?= esc_html__('Tambah tahap', 'karsa_start') ?>
                </button>

                <div x-show="tieredUsedYears < period"
                  class="group input-group pt-2 border-t border-outline-variant/40">
                  <div class="flex flex-col">
                    <label for="tieredFloatingRate" class="input-group__label">
                      <?= esc_html__('Bunga floating', 'karsa_start') ?>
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
                      class="input-number text-center"
                      x-model.number="tiered.floatingRate"
                      @change="tiered.floatingRate = clamp(tiered.floatingRate, 0, 30)">
                    <span class="input-wrapper__label">%</span>
                  </div>
                </div>
              </div>

              <!-- PERIOD -->
              <div class="flex flex-col gap-2">
                <div class="group input-group">
                  <label for="period" class="input-group__label">
                    <?= esc_html__('Tenor KPR', 'karsa_start') ?>
                  </label>

                  <div class="input-wrapper w-32">
                    <input
                      id="period"
                      type="number"
                      min="5"
                      max="30"
                      step="1"
                      class="input-number text-center"
                      x-model.number="period"
                      @change="onPeriodChange()">
                    <span class="input-wrapper__label">
                      <?= esc_html__('Tahun', 'karsa_start') ?>
                    </span>
                  </div>
                </div>

                <!-- SLIDER -->
                <div class="flex flex-col gap-2">
                  <input
                    type="range"
                    id="periodSlider"
                    aria-label="<?= esc_attr__('Tenor KPR dalam tahun', 'karsa_start') ?>"
                    min="5"
                    max="30"
                    step="1"
                    class="input-slider"
                    x-model.number="period"
                    @input="onPeriodChange()">

                  <div class="flex items-center justify-between font-medium text-xs text-on-surface-variant/60">
                    <span>5 Tahun</span>
                    <span x-text="period + ' tahun'" class="font-medium text-sm text-on-surface tabular-nums"></span>
                    <span>30 Tahun</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </form>
      </div>

      <!-- OUTPUT -->
      <div
        class="min-w-0 p-5 md:p-6 bg-surface-light rounded-xl overflow-hidden border border-outline-variant/40 shadow-md flex flex-col gap-6">
        <h3 class="text-h4 text-center">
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
                <?= esc_html__('Uang muka ', 'karsa_start'); ?>(<span x-text="formatPercent(dpPercent)"></span>)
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
              <span class="label"><?= esc_html__('Jangka waktu cicilan', 'karsa_start') ?></span>
              <span class="value" x-text="`${period} tahun (${totalMonth} bulan)`"></span>
            </li>

            <!-- Scheme -->
            <li class="list">
              <span class="label"><?= esc_html__('Skema suku bunga', 'karsa_start') ?></span>

              <span
                class="value"
                x-show="scheme === 'fixed'"
                x-text="fixedScheme.fixPeriod.years < period
                  ? `Fix ${formatPercent(fixedScheme.fixPeriod.rate)} (${fixedScheme.fixPeriod.years} tahun) + floating ${formatPercent(fixedScheme.floatingPeriod.rate)}`
                  : `Fix ${formatPercent(fixedScheme.fixPeriod.rate)} (${fixedScheme.fixPeriod.years} tahun)`">
              </span>

              <span
                class="value"
                x-show="scheme === 'tiered'"
                x-text="`Berjenjang (${tieredScheme.steps.length} tahap)`">
              </span>
            </li>
          </ul>

          <div class="result">
            <span class="label"><?= esc_html__('Total pembayaran', 'karsa_start') ?></span>
            <span class="value" x-text="formatRupiah(activeTotalPayment)"></span>
          </div>
        </div>

        <!-- Installment -->
        <div class="card-installment-review">
          <h4 class="text-base text-on-primary-container">
            <?= esc_html__('Simulasi cicilan', 'karsa_start') ?>
          </h4>

          <!-- Fixed -->
          <ul class="lists" x-show="scheme === 'fixed'">
            <li class="list">
              <div class="info">
                <span class="period" x-text="`Tahun 1 s/d tahun ke-${fixedScheme.fixPeriod.years}`"></span>
                <span class="interest" x-text="`Bunga ${formatPercent(fixedScheme.fixPeriod.rate)}`"></span>
              </div>
              <span x-text="formatRupiah(fixedScheme.fixPeriod.monthlyPayment)" class="monthly-payment"></span>
            </li>
            <li x-show="fixedScheme.fixPeriod.years < period" class="list">
              <div class="info">
                <span class="period" x-text="`Tahun ${fixedScheme.fixPeriod.years + 1} s/d tahun ke-${period}`"></span>
                <span class="interest" x-text="`Bunga ${formatPercent(fixedScheme.floatingPeriod.rate)}`"></span>
              </div>
              <span x-text="formatRupiah(fixedScheme.floatingPeriod.monthlyPayment)" class="monthly-payment"></span>
            </li>
          </ul>

          <!-- Tiered -->
          <ul class="lists" x-show="scheme === 'tiered'">
            <template x-for="(step, index) in tieredScheme.steps" :key="index">
              <li class="list">
                <div class="info">
                  <span
                    class="period"
                    x-text="step.startYear === step.endYear
                      ? `Tahun ke-${step.startYear}`
                      : `Tahun ${step.startYear} s/d tahun ke-${step.endYear}`">
                  </span>
                  <span
                    class="interest"
                    x-text="`${step.label} • Bunga ${formatPercent(step.rate)}`">
                  </span>
                </div>
                <span x-text="formatRupiah(step.monthlyPayment)" class="monthly-payment"></span>
              </li>
            </template>
          </ul>

        </div>

        <!-- First payment estimation -->
        <div
          class="card-simulation-review">
          <h4 class="text-base">
            <?= esc_html__('Estimasi pembayaran cicilan pertama', 'karsa_start') ?>
          </h4>

          <ul class="lists">
            <li class="list">
              <span class="label"><?= esc_html__('Uang muka', 'karsa_start') ?></span>
              <span x-text="formatRupiah(dpAmount)" class="value"></span>
            </li>

            <li class="list">
              <span class="label"><?= esc_html__('Cicilan pertama', 'karsa_start') ?></span>
              <span x-text="formatRupiah(activeFirstMonthlyPayment)" class="value"></span>
            </li>

            <li class="list">
              <span class="label"><?= esc_html__('Estimasi biaya lainnya (6%)', 'karsa_start') ?></span>
              <span x-text="formatRupiah(principalAmount * 0.06)" class="value"></span>
            </li>
          </ul>

          <div class="result">
            <span class="label"><?= esc_html__('Estimasi pembayaran pertama', 'karsa_start') ?></span>
            <span
              class="value"
              x-text="formatRupiah(dpAmount + activeFirstMonthlyPayment + (principalAmount * 0.06))">
            </span>
          </div>
        </div>

        <div class="flex justify-center">
          <a href="#" class="btn btn--primary">
            <i class="icon" data-lucide="phone"></i>
            <span class="label"><?= esc_html(__('Konsultasi KPR', 'karsa_start')) ?></span>
          </a>
        </div>
      </div>
      <!-- END OUTPUT -->

    </div>

  </div>
</section>

<script>
  function kprSimulator(config = {}) {
    const units = Array.isArray(config.units) ? config.units : [];
    const defaultUnit = units[0] ?? null;
    return {
      units,
      selectedUnitId: defaultUnit ? String(defaultUnit.id) : '',
      price: defaultUnit ? defaultUnit.price : 100_000_000,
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
        ],
        floatingRate: 12,
      },

      onUnitChange() {
        const selected = this.units.find(
          (unit) => String(unit.id) === String(this.selectedUnitId)
        );
        if (selected) {
          this.price = selected.price;
        }
      },

      get tieredUsedYears() {
        let used = 0;
        for (const step of this.tiered.steps) {
          if (used >= this.period) break;
          const years = this.clamp(step.years, 1, this.period);
          used += Math.min(years, this.period - used);
        }
        return used;
      },
      addTierStep() {
        if (this.tiered.steps.length >= 5 || this.tieredUsedYears >= this.period) return;
        const lastStep = this.tiered.steps.at(-1);
        const remaining = this.period - this.tieredUsedYears;

        this.tiered.steps.push({
          rate: Math.min(30, Number(((lastStep?.rate ?? 5) + 2).toFixed(1))),
          years: Math.min(3, remaining),
        });
      },
      removeTierStep(index) {
        if (this.tiered.steps.length <= 1) return;
        this.tiered.steps.splice(index, 1);
      },

      get dpAmount() {
        return Math.round(this.price * (Math.min(100, Math.max(0, this.dpPercent)) / 100));
      },
      get principalAmount() { return this.price - this.dpAmount; },
      get fixedScheme() {
        const fixRate = this.fixed.rate || 0;
        const floatingRate = this.fixed.floatingRate || 0;

        const fixYears = this.clamp(this.fixed.years, 1, this.period);
        const floatingYears = Math.max(0, this.period - fixYears);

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
      get tieredScheme() {
        let currentPrincipal = this.principalAmount;
        let remainingMonths = this.period * 12;
        let elapsedYears = 0;
        let totalPayment = 0;
        const steps = [];

        // 1. Hitung anuitas berantai untuk setiap tahap fixed
        this.tiered.steps.forEach((step, index) => {
          if (remainingMonths <= 0) return;

          const maxYearsLeft = remainingMonths / 12;
          const stepYears = Math.min(this.clamp(step.years, 1, this.period), maxYearsLeft);
          const stepMonths = stepYears * 12;
          const stepRate = Math.max(0, Number(step.rate) || 0);

          const monthlyPayment = this.calculateAnnuity(
            currentPrincipal,
            stepRate,
            remainingMonths
          );

          const nextPrincipal = this.calculateRemainingPrincipal(
            currentPrincipal,
            stepRate,
            remainingMonths,
            stepMonths
          );

          steps.push({
            label: `Tahap ${index + 1}`,
            startYear: elapsedYears + 1,
            endYear: elapsedYears + stepYears,
            years: stepYears,
            months: stepMonths,
            rate: stepRate,
            monthlyPayment,
            isFloating: false,
          });

          totalPayment += monthlyPayment * stepMonths;
          currentPrincipal = nextPrincipal;
          remainingMonths -= stepMonths;
          elapsedYears += stepYears;
        });

        // 2. Jika masih ada sisa tenor, lanjutkan dengan bunga floating
        if (remainingMonths > 0) {
          const floatingRate = Math.max(0, Number(this.tiered.floatingRate) || 0);
          const floatingYears = remainingMonths / 12;
          const floatingMonthlyPayment = this.calculateAnnuity(
            currentPrincipal,
            floatingRate,
            remainingMonths
          );

          steps.push({
            label: 'Floating',
            startYear: elapsedYears + 1,
            endYear: this.period,
            years: floatingYears,
            months: remainingMonths,
            rate: floatingRate,
            monthlyPayment: floatingMonthlyPayment,
            isFloating: true,
          });

          totalPayment += floatingMonthlyPayment * remainingMonths;
        }

        return {
          steps,
          firstMonthlyPayment: steps[0]?.monthlyPayment ?? 0,
          totalPayment,
        };
      },

      get activeFirstMonthlyPayment() {
        return this.scheme === 'tiered'
          ? this.tieredScheme.firstMonthlyPayment
          : this.fixedScheme.fixPeriod.monthlyPayment;
      },

      get activeTotalPayment() {
        return this.scheme === 'tiered'
          ? this.tieredScheme.totalPayment
          : this.fixedScheme.totalPayment;
      },

      calculateAnnuity(principal, annualRate, months) {
        if (months <= 0 || principal <= 0) return 0;

        const monthlyRate = (annualRate / 100) / 12;
        if (monthlyRate === 0) return principal / months;

        const factor = Math.pow(1 + monthlyRate, months);
        return Math.round(principal * ((monthlyRate * factor) / (factor - 1)));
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

      clamp(val, min, max) {
        const num = Number(val);
        if (Number.isNaN(num)) return min;
        return Math.min(max, Math.max(min, num));
      },
      onPriceInput(event) {
        const digits = parseInt(event.target.value.replace(/\D+/g, ''), 10) || 0;
        this.price = digits;
        event.target.value = this.formattedPrice;


        const matchedUnit = this.units.find((unit) => unit.price === digits);
        this.selectedUnitId = matchedUnit ? String(matchedUnit.id) : '';
      },


      onPeriodChange() {
        this.period = this.clamp(this.period, 5, 30);
        if (this.fixed.years > this.period) {
          this.fixed.years = this.period;
        }
      },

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