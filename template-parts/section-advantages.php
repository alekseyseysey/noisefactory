<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$section_title = function_exists('get_field') ? (string) get_field('advantages_title') : '';
$section_description = function_exists('get_field') ? (string) get_field('advantages_description') : '';

$section_title = $section_title !== '' ? $section_title : 'Наши преимущества';
$section_description = $section_description !== '' ? $section_description : 'Почему клиенты выбирают наши шумопоглощающие материалы.';
?>
<section class="advantages" id="advantages" aria-labelledby="advantages-title">
    <div class="container">
        <div class="section-heading">
            <h2 id="advantages-title"><?php echo esc_html($section_title); ?></h2>
            <p><?php echo esc_html($section_description); ?></p>
        </div>

        <div class="advantages__grid js-advantages-grid">
            <?php if (function_exists('have_rows') && have_rows('advantages_items')) : ?>
                <?php $index = 0; ?>
                <?php while (have_rows('advantages_items')) : the_row(); ?>
                    <?php
                    $icon = get_sub_field('icon');
                    $title = (string) get_sub_field('title');
                    $description = (string) get_sub_field('description');
                    $link = get_sub_field('link');
                    $delay = $index * 100;
                    ?>
                    <article class="advantage-card js-advantage-card" style="transition-delay: <?php echo esc_attr((string) $delay); ?>ms;">
                        <div class="advantage-card__icon" aria-hidden="true">
                            <?php if (is_array($icon) && !empty($icon['url'])) : ?>
                                <img src="<?php echo esc_url((string) $icon['url']); ?>" alt="<?php echo esc_attr((string) ($icon['alt'] ?? '')); ?>" width="48" height="48">
                            <?php else : ?>
                                <svg viewBox="0 0 48 48" width="48" height="48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="6" y="6" width="36" height="36" rx="12" fill="currentColor" opacity="0.12"/>
                                    <path d="M16 25L22 31L33 18" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            <?php endif; ?>
                        </div>
                        <h3 class="advantage-card__title"><?php echo esc_html($title); ?></h3>
                        <p class="advantage-card__text"><?php echo esc_html($description); ?></p>
                        <?php if (is_array($link) && !empty($link['url']) && !empty($link['title'])) : ?>
                            <a
                                class="advantage-card__link"
                                href="<?php echo esc_url((string) $link['url']); ?>"
                                target="<?php echo esc_attr((string) ($link['target'] ?: '_self')); ?>"
                            >
                                <?php echo esc_html((string) $link['title']); ?>
                            </a>
                        <?php endif; ?>
                    </article>
                    <?php $index++; ?>
                <?php endwhile; ?>
            <?php else : ?>
                <?php foreach (noisefactory_get_default_advantages() as $index => $item) : ?>
                    <article class="advantage-card js-advantage-card" style="transition-delay: <?php echo esc_attr((string) ($index * 100)); ?>ms;">
                        <div class="advantage-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 48 48" width="48" height="48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="6" y="6" width="36" height="36" rx="12" fill="currentColor" opacity="0.12"/>
                                <path d="M16 25L22 31L33 18" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <h3 class="advantage-card__title"><?php echo esc_html($item['title']); ?></h3>
                        <p class="advantage-card__text"><?php echo esc_html($item['description']); ?></p>
                        <a class="advantage-card__link" href="<?php echo esc_url($item['link']['url']); ?>"><?php echo esc_html($item['link']['title']); ?></a>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
