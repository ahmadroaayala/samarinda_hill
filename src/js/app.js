import {
  ArrowLeft,
  ArrowRight,
  ArrowUpRight,
  Bath,
  BedDouble,
  Building2,
  CalendarPlus,
  ChevronDown,
  ChevronLeft,
  ChevronRight,
  Clock,
  createIcons,
  ExternalLink,
  FileCheck2,
  FileText,
  Home,
  Lightbulb,
  Map,
  MapPin,
  Maximize2,
  Menu,
  Moon,
  Phone,
  ShieldCheck,
  Sun,
  Trees,
  X,
} from "lucide";
import Alpine from "alpinejs";

const initLucideIcons = () => {
  createIcons({
    icons: {
      // common
      ArrowRight,
      ArrowLeft,
      ChevronDown,
      ChevronLeft,
      ChevronRight,
      ExternalLink,
      Menu,
      X,
      Lightbulb,
      Phone,
      FileText,
      MapPin,
      Building2,
      // card-unit-preview
      Maximize2,
      Home,
      BedDouble,
      Bath,
      // showcase-facility
      ArrowUpRight,
      // value-proposition
      ShieldCheck,
      FileCheck2,
      Trees,
      // call-to-action
      Clock,
      Building2,
      Map,
      CalendarPlus,
      // switchTheme
      Sun,
      Moon,
    },
  });
};

window.initLucideIcons = initLucideIcons;

window.Alpine = Alpine;
Alpine.data("switchTheme", () => ({
  isDark: false,
  _media: null,
  _onSystemChange: null,

  init() {
    this.isDark = document.documentElement.classList.contains("dark");

    this._media = window.matchMedia("(prefers-color-scheme: dark)");
    this._onSystemChange = (event) => {
      if (!this.getSavedTheme()) {
        this.apply(event.matches, false);
      }
    };
    this._media.addEventListener("change", this._onSystemChange);
  },

  destroy() {
    this._media?.removeEventListener("change", this._onSystemChange);
  },

  getSavedTheme() {
    try {
      return localStorage.getItem("theme");
    } catch {
      return null;
    }
  },

  apply(dark, persist = true) {
    this.isDark = dark;
    document.documentElement.classList.toggle("dark", dark);

    if (persist) {
      try {
        localStorage.setItem("theme", dark ? "dark" : "light");
      } catch {}
    }
  },

  toggle() {
    this.apply(!this.isDark);
  },
}));

Alpine.data("headerMenu", (hasHero = false) => ({
  hasHero,
  open: false,
  scrolled: false,
  init() {
    this.checkScroll();
  },
  get isFloating() {
    return this.hasHero && !this.scrolled;
  },
  checkScroll() {
    this.scrolled = window.scrollY > 16;
  },
}));

Alpine.data("horizontalSlider", () => ({
  canScrollLeft: false,
  canScrollRight: false,
  ro: null,

  init() {
    const el = this.$refs.track;
    if (!el) return;

    this.updateScrollState();
    this.ro = new ResizeObserver(() => this.updateScrollState());
    this.ro.observe(el);
  },

  destroy() {
    this.ro?.disconnect();
  },

  updateScrollState() {
    const el = this.$refs.track;
    if (!el) return;

    this.canScrollLeft = el.scrollLeft > 2;
    this.canScrollRight =
      Math.ceil(el.scrollLeft + el.clientWidth) < el.scrollWidth - 2;
  },

  scrollByCard(direction) {
    const el = this.$refs.track;
    if (!el) return;

    const card = el.firstElementChild;
    const parsedGap = parseFloat(getComputedStyle(el).columnGap);
    const gap = Number.isNaN(parsedGap) ? 16 : parsedGap;
    const step = card ? card.offsetWidth + gap : el.clientWidth * 0.75;

    el.scrollBy({ left: direction * step, behavior: "smooth" });
  },
}));

Alpine.data("cardSlider", (total = 0) => ({
  total,
  index: 0,
  next() {
    if (this.total <= 1) return;
    this.index = (this.index + 1) % this.total;
  },
  prev() {
    if (this.total <= 1) return;
    this.index = (this.index - 1 + this.total) % this.total;
  },
}));

Alpine.data("kprSimulator", (config = {}) => {
  const units = Array.isArray(config.units) ? config.units : [];
  const defaultUnit = units[0] ?? null;
  return {
    units,
    selectedUnitId: defaultUnit ? String(defaultUnit.id) : "",
    price: defaultUnit ? defaultUnit.price : 100_000_000,
    dpPercent: 10,
    period: 15,
    scheme: "tiered",

    fixed: {
      rate: 5,
      years: 5,
      floatingRate: 12,
    },
    tiered: {
      steps: [
        { rate: 3.5, years: 5 },
        { rate: 8, years: 5 },
        { rate: 12, years: 5 },
      ],
      floatingRate: 12,
    },

    onUnitChange() {
      const selected = this.units.find(
        (unit) => String(unit.id) === String(this.selectedUnitId),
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
      if (this.tiered.steps.length >= 5 || this.tieredUsedYears >= this.period)
        return;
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
      return Math.round(
        this.price * (Math.min(100, Math.max(0, this.dpPercent)) / 100),
      );
    },
    get principalAmount() {
      return this.price - this.dpAmount;
    },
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
        totalMonths,
      );
      // Remaning principal after fix period
      const remainingPrincipal = this.calculateRemainingPrincipal(
        this.principalAmount,
        fixRate,
        totalMonths,
        fixMonths,
      );
      // Floating period monthly payment
      const floatingMonthlyPayment =
        floatingMonths > 0
          ? this.calculateAnnuity(
              remainingPrincipal,
              floatingRate,
              floatingMonths,
            )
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
        totalPayment:
          fixMonthlyPayment * fixMonths +
          floatingMonthlyPayment * floatingMonths,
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
        const stepYears = Math.min(
          this.clamp(step.years, 1, this.period),
          maxYearsLeft,
        );
        const stepMonths = stepYears * 12;
        const stepRate = Math.max(0, Number(step.rate) || 0);

        const monthlyPayment = this.calculateAnnuity(
          currentPrincipal,
          stepRate,
          remainingMonths,
        );

        const nextPrincipal = this.calculateRemainingPrincipal(
          currentPrincipal,
          stepRate,
          remainingMonths,
          stepMonths,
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
          remainingMonths,
        );

        steps.push({
          label: "Floating",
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
      return this.scheme === "tiered"
        ? this.tieredScheme.firstMonthlyPayment
        : this.fixedScheme.fixPeriod.monthlyPayment;
    },

    get activeTotalPayment() {
      return this.scheme === "tiered"
        ? this.tieredScheme.totalPayment
        : this.fixedScheme.totalPayment;
    },

    calculateAnnuity(principal, annualRate, months) {
      if (months <= 0 || principal <= 0) return 0;

      const monthlyRate = annualRate / 100 / 12;
      if (monthlyRate === 0) return principal / months;

      const factor = Math.pow(1 + monthlyRate, months);
      return Math.round(principal * ((monthlyRate * factor) / (factor - 1)));
    },

    calculateRemainingPrincipal(
      principal,
      annualRate,
      totalMonths,
      paidMonths,
    ) {
      if (paidMonths <= 0) return principal;
      if (paidMonths >= totalMonths || principal <= 0) return 0;

      const monthlyRate = annualRate / 100 / 12;
      if (monthlyRate === 0) {
        return principal * (1 - paidMonths / totalMonths);
      }

      const factorTotal = Math.pow(1 + monthlyRate, totalMonths);
      const factorPaid = Math.pow(1 + monthlyRate, paidMonths);

      return principal * ((factorTotal - factorPaid) / (factorTotal - 1));
    },

    // PRICE
    get formattedPrice() {
      return this.price > 0
        ? new Intl.NumberFormat("id-ID").format(this.price)
        : "";
    },

    clamp(val, min, max) {
      const num = Number(val);
      if (Number.isNaN(num)) return min;
      return Math.min(max, Math.max(min, num));
    },
    onPriceInput(event) {
      const digits = parseInt(event.target.value.replace(/\D+/g, ""), 10) || 0;
      this.price = digits;
      event.target.value = this.formattedPrice;

      const matchedUnit = this.units.find((unit) => unit.price === digits);
      this.selectedUnitId = matchedUnit ? String(matchedUnit.id) : "";
    },

    onPeriodChange() {
      this.period = this.clamp(this.period, 5, 30);
      if (this.fixed.years > this.period) {
        this.fixed.years = this.period;
      }
    },

    get totalMonth() {
      return this.period * 12;
    },

    formatPercent(val) {
      return `${val}%`;
    },

    formatRupiah(val) {
      return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        maximumFractionDigits: 0,
      }).format(Math.round(val || 0));
    },
  };
});

Alpine.start();

document.addEventListener("DOMContentLoaded", () => {
  initLucideIcons();
});
