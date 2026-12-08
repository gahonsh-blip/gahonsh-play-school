<?php
/**
 * Site header.
 *
 * @package Gahonsh_Child_Play_School
 */
if (!defined('ABSPATH')) {
    exit;
}
?><!doctype html>
<html<?php gahonsh_body_language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php echo esc_html(gahonsh_t('skip')); ?></a>
<header class="site-header">
    <div class="topline">
        <div class="container topline-inner">
            <span><?php echo esc_html(gahonsh_t('contact_heading')); ?></span>
            <a href="tel:+918825183628">8825183628</a>
            <a href="mailto:gahonsh@gmail.com">gahonsh@gmail.com</a>
            <a class="language-switch" href="<?php echo esc_url(gahonsh_language_url(gahonsh_current_language() === 'en' ? 'hi' : 'en')); ?>" lang="<?php echo esc_attr(gahonsh_current_language() === 'en' ? 'hi-IN' : 'en-IN'); ?>" aria-label="<?php echo esc_attr(gahonsh_t('language_label')); ?>">
                <?php echo esc_html(gahonsh_t('language')); ?>
            </a>
        </div>
    </div>
    <div class="container header-main">
        <a class="brand" href="<?php echo esc_url(gahonsh_page_url('home')); ?>" aria-label="GAHONSH COACHING CENTER – ऊपर वाला आलम चाइल्ड प्ले स्कूल">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <img class="theme-logo" src="<?php echo esc_url(get_template_directory_uri() . '/assets/brand/gahonsh-logo-192.png'); ?>" width="192" height="192" alt="" aria-hidden="true">
                <span class="brand-name"><strong>GAHONSH</strong><small><?php echo esc_html(gahonsh_current_language() === 'hi' ? 'ऊपर वाला आलम चाइल्ड प्ले स्कूल' : 'COACHING CENTER · CHILD PLAY SCHOOL'); ?></small></span>
            <?php endif; ?>
        </a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation">
            <span class="nav-toggle-icon" aria-hidden="true">☰</span>
            <span><?php echo esc_html(gahonsh_t('menu')); ?></span>
        </button>
        <nav class="primary-navigation" id="primary-navigation" aria-label="<?php echo esc_attr(gahonsh_current_language() === 'hi' ? 'मुख्य नेविगेशन' : 'Primary navigation'); ?>">
            <ul>
                <?php foreach (array('about', 'programs', 'daily-routine', 'gallery', 'child-safety', 'admissions', 'rules-guidelines', 'contact') as $nav_slug) : ?>
                    <li><a href="<?php echo esc_url(gahonsh_page_url($nav_slug)); ?>"><?php echo esc_html(gahonsh_page_label($nav_slug)); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </div>
</header>
