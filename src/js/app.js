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
  Phone,
  ShieldCheck,
  Trees,
  X,
} from "lucide";
import Alpine from "alpinejs";
import horizontalSlider from "./components/horizontal-slider.js";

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
    },
  });
};

window.initLucideIcons = initLucideIcons;

window.Alpine = Alpine;
Alpine.data("horizontalSlider", horizontalSlider);

Alpine.start();

document.addEventListener("DOMContentLoaded", () => {
  initLucideIcons();
});
