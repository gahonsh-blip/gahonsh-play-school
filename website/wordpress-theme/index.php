<?php
/**
 * Theme fallback template.
 *
 * @package Gahonsh_Child_Play_School
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>
<main id="main-content" class="container page-content default-page">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <article <?php post_class('content-section'); ?>>
            <h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
            <?php the_excerpt(); ?>
        </article>
    <?php endwhile; else : ?>
        <h1><?php echo esc_html(gahonsh_t('home')); ?></h1>
    <?php endif; ?>
</main>
<?php get_footer(); ?>
