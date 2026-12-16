<?php
// Path: app/Core/Format.php
declare(strict_types=1);

namespace KarsaStart\Core;

class Format
{
  public static function rupiah(int|string $price): string
  {
    if (empty($price) || !is_numeric($price) || $price === 0) {
      return __('Hubungi Kami', 'karsa-start');
    }

    $price = (float) $price;

    return 'Rp' . number_format($price, 0, ',', '.');
  }
}
