<?php
declare(strict_types=1);

namespace KarsaStart\Controllers;

use KarsaStart\Core\Helpers;
use KarsaStart\Models\ClusterModel;
use KarsaStart\Models\UnitModel;

class FrontPageController
{
  public function index(): void
  {
    // DATA
    $clusters = ClusterModel::getMany([
      'limit' => 3,
      'sort' => 'title_asc',
    ]);

    $all_units = UnitModel::getMany([
      'limit' => -1,
      'status' => 'ready',
      'sort' => 'price_asc',
    ]);

    $hero_units = \array_slice($all_units, 0, 6);
    $clusters_with_units = self::prepareClustersWithUnits($clusters, $all_units);
    $total_clusters = (int) (wp_count_posts('cluster')->publish ?? 0);

    // VIEW
    get_header(null, ['has_hero' => true]);

    Helpers::render('front-page/hero', [
      'items' => $hero_units,
      'total_clusters' => $total_clusters,
    ]);
    Helpers::render('front-page/showcase-cluster', [
      'items' => $clusters_with_units,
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