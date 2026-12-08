<?php
/**
 * Site footer.
 *
 * @package Gahonsh_Child_Play_School
 */
if (!defined('ABSPATH')) {
    exit;
}
?>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <a class="footer-brand" href="<?php echo esc_url(gahonsh_page_url('home')); ?>"><img class="footer-logo" src="<?php echo esc_url(get_template_directory_uri() . '/assets/brand/gahonsh-logo-192.png'); ?>" width="192" height="192" alt=""><span>GAHONSH COACHING CENTER</span></a>
            <p><?php echo esc_html(gahonsh_t('copyright')); ?></p>
        </div>
        <div>
            <h2><?php echo esc_html(gahonsh_current_language() === 'hi' ? 'जानकारी' : 'Explore'); ?></h2>
            <ul>
                <?php foreach (array('about', 'programs', 'daily-routine', 'child-safety', 'admissions', 'fees-facilities', 'parents', 'rules-guidelines', 'teachers', 'gallery', 'contact') as $footer_slug) : ?>
                    <li><a href="<?php echo esc_url(gahonsh_page_url($footer_slug)); ?>"><?php echo esc_html(gahonsh_page_label($footer_slug)); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div>
            <h2><?php echo esc_html(gahonsh_current_language() === 'hi' ? 'संपर्क' : 'Contact'); ?></h2>
            <address>
                <?php echo esc_html(gahonsh_current_language() === 'hi' ? 'ऊपर बालालोंग, अरकी, खूंटी, झारखंड 835225' : 'Upar Balalong, Arki, Khunti, Jharkhand 835225'); ?><br>
                <a href="tel:+918825183628">8825183628</a><br>
                <a href="mailto:gahonsh@gmail.com">gahonsh@gmail.com</a>
            </address>
        </div>
    </div>
    <div class="container footer-bottom">
        <p><?php echo esc_html(gahonsh_t('not_verified')); ?></p>
        <small>&copy; <?php echo esc_html(wp_date('Y')); ?> GAHONSH COACHING CENTER</small>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
