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
      'sort' => 'cheapest',
    ]);

    $hero_units = \array_slice($all_units, 0, 6);

    // VIEW
    get_header(null, ['has_hero' => true]);

    Helpers::render('front-page/hero', ['items' => $hero_units]);



    get_footer();
  }
}