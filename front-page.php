<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<main class="site-main">
    <?php get_template_part('template-parts/section', 'hero'); ?>
    <?php get_template_part('template-parts/section', 'advantages'); ?>

    <section class="contact-placeholder" id="contact-form">
        <div class="container">
            <div class="contact-placeholder__box">
                <h2>Оставить заявку</h2>
                <p>Здесь можно разместить форму обратной связи, например Contact Form 7 или кастомную форму темы.</p>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>
