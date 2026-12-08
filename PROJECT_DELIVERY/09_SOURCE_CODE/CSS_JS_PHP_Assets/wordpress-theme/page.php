<?php
/**
 * Page content renderer.
 *
 * @package Gahonsh_Child_Play_School
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
if (have_posts()) {
    the_post();
}
global $gahonsh_virtual_page_slug;
$slug = $gahonsh_virtual_page_slug
    ? sanitize_key($gahonsh_virtual_page_slug)
    : get_post_field('post_name', get_the_ID());
$data = gahonsh_content($slug);
$language = gahonsh_current_language();
$is_hi = $language === 'hi';
?>
<main id="main-content" class="page-main">
    <?php if ($data) : ?>
        <section class="page-hero">
            <div class="container">
                <p class="eyebrow"><?php echo esc_html($data['eyebrow'][$language]); ?></p>
                <h1><?php echo esc_html(gahonsh_page_label($slug)); ?></h1>
                <p class="page-intro"><?php echo esc_html($data['intro'][$language]); ?></p>
            </div>
        </section>
        <?php $page_photo = gahonsh_authorized_featured_image(get_the_ID()); ?>
        <?php if ($page_photo) : ?>
            <div class="container page-image"><?php echo $page_photo; ?></div>
        <?php endif; ?>
        <div class="container page-content">
            <?php if ($slug === 'daily-routine' && !empty($data['schedule'])) : ?>
                <p class="notice"><?php echo esc_html(gahonsh_t('hours_note')); ?></p>
                <div class="download-row">
                    <?php if (gahonsh_resource_url('DAILY-ACTIVITY-TIMETABLE-HINDI.pdf')) : ?>
                        <a class="button button-light no-print" href="<?php echo esc_url(gahonsh_resource_url($language === 'hi' ? 'DAILY-ACTIVITY-TIMETABLE-HINDI.pdf' : 'DAILY-ACTIVITY-TIMETABLE-ENGLISH.pdf')); ?>" download><?php echo esc_html(gahonsh_t('download_timetable')); ?></a>
                    <?php endif; ?>
                    <button class="button button-light no-print" type="button" data-print-schedule><?php echo esc_html(gahonsh_t('print_timetable')); ?></button>
                </div>
                <div class="table-wrap">
                    <table class="schedule-table">
                        <caption><?php echo esc_html($is_hi ? 'प्रस्तावित दैनिक गतिविधि समय-सारणी' : 'Proposed daily activity timetable'); ?></caption>
                        <thead><tr><th><?php echo esc_html($is_hi ? 'समय' : 'Time'); ?></th><th><?php echo esc_html($is_hi ? 'गतिविधि' : 'Activity'); ?></th><th><?php echo esc_html($is_hi ? 'अवधि' : 'Duration'); ?></th></tr></thead>
                        <tbody>
                            <?php $total_minutes = 0; foreach ($data['schedule'] as $item) : $total_minutes += (int) $item['minutes']; ?>
                                <tr><td><?php echo esc_html($item['time']); ?></td><td><?php echo esc_html($item[$language]); ?></td><td><?php echo esc_html((string) $item['minutes'] . ' ' . ($is_hi ? 'मिनट' : 'minutes')); ?></td></tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot><tr><th colspan="2"><?php echo esc_html($is_hi ? 'कुल समय' : 'Total duration'); ?></th><th><?php echo esc_html((string) $total_minutes . ' ' . ($is_hi ? 'मिनट' : 'minutes')); ?></th></tr></tfoot>
                    </table>
                </div>
            <?php else : ?>
                <?php foreach ($data['sections'] as $section) : ?>
                    <section class="content-section">
                        <h2><?php echo esc_html($section['title'][$language]); ?></h2>
                        <p><?php echo esc_html($section['copy'][$language]); ?></p>
                    </section>
                <?php endforeach; ?>
            <?php endif; ?>

            <?php if ($slug === 'about') : ?>
                <div class="card-grid vision-grid">
                    <article class="feature-card"><h2><?php echo esc_html(gahonsh_t('vision_title')); ?></h2><p><?php echo esc_html(gahonsh_t('vision_copy')); ?></p></article>
                    <article class="feature-card"><h2><?php echo esc_html(gahonsh_t('mission_title')); ?></h2><p><?php echo esc_html(gahonsh_t('mission_copy')); ?></p></article>
                </div>
            <?php endif; ?>

            <?php if ($slug === 'parents') : ?>
                <section class="faq-section">
                    <h2><?php echo esc_html(gahonsh_t('faq_title')); ?></h2>
                    <?php foreach (array('documents', 'fee', 'photos') as $faq_key) : ?>
                        <details class="faq-item">
                            <summary><?php echo esc_html(gahonsh_t('faq_' . $faq_key . '_q')); ?></summary>
                            <p><?php echo esc_html(gahonsh_t('faq_' . $faq_key . '_a')); ?></p>
                        </details>
                    <?php endforeach; ?>
                </section>
            <?php endif; ?>

            <?php if ($slug === 'fees-facilities') : ?>
                <aside class="notice notice-warm"><?php echo esc_html(gahonsh_t('fee_note')); ?></aside>
                <p><?php echo esc_html(gahonsh_t('not_verified')); ?></p>
                <p class="notice"><?php echo esc_html($is_hi ? 'कक्षा, खेल क्षेत्र, शौचालय, पानी, सामग्री, परिवहन और भोजन जैसी सुविधाएँ स्कूल से देखकर और पुष्टि करके ही मानें। वेबसाइट किसी सुविधा की उपलब्धता की पुष्टि नहीं करती।' : 'Check the classroom, play area, toilets, water, learning materials, transport and meals directly with the school. This website does not confirm that any facility is available.'); ?></p>
            <?php endif; ?>

            <?php if ($slug === 'admissions') : ?>
                <?php
                $admission_status = isset($_GET['admission_status']) && is_string($_GET['admission_status'])
                    ? sanitize_key(wp_unslash($_GET['admission_status']))
                    : '';
                $admission_status_key = array(
                    'accepted'    => 'online_admission_accepted',
                    'disabled'    => 'online_admission_status_disabled',
                    'invalid'     => 'online_admission_invalid',
                    'limited'     => 'online_admission_limited',
                    'unavailable' => 'online_admission_unavailable',
                    'spam'        => 'online_admission_invalid',
                );
                $admission_status_is_error = in_array($admission_status, array('invalid', 'limited', 'unavailable', 'spam'), true);
                $online_admissions_ready = gahonsh_online_admissions_ready() && is_ssl();
                $retention_notice = gahonsh_sanitize_admission_retention_notice(
                    get_theme_mod('gahonsh_admission_retention_notice', '')
                );
                ?>
                <section class="form-panel online-admission-panel" aria-labelledby="online-admission-title">
                    <p class="eyebrow"><?php echo esc_html($is_hi ? 'ईमेल द्वारा ऑनलाइन पूछताछ' : 'ONLINE EMAIL ENQUIRY'); ?></p>
                    <h2 id="online-admission-title"><?php echo esc_html(gahonsh_t('online_admission_title')); ?></h2>
                    <?php if (isset($admission_status_key[$admission_status])) : ?>
                        <p class="notice<?php echo $admission_status === 'accepted' ? ' notice-success' : ' notice-warm'; ?>" role="<?php echo $admission_status_is_error ? 'alert' : 'status'; ?>"><?php echo esc_html(gahonsh_t($admission_status_key[$admission_status])); ?></p>
                    <?php endif; ?>
                    <?php if ($online_admissions_ready) : ?>
                        <p class="notice"><?php echo esc_html(gahonsh_t('online_admission_intro')); ?></p>
                        <p class="notice"><?php echo esc_html(sprintf(gahonsh_t('online_admission_privacy'), $retention_notice)); ?></p>
                        <p class="small-note"><?php echo esc_html(gahonsh_t('online_admission_sensitive')); ?></p>
                        <form class="enquiry-form admission-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                            <input type="hidden" name="action" value="gahonsh_admission">
                            <input type="hidden" name="language" value="<?php echo esc_attr($language); ?>">
                            <?php wp_nonce_field('gahonsh_admission', 'gahonsh_admission_nonce'); ?>
                            <label class="form-field"><span><?php echo esc_html(gahonsh_t('child_name')); ?></span><input type="text" name="child_name" maxlength="120" autocomplete="off" required></label>
                            <label class="form-field"><span><?php echo esc_html(gahonsh_t('dob')); ?></span><input type="date" name="child_dob" required></label>
                            <label class="form-field"><span><?php echo esc_html(gahonsh_t('gender')); ?></span><select name="child_gender"><option value=""><?php echo esc_html(gahonsh_t('online_admission_gender_choose')); ?></option><option value="girl"><?php echo esc_html(gahonsh_t('online_admission_gender_girl')); ?></option><option value="boy"><?php echo esc_html(gahonsh_t('online_admission_gender_boy')); ?></option><option value="other"><?php echo esc_html(gahonsh_t('online_admission_gender_other')); ?></option><option value="prefer_not_to_say"><?php echo esc_html(gahonsh_t('online_admission_gender_prefer')); ?></option></select></label>
                            <label class="form-field"><span><?php echo esc_html(gahonsh_t('father_name')); ?></span><input type="text" name="father_name" maxlength="120" autocomplete="off"></label>
                            <label class="form-field"><span><?php echo esc_html(gahonsh_t('mother_name')); ?></span><input type="text" name="mother_name" maxlength="120" autocomplete="off"></label>
                            <label class="form-field"><span><?php echo esc_html(gahonsh_t('guardian_name')); ?></span><input type="text" name="guardian_name" maxlength="120" autocomplete="name" required></label>
                            <label class="form-field"><span><?php echo esc_html(gahonsh_t('relationship')); ?></span><input type="text" name="relationship" maxlength="80" required></label>
                            <label class="form-field"><span><?php echo esc_html(gahonsh_t('phone')); ?></span><input type="tel" name="guardian_phone" maxlength="30" autocomplete="tel" required></label>
                            <label class="form-field"><span><?php echo esc_html(gahonsh_t('email')); ?></span><input type="email" name="guardian_email" maxlength="254" autocomplete="email"></label>
                            <label class="form-field form-field-wide"><span><?php echo esc_html(gahonsh_t('address')); ?></span><textarea name="address" maxlength="600" rows="3" autocomplete="street-address" required></textarea></label>
                            <label class="form-field"><span><?php echo esc_html(gahonsh_t('emergency_name')); ?></span><input type="text" name="emergency_name" maxlength="120"></label>
                            <label class="form-field"><span><?php echo esc_html(gahonsh_t('emergency_phone')); ?></span><input type="tel" name="emergency_phone" maxlength="30"></label>
                            <label class="form-field"><span><?php echo esc_html(gahonsh_t('program')); ?></span><input type="text" name="program" maxlength="120"></label>
                            <label class="form-field"><span><?php echo esc_html(gahonsh_t('previous_school')); ?></span><input type="text" name="previous_school" maxlength="160"></label>
                            <label class="form-field"><span><?php echo esc_html(gahonsh_t('admission_date')); ?></span><input type="date" name="admission_date"></label>
                            <label class="form-field form-field-wide"><span><?php echo esc_html(gahonsh_t('additional_info')); ?></span><textarea name="additional_info" maxlength="600" rows="3"></textarea></label>
                            <p class="small-note form-field-wide"><?php echo esc_html(gahonsh_t('online_admission_sensitive')); ?></p>
                            <label class="consent-note form-field-wide"><input type="checkbox" name="privacy_consent" value="1" required><span><?php echo esc_html(gahonsh_t('online_admission_consent')); ?></span></label>
                            <div class="honeypot-field" aria-hidden="true"><label><?php echo esc_html(gahonsh_t('online_admission_spam')); ?><input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                            <button class="button button-primary form-field-wide" type="submit"><?php echo esc_html(gahonsh_t('online_admission_submit')); ?></button>
                        </form>
                    <?php else : ?>
                        <p class="notice notice-warm" role="status"><?php echo esc_html(gahonsh_t('online_admission_disabled')); ?></p>
                    <?php endif; ?>
                </section>
                <section class="form-panel" aria-labelledby="admission-form-title">
                    <p class="eyebrow"><?php echo esc_html($is_hi ? 'प्रिंट करने योग्य फॉर्म' : 'PRINTABLE FORM'); ?></p>
                    <h2 id="admission-form-title"><?php echo esc_html($is_hi ? 'अभिभावक जानकारी फॉर्म' : 'Parent admission information form'); ?></h2>
                    <p class="notice"><?php echo esc_html(gahonsh_t('form_notice')); ?></p>
                    <p><a class="button button-light no-print" href="<?php echo esc_url(gahonsh_resource_url('PARENT-ADMISSION-FORM.pdf')); ?>" download><?php echo esc_html(gahonsh_t('download_form')); ?></a></p>
                    <div class="print-form">
                        <h3><?php echo esc_html(gahonsh_t('form_child')); ?></h3>
                        <div class="form-grid">
                            <?php gahonsh_print_field('child_name', 'text'); ?>
                            <?php gahonsh_print_field('dob', 'date'); ?>
                            <?php gahonsh_print_field('gender', 'text', false); ?>
                        </div>
                        <h3><?php echo esc_html(gahonsh_t('form_guardian')); ?></h3>
                        <div class="form-grid">
                            <?php gahonsh_print_field('father_name', 'text'); ?>
                            <?php gahonsh_print_field('mother_name', 'text'); ?>
                            <?php gahonsh_print_field('guardian_name', 'text'); ?>
                            <?php gahonsh_print_field('relationship', 'text'); ?>
                            <?php gahonsh_print_field('phone', 'tel'); ?>
                            <?php gahonsh_print_field('email', 'email', false); ?>
                            <?php gahonsh_print_field('address', 'text', true); ?>
                        </div>
                        <h3><?php echo esc_html(gahonsh_t('form_admission_details')); ?></h3>
                        <div class="form-grid">
                            <?php gahonsh_print_field('program', 'text'); ?>
                            <?php gahonsh_print_field('previous_school', 'text'); ?>
                            <?php gahonsh_print_field('admission_date', 'date'); ?>
                            <?php gahonsh_print_field('additional_info', 'text', true); ?>
                        </div>
                        <h3><?php echo esc_html(gahonsh_t('form_health')); ?></h3>
                        <div class="form-grid">
                            <?php gahonsh_print_field('emergency_name', 'text'); ?>
                            <?php gahonsh_print_field('emergency_phone', 'tel'); ?>
                            <?php gahonsh_print_field('allergies', 'text', true); ?>
                        </div>
                        <p class="small-note"><?php echo esc_html($is_hi ? 'बच्चे की फोटो के उपयोग के लिए अलग, स्पष्ट और लिखित अनुमति स्कूल में लें; यह फॉर्म उस अनुमति को दर्ज नहीं करता।' : 'Obtain separate, clear written permission before using a child’s photo; this form does not record that permission.'); ?></p>
                        <div class="signature-row"><span><?php echo esc_html(gahonsh_t('signature')); ?></span><span><?php echo esc_html(gahonsh_t('date')); ?></span></div>
                    </div>
                    <button class="button button-primary no-print" type="button" data-print-form><?php echo esc_html(gahonsh_t('print_form')); ?></button>
                    <p class="contact-actions"><a class="button button-light" href="<?php echo esc_url(add_query_arg('enquiry_topic', 'admissions', gahonsh_page_url('contact')) . '#contact-form'); ?>"><?php echo esc_html(gahonsh_t('admission_enquiry')); ?></a></p>
                </section>
            <?php endif; ?>

            <?php if ($slug === 'rules-guidelines') : ?>
                <section class="source-panel" aria-labelledby="source-title">
                    <h2 id="source-title"><?php echo esc_html(gahonsh_t('official_sources')); ?></h2>
                    <ol class="source-list">
                        <li><a href="https://jharkhand.jharkhand.gov.in/Home/ViewDoc?id=D025DO003SD00629072019015406590" target="_blank" rel="noopener noreferrer"><?php echo esc_html($is_hi ? 'झारखंड राज्य प्ले स्कूल (मान्यता और नियंत्रण) नियम, 2017 — झारखंड सरकार का आधिकारिक PDF' : 'Jharkhand State Play Schools (Recognition and Control) Rules, 2017 — official Government of Jharkhand PDF'); ?></a></li>
                        <li><a href="https://www.ncpcr.gov.in/public/index.php/viewPdf/17835062196a4e252b6e7ad_c.pdf" target="_blank" rel="noopener noreferrer"><?php echo esc_html($is_hi ? 'NCPCR — निजी प्ले स्कूलों के लिए नियामक दिशानिर्देश' : 'NCPCR — Regulatory Guidelines for Private Play Schools'); ?></a></li>
                        <li><a href="https://ncert.nic.in/pdf/NCF_for_Foundational_Stage_20_October_2022.pdf" target="_blank" rel="noopener noreferrer"><?php echo esc_html($is_hi ? 'NCERT — National Curriculum Framework for the Foundational Stage, 2022' : 'NCERT — National Curriculum Framework for the Foundational Stage, 2022'); ?></a></li>
                    </ol>
                    <?php if (gahonsh_resource_url('GOVERNMENT-GUIDELINES-RESEARCH.pdf')) : ?>
                        <p><a class="button button-light no-print" href="<?php echo esc_url(gahonsh_resource_url('GOVERNMENT-GUIDELINES-RESEARCH.pdf')); ?>" download><?php echo esc_html(gahonsh_t('download_rules')); ?></a></p>
                    <?php endif; ?>
                    <p><?php echo esc_html(gahonsh_t('legal_note')); ?></p>
                    <p class="small-note"><?php echo esc_html($is_hi ? 'स्रोत लिंक 6 दिसंबर 2026 को जाँचे गए; लिंक उपलब्ध होना नियमों के वर्तमान लागू होने की पुष्टि नहीं है।' : 'Source URLs checked on 6 December 2026; an available link does not confirm that a rule is currently in force.'); ?></p>
                </section>
            <?php endif; ?>

            <?php if ($slug === 'contact') : ?>
                <section class="contact-panel">
                    <h2><?php echo esc_html(gahonsh_t('contact_heading')); ?></h2>
                    <p><a class="contact-link" href="tel:+918825183628">☎ 8825183628</a></p>
                    <p><a class="contact-link" href="mailto:gahonsh@gmail.com">✉ gahonsh@gmail.com</a></p>
                    <p class="address"><?php echo esc_html($is_hi ? 'ऊपर बालालोंग, अरकी, खूंटी, झारखंड 835225, भारत' : 'Upar Balalong, Arki, Khunti, Jharkhand 835225, India'); ?></p>
                    <p class="small-note"><?php echo esc_html(gahonsh_t('not_verified')); ?></p>
                </section>
                <?php
                $whatsapp_url = gahonsh_whatsapp_url();
                if ($whatsapp_url) :
                    $whatsapp_message = $is_hi ? 'नमस्ते, मुझे स्कूल के प्रवेश की जानकारी चाहिए।' : 'Hello, I would like information about school admissions.';
                    ?>
                    <p class="contact-actions"><a class="button button-primary" href="<?php echo esc_url($whatsapp_url . '?text=' . rawurlencode($whatsapp_message)); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($is_hi ? 'WhatsApp पर पूछताछ करें' : 'Enquire on WhatsApp'); ?></a></p>
                <?php endif; ?>
                <section id="contact-form" class="contact-form-panel" aria-labelledby="contact-form-title">
                    <h2 id="contact-form-title"><?php echo esc_html($is_hi ? 'अभिभावक पूछताछ फॉर्म' : 'Parent enquiry form'); ?></h2>
                    <?php
                    $requested_topic = isset($_GET['enquiry_topic']) && is_string($_GET['enquiry_topic'])
                        ? sanitize_key(wp_unslash($_GET['enquiry_topic']))
                        : '';
                    $contact_topic = $requested_topic === 'admissions' ? 'admissions' : 'general';
                    ?>
                    <?php
                    $enquiry_status = isset($_GET['enquiry']) && is_string($_GET['enquiry'])
                        ? sanitize_key(wp_unslash($_GET['enquiry']))
                        : '';
                    $status_key = array(
                        'sent'        => 'enquiry_sent',
                        'invalid'     => 'enquiry_invalid',
                        'limited'     => 'enquiry_limited',
                        'unavailable' => 'enquiry_unavailable',
                    );
                    if (isset($status_key[$enquiry_status])) :
                        ?>
                        <p class="notice<?php echo $enquiry_status === 'sent' ? ' notice-success' : ' notice-warm'; ?>" role="status"><?php echo esc_html(gahonsh_t($status_key[$enquiry_status])); ?></p>
                    <?php endif; ?>
                    <p class="notice"><?php echo esc_html(gahonsh_t('enquiry_privacy')); ?></p>
                    <form class="enquiry-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                        <input type="hidden" name="action" value="gahonsh_contact">
                        <?php wp_nonce_field('gahonsh_contact', 'gahonsh_contact_nonce'); ?>
                        <label class="form-field"><span><?php echo esc_html(gahonsh_t('enquiry_name')); ?></span><input type="text" name="guardian_name" maxlength="120" autocomplete="name" required></label>
                        <label class="form-field"><span><?php echo esc_html(gahonsh_t('enquiry_phone')); ?></span><input type="tel" name="guardian_phone" maxlength="30" autocomplete="tel" required></label>
                        <label class="form-field"><span><?php echo esc_html(gahonsh_t('enquiry_email')); ?></span><input type="email" name="guardian_email" maxlength="254" autocomplete="email"></label>
                        <label class="form-field"><span><?php echo esc_html(gahonsh_t('enquiry_topic')); ?></span><select name="enquiry_topic" required><option value="general"<?php selected($contact_topic, 'general'); ?>><?php echo esc_html(gahonsh_t('enquiry_general')); ?></option><option value="admissions"<?php selected($contact_topic, 'admissions'); ?>><?php echo esc_html(gahonsh_t('enquiry_admissions')); ?></option></select></label>
                        <label class="form-field form-field-wide"><span><?php echo esc_html(gahonsh_t('enquiry_message')); ?></span><textarea name="message" minlength="5" maxlength="1200" rows="5" required></textarea></label>
                        <div class="honeypot-field" aria-hidden="true"><label><?php echo esc_html(gahonsh_t('enquiry_spam')); ?><input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                        <button class="button button-primary" type="submit"><?php echo esc_html(gahonsh_t('send_enquiry')); ?></button>
                    </form>
                </section>
            <?php endif; ?>

            <?php if ($slug === 'parents' && gahonsh_resource_url('PARENT-HANDBOOK-HINDI.pdf')) : ?>
                <section class="download-panel">
                    <h2><?php echo esc_html($is_hi ? 'अभिभावक पुस्तिका' : 'Parent handbook'); ?></h2>
                    <a class="button button-primary" href="<?php echo esc_url(gahonsh_resource_url($language === 'hi' ? 'PARENT-HANDBOOK-HINDI.pdf' : 'PARENT-HANDBOOK-ENGLISH.pdf')); ?>" download><?php echo esc_html(gahonsh_t('download_handbook')); ?></a>
                </section>
            <?php endif; ?>

            <?php if ($slug === 'child-safety' && gahonsh_resource_url('CHILD-SAFETY-GUIDELINES.pdf')) : ?>
                <p><a class="button button-light no-print" href="<?php echo esc_url(gahonsh_resource_url('CHILD-SAFETY-GUIDELINES.pdf')); ?>" download><?php echo esc_html(gahonsh_t('download_safety')); ?></a></p>
            <?php endif; ?>

            <div class="page-cta">
                <a class="button button-primary" href="tel:+918825183628"><?php echo esc_html(gahonsh_t('call')); ?></a>
                <?php if ($slug !== 'admissions') : ?><a class="button button-light" href="<?php echo esc_url(gahonsh_page_url('admissions')); ?>"><?php echo esc_html(gahonsh_t('admissions_cta')); ?></a><?php endif; ?>
            </div>
        </div>
        <?php gahonsh_render_page_photo_gallery($slug); ?>
    <?php else : ?>
        <div class="container page-content default-page">
            <h1><?php the_title(); ?></h1>
            <?php the_content(); ?>
        </div>
    <?php endif; ?>
</main>
<?php
get_footer();

function gahonsh_print_field($key, $type, $wide = false)
{
    $class = $wide ? ' class="form-field form-field-wide"' : ' class="form-field"';
    $placeholder = gahonsh_t($key);
    echo '<label' . $class . '><span>' . esc_html($placeholder) . '</span>';
    echo '<input type="' . esc_attr($type) . '" autocomplete="off" aria-label="' . esc_attr($placeholder) . '" />';
    echo '</label>';
}
?>
