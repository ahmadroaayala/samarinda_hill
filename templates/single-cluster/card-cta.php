<?php
/**
 * Name: Card CTA
 * @package KarsaStart
 */

use KarsaStart\Core\Format;

$price = $args['price'] ?? 0;

?>

<div
  class="bg-surface-container-lowest shadow-md p-6 border border-outline-variant rounded-xl flex gap-4 flex-col">
  <div class="flex flex-col">
    <span class="text-sm">
      <?= esc_html__('Harga mulai dari', 'karsa_start') ?>
    </span>
    <span class="h3 font-bold text-on-surface">
      <?= esc_html(Format::rupiah($price)) ?>
    </span>
  </div>

  <div class="flex flex-col gap-2">

    <a class="btn btn--primary self-stretch" href="#">
      <span class="label">
        <?= esc_html__('Konsultasi', 'karsa_start') ?>
      </span>
    </a>
    <a class="btn btn--primary btn--outline self-stretch" href="#units">
      <span class="label">
        <?= esc_html__('Lihat unit', 'karsa_start') ?>
      </span>
    </a>

  </div>
</div>