<?php
/**
 * Bilingual, school-specific copy and page content.
 *
 * @package Gahonsh_Child_Play_School
 */

if (!defined('ABSPATH')) {
    exit;
}

function gahonsh_ui_copy()
{
    return array(
        'menu' => array('en' => 'Menu', 'hi' => 'मेन्यू'),
        'skip' => array('en' => 'Skip to content', 'hi' => 'मुख्य सामग्री पर जाएँ'),
        'home' => array('en' => 'Home', 'hi' => 'होम'),
        'call' => array('en' => 'Call the school', 'hi' => 'स्कूल को कॉल करें'),
        'admissions_cta' => array('en' => 'Ask about admission', 'hi' => 'प्रवेश की जानकारी लें'),
        'enquire' => array('en' => 'Enquire', 'hi' => 'पूछताछ करें'),
        'learn_more' => array('en' => 'Learn more', 'hi' => 'और जानें'),
        'language' => array('en' => 'हिन्दी', 'hi' => 'English'),
        'language_label' => array('en' => 'Change language', 'hi' => 'भाषा बदलें'),
        'pause_slideshow' => array('en' => 'Pause slideshow', 'hi' => 'स्लाइडशो रोकें'),
        'play_slideshow' => array('en' => 'Play slideshow', 'hi' => 'स्लाइडशो चलाएँ'),
        'copyright' => array('en' => 'A caring place to learn, play and grow.', 'hi' => 'सीखने, खेलने और आगे बढ़ने की एक स्नेहपूर्ण जगह।'),
        'not_verified' => array('en' => 'Please confirm current fees, facilities and admission availability with the school before visiting.', 'hi' => 'आने से पहले फीस, सुविधाओं और प्रवेश की उपलब्धता की पुष्टि स्कूल से करें।'),
        'fee_note' => array('en' => 'A verified fee schedule was not provided for this website. Ask the school for the current charges and applicable approvals in writing before admission.', 'hi' => 'इस वेबसाइट के लिए सत्यापित फीस-सूची उपलब्ध नहीं कराई गई है। प्रवेश से पहले वर्तमान शुल्क और लागू अनुमतियों की लिखित पुष्टि स्कूल से करें।'),
        'print_form' => array('en' => 'Print / Save admission form as PDF', 'hi' => 'प्रवेश फॉर्म प्रिंट / PDF में सेव करें'),
        'form_notice' => array('en' => 'This blank printable sheet is not submitted to the website. Fill it on paper and give it directly to the school after asking how it will be stored.', 'hi' => 'यह खाली प्रिंट फॉर्म वेबसाइट पर जमा नहीं होता। इसे कागज़ पर भरें और रिकॉर्ड रखने की प्रक्रिया पूछकर सीधे स्कूल को दें।'),
        'form_child' => array('en' => 'Child information', 'hi' => 'बच्चे की जानकारी'),
        'form_guardian' => array('en' => 'Parent / guardian information', 'hi' => 'माता-पिता / अभिभावक की जानकारी'),
        'form_health' => array('en' => 'Health and emergency information (optional)', 'hi' => 'स्वास्थ्य और आपातकालीन जानकारी (वैकल्पिक)'),
        'child_name' => array('en' => 'Child full name', 'hi' => 'बच्चे का पूरा नाम'),
        'dob' => array('en' => 'Date of birth', 'hi' => 'जन्म तिथि'),
        'gender' => array('en' => 'Gender (optional)', 'hi' => 'लिंग (वैकल्पिक)'),
        'guardian_name' => array('en' => 'Parent / guardian name', 'hi' => 'माता-पिता / अभिभावक का नाम'),
        'relationship' => array('en' => 'Relationship to child', 'hi' => 'बच्चे से संबंध'),
        'phone' => array('en' => 'Phone number', 'hi' => 'फोन नंबर'),
        'email' => array('en' => 'Email (optional)', 'hi' => 'ईमेल (वैकल्पिक)'),
        'address' => array('en' => 'Home address', 'hi' => 'घर का पता'),
        'emergency' => array('en' => 'Emergency contact name and phone', 'hi' => 'आपातकालीन संपर्क का नाम और फोन'),
        'allergies' => array('en' => 'Allergies / health notes (optional)', 'hi' => 'एलर्जी / स्वास्थ्य संबंधी जानकारी (वैकल्पिक)'),
        'signature' => array('en' => 'Parent / guardian signature', 'hi' => 'माता-पिता / अभिभावक के हस्ताक्षर'),
        'date' => array('en' => 'Date', 'hi' => 'तारीख'),
        'hours_title' => array('en' => 'A simple 3-hour day', 'hi' => 'तीन घंटे का सरल दिन'),
        'hours_note' => array('en' => 'Proposed 9:00 AM–12:00 PM routine (180 minutes). Please confirm the current school timings directly.', 'hi' => 'प्रस्तावित 9:00 AM–12:00 PM दिनचर्या (180 मिनट)। वर्तमान समय स्कूल से सीधे पुष्टि करें।'),
        'official_sources' => array('en' => 'Official references', 'hi' => 'आधिकारिक संदर्भ'),
        'legal_note' => array('en' => 'This information is a starting point for parent awareness, not legal advice or proof that this school is recognised, registered or compliant. Rules can change. Ask the competent district authority for current requirements and written confirmation.', 'hi' => 'यह जानकारी अभिभावकों की जागरूकता के लिए है, कानूनी सलाह या इस स्कूल की मान्यता, पंजीकरण अथवा अनुपालन का प्रमाण नहीं। नियम बदल सकते हैं। वर्तमान आवश्यकताओं और लिखित पुष्टि के लिए जिला सक्षम प्राधिकारी से पूछें।'),
        'whatsapp' => array('en' => 'WhatsApp is not used by this website. Call or email the school directly.', 'hi' => 'यह वेबसाइट WhatsApp का उपयोग नहीं करती। स्कूल को सीधे कॉल या ईमेल करें।'),
        'contact_heading' => array('en' => 'Visit or contact the school', 'hi' => 'स्कूल आएँ या संपर्क करें'),
        'school_name' => array('en' => 'GAHONSH Child Play School | Upar Balalong, Khunti', 'hi' => 'GAHONSH चाइल्ड प्ले स्कूल | ऊपर बालालोंग, खूंटी'),
        'admission_enquiry' => array('en' => 'Ask about admission', 'hi' => 'प्रवेश के बारे में पूछें'),
        'form_admission_details' => array('en' => 'Admission preferences', 'hi' => 'प्रवेश संबंधी जानकारी'),
        'father_name' => array('en' => 'Father’s name (optional)', 'hi' => 'पिता का नाम (वैकल्पिक)'),
        'mother_name' => array('en' => 'Mother’s name (optional)', 'hi' => 'माता का नाम (वैकल्पिक)'),
        'program' => array('en' => 'Preferred program (optional)', 'hi' => 'पसंदीदा कार्यक्रम (वैकल्पिक)'),
        'previous_school' => array('en' => 'Previous school (optional)', 'hi' => 'पिछला स्कूल (वैकल्पिक)'),
        'admission_date' => array('en' => 'Preferred admission date (optional)', 'hi' => 'पसंदीदा प्रवेश तिथि (वैकल्पिक)'),
        'additional_info' => array('en' => 'Additional information (optional)', 'hi' => 'अतिरिक्त जानकारी (वैकल्पिक)'),
        'emergency_name' => array('en' => 'Emergency contact name (optional)', 'hi' => 'आपातकालीन संपर्क का नाम (वैकल्पिक)'),
        'emergency_phone' => array('en' => 'Emergency contact phone (optional)', 'hi' => 'आपातकालीन संपर्क फोन (वैकल्पिक)'),
        'online_admission_title' => array('en' => 'Online admission enquiry', 'hi' => 'ऑनलाइन प्रवेश पूछताछ'),
        'online_admission_intro' => array('en' => 'This form emails the information below to the school’s WordPress administrator. The website does not save it in its database, but the hosting and email providers may process or retain copies. Only submit after the school confirms secure HTTPS and encrypted mail handling.', 'hi' => 'यह फॉर्म नीचे दी गई जानकारी स्कूल के WordPress प्रशासक को ईमेल करता है। वेबसाइट इसे अपने डेटाबेस में सेव नहीं करती, लेकिन होस्टिंग और ईमेल प्रदाता इसकी प्रक्रिया कर सकते हैं या प्रति रख सकते हैं। स्कूल द्वारा सुरक्षित HTTPS और एन्क्रिप्टेड ईमेल व्यवस्था की पुष्टि के बाद ही जानकारी भेजें।'),
        'online_admission_privacy' => array('en' => 'School-approved retention and deletion notice: %s', 'hi' => 'स्कूल द्वारा स्वीकृत रिकॉर्ड रखने और हटाने की सूचना: %s'),
        'online_admission_sensitive' => array('en' => 'Do not enter medical details, identity numbers, document scans or other highly sensitive information. Contact the school directly for sensitive matters.', 'hi' => 'चिकित्सा विवरण, पहचान संख्या, दस्तावेज़ की स्कैन कॉपी या अन्य अत्यंत संवेदनशील जानकारी न लिखें। ऐसी जानकारी के लिए सीधे स्कूल से संपर्क करें।'),
        'online_admission_disabled' => array('en' => 'Online admission submissions are currently disabled. Use the printable form below or contact the school. Do not send child information through the general enquiry form.', 'hi' => 'ऑनलाइन प्रवेश जमा करना अभी बंद है। नीचे दिया प्रिंट फॉर्म इस्तेमाल करें या स्कूल से संपर्क करें। सामान्य पूछताछ फॉर्म में बच्चे की जानकारी न भेजें।'),
        'online_admission_gender_choose' => array('en' => 'Choose an option (optional)', 'hi' => 'विकल्प चुनें (वैकल्पिक)'),
        'online_admission_gender_girl' => array('en' => 'Girl', 'hi' => 'लड़की'),
        'online_admission_gender_boy' => array('en' => 'Boy', 'hi' => 'लड़का'),
        'online_admission_gender_other' => array('en' => 'Other', 'hi' => 'अन्य'),
        'online_admission_gender_prefer' => array('en' => 'Prefer not to say', 'hi' => 'बताना नहीं चाहते'),
        'online_admission_consent' => array('en' => 'I am the parent/guardian or am authorised to submit this information. I have read the privacy and retention notice above and agree to email these details to the school administrator for admission follow-up.', 'hi' => 'मैं माता-पिता/अभिभावक हूँ या यह जानकारी जमा करने के लिए अधिकृत हूँ। मैंने ऊपर दी गई गोपनीयता और रिकॉर्ड-अवधि सूचना पढ़ी है और प्रवेश संबंधी संपर्क के लिए इन विवरणों को स्कूल प्रशासक को ईमेल करने की सहमति देता/देती हूँ।'),
        'online_admission_submit' => array('en' => 'Send admission enquiry', 'hi' => 'प्रवेश पूछताछ भेजें'),
        'online_admission_accepted' => array('en' => 'The website mail service accepted your submission. This does not confirm delivery or school receipt; please call the school to confirm. If you did not receive a response, contact the school directly.', 'hi' => 'वेबसाइट की ईमेल सेवा ने आपकी जानकारी स्वीकार की है। इससे ईमेल पहुँचने या स्कूल को मिलने की पुष्टि नहीं होती; कृपया स्कूल को कॉल करके पुष्टि करें। जवाब न मिले तो सीधे संपर्क करें।'),
        'online_admission_invalid' => array('en' => 'Some information is missing or invalid. Please check the form and try again. Your entries were not saved; you may need to re-enter them.', 'hi' => 'कुछ जानकारी छूटी हुई या गलत है। कृपया फॉर्म जाँचकर फिर भेजें। आपकी प्रविष्टियाँ सेव नहीं हुईं; उन्हें दोबारा भरना पड़ सकता है।'),
        'online_admission_limited' => array('en' => 'A recent submission was received from this connection. Please wait ten minutes or contact the school.', 'hi' => 'इस कनेक्शन से हाल में एक जानकारी भेजी गई है। कृपया दस मिनट प्रतीक्षा करें या स्कूल से संपर्क करें।'),
        'online_admission_unavailable' => array('en' => 'The website could not submit this information. Please call or email the school directly; do not keep resubmitting child details.', 'hi' => 'वेबसाइट यह जानकारी नहीं भेज सकी। कृपया स्कूल को सीधे कॉल या ईमेल करें; बच्चे की जानकारी बार-बार न भेजें।'),
        'online_admission_status_disabled' => array('en' => 'Online submissions are disabled. Use the printable form or contact the school.', 'hi' => 'ऑनलाइन जानकारी भेजना बंद है। प्रिंट फॉर्म इस्तेमाल करें या स्कूल से संपर्क करें।'),
        'online_admission_spam' => array('en' => 'Leave this field empty.', 'hi' => 'इस खाने को खाली छोड़ें।'),
        'home_description' => array('en' => 'Learn about GAHONSH Child Play School in Upar Balalong, Arki, Khunti. Explore the proposed daily routine, learning activities, parent information and how to contact the school.', 'hi' => 'ऊपर बालालोंग, अरकी, खूंटी स्थित GAHONSH चाइल्ड प्ले स्कूल के बारे में जानें। प्रस्तावित दिनचर्या, सीखने की गतिविधियाँ, अभिभावक जानकारी और स्कूल से संपर्क करने का तरीका देखें।'),
        'download_form' => array('en' => 'Download admission form PDF', 'hi' => 'प्रवेश फॉर्म PDF डाउनलोड करें'),
        'download_handbook' => array('en' => 'Download parent handbook PDF', 'hi' => 'अभिभावक पुस्तिका PDF डाउनलोड करें'),
        'download_timetable' => array('en' => 'Download timetable PDF', 'hi' => 'समय-सारणी PDF डाउनलोड करें'),
        'download_safety' => array('en' => 'Download safety checklist PDF', 'hi' => 'सुरक्षा जाँच-सूची PDF डाउनलोड करें'),
        'download_rules' => array('en' => 'Download government rules research PDF', 'hi' => 'सरकारी नियम शोध PDF डाउनलोड करें'),
        'print_timetable' => array('en' => 'Print timetable', 'hi' => 'समय-सारणी प्रिंट करें'),
        'enquiry_name' => array('en' => 'Parent / guardian name', 'hi' => 'माता-पिता / अभिभावक का नाम'),
        'enquiry_phone' => array('en' => 'Contact phone number', 'hi' => 'संपर्क फोन नंबर'),
        'enquiry_email' => array('en' => 'Email (optional)', 'hi' => 'ईमेल (वैकल्पिक)'),
        'enquiry_topic' => array('en' => 'What is your enquiry about?', 'hi' => 'आपकी पूछताछ किस बारे में है?'),
        'enquiry_general' => array('en' => 'General information', 'hi' => 'सामान्य जानकारी'),
        'enquiry_admissions' => array('en' => 'Admissions', 'hi' => 'प्रवेश'),
        'enquiry_message' => array('en' => 'How can we help?', 'hi' => 'हम आपकी कैसे सहायता कर सकते हैं?'),
        'send_enquiry' => array('en' => 'Send enquiry', 'hi' => 'पूछताछ भेजें'),
        'enquiry_privacy' => array('en' => 'This message is emailed to the WordPress site administrator and is not saved in the website database. Please do not include a child’s name, health details, identity documents or other sensitive information.', 'hi' => 'यह संदेश WordPress साइट प्रशासक को ईमेल किया जाएगा और वेबसाइट डेटाबेस में सेव नहीं होगा। कृपया बच्चे का नाम, स्वास्थ्य विवरण, पहचान दस्तावेज़ या अन्य संवेदनशील जानकारी न लिखें।'),
        'enquiry_sent' => array('en' => 'Thank you. Your enquiry was emailed to the school website administrator.', 'hi' => 'धन्यवाद। आपकी पूछताछ स्कूल वेबसाइट प्रशासक को ईमेल की गई।'),
        'enquiry_invalid' => array('en' => 'Please check the required fields and try again.', 'hi' => 'कृपया आवश्यक जानकारी जाँचें और फिर प्रयास करें।'),
        'enquiry_limited' => array('en' => 'Please wait a few minutes before sending another enquiry.', 'hi' => 'दूसरी पूछताछ भेजने से पहले कुछ मिनट प्रतीक्षा करें।'),
        'enquiry_unavailable' => array('en' => 'The enquiry could not be sent. Please call or email the school directly.', 'hi' => 'पूछताछ नहीं भेजी जा सकी। कृपया स्कूल को सीधे कॉल या ईमेल करें।'),
        'enquiry_spam' => array('en' => 'Leave this field empty.', 'hi' => 'इस खाने को खाली छोड़ें।'),
        'faq_title' => array('en' => 'Frequently asked questions', 'hi' => 'अक्सर पूछे जाने वाले सवाल'),
        'faq_documents_q' => array('en' => 'Which documents should I bring?', 'hi' => 'मुझे कौन-से दस्तावेज़ लाने चाहिए?'),
        'faq_documents_a' => array('en' => 'Please call the school before visiting to confirm current requirements. Do not send identity documents by ordinary email.', 'hi' => 'आने से पहले वर्तमान आवश्यकताओं की पुष्टि के लिए स्कूल को कॉल करें। पहचान दस्तावेज़ सामान्य ईमेल से न भेजें।'),
        'faq_fee_q' => array('en' => 'How can I confirm the fees?', 'hi' => 'फीस की पुष्टि कैसे करें?'),
        'faq_fee_a' => array('en' => 'A verified fee schedule is not published here. Ask the school and competent district authority to confirm current charges and applicable rules in writing before paying.', 'hi' => 'यहाँ सत्यापित फीस-सूची प्रकाशित नहीं है। भुगतान से पहले वर्तमान शुल्क और लागू नियमों की लिखित पुष्टि स्कूल तथा जिला सक्षम प्राधिकारी से करें।'),
        'faq_photos_q' => array('en' => 'How are children’s photos used?', 'hi' => 'बच्चों की फोटो का उपयोग कैसे होता है?'),
        'faq_photos_a' => array('en' => 'The activity photos are illustrative and may not show GAHONSH pupils or premises. The school should publish a child’s photo only after confirming the image-use rights and obtaining written parent or guardian permission.', 'hi' => 'गतिविधि तस्वीरें केवल उदाहरण हैं; इनमें GAHONSH के बच्चे या परिसर हों—यह जरूरी नहीं। स्कूल किसी बच्चे की तस्वीर तभी प्रकाशित करे जब उपयोग-अधिकार की पुष्टि और माता-पिता या अभिभावक की लिखित अनुमति हो।'),
        'vision_title' => array('en' => 'Our vision', 'hi' => 'हमारा दृष्टिकोण'),
        'vision_copy' => array('en' => 'A welcoming local start where young children can explore, communicate and learn with care and dignity.', 'hi' => 'एक स्नेहपूर्ण स्थानीय शुरुआत जहाँ छोटे बच्चे सम्मान और देखभाल के साथ खोजें, संवाद करें और सीखें।'),
        'mission_title' => array('en' => 'Our mission', 'hi' => 'हमारा उद्देश्य'),
        'mission_copy' => array('en' => 'To encourage play, stories, movement, creativity, early language and number sense, while working respectfully with families.', 'hi' => 'खेल, कहानी, गतिविधि, रचनात्मकता, शुरुआती भाषा और संख्या-बोध को प्रोत्साहित करना तथा परिवारों के साथ सम्मानपूर्वक काम करना।'),
    );
}

function gahonsh_site_pages()
{
    return array(
        'home' => array('title' => array('en' => 'Home', 'hi' => 'होम')),
        'about' => array('title' => array('en' => 'About our school', 'hi' => 'हमारे स्कूल के बारे में')),
        'programs' => array('title' => array('en' => 'Programs and learning', 'hi' => 'कार्यक्रम और सीखना')),
        'daily-routine' => array('title' => array('en' => 'Daily activities and timetable', 'hi' => 'दैनिक गतिविधियाँ और समय-सारणी')),
        'child-safety' => array('title' => array('en' => 'Child safety and care', 'hi' => 'बच्चों की सुरक्षा और देखभाल')),
        'admissions' => array('title' => array('en' => 'Admission information', 'hi' => 'प्रवेश की जानकारी')),
        'fees-facilities' => array('title' => array('en' => 'Fees and facilities', 'hi' => 'फीस और सुविधाएँ')),
        'parents' => array('title' => array('en' => 'Parent information', 'hi' => 'अभिभावकों के लिए जानकारी')),
        'rules-guidelines' => array('title' => array('en' => 'Government rules and guidelines', 'hi' => 'सरकारी नियम और दिशानिर्देश')),
        'teachers' => array('title' => array('en' => 'Our teachers', 'hi' => 'हमारे शिक्षक')),
        'gallery' => array('title' => array('en' => 'Learning gallery', 'hi' => 'सीखने की तस्वीरें')),
        'contact' => array('title' => array('en' => 'Contact us', 'hi' => 'संपर्क करें')),
    );
}

function gahonsh_content($slug)
{
    $content = array(
        'about' => array(
            'eyebrow' => array('en' => 'A local place for little learners', 'hi' => 'नन्हे शिक्षार्थियों के लिए स्थानीय जगह'),
            'intro' => array(
                'en' => 'GAHONSH COACHING CENTER – ऊपर वाला आलम चाइल्ड प्ले स्कूल welcomes families looking for a caring start to early learning in Upar Balalong, Arki, Khunti, Jharkhand.',
                'hi' => 'GAHONSH COACHING CENTER – ऊपर वाला आलम चाइल्ड प्ले स्कूल ऊपर बालालोंग, अरकी, खूंटी, झारखंड में शुरुआती सीखने के लिए स्नेहपूर्ण शुरुआत चाहने वाले परिवारों का स्वागत करता है।',
            ),
            'sections' => array(
                array(
                    'title' => array('en' => 'Learning through play', 'hi' => 'खेल के माध्यम से सीखना'),
                    'copy' => array('en' => 'Young children learn by exploring, talking, moving, imagining and repeating. Our proposed daily plan combines free play with short, age-appropriate group activities.', 'hi' => 'छोटे बच्चे खोजने, बातचीत करने, चलने-फिरने, कल्पना करने और दोहराने से सीखते हैं। हमारी प्रस्तावित दैनिक योजना में स्वतंत्र खेल और उम्र के अनुसार छोटी समूह गतिविधियाँ शामिल हैं।'),
                ),
                array(
                    'title' => array('en' => 'A partnership with families', 'hi' => 'परिवारों के साथ साझेदारी'),
                    'copy' => array('en' => 'Parents can ask about the routine, available facilities, fees, staff supervision and the school’s current approvals before admission. Please contact us to confirm details; this website does not make claims about recognition or registration.', 'hi' => 'प्रवेश से पहले अभिभावक दिनचर्या, उपलब्ध सुविधाओं, फीस, कर्मचारियों की निगरानी और स्कूल की वर्तमान अनुमतियों के बारे में पूछ सकते हैं। विवरण की पुष्टि के लिए संपर्क करें; यह वेबसाइट मान्यता या पंजीकरण का दावा नहीं करती।'),
                ),
            ),
        ),
        'teachers' => array(
            'eyebrow' => array('en' => 'Meet the people who care for children', 'hi' => 'बच्चों की देखभाल करने वालों से मिलें'),
            'intro' => array('en' => 'The school has not supplied verified staff names, roles, qualifications or approved staff photographs for publication. Please meet the team and confirm current details directly with the school.', 'hi' => 'प्रकाशन के लिए स्कूल ने सत्यापित कर्मचारियों के नाम, भूमिकाएँ, योग्यताएँ या स्वीकृत तस्वीरें उपलब्ध नहीं कराई हैं। टीम से मिलें और वर्तमान विवरण सीधे स्कूल से पुष्टि करें।'),
            'sections' => array(
                array('title' => array('en' => 'No unverified profiles', 'hi' => 'बिना पुष्टि के परिचय नहीं'), 'copy' => array('en' => 'This page does not invent staff identities, experience, qualifications or child-to-staff ratios. Ask the school who supervises children throughout the day and request current credentials where appropriate.', 'hi' => 'यह पेज कर्मचारियों की पहचान, अनुभव, योग्यता या बच्चों-कर्मचारी अनुपात का अनुमान नहीं लगाता। पूछें कि पूरे दिन बच्चों की निगरानी कौन करता है और जहाँ उचित हो वहाँ वर्तमान प्रमाण-पत्र देखें।')),
                array('title' => array('en' => 'Questions for a school visit', 'hi' => 'स्कूल के दौरे पर पूछें'), 'copy' => array('en' => 'Ask about the adults responsible for each activity, supervision during outdoor play, handover at pickup, first-aid training and how families can raise a concern. Confirm what is actually in place before admission.', 'hi' => 'हर गतिविधि के लिए जिम्मेदार वयस्क, बाहर खेलते समय निगरानी, बच्चे को सौंपने की प्रक्रिया, प्राथमिक उपचार प्रशिक्षण और चिंता बताने का तरीका पूछें। प्रवेश से पहले वास्तविक व्यवस्था की पुष्टि करें।')),
            ),
        ),
        'gallery' => array(
            'eyebrow' => array('en' => 'Activity photographs', 'hi' => 'गतिविधि तस्वीरें'),
            'intro' => array('en' => 'These consent-attested supplied photographs are illustrative examples. They may not show GAHONSH pupils, staff, premises or current activities and are not evidence of school facilities.', 'hi' => 'अनुमति की पुष्टि के साथ दी गई ये तस्वीरें केवल उदाहरण हैं। इनमें GAHONSH के बच्चे, कर्मचारी, परिसर या वर्तमान गतिविधियाँ हों—यह जरूरी नहीं; ये स्कूल की सुविधाओं का प्रमाण नहीं हैं।'),
            'sections' => array(
                array('title' => array('en' => 'Images are illustrative', 'hi' => 'तस्वीरें उदाहरणात्मक हैं'), 'copy' => array('en' => 'Do not infer that a pictured activity, adult, material or setting is available at the school. Visit and ask the school to show its actual environment and arrangements.', 'hi' => 'तस्वीर में दिखी गतिविधि, वयस्क, सामग्री या जगह को स्कूल में उपलब्ध न मानें। स्कूल का वास्तविक वातावरण और व्यवस्था देखने के लिए जाएँ।')),
            ),
        ),
        'programs' => array(
            'eyebrow' => array('en' => 'Play, explore, express', 'hi' => 'खेलें, खोजें, अभिव्यक्त करें'),
            'intro' => array('en' => 'A balanced early-years program gives children time to explore at their own pace. Activities below are learning ideas, not a promise of formal academic outcomes.', 'hi' => 'संतुलित प्रारंभिक कार्यक्रम बच्चों को अपनी गति से खोजने का समय देता है। नीचे दी गई गतिविधियाँ सीखने के विचार हैं, औपचारिक शैक्षणिक परिणामों का वादा नहीं।'),
            'sections' => array(
                array('title' => array('en' => 'Language, stories and rhymes', 'hi' => 'भाषा, कहानियाँ और कविताएँ'), 'copy' => array('en' => 'Picture talk, listening, conversation, storytelling, songs and rhymes in familiar languages.', 'hi' => 'चित्रों पर बातचीत, सुनना, बोलना, कहानी सुनना, गीत और परिचित भाषाओं में कविताएँ।')),
                array('title' => array('en' => 'Early number sense', 'hi' => 'शुरुआती संख्या-बोध'), 'copy' => array('en' => 'Count everyday objects, compare sizes, notice patterns, sort colours and shapes, and play simple number games.', 'hi' => 'रोजमर्रा की वस्तुएँ गिनना, आकारों की तुलना, पैटर्न पहचानना, रंग और आकृतियाँ छाँटना तथा सरल संख्या खेल।')),
                array('title' => array('en' => 'Art, music and imagination', 'hi' => 'कला, संगीत और कल्पना'), 'copy' => array('en' => 'Drawing, colouring, safe craft materials, music, movement, pretend play, blocks and puzzles.', 'hi' => 'चित्र बनाना, रंग भरना, सुरक्षित शिल्प सामग्री, संगीत, गतिविधि, भूमिका-अभिनय, ब्लॉक्स और पहेलियाँ।')),
                array('title' => array('en' => 'Movement and social play', 'hi' => 'शारीरिक और सामाजिक खेल'), 'copy' => array('en' => 'Supervised movement games, free play, taking turns, sharing space and practising kind communication.', 'hi' => 'निगरानी में शारीरिक खेल, स्वतंत्र खेल, बारी लेना, जगह साझा करना और विनम्र संवाद का अभ्यास।')),
            ),
        ),
        'daily-routine' => array(
            'eyebrow' => array('en' => 'Proposed 9:00 AM–12:00 PM routine', 'hi' => 'प्रस्तावित 9:00 AM–12:00 PM दिनचर्या'),
            'intro' => array('en' => 'The sample day below is exactly 180 minutes. The Jharkhand State Play Schools (Recognition and Control) Rules, 2017 state 3–4 instructional hours per day for play schools within their scope; this is an example timetable, not a schedule prescribed by NCERT. Confirm current applicability and school timings with the district and school.', 'hi' => 'नीचे का नमूना दिन ठीक 180 मिनट का है। झारखंड राज्य प्ले स्कूल (मान्यता और नियंत्रण) नियम, 2017 अपने दायरे के प्ले स्कूलों के लिए प्रतिदिन 3–4 शिक्षण घंटे बताते हैं; यह उदाहरण समय-सारणी है, NCERT की निर्धारित समय-सारणी नहीं। वर्तमान लागू स्थिति और स्कूल का समय जिला कार्यालय तथा स्कूल से पुष्टि करें।'),
            'schedule' => array(
                array('en' => 'Welcome and free play', 'hi' => 'स्वागत और स्वतंत्र खेल', 'time' => '9:00–9:15', 'minutes' => 15),
                array('en' => 'Circle time, conversation and attendance', 'hi' => 'सर्कल टाइम, बातचीत और उपस्थिति', 'time' => '9:15–9:35', 'minutes' => 20),
                array('en' => 'Story, language and rhymes', 'hi' => 'कहानी, भाषा और कविताएँ', 'time' => '9:35–10:00', 'minutes' => 25),
                array('en' => 'Counting, colours, shapes and number games', 'hi' => 'गिनती, रंग, आकृतियाँ और संख्या खेल', 'time' => '10:00–10:20', 'minutes' => 20),
                array('en' => 'Outdoor and physical play', 'hi' => 'बाहरी और शारीरिक खेल', 'time' => '10:20–10:50', 'minutes' => 30),
                array('en' => 'Handwashing, water and snack', 'hi' => 'हाथ धोना, पानी और नाश्ता', 'time' => '10:50–11:05', 'minutes' => 15),
                array('en' => 'Drawing, art, music and movement', 'hi' => 'चित्रकारी, कला, संगीत और गतिविधि', 'time' => '11:05–11:30', 'minutes' => 25),
                array('en' => 'Role play, blocks, puzzles and sensory play', 'hi' => 'भूमिका-अभिनय, ब्लॉक्स, पहेलियाँ और इंद्रिय खेल', 'time' => '11:30–11:50', 'minutes' => 20),
                array('en' => 'Quiet story and goodbye', 'hi' => 'शांत कहानी और विदाई', 'time' => '11:50–12:00', 'minutes' => 10),
            ),
        ),
        'child-safety' => array(
            'eyebrow' => array('en' => 'Care is a daily practice', 'hi' => 'देखभाल हर दिन का अभ्यास है'),
            'intro' => array('en' => 'Children’s wellbeing comes first. Families should visit the premises and ask how a clean, safe learning environment, supervision, hygiene, parent communication, emergency response and safe collection are handled in practice.', 'hi' => 'बच्चों का कल्याण सबसे पहले है। परिवार परिसर का दौरा करें और पूछें कि स्वच्छ व सुरक्षित सीखने का वातावरण, निगरानी, स्वच्छता, अभिभावक संवाद, आपातकालीन प्रतिक्रिया और बच्चे को सुरक्षित लेने की व्यवस्था व्यवहार में कैसे होती है।'),
            'sections' => array(
                array('title' => array('en' => 'Safe spaces and supervision', 'hi' => 'सुरक्षित जगह और निगरानी'), 'copy' => array('en' => 'Ask to see the indoor learning room, outdoor play area, toilets, drinking-water arrangements, play equipment and the route children use. Ask how hazards are checked and who supervises children at every part of the day.', 'hi' => 'अंदर का सीखने का कमरा, बाहरी खेल क्षेत्र, शौचालय, पीने के पानी की व्यवस्था, खेल सामग्री और बच्चों का रास्ता देखें। खतरे कैसे जाँचे जाते हैं और दिन के हर समय बच्चों की निगरानी कौन करता है, पूछें।')),
                array('title' => array('en' => 'Health, hygiene and emergencies', 'hi' => 'स्वास्थ्य, स्वच्छता और आपात स्थिति'), 'copy' => array('en' => 'Discuss handwashing, cleaning, snack allergies, illness, first-aid arrangements and the school’s emergency contact process. Share only information needed to care for your child.', 'hi' => 'हाथ धोने, सफाई, नाश्ते की एलर्जी, बीमारी, प्राथमिक उपचार की व्यवस्था और स्कूल की आपातकालीन संपर्क प्रक्रिया पर बात करें। बच्चे की देखभाल के लिए जरूरी जानकारी ही साझा करें।')),
                array('title' => array('en' => 'Parent communication and collection', 'hi' => 'अभिभावक संवाद और बच्चे को लेना'), 'copy' => array('en' => 'Ask how the school shares updates and handles concerns, attendance, illness and changes to a child’s authorised pickup adult. Confirm the identity-check and handover process before the first day.', 'hi' => 'स्कूल अपडेट और चिंता, उपस्थिति, बीमारी तथा बच्चे को लेने वाले अधिकृत व्यक्ति में बदलाव की जानकारी कैसे देता है, पूछें। पहले दिन से पहले पहचान-जाँच और बच्चे को सौंपने की प्रक्रिया की पुष्टि करें।')),
                array('title' => array('en' => 'Emergency contact', 'hi' => 'आपातकालीन संपर्क'), 'copy' => array('en' => 'School main contact: 8825183628. Parents should confirm the named person to contact, the number’s availability during school hours and the local emergency arrangements directly with the school.', 'hi' => 'स्कूल का मुख्य संपर्क: 8825183628। माता-पिता स्कूल से सीधे संपर्क व्यक्ति का नाम, स्कूल समय में नंबर की उपलब्धता और स्थानीय आपातकालीन व्यवस्था की पुष्टि करें।')),
                array('title' => array('en' => 'Photos and privacy', 'hi' => 'फोटो और निजता'), 'copy' => array('en' => 'The photographs on this website are illustrative and may not show GAHONSH pupils or premises. Publishing any child’s identifiable photo requires verified image-use rights and written parent or guardian permission. Do not publish a child’s personal details.', 'hi' => 'इस वेबसाइट की तस्वीरें उदाहरण के लिए हैं; इनमें GAHONSH के बच्चे या परिसर हों—यह जरूरी नहीं। किसी बच्चे की पहचान योग्य तस्वीर प्रकाशित करने के लिए उपयोग-अधिकार की पुष्टि और माता-पिता या अभिभावक की लिखित अनुमति जरूरी है। बच्चे की निजी जानकारी प्रकाशित न करें।')),
            ),
        ),
        'admissions' => array(
            'eyebrow' => array('en' => 'A simple first step', 'hi' => 'एक सरल पहला कदम'),
            'intro' => array('en' => 'Contact the school to ask about available places, age eligibility, school timings, fees and documents. These details must be confirmed by the school; they are not inferred by this website.', 'hi' => 'जगह की उपलब्धता, उम्र की पात्रता, समय, फीस और दस्तावेज़ों के बारे में स्कूल से पूछें। इन विवरणों की पुष्टि स्कूल करेगा; यह वेबसाइट इन्हें अनुमान से नहीं बताती।'),
            'sections' => array(
                array('title' => array('en' => 'How to enquire', 'hi' => 'पूछताछ कैसे करें'), 'copy' => array('en' => 'Call the school or email us, or use the online admission enquiry only when it is enabled and its privacy notice is shown. The website sends enabled-form details to the administrator by email and does not store them in its database. Families can also print the paper form and bring it in person.', 'hi' => 'स्कूल को कॉल या ईमेल करें, या ऑनलाइन प्रवेश पूछताछ का उपयोग तभी करें जब वह चालू हो और उसकी गोपनीयता सूचना दिखाई दे। चालू फॉर्म की जानकारी प्रशासक को ईमेल होती है; वेबसाइट इसे अपने डेटाबेस में सेव नहीं करती। परिवार कागज़ी फॉर्म प्रिंट करके भी ला सकते हैं।')),
                array('title' => array('en' => 'Discuss before you decide', 'hi' => 'निर्णय से पहले चर्चा करें'), 'copy' => array('en' => 'Visit with your child if possible. Ask about the daily routine, settling-in support, supervision, health needs, fees and the school’s current permissions. Do not send sensitive identity documents by ordinary email.', 'hi' => 'संभव हो तो बच्चे के साथ स्कूल आएँ। दिनचर्या, नए माहौल में सहायता, निगरानी, स्वास्थ्य जरूरतों, फीस और वर्तमान अनुमतियों के बारे में पूछें। संवेदनशील पहचान दस्तावेज़ सामान्य ईमेल से न भेजें।')),
            ),
        ),
        'fees-facilities' => array(
            'eyebrow' => array('en' => 'Confirm details directly', 'hi' => 'विवरण सीधे पुष्टि करें'),
            'intro' => array('en' => 'A verified fee schedule has not been provided for publication. Ask the school for its current charges and applicable approvals in writing before admission.', 'hi' => 'प्रकाशन के लिए सत्यापित फीस-सूची उपलब्ध नहीं है। प्रवेश से पहले वर्तमान शुल्क और लागू अनुमतियों की लिखित पुष्टि स्कूल से करें।'),
            'sections' => array(
                array('title' => array('en' => 'Ask what the fee includes', 'hi' => 'पूछें कि फीस में क्या शामिल है'), 'copy' => array('en' => 'Confirm admission charges, monthly tuition, materials, meals, transport, payment dates, receipts and any refund policy before paying. This website does not claim that any facility or service is included.', 'hi' => 'भुगतान से पहले प्रवेश शुल्क, मासिक फीस, सामग्री, भोजन, परिवहन, भुगतान की तारीख, रसीद और वापसी नीति की पुष्टि करें। यह वेबसाइट किसी सुविधा या सेवा के शामिल होने का दावा नहीं करती।')),
                array('title' => array('en' => 'Facilities to check during a visit', 'hi' => 'दौरे पर जाँचने योग्य सुविधाएँ'), 'copy' => array('en' => 'Ask to see the classroom, play area, toilets, safe drinking water, first-aid arrangements and child pickup procedure. Ask how the space is cleaned and maintained.', 'hi' => 'कक्षा, खेल क्षेत्र, शौचालय, सुरक्षित पेयजल, प्राथमिक उपचार और बच्चे को लेने की प्रक्रिया देखें। जगह की सफाई और रखरखाव कैसे होता है, पूछें।')),
            ),
        ),
        'parents' => array(
            'eyebrow' => array('en' => 'Working together', 'hi' => 'मिलकर आगे बढ़ें'),
            'intro' => array('en' => 'A child’s home and school experiences support each other. Share practical information with the school and ask questions whenever something is unclear.', 'hi' => 'बच्चे का घर और स्कूल का अनुभव एक-दूसरे को सहारा देते हैं। स्कूल के साथ जरूरी जानकारी साझा करें और कोई बात स्पष्ट न हो तो पूछें।'),
            'sections' => array(
                array('title' => array('en' => 'A helpful daily routine', 'hi' => 'मददगार दैनिक दिनचर्या'), 'copy' => array('en' => 'Help your child arrive on time, bring any requested items, rest well and practise handwashing. Label belongings without exposing unnecessary personal information.', 'hi' => 'बच्चे को समय पर लाएँ, माँगी गई चीजें दें, पर्याप्त आराम कराएँ और हाथ धोने का अभ्यास कराएँ। सामान पर पहचान लिखें, लेकिन अनावश्यक निजी जानकारी उजागर न करें।')),
                array('title' => array('en' => 'Keep communication open', 'hi' => 'संवाद खुला रखें'), 'copy' => array('en' => 'Tell the school about allergies, health needs, authorised pickup adults and changes to your contact number. Ask whom to contact about attendance, concerns and emergencies.', 'hi' => 'एलर्जी, स्वास्थ्य जरूरत, बच्चे को लेने के अधिकृत वयस्क और संपर्क नंबर में बदलाव स्कूल को बताएँ। उपस्थिति, चिंता और आपात स्थिति में किससे संपर्क करना है, पूछें।')),
                array('title' => array('en' => 'Respect children’s privacy', 'hi' => 'बच्चों की निजता का सम्मान करें'), 'copy' => array('en' => 'Do not post another child’s image, name, health information or family details online. Ask for a clear explanation of any form before sharing personal information.', 'hi' => 'किसी दूसरे बच्चे की फोटो, नाम, स्वास्थ्य या परिवार की जानकारी ऑनलाइन न डालें। निजी जानकारी साझा करने से पहले किसी भी फॉर्म की स्पष्ट जानकारी लें।')),
            ),
        ),
        'rules-guidelines' => array(
            'eyebrow' => array('en' => 'Know the source and its status', 'hi' => 'स्रोत और उसकी स्थिति समझें'),
            'intro' => array('en' => 'The Jharkhand State Play Schools (Recognition and Control) Rules, 2017 are the primary state source linked here. They set requirements for private play schools within their scope. Confirm amendments, classification and current implementation with the designated district authority. Neither this summary nor a source link proves this school is recognised.', 'hi' => 'यहाँ दिया गया मुख्य राज्य स्रोत झारखंड राज्य प्ले स्कूल (मान्यता और नियंत्रण) नियम, 2017 है। ये अपने दायरे के निजी प्ले स्कूलों के लिए आवश्यकताएँ बताते हैं। संशोधन, स्कूल का वर्गीकरण और वर्तमान लागू स्थिति नामित जिला प्राधिकारी से पुष्टि करें। यह सारांश या स्रोत लिंक इस स्कूल की मान्यता का प्रमाण नहीं है।'),
            'sections' => array(
                array('title' => array('en' => 'Jharkhand Rules (2017): provisions in the official text', 'hi' => 'झारखंड नियम (2017): आधिकारिक पाठ के प्रावधान'), 'copy' => array('en' => 'For private play schools within scope, the 2017 Rules provide for competent-authority recognition; no admission below age three; government regulation of fees (collected monthly or quarterly) and no capitation fee or screening procedure. The norms include 3–4 instructional hours daily and one teacher and one caregiver per 20 children. Verify amendments, scope and the designated officer before relying on these provisions.', 'hi' => 'दायरे में आने वाले निजी प्ले स्कूलों के लिए 2017 नियम सक्षम प्राधिकारी की मान्यता, तीन वर्ष से कम उम्र में प्रवेश न देना, सरकार द्वारा फीस का विनियमन (मासिक या तिमाही संग्रह), तथा कैपिटेशन फीस और स्क्रीनिंग प्रक्रिया पर रोक बताते हैं। मानकों में प्रतिदिन 3–4 शिक्षण घंटे और 20 बच्चों पर एक शिक्षक तथा एक देखभालकर्ता शामिल हैं। इन प्रावधानों पर भरोसा करने से पहले संशोधन, दायरा और नामित अधिकारी की पुष्टि करें।')),
                array('title' => array('en' => 'National child-rights guidance (NCPCR)', 'hi' => 'राष्ट्रीय बाल-अधिकार मार्गदर्शन (NCPCR)'), 'copy' => array('en' => 'NCPCR’s 2017 guidelines describe standards for private play schools, including safety, facilities, staff and child protection. The guidelines say a State may notify them or adopt their content as legislation; they are not, on their own, proof of a school’s recognition. Jharkhand’s state Rules are the primary local reference.', 'hi' => 'NCPCR के 2017 दिशानिर्देश निजी प्ले स्कूलों के लिए सुरक्षा, सुविधाओं, कर्मचारियों और बाल-संरक्षण के मानक बताते हैं। दिशानिर्देश कहते हैं कि राज्य उन्हें अधिसूचित कर सकता है या उनकी सामग्री को कानून के रूप में अपना सकता है; वे अपने-आप स्कूल की मान्यता का प्रमाण नहीं हैं। झारखंड के राज्य नियम स्थानीय प्राथमिक संदर्भ हैं।')),
                array('title' => array('en' => 'Early-learning curriculum (NCERT)', 'hi' => 'प्रारंभिक सीखने की पाठ्यचर्या (NCERT)'), 'copy' => array('en' => 'NCERT’s National Curriculum Framework for the Foundational Stage (2022) supports play-based, age-appropriate learning. It is curriculum guidance, not a school licence or recognition certificate.', 'hi' => 'NCERT की National Curriculum Framework for the Foundational Stage (2022) खेल-आधारित और उम्र के अनुकूल सीखने का समर्थन करती है। यह पाठ्यचर्या मार्गदर्शन है, स्कूल का लाइसेंस या मान्यता प्रमाणपत्र नहीं।')),
                array('title' => array('en' => 'Recommended parent checks', 'hi' => 'अभिभावकों के लिए सुझाई गई जाँच'), 'copy' => array('en' => 'Ask to see the school’s current written permissions, staff arrangements, premises, toilets, drinking water, first aid, safety procedures and fee receipts. This checklist is practical advice, not a statement that every item is a statutory requirement.', 'hi' => 'स्कूल की वर्तमान लिखित अनुमतियाँ, कर्मचारियों की व्यवस्था, परिसर, शौचालय, पेयजल, प्राथमिक उपचार, सुरक्षा प्रक्रिया और फीस रसीद देखने को कहें। यह व्यावहारिक सलाह है, हर बिंदु को कानूनी अनिवार्यता बताने का दावा नहीं।')),
            ),
        ),
        'contact' => array(
            'eyebrow' => array('en' => 'We are here to help', 'hi' => 'हम आपकी सहायता के लिए हैं'),
            'intro' => array('en' => 'Call or email the school to check opening times, admission availability, fees and directions before travelling.', 'hi' => 'यात्रा से पहले खुलने का समय, प्रवेश की उपलब्धता, फीस और रास्ता पूछने के लिए स्कूल को कॉल या ईमेल करें।'),
            'sections' => array(
                array('title' => array('en' => 'School address', 'hi' => 'स्कूल का पता'), 'copy' => array('en' => 'Upar Balalong, Arki, Khunti, Jharkhand 835225, India', 'hi' => 'ऊपर बालालोंग, अरकी, खूंटी, झारखंड 835225, भारत')),
                array('title' => array('en' => 'Contact details', 'hi' => 'संपर्क विवरण'), 'copy' => array('en' => 'Phone: 8825183628 · Email: gahonsh@gmail.com', 'hi' => 'फोन: 8825183628 · ईमेल: gahonsh@gmail.com')),
            ),
        ),
    );

    return isset($content[$slug]) ? $content[$slug] : null;
}
