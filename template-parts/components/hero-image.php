<?php
/**
 * Component: Hero Image
 * @package KarsaStart
 */

$url = $args['url'] ?? '';
$alt = $args['alt'] ?? __('Image Alt', 'karsa_start');

if (empty($url))
  return;

?>

<div class="aspect-4/3 medium:container medium:block medium:max-h-80 expanded:max-h-96">
  <img
    class="w-full h-full object-cover medium:rounded-xl medium:overflow-hidden"
    src="<?= esc_url($url) ?>"
    alt="<?= esc_attr($alt) ?>">
</div>