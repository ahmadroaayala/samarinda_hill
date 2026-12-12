<?php
/**
 * Name: Cluster Basic Info
 * @package KarsaStart
 */

$wrapper_class = $args['wrapper_class'] ?? '';
$title = $args['title'] ?? '';
$location = $args['location'] ?? '';
$excerpt = $args['excerpt'] ?? '';
$features = $args['features'] ?? '';

if (empty($title))
  return;

?>

<div class="flex flex-col gap-3 <?= esc_attr($wrapper_class); ?>">

  <div class="flex flex-col gap-1">
    <h1><?= esc_html($title) ?></h1>

    <?php if (!empty($location)): ?>
      <p class="text-sm to-on-surface-variant/60 truncate"><?= esc_html($location) ?></p>
    <?php endif; ?>
  </div>

  <div class="flex flex-col gap-6">
    <?php if (!empty($excerpt)): ?>
      <p><?= esc_html($excerpt) ?></p>
    <?php endif; ?>

    <?php if (!empty($features)): ?>
      <div class="flex flex-wrap gap-3">
        <?php foreach ($features as $feature): ?>
          <span class="badge badge--secondary">
            <span class="label">
              <?= esc_html($feature['name']); ?>
            </span>
          </span>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

</div>