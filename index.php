<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<main class="site-main">
    <section class="fallback-page">
        <div class="container">
            <h1><?php bloginfo('name'); ?></h1>
            <p>Активируйте статическую главную страницу, чтобы увидеть тестовое задание.</p>
        </div>
    </section>
</main>
<?php get_footer(); ?>
