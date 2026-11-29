import {
  ArrowLeft,
  ArrowRight,
  Building2,
  ChevronDown,
  ChevronLeft,
  ChevronRight,
  createIcons,
  ExternalLink,
  FileText,
  Lightbulb,
  MapPin,
  Menu,
  Phone,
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
    },
  });
};

window.initLucideIcons = initLucideIcons;

window.Alpine = Alpine;
Alpine.start();

document.addEventListener("DOMContentLoaded", () => {
  initLucideIcons();
});
