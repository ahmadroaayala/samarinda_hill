<?php
// Path: app/Core/ThemeSetup.php
declare(strict_types=1);

namespace KarsaStart\Core;

use WP_Query;
class ThemeSetup
{

    public static function init(): void
    {
        add_action('tgmpa_register', [self::class, 'registerRequiredPlugins']);
        add_action('pre_get_posts', [self::class, 'modifyMainQueries']);
    }

    // Autoload theme plugins
    public static function registerRequiredPlugins(): void
    {
        if (!function_exists('tgmpa')) {
            return;
        }

        $plugins = [
            [
                'name' => 'Advanced Custom Fields',
                'slug' => 'advanced-custom-fields',
                'required' => true,
            ],
            [
                'name' => 'ACF Galerie 4',
                'slug' => 'acf-galerie-4',
                'required' => true,
            ],
        ];

        $config = [
            'id' => 'karsa-start-tgmpa',
            'has_notices' => true,
            'dismissable' => true,
            'is_automatic' => true,
        ];

        tgmpa($plugins, $config);

    }

    // Modify main for an archive CPT
    public static function modifyMainQueries(WP_Query $query): void
    {
        if (is_admin() || !$query->is_main_query()) {
            return;
        }

        // Cluster
        if ($query->is_post_type_archive('cluster')) {
        }

        // Unit
        if ($query->is_post_type_archive('unit')) {
        }
    }

}
