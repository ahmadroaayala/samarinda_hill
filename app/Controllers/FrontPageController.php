<?php
declare(strict_types=1);

namespace KarsaStart\Controllers;

use KarsaStart\Core\Helpers;
use KarsaStart\Models\ClusterModel;
use KarsaStart\Models\FacilityModel;
use KarsaStart\Models\PostModel;
use KarsaStart\Models\UnitModel;

class FrontPageController
{
  public function index(): void
  {
    // DATA
    $featured_clusters = ClusterModel::getMany([
      'limit' => 3,
      'sort' => 'title_asc',
    ]);

    $all_units = UnitModel::getMany([
      'limit' => -1,
      'status' => 'ready',
      'sort' => 'price_asc',
    ]);

    $featured_units = \array_slice($all_units, 0, 6);
    $clusters_with_units = self::prepareClustersWithUnits($featured_clusters, $all_units);
    $total_clusters = (int) (wp_count_posts('cluster')->publish ?? 0);

    $featured_facility = FacilityModel::getMany([
      'limit' => 3,
      'sort' => 'title_asc',
    ]);

    $latest_post = PostModel::getMany([
      'limit' => 3,
      'sort' => 'date_desc'
    ]);

    // VIEW
    get_header(null, ['has_hero' => true]);

    Helpers::render('front-page/modules/hero', [
      'items' => $featured_units,
      'total_clusters' => $total_clusters,
    ]);

    Helpers::render('front-page/modules/showcase-cluster', [
      'wrapper_class' => 'bg-surface-light',
      'items' => $clusters_with_units,
      'archive_url' => get_post_type_archive_link('cluster')
    ]);

    Helpers::render('front-page/modules/value-proposition', [
      'wrapper_class' => 'bg-surface-dark',
      'img_url' => ($featured_clusters[1]['thumbnail_url'] ?? '')
        ?: ($featured_clusters[0]['thumbnail_url'] ?? ''),
    ]);

    Helpers::render('front-page/modules/showcase-unit', [
      'wrapper_class' => 'bg-surface-light',
      'archive_url' => get_post_type_archive_link('unit'),
      'items' => $featured_units
    ]);

    Helpers::render('commons/modules/kpr-simulator', [
      'wrapper_class' => 'bg-surface-dark',
      'items' => $featured_units
    ]);

    Helpers::render('front-page/modules/showcase-facility', [
      'wrapper_class' => 'bg-surface-light',
      'archive_url' => get_post_type_archive_link('facility'),
      'items' => $featured_facility
    ]);

    Helpers::render('front-page/modules/latest-post', [
      'wrapper_class' => 'bg-surface-dark',
      'archive_url' => get_post_type_archive_link('post'),
      'posts' => $latest_post
    ]);

    Helpers::render('front-page/modules/call-to-action', [
      'thumbnail_url' => $featured_clusters[0]['thumbnail_url'] ?? ''
    ]);

    get_footer();
  }

  private static function prepareClustersWithUnits(array $clusters, array $units): array
  {
    $units_by_cluster = [];

    foreach ($units as $unit) {
      $cid = (int) ($unit['cluster_id'] ?? 0);
      if ($cid > 0) {
        $units_by_cluster[$cid][] = $unit;
      }
    }

    foreach ($clusters as $index => $cluster) {
      $cluster_units = $units_by_cluster[$cluster['id']] ?? [];
      $clusters[$index]['unit_count'] = \count($cluster_units);
      $clusters[$index]['units'] = $cluster_units;
    }

    return $clusters;
  }
}