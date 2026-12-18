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

Alpine.start();

document.addEventListener("DOMContentLoaded", () => {
  initLucideIcons();
});
