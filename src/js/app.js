import {
  ArrowLeft,
  ArrowRight,
  ArrowUpRight,
  Bath,
  BedDouble,
  Building2,
  ChevronDown,
  ChevronLeft,
  ChevronRight,
  createIcons,
  ExternalLink,
  FileCheck2,
  FileText,
  Home,
  Lightbulb,
  MapPin,
  Maximize2,
  Menu,
  Phone,
  Shield,
  ShieldCheck,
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
    },
  });
};

window.initLucideIcons = initLucideIcons;

window.Alpine = Alpine;
Alpine.start();

document.addEventListener("DOMContentLoaded", () => {
  initLucideIcons();
});
