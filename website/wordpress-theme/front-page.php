<?php
/**
 * Homepage.
 *
 * @package Gahonsh_Child_Play_School
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
$is_hi = gahonsh_current_language() === 'hi';
?>
<main id="main-content">
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-copy">
                <p class="eyebrow"><?php echo esc_html($is_hi ? 'ऊपर बालालोंग · अरकी · खूंटी' : 'UPAR BALALONG · ARKI · KHUNTI'); ?></p>
                <h1><?php echo esc_html($is_hi ? 'नन्हे कदमों के लिए सीखने की स्नेहपूर्ण शुरुआत' : 'A caring start to learning for little steps'); ?></h1>
                <p class="hero-lede"><?php echo esc_html($is_hi ? 'GAHONSH COACHING CENTER – ऊपर वाला आलम चाइल्ड प्ले स्कूल में खेल, कहानी, बातचीत और खोज के जरिए बच्चों के शुरुआती वर्षों को आनंदमय बनाएँ।' : 'At GAHONSH COACHING CENTER – Upar Wala Alam Child Play School, little learners explore through play, stories, conversation and discovery.'); ?></p>
                <div class="button-row">
                    <a class="button button-primary" href="<?php echo esc_url(gahonsh_page_url('contact')); ?>"><?php echo esc_html($is_hi ? 'स्कूल भ्रमण की बात करें' : 'Arrange a School Visit'); ?></a>
                    <a class="button button-light" href="<?php echo esc_url(gahonsh_page_url('programs')); ?>"><?php echo esc_html($is_hi ? 'सीखने के कार्यक्रम देखें' : 'Explore Learning Programs'); ?></a>
                </div>
                <p class="hero-location"><?php echo esc_html($is_hi ? 'झारखंड 835225' : 'Jharkhand 835225'); ?></p>
            </div>
            <?php $hero_photo = gahonsh_authorized_featured_image(get_queried_object_id(), 'large', true); ?>
            <?php if ($hero_photo) : ?>
                <div class="hero-photo-wrap"><?php echo $hero_photo; ?></div>
            <?php else : ?>
                <?php gahonsh_render_photo_carousel(array('classroom-colouring', 'outdoor-circle-time', 'story-time')); ?>
            <?php endif; ?>
        </div>
    </section>

    <?php gahonsh_render_photo_gallery('home'); ?>

    <section class="section section-tint">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow"><?php echo esc_html($is_hi ? 'स्कूल चुनने से पहले' : 'BEFORE YOU CHOOSE'); ?></p>
                <h2><?php echo esc_html($is_hi ? 'आइए, पूछें और वास्तविक व्यवस्था देखें' : 'Visit, ask and see the actual arrangements'); ?></h2>
                <p><?php echo esc_html($is_hi ? 'वेबसाइट गतिविधियों के विचार देती है; प्रवेश से पहले दिनचर्या, कर्मचारियों, फीस और सुविधाओं की पुष्टि स्कूल में करें।' : 'This website shares activity ideas. Before admission, confirm the real routine, staff, fees and facilities directly with the school.'); ?></p>
            </div>
            <div class="card-grid">
                <article class="feature-card">
                    <h3><?php echo esc_html($is_hi ? 'सीखने की पद्धति' : 'Learning approach'); ?></h3>
                    <p><?php echo esc_html($is_hi ? 'खेल, कहानी, बातचीत और गतिविधियों के बारे में पूछें और बच्चे की जरूरतें साझा करें।' : 'Ask about play, stories, conversation and activities, and share your child’s needs.'); ?></p>
                </article>
                <article class="feature-card">
                    <h3><?php echo esc_html($is_hi ? 'टीम और देखभाल' : 'People and care'); ?></h3>
                    <p><?php echo esc_html($is_hi ? 'कर्मचारियों से मिलें और योग्यता, निगरानी, प्राथमिक उपचार तथा सुरक्षित सुपुर्दगी की पुष्टि करें।' : 'Meet the team and confirm qualifications, supervision, first aid and safe handover.'); ?></p>
                </article>
                <article class="feature-card">
                    <h3><?php echo esc_html($is_hi ? 'जगह और दिनचर्या' : 'Space and routine'); ?></h3>
                    <p><?php echo esc_html($is_hi ? 'कक्षा, खेल क्षेत्र, स्वच्छता और वास्तविक समय-सारणी स्वयं देखकर पूछें।' : 'See the classroom, play area and hygiene arrangements; ask about the actual timetable.'); ?></p>
                </article>
            </div>
            <div class="center-action button-row">
                <a class="text-link" href="<?php echo esc_url(gahonsh_page_url('teachers')); ?>"><?php echo esc_html(gahonsh_page_label('teachers')); ?> →</a>
                <a class="text-link" href="<?php echo esc_url(gahonsh_page_url('fees-facilities')); ?>"><?php echo esc_html(gahonsh_page_label('fees-facilities')); ?> →</a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow"><?php echo esc_html($is_hi ? 'खेल के साथ सीखना' : 'LEARNING THROUGH PLAY'); ?></p>
                <h2><?php echo esc_html($is_hi ? 'बढ़ने के लिए खुली जगह' : 'Room to learn and grow'); ?></h2>
                <p><?php echo esc_html($is_hi ? 'बातचीत, गतिविधि और रचनात्मक खेल—छोटे बच्चों की दुनिया को समझने का सरल तरीका।' : 'Conversation, movement and creative play are simple ways for young children to explore the world.'); ?></p>
            </div>
            <div class="card-grid">
                <article class="feature-card"><span class="card-icon" aria-hidden="true">◉</span><h3><?php echo esc_html($is_hi ? 'भाषा और कहानी' : 'Language & stories'); ?></h3><p><?php echo esc_html($is_hi ? 'कहानियाँ, कविताएँ और रोजमर्रा की बातचीत।' : 'Stories, rhymes and everyday conversation.'); ?></p></article>
                <article class="feature-card"><span class="card-icon" aria-hidden="true">✿</span><h3><?php echo esc_html($is_hi ? 'कला और संगीत' : 'Art & music'); ?></h3><p><?php echo esc_html($is_hi ? 'चित्रकारी, रंग, गीत और कल्पनाशील खेल।' : 'Drawing, colours, songs and imaginative play.'); ?></p></article>
                <article class="feature-card"><span class="card-icon" aria-hidden="true">⌁</span><h3><?php echo esc_html($is_hi ? 'गिनती और खोज' : 'Counting & discovery'); ?></h3><p><?php echo esc_html($is_hi ? 'आकृतियाँ, पैटर्न और वस्तुओं के साथ सरल संख्या खेल।' : 'Shapes, patterns and simple number games with objects.'); ?></p></article>
                <article class="feature-card"><span class="card-icon" aria-hidden="true">↗</span><h3><?php echo esc_html($is_hi ? 'चलना और खेलना' : 'Move & play'); ?></h3><p><?php echo esc_html($is_hi ? 'सामाजिक मेल-जोल और निगरानी में शारीरिक गतिविधियाँ।' : 'Social interaction and supervised physical activity.'); ?></p></article>
            </div>
            <div class="center-action"><a class="text-link" href="<?php echo esc_url(gahonsh_page_url('programs')); ?>"><?php echo esc_html(gahonsh_t('learn_more')); ?> →</a></div>
        </div>
    </section>

    <section class="section section-tint">
        <div class="container routine-teaser">
            <div>
                <p class="eyebrow"><?php echo esc_html($is_hi ? '180 मिनट की प्रस्तावित दिनचर्या' : 'A PROPOSED 180-MINUTE DAY'); ?></p>
                <h2><?php echo esc_html(gahonsh_t('hours_title')); ?></h2>
                <p><?php echo esc_html(gahonsh_t('hours_note')); ?></p>
                <a class="button button-primary" href="<?php echo esc_url(gahonsh_page_url('daily-routine')); ?>"><?php echo esc_html($is_hi ? 'पूरी समय-सारणी देखें' : 'View the full timetable'); ?></a>
            </div>
            <div class="routine-clock" aria-hidden="true"><span>9:00</span><strong>180</strong><span>12:00</span></div>
        </div>
    </section>

    <section class="section">
        <div class="container contact-callout">
            <div><p class="eyebrow"><?php echo esc_html($is_hi ? 'आइए, बात करें' : 'LET’S TALK'); ?></p><h2><?php echo esc_html($is_hi ? 'प्रवेश और फीस की जानकारी चाहिए?' : 'Questions about admission or fees?'); ?></h2><p><?php echo esc_html(gahonsh_t('not_verified')); ?></p></div>
            <div class="button-row"><a class="button button-primary" href="tel:+918825183628"><?php echo esc_html(gahonsh_t('call')); ?></a><a class="button button-light" href="<?php echo esc_url(gahonsh_page_url('contact')); ?>"><?php echo esc_html(gahonsh_t('contact_heading')); ?></a></div>
        </div>
    </section>
</main>
<?php get_footer(); ?>
