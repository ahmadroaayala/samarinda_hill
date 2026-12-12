export default function horizontalSlider() {
  return {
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
  };
}
