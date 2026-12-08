<?php
/**
 * Approved illustrative photo catalogue and responsive photo components.
 *
 * @package Gahonsh_Child_Play_School
 */

if (!defined('ABSPATH')) {
    exit;
}

function gahonsh_photo_catalogue()
{
    return array(
        'classroom-colouring' => array(
            'sizes' => array(480, 800),
            'width' => 800,
            'height' => 800,
            'alt' => array('en' => 'Children sharing a classroom activity', 'hi' => 'बच्चे कक्षा में साझा गतिविधि करते हुए'),
            'caption' => array('en' => 'Shared learning', 'hi' => 'साथ मिलकर सीखना'),
        ),
        'guided-painting' => array(
            'sizes' => array(480, 960, 1200),
            'width' => 1200,
            'height' => 628,
            'alt' => array('en' => 'Children painting together at a classroom table', 'hi' => 'बच्चे कक्षा की मेज पर साथ चित्रकारी करते हुए'),
            'caption' => array('en' => 'Creative expression', 'hi' => 'रचनात्मक अभिव्यक्ति'),
        ),
        'outdoor-circle-time' => array(
            'sizes' => array(480, 960, 1148),
            'width' => 1148,
            'height' => 860,
            'alt' => array('en' => 'An adult leading a circle activity with children outdoors', 'hi' => 'एक वयस्क बाहर बच्चों के साथ समूह गतिविधि करते हुए'),
            'caption' => array('en' => 'Outdoor group activity', 'hi' => 'बाहरी समूह गतिविधि'),
        ),
        'creative-painting' => array(
            'sizes' => array(480, 960, 1440),
            'width' => 1440,
            'height' => 759,
            'alt' => array('en' => 'A child painting beside classmates', 'hi' => 'एक बच्चा साथियों के पास बैठकर चित्रकारी करते हुए'),
            'caption' => array('en' => 'Art and imagination', 'hi' => 'कला और कल्पना'),
        ),
        'teacher-guided-art' => array(
            'sizes' => array(480, 960, 1280),
            'width' => 1280,
            'height' => 854,
            'alt' => array('en' => 'An adult helping children with a painting activity', 'hi' => 'एक वयस्क बच्चों को चित्रकारी गतिविधि में सहायता करते हुए'),
            'caption' => array('en' => 'Guided art activity', 'hi' => 'मार्गदर्शन में कला गतिविधि'),
        ),
        'classroom-play' => array(
            'sizes' => array(480, 640),
            'width' => 640,
            'height' => 480,
            'alt' => array('en' => 'Children playing together at a classroom table', 'hi' => 'बच्चे कक्षा की मेज पर साथ खेलते हुए'),
            'caption' => array('en' => 'Learning through play', 'hi' => 'खेल के साथ सीखना'),
        ),
        'story-time' => array(
            'sizes' => array(480, 801),
            'width' => 801,
            'height' => 439,
            'alt' => array('en' => 'Children looking at books during story time', 'hi' => 'कहानी के समय बच्चे किताबें देखते हुए'),
            'caption' => array('en' => 'Books and stories', 'hi' => 'किताबें और कहानियाँ'),
        ),
        'building-blocks' => array(
            'sizes' => array(480, 740),
            'width' => 740,
            'height' => 556,
            'alt' => array('en' => 'Children exploring colourful building blocks', 'hi' => 'बच्चे रंगीन ब्लॉक्स से खेलते और खोजते हुए'),
            'caption' => array('en' => 'Building and discovery', 'hi' => 'बनाना और खोज करना'),
        ),
        'group-art-activity' => array(
            'sizes' => array(480, 960, 1149),
            'width' => 1149,
            'height' => 860,
            'alt' => array('en' => 'Children drawing together around an activity table', 'hi' => 'बच्चे गतिविधि की मेज के पास साथ चित्र बनाते हुए'),
            'caption' => array('en' => 'Making things together', 'hi' => 'मिलकर रचनात्मक काम'),
        ),
        'outdoor-learning' => array(
            'sizes' => array(480, 490),
            'width' => 490,
            'height' => 490,
            'alt' => array('en' => 'An adult supporting a small outdoor learning activity', 'hi' => 'एक वयस्क बाहर छोटी सीखने की गतिविधि में सहायता करते हुए'),
            'caption' => array('en' => 'Learning outdoors', 'hi' => 'बाहर सीखना'),
        ),
        'colourful-blocks' => array(
            'sizes' => array(480, 800),
            'width' => 800,
            'height' => 533,
            'alt' => array('en' => 'Children arranging colourful blocks during play', 'hi' => 'बच्चे खेल में रंगीन ब्लॉक्स सजाते हुए'),
            'caption' => array('en' => 'Play and problem-solving', 'hi' => 'खेल और समस्या सुलझाना'),
        ),
        'classroom-art' => array(
            'sizes' => array(480, 960, 1024),
            'width' => 1024,
            'height' => 744,
            'alt' => array('en' => 'Children painting together in a classroom', 'hi' => 'बच्चे कक्षा में साथ चित्रकारी करते हुए'),
            'caption' => array('en' => 'Art with friends', 'hi' => 'दोस्तों के साथ कला'),
        ),
    );
}

function gahonsh_photo_disclaimer()
{
    if (gahonsh_current_language() === 'hi') {
        return 'ये उदाहरणात्मक तस्वीरें GAHONSH के बच्चों, कर्मचारियों, परिसर या वर्तमान गतिविधियों की हों—यह जरूरी नहीं। वास्तविक व्यवस्था स्कूल से सीधे पुष्टि करें।';
    }

    return 'Illustrative photographs; they may not show GAHONSH pupils, staff, premises or current activities. Confirm actual arrangements with the school.';
}

function gahonsh_photo_markup($key, $priority = false, $hero = false)
{
    $catalogue = gahonsh_photo_catalogue();
    if (!isset($catalogue[$key])) {
        error_log('GAHONSH photo is missing from the image catalogue: ' . sanitize_key($key));
        return '';
    }

    $photo = $catalogue[$key];
    $image_directory = get_template_directory() . '/assets/images/';
    $image_url = get_template_directory_uri() . '/assets/images/';
    $srcset = array();

    foreach ($photo['sizes'] as $width) {
        $file = $key . '-' . (int) $width . '.webp';
        if (!is_file($image_directory . $file)) {
            error_log('GAHONSH photo asset is missing: ' . $file);
            continue;
        }
        $srcset[] = esc_url($image_url . $file) . ' ' . (int) $width . 'w';
    }

    if (!$srcset) {
        return '';
    }

    $largest_width = max($photo['sizes']);
    $largest_file = $key . '-' . (int) $largest_width . '.webp';
    $language = gahonsh_current_language();
    $sizes = $hero
        ? '(max-width: 679px) 100vw, 48vw'
        : '(max-width: 679px) 100vw, (max-width: 1199px) 50vw, 25vw';

    return '<img src="' . esc_url($image_url . $largest_file) . '" srcset="' . esc_attr(implode(', ', $srcset)) . '" sizes="' . esc_attr($sizes) . '" width="' . (int) $photo['width'] . '" height="' . (int) $photo['height'] . '" alt="' . esc_attr($photo['alt'][$language]) . '" loading="' . ($priority ? 'eager' : 'lazy') . '" decoding="async" fetchpriority="' . ($priority ? 'high' : 'auto') . '">';
}

function gahonsh_render_photo_carousel($photo_keys)
{
    $is_hi = gahonsh_current_language() === 'hi';
    $photos = gahonsh_photo_catalogue();
    $valid_keys = array_values(array_filter($photo_keys, function ($key) use ($photos) {
        return isset($photos[$key]);
    }));

    if (!$valid_keys) {
        return;
    }
    ?>
    <div class="hero-art photo-carousel" data-carousel data-carousel-kind="photos" role="region" aria-roledescription="<?php echo esc_attr($is_hi ? 'फोटो स्लाइडशो' : 'photo slideshow'); ?>" aria-label="<?php echo esc_attr($is_hi ? 'उदाहरणात्मक गतिविधि तस्वीरें' : 'Illustrative activity photographs'); ?>">
        <?php foreach ($valid_keys as $index => $key) : ?>
            <div class="photo-slide<?php echo $index === 0 ? ' is-active' : ''; ?>" data-slide aria-hidden="<?php echo $index === 0 ? 'false' : 'true'; ?>"<?php echo $index === 0 ? '' : ' hidden'; ?>>
                <?php echo gahonsh_photo_markup($key, $index === 0, true); ?>
                <p class="photo-slide-caption"><?php echo esc_html($photos[$key]['caption'][gahonsh_current_language()]); ?></p>
            </div>
        <?php endforeach; ?>
        <div class="carousel-controls">
            <button type="button" data-carousel-prev aria-label="<?php echo esc_attr($is_hi ? 'पिछली फोटो' : 'Previous photo'); ?>">‹</button>
            <button type="button" data-carousel-toggle aria-pressed="false" aria-label="<?php echo esc_attr(gahonsh_t('pause_slideshow')); ?>"><?php echo esc_html($is_hi ? 'रोकें' : 'Pause'); ?></button>
            <span data-carousel-status aria-live="polite">1 / <?php echo count($valid_keys); ?></span>
            <button type="button" data-carousel-next aria-label="<?php echo esc_attr($is_hi ? 'अगली फोटो' : 'Next photo'); ?>">›</button>
        </div>
        <p class="illustration-note"><?php echo esc_html(gahonsh_photo_disclaimer()); ?></p>
    </div>
    <?php
}

function gahonsh_render_photo_gallery($gallery_key)
{
    $is_hi = gahonsh_current_language() === 'hi';
    $catalogue = gahonsh_photo_catalogue();
    $galleries = array(
        'home' => array(
            'photos' => array('guided-painting', 'creative-painting', 'classroom-play', 'building-blocks'),
            'title' => array('en' => 'Little moments of learning', 'hi' => 'सीखने के छोटे-छोटे पल'),
            'intro' => array('en' => 'Play, art and discovery are ideas for an engaging early-years day.', 'hi' => 'खेल, कला और खोज शुरुआती सीखने के दिन को रोचक बना सकते हैं।'),
        ),
        'about' => array(
            'photos' => array('classroom-colouring', 'outdoor-learning', 'story-time'),
            'title' => array('en' => 'A welcoming start', 'hi' => 'सीखने की स्नेहपूर्ण शुरुआत'),
            'intro' => array('en' => 'Examples of the shared play, stories and exploration families may ask about.', 'hi' => 'साझा खेल, कहानियों और खोज के उदाहरण—इनके बारे में परिवार पूछ सकते हैं।'),
        ),
        'programs' => array(
            'photos' => array('guided-painting', 'teacher-guided-art', 'group-art-activity', 'colourful-blocks'),
            'title' => array('en' => 'Explore, create and play', 'hi' => 'खोजें, बनाएँ और खेलें'),
            'intro' => array('en' => 'Art, construction and group activities offer ways to practise creativity and conversation.', 'hi' => 'कला, बनाना और समूह गतिविधियाँ रचनात्मकता व बातचीत का अभ्यास करने के अवसर देती हैं।'),
        ),
        'daily-routine' => array(
            'photos' => array('outdoor-circle-time', 'story-time', 'classroom-play'),
            'title' => array('en' => 'A varied day', 'hi' => 'अलग-अलग गतिविधियों वाला दिन'),
            'intro' => array('en' => 'Examples of group time, books and play; the displayed timetable is a proposal to confirm.', 'hi' => 'समूह समय, किताबों और खेल के उदाहरण; समय-सारणी प्रस्तावित है और पुष्टि करनी है।'),
        ),
        'child-safety' => array(
            'photos' => array('teacher-guided-art', 'outdoor-learning'),
            'title' => array('en' => 'Care and supervision matter', 'hi' => 'देखभाल और निगरानी जरूरी हैं'),
            'intro' => array('en' => 'These photos are illustrative. Ask to see the school’s actual supervision, hygiene and emergency arrangements.', 'hi' => 'ये तस्वीरें केवल उदाहरण हैं। स्कूल की वास्तविक निगरानी, स्वच्छता और आपातकालीन व्यवस्था देखकर पूछें।'),
        ),
        'admissions' => array(
            'photos' => array('classroom-colouring', 'group-art-activity'),
            'title' => array('en' => 'Getting ready to learn', 'hi' => 'सीखने की तैयारी'),
            'intro' => array('en' => 'Contact the school to discuss the child’s needs and current admission process.', 'hi' => 'बच्चे की जरूरतों और वर्तमान प्रवेश प्रक्रिया पर बात करने के लिए स्कूल से संपर्क करें।'),
        ),
        'fees-facilities' => array(
            'photos' => array('classroom-play', 'classroom-art'),
            'title' => array('en' => 'Learning spaces', 'hi' => 'सीखने की जगहें'),
            'intro' => array('en' => 'Illustrative images do not verify school facilities; visit and confirm what is actually available.', 'hi' => 'उदाहरणात्मक तस्वीरें स्कूल की सुविधाओं की पुष्टि नहीं करतीं; जाकर वास्तविक उपलब्धता देखें।'),
        ),
        'parents' => array(
            'photos' => array('story-time', 'colourful-blocks'),
            'title' => array('en' => 'Learning together', 'hi' => 'मिलकर सीखना'),
            'intro' => array('en' => 'Talk with the school about routines, communication and your child’s needs.', 'hi' => 'दिनचर्या, संवाद और बच्चे की जरूरतों के बारे में स्कूल से बात करें।'),
        ),
        'contact' => array(
            'photos' => array('outdoor-circle-time', 'classroom-art'),
            'title' => array('en' => 'Come and ask us', 'hi' => 'आइए और जानकारी लें'),
            'intro' => array('en' => 'A visit is the best way to verify the school’s actual environment and arrangements.', 'hi' => 'स्कूल के वास्तविक वातावरण और व्यवस्था की पुष्टि के लिए आकर देखना बेहतर है।'),
        ),
        'gallery' => array(
            'photos' => array(
                'classroom-colouring', 'guided-painting', 'outdoor-circle-time', 'creative-painting',
                'teacher-guided-art', 'classroom-play', 'story-time', 'building-blocks',
                'group-art-activity', 'outdoor-learning', 'colourful-blocks', 'classroom-art',
            ),
            'title' => array('en' => 'Activity photographs', 'hi' => 'गतिविधि तस्वीरें'),
            'intro' => array('en' => 'These images are illustrative and do not verify school pupils, staff, premises or facilities.', 'hi' => 'ये तस्वीरें उदाहरणात्मक हैं और स्कूल के बच्चों, कर्मचारियों, परिसर या सुविधाओं की पुष्टि नहीं करतीं।'),
        ),
    );

    if (!isset($galleries[$gallery_key])) {
        return;
    }

    $gallery = $galleries[$gallery_key];
    $language = $is_hi ? 'hi' : 'en';
    $id = 'photo-gallery-' . sanitize_html_class($gallery_key);
    ?>
    <section class="section photo-gallery-section" aria-labelledby="<?php echo esc_attr($id); ?>">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow"><?php echo esc_html($is_hi ? 'उदाहरणात्मक तस्वीरें' : 'ILLUSTRATIVE PHOTOGRAPHS'); ?></p>
                <h2 id="<?php echo esc_attr($id); ?>"><?php echo esc_html($gallery['title'][$language]); ?></h2>
                <p><?php echo esc_html($gallery['intro'][$language]); ?></p>
                <p class="photo-disclaimer"><?php echo esc_html(gahonsh_photo_disclaimer()); ?></p>
            </div>
            <div class="photo-grid photo-grid--<?php echo min(count($gallery['photos']), 4); ?>">
                <?php foreach ($gallery['photos'] as $key) : ?>
                    <?php if (!isset($catalogue[$key])) : ?>
                        <?php error_log('GAHONSH photo gallery references an unknown photo: ' . sanitize_key($key)); ?>
                        <?php continue; ?>
                    <?php endif; ?>
                    <figure class="photo-card">
                        <?php echo gahonsh_photo_markup($key); ?>
                        <figcaption><?php echo esc_html($catalogue[$key]['caption'][$language]); ?></figcaption>
                    </figure>
                <?php endforeach; ?>
            </div>
            <?php if ($gallery_key === 'home') : ?>
                <p class="center-action"><a class="button button-light" href="<?php echo esc_url(gahonsh_page_url('gallery')); ?>"><?php echo esc_html($is_hi ? 'सभी उदाहरणात्मक तस्वीरें देखें' : 'View the full illustrative gallery'); ?></a></p>
            <?php endif; ?>
        </div>
    </section>
    <?php
}

function gahonsh_render_page_photo_gallery($slug)
{
    gahonsh_render_photo_gallery($slug);
}
