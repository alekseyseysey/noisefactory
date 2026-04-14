<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

function noisefactory_theme_setup(): void
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);

    register_nav_menus([
        'primary' => __('Primary Menu', 'noisefactory'),
    ]);
}
add_action('after_setup_theme', 'noisefactory_theme_setup');

function noisefactory_enqueue_assets(): void
{
    $theme_dir = get_template_directory();
    $theme_uri = get_template_directory_uri();

    wp_enqueue_style(
        'noisefactory-main',
        $theme_uri . '/assets/css/main.css',
        [],
        (string) filemtime($theme_dir . '/assets/css/main.css')
    );

    wp_enqueue_script(
        'noisefactory-main',
        $theme_uri . '/assets/js/main.js',
        [],
        (string) filemtime($theme_dir . '/assets/js/main.js'),
        true
    );
}
add_action('wp_enqueue_scripts', 'noisefactory_enqueue_assets');

function noisefactory_register_acf_options(): void
{
    if (function_exists('acf_add_options_page')) {
        acf_add_options_page([
            'page_title' => __('Theme Settings', 'noisefactory'),
            'menu_title' => __('Theme Settings', 'noisefactory'),
            'menu_slug'  => 'theme-settings',
            'capability' => 'edit_posts',
            'redirect'   => false,
        ]);
    }
}
add_action('acf/init', 'noisefactory_register_acf_options');

function noisefactory_get_default_advantages(): array
{
    return [
        [
            'title' => 'Собственное производство',
            'description' => 'Полный контроль качества на каждом этапе изготовления материалов.',
            'link' => [
                'url' => '#',
                'title' => 'Подробнее',
                'target' => '_self',
            ],
        ],
        [
            'title' => 'Акустическая эффективность',
            'description' => 'Материалы снижают уровень шума в офисах, цехах и технических помещениях.',
            'link' => [
                'url' => '#',
                'title' => 'Подробнее',
                'target' => '_self',
            ],
        ],
        [
            'title' => 'Индивидуальные решения',
            'description' => 'Подбираем толщину, состав и формат под конкретный объект.',
            'link' => [
                'url' => '#',
                'title' => 'Подробнее',
                'target' => '_self',
            ],
        ],
        [
            'title' => 'Быстрые сроки поставки',
            'description' => 'Организуем производство и логистику без лишних задержек.',
            'link' => [
                'url' => '#',
                'title' => 'Подробнее',
                'target' => '_self',
            ],
        ],
        [
            'title' => 'Сертифицированные материалы',
            'description' => 'Используем безопасные и проверенные компоненты для разных сценариев.',
            'link' => [
                'url' => '#',
                'title' => 'Подробнее',
                'target' => '_self',
            ],
        ],
        [
            'title' => 'Техническая поддержка',
            'description' => 'Помогаем подобрать решение и консультируем по монтажу и эксплуатации.',
            'link' => [
                'url' => '#',
                'title' => 'Подробнее',
                'target' => '_self',
            ],
        ],
    ];
}

function noisefactory_print_ga4(): void
{
    $ga_id = 'G-EG07P4CVJ6';

    if ($ga_id === '') {
        return;
    }
    ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr($ga_id); ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);} 
        gtag('js', new Date());
        gtag('config', '<?php echo esc_js($ga_id); ?>');
    </script>
    <?php
}
add_action('wp_head', 'noisefactory_print_ga4', 20);
