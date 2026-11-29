<?php
/**
 * Component: Card Unit Preview
 * @package KarsaStart
 */

$unit = $args['unit'] ?? [];

if (empty($unit))
  return;

?>

<article class="shrink-0 w-60 md:w-auto flex flex-col gap-4">
  <h3 class="text-lg sm:text-xl lg:text-2xl">
    <?= esc_html($unit['title']) ?>
  </h3>
</article>