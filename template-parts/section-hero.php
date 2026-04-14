<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$hero_title = function_exists('get_field') ? (string) get_field('hero_title') : '';
$hero_text = function_exists('get_field') ? (string) get_field('hero_text') : '';
$hero_button_text = function_exists('get_field') ? (string) get_field('hero_button_text') : '';
$hero_button_link = function_exists('get_field') ? get_field('hero_button_link') : null;

$hero_title = $hero_title !== '' ? $hero_title : 'Производство шумопоглощающих материалов';
$hero_text = $hero_text !== '' ? $hero_text : 'Разрабатываем и производим современные акустические материалы для промышленных объектов, коммерческих помещений и жилых пространств.';
$button_text = $hero_button_text !== '' ? $hero_button_text : 'Оставить заявку';
$button_url = is_array($hero_button_link) && !empty($hero_button_link['url']) ? (string) $hero_button_link['url'] : '#contact-form';
?>
<section class="hero" aria-labelledby="hero-title">
    <div class="hero__background" aria-hidden="true">
        <span class="hero__shape hero__shape--one"></span>
        <span class="hero__shape hero__shape--two"></span>
        <span class="hero__shape hero__shape--three"></span>
        <span class="hero__grid"></span>
    </div>

    <div class="container hero__content">
        <div class="hero__text">
            <p class="hero__eyebrow">Акустические решения для бизнеса и промышленности</p>
            <h1 id="hero-title"><?php echo esc_html($hero_title); ?></h1>
            <p class="hero__description"><?php echo esc_html($hero_text); ?></p>
            <a href="<?php echo esc_url($button_url); ?>" class="hero__button js-hero-button"><?php echo esc_html($button_text); ?></a>
        </div>
    </div>
</section>
