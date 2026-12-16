<?php
/**
 * Core Function Loader
 * Path: ./functions.php
 * @package KarsaStart
 */

use KarsaStart\Core\ThemeSetup;

if (!defined('ABSPATH')) {
    exit;
}

$autoloader = __DIR__ . '/vendor/autoload_packages.php';
if (file_exists($autoloader)) {
    require_once $autoloader;
}

function tailpress_setup(): TailPress\Framework\Theme
{
    return TailPress\Framework\Theme::instance()
        ->assets(
            fn($manager) => $manager
                ->withCompiler(
                    new TailPress\Framework\Assets\ViteCompiler,
                    fn($compiler) => $compiler
                        ->registerAsset('src/css/app.css')
                        ->registerAsset('src/js/app.js')
                        ->editorStyleFile('src/css/editor-style.css')
                )
                ->enqueueAssets()
        )
        ->features(fn($manager) => $manager->add(TailPress\Framework\Features\MenuOptions::class))
        ->menus(fn($manager) => $manager
            ->add('header', __('Header Menu', 'karsa-start'))
            ->add('footer', __('Footer Menu', 'karsa-start')))
        ->themeSupport(fn($manager) => $manager->add([
            'title-tag',
            'custom-logo',
            'post-thumbnails',
            'align-wide',
            'wp-block-styles',
            'responsive-embeds',
            'editor-styles',
            'html5' => [
                'search-form',
                'comment-form',
                'comment-list',
                'gallery',
                'caption',
            ]
        ]));
}
tailpress_setup();

define('THEME_DIR', get_template_directory());
define('THEME_URI', get_template_directory_uri());
define('THEME_VERSION', '1.0.0');

ThemeSetup::init();