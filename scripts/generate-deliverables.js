'use strict';

const fs = require('node:fs');
const path = require('node:path');

const root = path.resolve(__dirname, '..');
const out = path.join(root, 'documentation', 'editable-source');
const deliveryManifestPath = path.join(__dirname, 'project-delivery-docs.json');

const docs = [
  {
    folder: 'documentation',
    file: 'PROJECT-FINAL-REPORT-HINDI',
    title: 'GAHONSH प्ले स्कूल वेबसाइट',
    subtitle: 'अंतिम परियोजना रिपोर्ट · 6 दिसंबर 2026',
    language: 'hi',
    sections: [
      { heading: 'परियोजना परिचय', paragraphs: ['GAHONSH COACHING CENTER – ऊपर वाला आलम चाइल्ड प्ले स्कूल के लिए ग्रामीण परिवारों को जानकारी देने वाली द्विभाषी वेबसाइट और WordPress theme तैयार की गई। साइट का उद्देश्य स्कूल, सीखने की प्रस्तावित गतिविधियाँ, अभिभावक जानकारी और संपर्क के तरीके स्पष्ट करना है।'] },
      { heading: 'उद्देश्य और दायरा', bullets: ['फोन-केंद्रित सरल Hindi और English अनुभव।', 'बारह पृष्ठ: मूल दस के साथ Teachers और Learning Gallery।', 'तीन घंटे की प्रस्तावित दिनचर्या और अभिभावक के लिए प्रिंट/PDF सामग्री।', 'कोई मनगढ़ंत सुविधा, प्रमाणपत्र, staff profile, testimonial या school performance दावा नहीं।'] },
      { heading: 'सरकारी शोध के मुख्य निष्कर्ष', paragraphs: ['झारखंड सरकार के 2017 के आधिकारिक Play Schools Rules के पाठ में दायरे के निजी play schools के लिए सक्षम प्राधिकारी की मान्यता, तीन वर्ष से कम उम्र में प्रवेश न देना, फीस-विनियमन, प्रतिदिन 3–4 शिक्षण घंटे और 20 बच्चों पर एक शिक्षक तथा एक caregiver के मानक वर्णित हैं। लागू दायरा, संशोधन और वर्तमान प्रक्रिया जिले के सक्षम अधिकारी से लिखित रूप में जाँचनी है।', 'NCPCR के private play-school guidelines राष्ट्रीय बाल-अधिकार मार्गदर्शन हैं; स्वयं स्कूल की recognition का प्रमाण नहीं। NCERT NCF-FS 2022 पाठ्यचर्या मार्गदर्शन है, लाइसेंस नहीं। स्रोत, पृष्ठ-संदर्भ और सीमाएँ Government Guidelines Research दस्तावेज़ में हैं।'] },
      { heading: 'डिजाइन और तकनीकी निर्णय', bullets: ['WordPress PHP theme, vanilla CSS/JavaScript; कोई paid plugin, API, font CDN या analytics नहीं।', 'Cream, sage-green और warm accent palette; wide responsive shell, स्पष्ट type scale, rounded cards और mobile navigation।', 'दिए गए reference-site screenshots से केवल layout inspiration लिया गया; उनके बच्चे, logo, फोटो या text theme में copy नहीं किए गए।', 'Client द्वारा दी गई 12 activity photos responsive WebP हैं; client ने सभी के use rights और written guardian consent की पुष्टि की। Photos को illustrative कहा गया है, GAHONSH premises/children का proof नहीं। अतिरिक्त WordPress uploads के लिए consent checkbox और alt text आवश्यक हैं।'] },
      { heading: 'सुरक्षा और गोपनीयता', bullets: ['Print/download admission form उपलब्ध है। अलग bilingual online admission form theme में है, पर default रूप से बंद है; owner की लिखित अनुमति, Customizer में approved retention/deletion सूचना और explicit enablement के बिना यह child details नहीं लेता।', 'Online intake चालू होने पर नाम, जन्म तिथि, अभिभावक संपर्क और पते WordPress admin email को भेजे जाते हैं, site database में save नहीं होते। Hosting/email provider copies process या retain कर सकते हैं; HTTPS, encrypted mail transport और inbox access जाँचे बिना इसे सक्षम न करें। wp_mail का true result delivery की पुष्टि नहीं है।', 'Online form consent, nonce, server validation, honeypot और दस-मिनट HMAC-keyed rate limit का उपयोग करता है; सामान्य contact enquiry में child name, health data या identity documents न भेजें। वास्तविक mail, retention और production सुरक्षा अभी सत्यापित नहीं।', 'WhatsApp button default रूप से बंद है; owner active school number Customizer में configure करे।'] },
      { heading: 'QA परिणाम और bug fixes', bullets: ['अंतिम `node --test tests/*.test.js`: 27/27 tests pass; इनमें bilingual content, timetable, owner-gated admission workflow, logo/header/footer/favicons, contact security, child-photo consent, links, PDFs, slideshow और Teachers/Gallery virtual-route fallback शामिल हैं।', 'सुधार: GAHONSH spelling एकसमान; अपुष्ट fee amount हटाया; missing page route 404 fix किया; Teachers/Gallery content को nested wrong position से top-level page data में रखा; bilingual homepage CTAs जोड़े और desktop shell 1440px रखा।', 'सभी 37 PDFs, editable sources, Hindi Devanagari glyphs और admission DOCX delivery validator से जाँचे गए। PHP 8.5.12 lint में सभी आठ theme PHP files pass हैं।', '12 routes को Hindi/English में 375px और 1440px पर जाँचा: 48 route-language-width combinations HTTP 200 थे; broken images और horizontal overflow नहीं मिले। Jharkhand, NCPCR और NCERT तीनों official PDF URLs HTTP 200 application/pdf मिले।', 'LocalWP पर सात downloadable PDFs HTTP 200 हैं। `/teachers/` और `/gallery/` WordPress REST API में published pages के रूप में verify हुए।', 'Admission POST/mail, formal accessibility, production hosting, Core Web Vitals और live deployment अभी verify नहीं हैं।'] },
      { heading: 'Delivery status', paragraphs: ['Deliverable एक installable WordPress theme, editable PDF-source HTML/JavaScript, parent and learning resources, government research, QA report और complete ZIP है। इसे deploy-ready source package कहा जा सकता है, live deployed website नहीं। School address, phone, email, fees, hours, classroom suitability, facilities और applicable recognition स्कूल/district से जाँचना बाकी है।'] },
      { heading: 'अगले कदम', bullets: ['Owner Khunti district competent authority से applicable Rules, recognition और current fee control लिखित रूप में confirm करे।', 'WordPress/PHP HTTPS hosting, admin email, backups और mail delivery सुरक्षित configure करे।', 'केवल licensed/consented photos upload करे और media consent checkbox तथा alt text भरे।', 'Staging पर theme activate कर सभी pages, Hindi/English, enquiry email, printable PDFs, mobile widths और accessibility जाँचे; तभी public launch करे।'] },
    ],
  },
  {
    folder: 'documentation',
    file: 'PROJECT-FINAL-REPORT-ENGLISH',
    title: 'GAHONSH Preschool Website',
    subtitle: 'Final Project Report · 6 December 2026',
    language: 'en',
    sections: [
      { heading: 'Project overview', paragraphs: ['A bilingual WordPress theme and parent-information website were prepared for GAHONSH COACHING CENTER – Upar Wala Alam Child Play School. The site explains the school’s supplied identity, proposed learning activities, parent information and contact routes for rural families.'] },
      { heading: 'Objectives and scope', bullets: ['A clear Hindi/English experience designed for smartphone-first visitors.', 'Twelve pages: the original ten plus Teachers and Learning Gallery.', 'A proposed three-hour sample routine plus printable/downloadable parent resources.', 'No fabricated facilities, credentials, approvals, staff biographies, testimonials or outcome claims.'] },
      { heading: 'Government research findings', paragraphs: ['The text of the Jharkhand Government’s 2017 Play Schools Rules describes recognition by the competent authority for private play schools within scope, no admission below age three, government regulation of fees, 3–4 instructional hours a day, and one teacher plus one caregiver per 20 children. Confirm scope, amendments and the current district process in writing.', 'NCPCR’s private play-school guidelines are national child-rights guidance and are not proof of this school’s recognition. NCERT NCF-FS 2022 is curriculum guidance, not a licence. The research document records sources, page references and caveats.'] },
      { heading: 'Design and technical decisions', bullets: ['A WordPress PHP theme with vanilla CSS and JavaScript; no paid plugins, API, font CDN or analytics.', 'Cream, sage-green and warm accent palette; broad responsive shell, consistent type hierarchy, rounded cards and mobile navigation.', 'Supplied reference-site screenshots informed layout only. Their children, logos, photos and copy were not copied into the site.', 'Twelve client-supplied activity photos are optimized responsive WebP assets. The client confirmed usage rights and written guardian consent for all; they are labelled illustrative and do not verify GAHONSH pupils or premises. Additional WordPress uploads require the rights/consent confirmation and meaningful alt text.'] },
      { heading: 'Security and privacy', bullets: ['The printable admission sheet remains available. A bilingual online admission form is implemented but disabled by default; the owner must approve email/retention in writing, enter the approved retention/deletion notice in the Customizer and explicitly enable it.', 'When enabled, the form emails child and guardian contact details to the configured WordPress administrator and does not write submissions to the site database. Hosting/email providers may process or retain copies. Verify HTTPS, encrypted mail transport and inbox control before enabling; a true `wp_mail` result does not confirm delivery.', 'The online form requires consent and includes nonce, server validation, honeypot and short-lived HMAC-keyed rate limit. It does not accept medical details or identity documents. The separate general enquiry is for parent contact details only.', 'Actual mail delivery, retention, privacy approval and production security remain unverified. The WhatsApp button is hidden by default until the owner configures the school’s active number.'] },
      { heading: 'QA results and known limitations', bullets: ['Final `node --test tests/*.test.js` result: 27/27 passed, covering page registry, brand spelling, schedule, bilingual copy, owner-gated admission workflow, supplied logo assets, photo-consent gate, enquiry guards, SEO, PDFs, handover contents, interactions and Teachers/Gallery route fallback.', 'Bug fixes include consistent GAHONSH spelling, removal of an unverified fee, idempotent missing-page creation, bilingual homepage CTAs, a 1440px desktop shell and a consent-protected admission form that remains disabled by default.', 'The final browser audit returned HTTP 200 for all 12 routes in Hindi and English at 375px and 1440px (48 checks). No broken images or horizontal overflow was found.', 'All seven downloadable theme PDFs returned HTTP 200 application/pdf. The Jharkhand, NCPCR replacement and NCERT official source PDF URLs also returned HTTP 200 application/pdf.', 'Authenticated admission POST/mail delivery, formal contrast and assistive-technology review, Core Web Vitals and production deployment remain pending. No production URL or remote push is claimed.'] },
      { heading: 'Delivery status', paragraphs: ['The handover contains an installable WordPress theme, editable HTML/JavaScript PDF sources, parent and learning resources, government research, a QA report and a complete ZIP. This is deploy-ready source, not a live deployment. Confirm the supplied address, phone, email, fees, hours, classroom suitability, facilities and applicable recognition with the school and district.'] },
      { heading: 'Next steps', bullets: ['Obtain written confirmation from the Khunti district competent authority on applicable Rules, recognition and current fee controls.', 'Set up WordPress/PHP HTTPS hosting, administrator email, secure backups and outbound mail.', 'Use only licensed/consented photos, with the media rights confirmation and accurate alt text.', 'Activate on staging and verify every page, language, email, downloadable PDF, mobile width and accessibility before public launch.'] },
    ],
  },
  {
    folder: 'parent-resources',
    file: 'PARENT-ADMISSION-FORM',
    title: 'Admission Information Form / प्रवेश जानकारी फॉर्म',
    subtitle: 'GAHONSH COACHING CENTER – Child Play School',
    language: 'hi',
    sections: [
      { heading: 'Child information / बच्चे की जानकारी', bullets: ['Child full name / बच्चे का पूरा नाम: ______________________________________________', 'Date of birth / जन्म तिथि: ____________________  Gender / लिंग (optional / वैकल्पिक): ____________________', 'Preferred program / पसंदीदा कार्यक्रम: ____________________  Previous school / पिछला स्कूल: ____________________', 'Preferred admission date / पसंदीदा प्रवेश तिथि: ____________________', 'Additional information (optional) / अतिरिक्त जानकारी (वैकल्पिक): ______________________________'] },
      { heading: 'Parent or guardian / माता-पिता या अभिभावक', bullets: ['Father’s name / पिता का नाम (optional / वैकल्पिक): __________________________________________', 'Mother’s name / माता का नाम (optional / वैकल्पिक): _________________________________________', 'Primary guardian and relationship / मुख्य अभिभावक और संबंध: ___________________________________', 'Phone / फोन: __________________________  Email (optional / वैकल्पिक): __________________________', 'Home address / घर का पता: __________________________________________________________', '________________________________________________________________________________'] },
      { heading: 'Emergency and care information / आपातकालीन और देखभाल जानकारी', bullets: ['Emergency contact name and phone / आपातकालीन संपर्क का नाम और फोन: ______________________________', 'Allergy or health information required for care (optional; share directly and privately with the school) / देखभाल हेतु एलर्जी या स्वास्थ्य जानकारी (वैकल्पिक; स्कूल को सीधे और निजी रूप से दें):', '________________________________________________________________________________', 'Authorised child collection person(s), if requested by the school / स्कूल माँगे तो बच्चे को लेने के अधिकृत व्यक्ति: ____________________________________________________________'] },
      { heading: 'Parent declaration / अभिभावक घोषणा', paragraphs: ['I confirm that the information I choose to provide is accurate to the best of my knowledge. I will tell the school if relevant contact or care information changes. The school should explain how it stores and uses this paper form before retaining it.', 'मेरी जानकारी के अनुसार मेरे द्वारा दी गई जानकारी सही है। संपर्क या देखभाल से जुड़ी जरूरी जानकारी बदलने पर मैं स्कूल को बताऊँगा/बताऊँगी। इस कागज़ी फॉर्म को रखने से पहले स्कूल बताए कि जानकारी कैसे रखी और उपयोग की जाएगी।'] },
      { heading: 'Privacy and photographs / निजता और तस्वीरें', paragraphs: ['This is a blank paper form, not an online submission. Give it directly to the school only after asking how it will be stored. Do not attach identity documents unless the school explains a lawful need and secure process. Photo consent is separate and is not granted by signing this form.', 'यह खाली कागज़ी फॉर्म है, ऑनलाइन जमा नहीं होता। इसे रखने की प्रक्रिया पूछकर सीधे स्कूल को दें। पहचान दस्तावेज़ तब तक न जोड़ें जब तक स्कूल वैध जरूरत और सुरक्षित प्रक्रिया न समझाए। इस फॉर्म पर हस्ताक्षर से फोटो की अनुमति नहीं मिलती।'] },
      { heading: 'Sign and date / हस्ताक्षर और तारीख', bullets: ['Parent / guardian signature / हस्ताक्षर: __________________________  Date / तारीख: ______________'] },
    ],
  },
  {
    folder: 'parent-resources',
    file: 'PARENT-HANDBOOK-HINDI',
    title: 'अभिभावक पुस्तिका',
    subtitle: 'GAHONSH COACHING CENTER – ऊपर वाला आलम चाइल्ड प्ले स्कूल',
    language: 'hi',
    sections: [
      { heading: 'स्कूल से परिचय', paragraphs: ['यह पुस्तिका परिवारों को स्कूल से बातचीत शुरू करने में मदद करती है। स्कूल का पता ऊपर बालालोंग, अरकी, खूंटी, झारखंड 835225 है; फोन 8825183628 और ईमेल gahonsh@gmail.com स्कूल द्वारा साझा किए गए विवरण हैं। यात्रा से पहले इनके सही और चालू होने की पुष्टि करें।'] },
      { heading: 'दिनचर्या', bullets: ['प्रस्तावित नमूना समय 9:00 AM–12:00 PM है; स्कूल का वर्तमान समय सीधे पूछें।', 'स्वागत व खेल, सर्कल टाइम, कहानी और भाषा, शुरुआती गिनती, शारीरिक गतिविधि, हाथ धोना/नाश्ता, कला-संगीत, रचनात्मक खेल और विदाई शामिल हैं।', 'स्कूल के दायरे में झारखंड 2017 Rules 3–4 instructional hours बताते हैं; वर्तमान लागू स्थिति जिला कार्यालय से जाँचें।'] },
      { heading: 'उपस्थिति और रोज़ की तैयारी', bullets: ['समय, छुट्टी बताने की प्रक्रिया और देर से आने/ले जाने की व्यवस्था स्कूल से पूछें।', 'बच्चे को आराम, मौसम के अनुकूल कपड़े और स्कूल द्वारा बताई वस्तुएँ दें।', 'व्यक्तिगत सामान पर केवल जरूरी पहचान लिखें; फोन/पता सार्वजनिक रूप से न लिखें।'] },
      { heading: 'स्वच्छता और स्वास्थ्य', bullets: ['बच्चे को हाथ धोना, पानी पीना और खाँसते समय मुँह ढकना सिखाएँ।', 'एलर्जी, बीमारी और देखभाल के लिए जरूरी जानकारी केवल नामित स्कूल संपर्क को सीधे दें।', 'प्राथमिक उपचार, सफाई, पीने के पानी और बीमार होने पर सूचना की वास्तविक व्यवस्था स्कूल में देखें।'] },
      { heading: 'सुरक्षित आवागमन और संवाद', bullets: ['बच्चे को लेने वाले अधिकृत व्यक्ति और पहचान-जाँच की प्रक्रिया लिखित रूप में तय करें।', 'Emergency contact के रूप में स्कूल का साझा फोन 8825183628 है; स्कूल समय में उपलब्धता और स्थानीय आपातकालीन तरीका पहले confirm करें।', 'WhatsApp केवल तभी उपयोग करें जब स्कूल active account की पुष्टि करे; वर्तमान website button default में बंद है।'] },
      { heading: 'अभिभावक की भूमिका और गोपनीयता', bullets: ['फीस, रसीद, प्रवेश उम्र/दस्तावेज़, सुविधाएँ और मान्यता की स्थिति लिखित में पूछें।', 'बच्चे की तस्वीर या जानकारी ऑनलाइन साझा करने से पहले अलग स्पष्ट सहमति लें।', 'यह वेबसाइट enquiry form के माध्यम से केवल अभिभावक का संपर्क और संदेश admin email पर भेजती है; संदेश website database में जमा नहीं होता। बच्चे का नाम/स्वास्थ्य विवरण form में न भेजें।'] },
    ],
  },
  {
    folder: 'parent-resources',
    file: 'PARENT-HANDBOOK-ENGLISH',
    title: 'Parent Handbook',
    subtitle: 'GAHONSH COACHING CENTER – Upar Wala Alam Child Play School',
    language: 'en',
    sections: [
      { heading: 'About this handbook', paragraphs: ['Use this guide to start a conversation with the school. The supplied location is Upar Balalong, Arki, Khunti, Jharkhand 835225; the supplied phone is 8825183628 and email is gahonsh@gmail.com. Confirm details are correct and active before travelling.'] },
      { heading: 'Daily routine', bullets: ['The proposed example is 9:00 AM–12:00 PM; confirm current school hours directly.', 'It includes welcome/free play, circle time, story/language, early counting, movement, handwashing/snack, art/music, creative play and goodbye.', 'The Jharkhand 2017 Rules state 3–4 instructional hours for play schools within scope; verify current application with the district authority.'] },
      { heading: 'Attendance and daily preparation', bullets: ['Ask about timings, absence notification, late arrival and collection procedures.', 'Help your child rest, wear weather-appropriate clothing and bring only items requested by the school.', 'Label belongings with only necessary information; do not expose home address or phone publicly.'] },
      { heading: 'Hygiene and health', bullets: ['Practise handwashing, drinking water and covering coughs with your child.', 'Share allergies, illness and care information directly with the designated school contact only.', 'Ask to see actual arrangements for first aid, cleaning, safe drinking water and illness updates.'] },
      { heading: 'Safe arrival, collection and communication', bullets: ['Agree in writing who may collect your child and how staff verify identity.', 'The supplied school emergency contact is 8825183628; confirm availability during school hours and local emergency arrangements.', 'Use WhatsApp only if the school confirms an active account; the website button is disabled by default.'] },
      { heading: 'Family responsibilities and privacy', bullets: ['Ask for current fees, receipt process, admission age/documents, facilities and recognition status in writing.', 'Obtain separate informed permission before sharing a child’s photo online.', 'The website enquiry emails a parent contact and message to the site administrator; it does not save it in the website database. Do not include a child’s name or health details in the enquiry.'] },
    ],
  },
  {
    folder: 'educational-resources',
    file: 'DAILY-ACTIVITY-TIMETABLE-HINDI',
    title: 'दैनिक गतिविधि समय-सारणी',
    subtitle: 'प्रस्तावित उदाहरण · कुल 180 मिनट',
    language: 'hi',
    sections: [
      { heading: 'समय-सारणी', table: { headers: ['समय', 'गतिविधि', 'अवधि'], rows: [
        ['9:00–9:15', 'स्वागत और स्वतंत्र खेल', '15 मिनट'],
        ['9:15–9:35', 'सर्कल टाइम, बातचीत और उपस्थिति', '20 मिनट'],
        ['9:35–10:00', 'कहानी, भाषा और कविताएँ', '25 मिनट'],
        ['10:00–10:20', 'गिनती, रंग, आकृतियाँ और संख्या खेल', '20 मिनट'],
        ['10:20–10:50', 'बाहरी और शारीरिक खेल', '30 मिनट'],
        ['10:50–11:05', 'हाथ धोना, पानी और नाश्ता', '15 मिनट'],
        ['11:05–11:30', 'चित्रकारी, कला, संगीत और गतिविधि', '25 मिनट'],
        ['11:30–11:50', 'भूमिका-अभिनय, ब्लॉक्स, पहेलियाँ और इंद्रिय खेल', '20 मिनट'],
        ['11:50–12:00', 'शांत कहानी और विदाई', '10 मिनट'],
        ['कुल', 'प्रस्तावित दिन', '180 मिनट'],
      ] } },
      { heading: 'अभिभावक सूचना', paragraphs: ['यह स्कूल का नमूना कार्यक्रम है; यह NCERT का निर्धारित timetable नहीं है। झारखंड 2017 Rules अपने दायरे के play schools के लिए 3–4 शिक्षण घंटे बताते हैं। वर्तमान लागू नियम और वास्तविक स्कूल समय जिला कार्यालय तथा स्कूल से जाँचें। गतिविधि मौसम, उम्र और बच्चों की सुरक्षा के अनुसार बदलें।'] },
    ],
  },
  {
    folder: 'educational-resources',
    file: 'DAILY-ACTIVITY-TIMETABLE-ENGLISH',
    title: 'Daily Activity Timetable',
    subtitle: 'Proposed example · Total 180 minutes',
    language: 'en',
    sections: [
      { heading: 'Sample schedule', table: { headers: ['Time', 'Activity', 'Duration'], rows: [
        ['9:00–9:15', 'Welcome and free play', '15 minutes'],
        ['9:15–9:35', 'Circle time, conversation and attendance', '20 minutes'],
        ['9:35–10:00', 'Story, language and rhymes', '25 minutes'],
        ['10:00–10:20', 'Counting, colours, shapes and number games', '20 minutes'],
        ['10:20–10:50', 'Outdoor and physical play', '30 minutes'],
        ['10:50–11:05', 'Handwashing, water and snack', '15 minutes'],
        ['11:05–11:30', 'Drawing, art, music and movement', '25 minutes'],
        ['11:30–11:50', 'Role play, blocks, puzzles and sensory play', '20 minutes'],
        ['11:50–12:00', 'Quiet story and goodbye', '10 minutes'],
        ['Total', 'Proposed sample day', '180 minutes'],
      ] } },
      { heading: 'Parent note', paragraphs: ['This is a school proposal, not a timetable prescribed by NCERT. The Jharkhand 2017 Rules state 3–4 instructional hours for play schools within scope. Check current applicability and the actual school timetable with the district authority and school. Adapt activities for weather, age and safety.'] },
    ],
  },
  {
    folder: 'educational-resources',
    file: 'CHILD-SAFETY-GUIDELINES',
    title: 'बाल सुरक्षा / Child Safety Checklist',
    subtitle: 'अभिभावक के लिए व्यावहारिक जाँच · Practical parent checks',
    language: 'hi',
    sections: [
      { heading: 'प्रवेश से पहले परिसर देखें', bullets: ['कक्षा, आवागमन रास्ता, खेल क्षेत्र और बच्चे की देखरेख वाले स्थान का प्रत्यक्ष दौरा करें।', 'फर्श, फर्नीचर, बिजली, खुले पानी, नुकीली वस्तु, छोटे choking-size खिलौने और बाहर जाने के रास्ते के जोखिम पूछें।', 'पेयजल, बच्चों के अनुकूल शौचालय, हाथ धोने का स्थान, सफाई और प्राथमिक उपचार की वास्तविक व्यवस्था देखें।', 'पूछें कि प्रत्येक समय कितने कर्मचारी बच्चों को supervise करते हैं; सरकारी staff ratio को इस स्कूल का verified अनुपालन न मानें।'] },
      { heading: 'रोज़ के सुरक्षित संचालन पर चर्चा', bullets: ['उपस्थिति/बच्चा सौंपने की सूची, अधिकृत pickup व्यक्ति और पहचान-जाँच प्रक्रिया तय करें।', 'बच्चे के घायल/बीमार होने पर सूचना, emergency contact, स्थानीय स्वास्थ्य सहायता और incident record की प्रक्रिया समझें।', 'स्वच्छता, नाश्ता/एलर्जी, पानी, outdoor मौसम और सुरक्षित खेल पर बात करें।', 'बच्चे के सम्मानजनक व्यवहार, physical punishment/mental harassment रोकने और शिकायत बताने की प्रक्रिया पूछें।'] },
      { heading: 'बच्चों की निजता', bullets: ['पहचान योग्य फोटो, नाम, स्वास्थ्य या परिवार की जानकारी ऑनलाइन प्रकाशित न करें जब तक अलग informed guardian consent और वैध उद्देश्य न हो।', 'Admission papers को सुरक्षित, सीमित-अभिगम वाली जगह रखें; साधारण email/WhatsApp पर identity documents न भेजें।', 'Website enquiry में केवल अभिभावक का संपर्क दें; child name/health information शामिल न करें।'] },
      { heading: 'स्कूल की वर्तमान व्यवस्था — जाँच बाकी', paragraphs: ['यह सूची अनुशंसित parent checks है, GAHONSH के वास्तविक सुविधाओं या अनुपालन का प्रमाण नहीं। स्कूल के पास अभी उपलब्ध, लिखित और निरीक्षण योग्य व्यवस्थाएँ अलग से confirm करें। तत्काल खतरे में स्थानीय emergency services से संपर्क करें; स्कूल का साझा फोन 8825183628 है, पर उसकी उपलब्धता पहले confirm करें।'] },
    ],
  },
  {
    folder: 'research',
    file: 'GOVERNMENT-GUIDELINES-RESEARCH',
    title: 'Government Rules and Guidelines Research',
    subtitle: 'Official sources reviewed · 6 December 2026',
    language: 'en',
    sections: [
      { heading: 'Status and limitations', paragraphs: ['This is a parent-awareness summary, not legal advice. The source URLs returned HTTP 200 on 6 December 2026 and the documents were reviewed. That does not prove that the 2017 Rules remain unamended, how the school is classified, whether every provision applies to it, or that GAHONSH is recognised. Ask the Khunti district competent authority for written current requirements.'] },
      { heading: 'Jharkhand State Play Schools (Recognition and Control) Rules, 2017', bullets: ['The State Gazette notification is dated 13 July 2017. The Rules describe a district-level nodal competent authority and recognition for private play schools within their scope (Rules 2, 3 and 6; PDF pages 2, 5–7).', 'Admissions: no child below age three; fees are regulated by the appropriate government and collected monthly or quarterly; capitation fee and screening procedure are prohibited (Rule 10; PDF page 8). Verify the currently operative rule and local enforcement.', 'Norms include 3–4 instructional hours daily, one teacher per 20 children and one caregiver per 20 children (Rule 4(b); PDF pages 5–6).', 'Building/safety norms include secure boundary/fencing, ventilation/circulation, a separate rest room, barrier-free access, child-friendly accessible toilets, handwashing, potable water, play area, fire safety and pest control. Pantry is marked desirable; CCTV must protect data. See the notification for its full text and verify applicable inspection standards.', 'The Rules also address teaching/learning aids, library, first-aid kit, health checks and records. They do not prove that the subject school has these facilities or meets the norms.', 'No verified fee schedule was provided for publication. Rule 10 describes government fee regulation; confirm applicable requirements with the competent authority before publishing any amount.'] },
      { heading: 'NCPCR private play-school guidelines', paragraphs: ['The NCPCR 2017 Guidelines cover children aged 3–6 and discuss recognition, premises, staff, safety, teacher/caregiver ratio, child protection and curriculum. Their introduction says a State may notify them or adopt their content as legislation. Treat them as national guidance, not a separate Jharkhand law unless adopted. The Jharkhand State Rules are the local primary reference. NCPCR guidelines PDF pages 3–10.'] },
      { heading: 'NCERT National Curriculum Framework for Foundational Stage 2022', paragraphs: ['The NCF-FS provides curriculum guidance for ages 3–8 and promotes play, activity, discovery, language and holistic development. It is not a private school recognition certificate, registration, fee approval or school inspection. The three-hour sample timetable is a local proposal, not an NCERT-prescribed timetable.'] },
      { heading: 'Child protection references and practical controls', bullets: ['The State Rules and NCPCR guidelines refer to child protection and safety. Consult the current POCSO Act, Juvenile Justice framework, RTE provisions and district instructions through official authorities; this report does not substitute for legal review.', 'Use documented safe pickup, supervision, incident/escalation, first aid, hygiene, emergency contact and complaints procedures; train staff and keep required records securely.', 'Publish no child photos or identifiable data without informed permission and a limited purpose. Restrict paper and digital child records to authorised staff.'] },
      { heading: 'Official sources and research date', links: [
        ['Jharkhand Government — 2017 State Play Schools Rules (official PDF)', 'https://jharkhand.jharkhand.gov.in/Home/ViewDoc?id=D025DO003SD00629072019015406590'],
        ['NCPCR — Regulatory Guidelines for Private Play Schools (official PDF)', 'https://www.ncpcr.gov.in/public/index.php/viewPdf/17835062196a4e252b6e7ad_c.pdf'],
        ['NCERT — NCF for Foundational Stage 2022 (official PDF)', 'https://ncert.nic.in/pdf/NCF_for_Foundational_Stage_20_October_2022.pdf'],
        ['India Code — official legislation portal (confirm current consolidated Acts)', 'https://www.indiacode.nic.in/'],
      ], paragraphs: ['Research performed 6 December 2026. A link being reachable does not certify current legal status or school compliance. The 360-page NCERT framework is not bundled in the project; only this concise summary and a source link are included.'] },
      { heading: 'School-specific verification checklist', bullets: ['Confirm the competent Khunti district nodal officer, the school’s legal classification and current recognition/registration steps in writing.', 'Ask whether the 10 × 9 ft room and small outdoor area meet all current norms after formal inspection; do not advertise them as adequate based on this report.', 'Confirm permitted enrolment/capacity, current fee and receipt rules, actual staff numbers/qualifications, toilets, drinking water, first aid, fire and child-protection arrangements.', 'Keep proof of any school facility, certificate, fee, timetable or photograph claim before it is published.'] },
    ],
  },
  {
    folder: 'documentation',
    file: 'WEBSITE-TECHNICAL-DOCUMENTATION',
    title: 'Website Technical Documentation',
    subtitle: 'WordPress theme operations and deployment',
    language: 'en',
    sections: [
      { heading: 'Technology and architecture', bullets: ['WordPress 6.4+ theme, PHP 7.4+ target, HTML5 templates, CSS3 and vanilla JavaScript.', 'No build step, paid plugin, external font, analytics, tracking, remote image or third-party form service.', 'Core WordPress XML sitemap is available at /wp-sitemap.xml on supported WordPress versions. Core robots behavior is generated by WordPress; review Settings → Reading before launch.', 'Theme assets use file modification timestamps for version cache-busting; actual cache and compression headers are hosting/CDN responsibilities.'] },
      { heading: 'Source tree', bullets: ['website/wordpress-theme/style.css — WordPress theme header.', 'functions.php — theme setup, page creation, translations, SEO, contact handling, image permission and resource URLs.', 'header.php, footer.php, front-page.php, page.php, index.php — page structure and templates.', 'inc/site-content.php and inc/photos.php — bilingual content, 180-minute schedule, photo catalogue, captions and galleries.', 'assets/site.css, assets/site.js and assets/images/ — responsive styling, carousel/print behavior and optimized WebP photo variants.', 'downloads/ — selected parent/education PDFs included in the installable theme.'] },
      { heading: 'Install and configure', bullets: ['Use a WordPress HTTPS host with current supported PHP, automatic security updates and a backup plan.', 'Upload `website/gahonsh-play-school-theme.zip` in Appearance → Themes → Add New → Upload Theme; activate it. The theme creates only missing pages and does not replace existing pages.', 'If no front page exists, theme setup selects Home; otherwise set Home in Settings → Reading after review.', 'Set and verify a school-controlled administrator email in Settings → General. Test the general enquiry mail on staging using synthetic data.', 'Online admission is disabled by default. In Appearance → Customize → School contact settings, enter the written school-approved retention/deletion statement; enable the feature only after owner approval, HTTPS, encrypted mail transport and the inbox are verified. Test with synthetic data before launch.', 'Set WhatsApp in Appearance → Customize → School contact settings only after confirming the number is an active school account. Blank keeps WhatsApp hidden.', 'Do not publish the user-supplied phone/address/email/fee until owner confirmation. Confirm district requirements and fee in writing.'] },
      { heading: 'Content and photos', bullets: ['Main copy is rendered from inc/site-content.php; the bilingual photo catalogue and per-page galleries are in inc/photos.php.', 'The 12 bundled responsive WebP photos came from the client. The client confirmed use rights and written parent/guardian consent for every image. Keep the actual records on file; the images are labelled illustrative, not proof of GAHONSH pupils, staff or premises.', 'Any additional WordPress media photo still requires the rights/consent checkbox and accurate alt text before assigning it as a featured image.', 'Supplied reference-site screenshots are not included. Do not copy their children, photos, logos or text.'] },
      { heading: 'Forms, data and security', bullets: ['The blank printable admission form remains available. The separate online admission workflow is opt-in and disabled by default until the approved retention notice is configured and an administrator enables it.', 'Online admission submissions email child and guardian details to the configured administrator; the theme does not persist the payload in the WordPress database. Hosting/email providers may retain copies. The form has consent, WordPress nonce, scalar checks, bounded/sanitized fields, date/email/phone validation, honeypot, ten-minute HMAC-keyed rate limit and safe same-site redirects.', 'A true `wp_mail` result only means the mail function accepted the request; it does not prove delivery. Verify HTTPS, encrypted mail transport, school-controlled inbox, owner approval and retention before enabling. Do not request medical details or identity documents online.', 'The separate contact form remains for parent contact details only; do not include child name, health records or identity documents. The theme has no file-upload form. Use least-privilege admin accounts, MFA, backups and supported WordPress/PHP.'] },
      { heading: 'Backups and updates', bullets: ['Before updating theme or WordPress, take a host/database backup and export media/content separately.', 'Test updates on staging, then verify every page, language, contact mail, print/PDF links and mobile navigation.', 'Keep WordPress core, PHP and any site plugins patched. Remove unused plugins and restrict administrator access. The theme intentionally requires no plugin.'] },
      { heading: 'Deployment and monitoring', bullets: ['No production WordPress instance, hosting account, domain or credentials were supplied; no deployment was performed.', 'Upload the ZIP through WordPress or install the theme folder at wp-content/themes/gahonsh-play-school/. Do not upload the entire source-deliverables ZIP as a theme.', 'Verify /wp-sitemap.xml, HTTPS, robots/noindex setting, canonical/hreflang, outgoing email, site backups and error logs after installation.', 'Shared hosting, domain, email delivery and backup services may incur recurring charges. Obtain owner approval before purchasing.'] },
    ],
  },
  {
    folder: 'quality-assurance',
    file: 'QA-AND-BUG-FIX-REPORT',
    title: 'QA and Bug-Fix Report',
    subtitle: 'Source and deliverable verification · 6 December 2026',
    language: 'en',
    sections: [
      { heading: 'Test scope', bullets: ['Twelve page definitions, Hindi/English content, timetable total, printable and default-disabled online admission forms, official source links, child-safety copy, SEO metadata, image rights gate, contact handler and admission handler source.', 'JavaScript menu, slideshow pause/next/previous, language cookie, reduced-motion behavior and print action; print output excludes the email admission form.', 'PDF/source ZIP structure, document counts, missing-page administration hook and exclusion of the complete NCF-FS PDF.', 'The homepage was smoke-tested at 1920, 1440, 1366, 1024, 768, 430, 390, 375 and 360 CSS pixels; no horizontal overflow was observed. The admissions page was checked at 320, 360, 375, 390, 430, 768, 1024, 1440 and 1920px; no overflow was observed. Homepage carousel next/pause controls worked at 375px. This does not replace full route-by-route device testing.'] },
      { heading: 'Automated checks', paragraphs: ['Final verification: `node --test tests/*.test.js` passes 27/27 tests; JavaScript and JSON syntax checks pass. PHP 8.5.12 `php -l` passes for all eight theme PHP files, including the online admission handler. The delivery validator passes all 37 generated PDFs, editable sources, Hindi glyph checks and the admission DOCX. Browser verification covers LocalWP routes and logo assets but real mail and production hosting remain separate tests.'] },
      { heading: 'Bugs discovered/fixes', bullets: ['Owner-requested GAHONSH spelling applied consistently across the theme, cookie, labels, docs and packages; regression test added.', 'Page template initializes the queried page before reading its slug.', 'Hindi canonical/hreflang behavior and duplicate WordPress canonical risk were addressed in theme SEO metadata.', 'Image usage gate added: attachment requires administrator’s rights/parent-consent confirmation and alt text before a featured image appears.', 'Enquiry form server-side checks added: nonce, field validation, bounded lengths, honeypot, short-term hashed-IP throttle and safe redirect.', 'No PDF links are emitted from the theme unless the corresponding local downloadable file exists.'] },
      { heading: 'Issue register', bullets: ['QA-01 | MEDIUM | FIXED — Teachers/Gallery routes returned 404 and their content definitions were nested under About. Theme 1.3.2 now creates missing pages idempotently and renders their top-level bilingual content. Retest: 200 OK in Hindi/English, both 375px and 1440px; WordPress REST shows published pages 18 and 19. PASS.', 'QA-02 | HIGH | Online admission email workflow is implemented but remains disabled and is not integration-tested. Owner privacy approval, HTTPS, encrypted mail and school inbox are pending. Fix: keep disabled until staging synthetic tests and owner approval. Retest: PENDING.', 'QA-03 | MEDIUM | General contact email delivery and nonce/cache behavior are not integration-tested. Synthetic staging delivery and inbox retention remain pending. Retest: PENDING.', 'QA-04 | LOW | Formal saved screenshots, contrast and assistive-technology audit remain pending. Final browser audit passed 48 route-language-width checks with no broken images or horizontal overflow. Retest: saved accessibility artifacts PENDING.', 'QA-05 | MEDIUM | Live URL, Search Console, sitemap indexing and production behavior are unknown because no production host/domain was supplied. Retest: BLOCKED.', 'QA-06 | MEDIUM | LocalWP dynamic HTML response was slow in one earlier sample. No production performance claim or Lighthouse/Core Web Vitals score. Retest on staging: PENDING.'] },
      { heading: 'Coverage not completed', bullets: ['The LocalWP site is reachable in a browser, but its database is not reachable through standalone Windows PHP CLI; missing-page creation requires an authenticated WordPress administrator.', 'Actual SMTP delivery, rate-limit behavior under WordPress, nonce-cache behavior and server error logs: not integration-tested.', 'School facilities, phone/email/WhatsApp, fee, registration and current district interpretation are not independently verified. The client asserted photo rights and written guardian consent, but supporting records were not inspected.', 'GitHub push and production URL: not performed; no repository remote or production host was supplied.'] },
      { heading: 'Security review summary', bullets: ['The online admission POST handler emails child and guardian details but does not insert them into WordPress tables. It is gated off by default and requires a non-empty owner-configured retention notice and an explicit Customizer enable switch.', 'Source controls include a WordPress nonce, consent checkbox, field allowlists/bounds, sanitization, date/email/phone checks, honeypot, HMAC-keyed short-term rate limit and same-site redirect. These source checks do not replace runtime security testing.', 'Mail transport, provider retention, inbox access and actual delivery depend on deployment and remain unverified. A successful `wp_mail` return is not proof of receipt. Do not enable until written owner approval, HTTPS, encrypted email transport and a school-controlled inbox are verified.', 'No passwords, API keys or secrets are in the theme. MFA, backups, least privilege and updates remain deployment controls. Reference screenshots and their unrelated children/school branding are not included.'] },
      { heading: 'Release decision', paragraphs: ['Source package can be installed on a staging WordPress site for owner review. Do not call it production-ready or live until PHP/WordPress activation, actual email, mobile/desktop QA, PDF links and local authority/school details are verified.'] },
    ],
  },
  {
    folder: 'documentation',
    file: 'WEBSITE-USER-GUIDE-HINDI',
    title: 'वेबसाइट संचालक उपयोगकर्ता मार्गदर्शिका',
    subtitle: 'स्कूल admin के लिए · WordPress',
    language: 'hi',
    sections: [
      { heading: 'सुरक्षित शुरुआत', bullets: ['केवल HTTPS address पर admin login करें; मजबूत unique password और MFA सक्षम करें।', 'किसी freelancer से password chat में साझा न करें; जरूरत पर अलग account बनाकर काम के बाद बंद करें।', 'Live बदलाव से पहले hosting/database backup और staging test करें।'] },
      { heading: 'पेज और पाठ बदलना', bullets: ['मुख्य page content theme के `website/wordpress-theme/inc/site-content.php` में है; WordPress Page editor में blank page body बदलने से theme content नहीं बदलेगा।', 'Copy बदलने से पहले English और Hindi दोनों वाक्य संशोधित करें; सरकारी/फीस/सुरक्षा दावों को source से verify करें।', 'नाम, address, phone, email, time, admission age और fee केवल owner की written confirmation के बाद प्रकाशित करें।'] },
      { heading: 'फोटो जोड़ना', bullets: ['Theme में client द्वारा दी गई 12 responsive WebP activity photos शामिल हैं। Client ने इनके उपयोग-अधिकार और हर दिखाई देने वाले बच्चे के लिए लिखित अभिभावक अनुमति की पुष्टि की है; वास्तविक records सुरक्षित रखें। ये उदाहरणात्मक तस्वीरें हैं, GAHONSH के वास्तविक बच्चे/परिसर का प्रमाण नहीं।', 'नई school photo के लिए केवल school-owned/licensed image इस्तेमाल करें। पहचान योग्य बच्चे के लिए हर parent/guardian की अलग, informed written permission लें।', 'Media → Add New में upload कर attachment details में सही alt text लिखें। Licence/consent record की जाँच के बाद ही “Photo rights and consent confirmed” checkbox चुनें और Featured image सेट करें।', 'Reference websites के screenshots/photos/logos को अपने page पर उपयोग न करें।'] },
      { heading: 'WhatsApp और enquiry email', bullets: ['Appearance → Customize → School contact settings खोलें। Active school WhatsApp number देश code सहित केवल अंक में डालें; blank रखने पर button नहीं दिखता।', 'Settings → General में school-controlled administrator email सही रखें। Contact form की parent enquiry इसी address पर जाती है; staging में synthetic data से mail और inbox जाँचें।', 'सामान्य enquiry में child name/health/identity documents न माँगें। Online admission details अलग संवेदनशील email हैं; owner approval, HTTPS, encrypted mail, retention statement और explicit enablement के बिना online intake बंद रखें।'] },
      { heading: 'Fees और timetable', bullets: ['कोई सत्यापित फीस-सूची उपलब्ध नहीं है; स्कूल और जिला सक्षम अधिकारी से लिखित पुष्टि से पहले कोई राशि प्रकाशित न करें।', 'Timetable theme source में है। कुल अवधि automated test में 180 मिनट है; वास्तविक संचालन और 3–4 hour state rule applicability district से confirm करें।', 'कोई classroom, outdoor area, toilet, staff ratio, transport, meal या certificate दावा प्रमाण के बिना न जोड़ें।'] },
      { heading: 'Admission और parent documents', bullets: ['खाली printable admission form उपलब्ध है। अलग online form default से बंद है; इसे चालू करने से पहले Customizer में school-approved retention/deletion notice दें और owner की लिखित अनुमति, HTTPS, encrypted email और school-controlled inbox verify करें।', 'Online form child/guardian details को WordPress admin email करता है; website database में जमा नहीं करता, पर hosting/email provider प्रति रख सकते हैं। Email function का success delivery प्रमाण नहीं है। वास्तविक data भेजने से पहले staging में synthetic details से mail test करें।', 'Admissions, Parents, Daily Routine, Child Safety और Rules pages के PDFs ZIP के WordPress theme `downloads/` में रखे हैं। Updated PDF बदलते समय download link filename न बदलें।', 'बच्चों के paper और email records को सीमित access दें; लागू privacy/record-retention प्रक्रिया स्कूल और जिम्मेदार अधिकारी से तय करें।'] },
      { heading: 'Backup और troubleshooting', bullets: ['WordPress, PHP और plugins patch रखें; अनावश्यक plugins हटाएँ।', 'Website mail न भेजे तो admin email, host mail/SMTP और spam logs देखें; direct school phone/email विकल्प बना रहता है।', 'PDF link missing हो तो theme `downloads/` path और filename case/spelling जाँचें। Theme missing local files के links नहीं दिखाती।', 'Launch से पहले Hindi/English switch, बारह pages, desktop/mobile layout, enquiry, WhatsApp, PDFs और accessibility जाँचें।'] },
    ],
  },
  {
    folder: 'documentation',
    file: 'WEBSITE-USER-GUIDE-ENGLISH',
    title: 'Website Owner User Guide',
    subtitle: 'For the school administrator · WordPress',
    language: 'en',
    sections: [
      { heading: 'Secure access', bullets: ['Sign in only over HTTPS, use a unique strong password and enable MFA.', 'Do not share an administrator password in chat. Create a separate temporary account when a contractor needs access, then remove it.', 'Back up the host/database and test on staging before changing the live site.'] },
      { heading: 'Edit pages and copy', bullets: ['Main copy lives in `website/wordpress-theme/inc/site-content.php`; editing a blank WordPress Page body will not change theme-rendered copy.', 'Update English and Hindi together. Verify legal, fee and safety statements against current sources before publishing.', 'Confirm school name, address, phone, email, hours, admission age and fee in writing with the owner before publication.'] },
      { heading: 'Add a photograph', bullets: ['The theme contains 12 client-supplied responsive WebP activity photos. The client confirmed rights and written guardian consent for each; keep the supporting records. The images are illustrative and do not verify school pupils or facilities.', 'For any new photo, use school-owned/licensed images and obtain separate informed written permission from every parent/guardian before publishing identifiable children.', 'Upload through Media → Add New, write accurate alt text, then check “Photo rights and consent confirmed” only after reviewing permissions before setting a Featured image.', 'Do not reuse reference-site screenshots, photos or logos.'] },
      { heading: 'WhatsApp and enquiry email', bullets: ['Go to Appearance → Customize → School contact settings. Enter the active school WhatsApp number with country code using digits only. Leave blank to hide the WhatsApp button.', 'Set a school-controlled administrator email under Settings → General. Contact messages are emailed there; verify mail/SMTP delivery on staging and protect inbox access/retention.', 'The general enquiry form is for parent contact details only; do not request child names, health information or identity documents there. Online admission is a separate, sensitive workflow and stays off until owner approval and secure email setup.'] },
      { heading: 'Fees and timetable', bullets: ['No verified fee schedule was supplied for publication. Do not publish a fee amount until the school and competent district authority confirm the current amount and controls in writing.', 'The timetable totals 180 minutes in tests. Confirm actual operations and applicability of the 3–4 instructional-hour State Rule with the district.', 'Do not publish classroom, outdoor area, toilet, staff ratio, transport, meal or certificate claims without evidence.'] },
      { heading: 'Admission and parent resources', bullets: ['A blank printable admission form remains available. The separate online form is disabled by default. Before enabling it, obtain written owner approval, enter the approved retention/deletion notice in the Customizer, and verify HTTPS, encrypted email transport and a school-controlled administrator inbox.', 'Enabled online submissions email child/guardian details to the WordPress administrator; the website does not save the payload in its database, but hosting and email providers may retain copies. A successful `wp_mail` return does not confirm delivery. Test with synthetic data on staging first.', 'Admissions, Parents, Daily Routine, Child Safety and Rules pages link to PDFs stored under the WordPress theme `downloads/` directory. Preserve filenames or update the allowlist if changing them.', 'Keep paper and email child records access-restricted and establish an approved privacy/retention process with the responsible authority.'] },
      { heading: 'Backup and troubleshooting', bullets: ['Keep WordPress, PHP and any plugins patched; remove unused plugins.', 'If email fails, verify the admin email, hosting mail/SMTP configuration and spam logs; the site still provides direct school phone/email contact.', 'If a PDF link is missing, verify the file exists in theme `downloads/` with exact filename/case. Missing local files are not linked by the theme.', 'Before launch, test both languages, all twelve pages, desktop/mobile layout, contact email, WhatsApp, PDF downloads and accessibility.'] },
    ],
  },
  {
    folder: 'documentation',
    file: 'WEBSITE-RESEARCH-AND-DESIGN-REPORT',
    title: 'Website Research and Design Report',
    subtitle: 'Reference analysis, design system and accessibility',
    language: 'en',
    sections: [
      { heading: 'Audience and constraints', paragraphs: ['Audience: nearby rural families, primarily on smartphones, with a preference for Hindi or English. The supplied context mentions roughly 70 households, 50–60 young children, a 10 × 9 ft classroom and a small outdoor area; these are unverified and are not published as site statistics or adequacy claims.'] },
      { heading: 'Reference image analysis', bullets: ['Earlier supplied website screenshots show preschool hero layouts, navigation, colorful learning cards, rounded panels, full-width imagery and warm/green palettes.', 'Design principles adopted: clear hero hierarchy, concise CTAs, card-based learning highlights, readable type, warm cream plus green accents, consistent spacing and responsive navigation.', 'Those reference-site screenshots also contain other schools’ branding and children; they are used only as visual references and are not copied into site content or downloadable assets.', 'Separately, 12 child-activity photos were supplied for this website. The client confirmed rights and written guardian consent; the images are optimized and labelled illustrative, but are not verified as GAHONSH pupils or premises.'] },
      { heading: 'Visual system', bullets: ['Primary green #245c4b and deep green #174636 support trust and readable contrast; mint #e9f4ed, cream #fffaf0, coral and warm yellow add a gentle child-friendly tone.', 'System Hindi fonts (`Noto Sans Devanagari`, `Nirmala UI`, `Mangal`) are preferred without an external font request.', 'Responsive `clamp()` heading sizes, shared body line-height, a 1440px desktop shell and a single-column mobile layout keep hierarchy consistent.', 'Rounded cards, subtle shadows, visible keyboard focus and reduced-motion behavior provide a calm, accessible interface.'] },
      { heading: 'Information architecture', bullets: ['Home introduces learning and contact.', 'About explains philosophy, vision and mission without inventing staff biographies.', 'Programs, three-hour routine and safety describe activities and parent questions.', 'Admissions and parent resources are available as paper/print PDFs; fees and facilities explicitly require direct confirmation.', 'Government page distinguishes state rule text, NCPCR guidance and NCERT curriculum guidance. Contact gives direct details and an optional protected enquiry.'] },
      { heading: 'Accessibility and performance strategy', bullets: ['Semantic headings/landmarks, visible focus, label-associated form fields, keyboard controls, carousel pause button and `prefers-reduced-motion` support.', 'WordPress responsive image output is used only for approved featured images with alt text; non-hero images lazy-load. No third-party font or large JS framework is added.', 'CSS and JS are local static theme assets with filemtime versioning. Hosting-level compression, browser cache headers and measured Core Web Vitals require production access.', 'Homepage viewport smoke tests covered 1920, 1440, 1366, 1024, 768, 430, 390 and 360 CSS pixels with no horizontal overflow observed. No Lighthouse/Core Web Vitals score is claimed.'] },
      { heading: 'SEO', bullets: ['Language-specific title and description, canonical URL, hreflang alternates and Open Graph summary metadata for all twelve theme pages.', 'WordPress core XML sitemap is expected at `/wp-sitemap.xml`; check it after activation and ensure the Reading “discourage search engines” option is off at launch.', 'No star ratings, opening hours, reviews, credentials or unsupported structured data are fabricated. Use current verified school address/contact data before adding local business schema.'] },
      { heading: 'Image strategy and licensing', paragraphs: ['The separate 12 activity photos supplied for the current site have been converted to responsive WebP; the client confirmed usage rights and written guardian consent for every included photo. Consent records were not independently inspected, so the owner must retain them. Photos are labelled illustrative and may not depict GAHONSH pupils, staff or premises. Earlier reference-site screenshots and their photos/logos are not included. Any new WordPress media upload remains gated by the attachment consent flag and meaningful alt text.'] },
    ],
  },
  {
    folder: 'quality-assurance',
    file: 'FINAL-DELIVERY-CHECKLIST',
    title: 'Final Delivery Checklist',
    subtitle: 'Status as of 6 December 2026',
    language: 'en',
    sections: [
      { heading: 'Included source and resources', bullets: ['[x] WordPress theme source organized under website/wordpress-theme/, currently version 1.3.2.', '[x] Supplied GAHONSH play-school logo applied to header, footer, favicon, touch icon and logo export variants.', '[x] Twelve page definitions, bilingual content, mobile navigation, responsive photo carousel and galleries, printable schedule and an online admission workflow disabled by default.', '[x] Teachers/Gallery 404 and nested content bugs fixed and regression-covered.', '[x] Twelve client-supplied consent-attested photos optimized to responsive WebP variants; source metadata stripped.', '[x] Hindi/English parent handbooks, bilingual blank admission form, Hindi/English timetables, admission process, draft safety/staff guidance, health checklist, government research and security/SEO reports.', '[x] 22 core source PDFs and 12 supplemental handover PDFs, validated with editable HTML sources and GAHONSH logo branding.', '[x] Reference-site screenshots excluded; full 360-page NCF-FS PDF excluded.'] },
      { heading: 'Tests and verification', bullets: ['[x] Final Node regression suite: 27/27 pass; JavaScript/JSON syntax checks pass.', '[x] PHP 8.5.12 `php -l` passes for all 8 theme PHP files, including the new admission handler.', '[x] All 37 PDFs, editable sources, Hindi glyphs and admission DOCX pass the delivery validator.', '[x] Final route matrix: 12 routes × Hindi/English × 375px/1440px = 48 checks; all HTTP 200, no broken images or horizontal overflow.', '[x] Teachers and Gallery pages verified through the LocalWP REST API as published WordPress pages; all seven theme PDF downloads and all three official source PDFs returned 200 application/pdf.', '[ ] Admission POST/mail delivery, formal accessibility, Lighthouse/Core Web Vitals and production-host deployment remain separate release checks.'] },
      { heading: 'Owner/district verification required', bullets: ['[ ] Verify exact legal school name, Hindi spelling, address, phone and email.', '[ ] Obtain current written district guidance on scope/recognition under Jharkhand 2017 Rules and any amendments.', '[ ] Confirm the current fee schedule, actual timings, admissions criteria and required documents in writing.', '[ ] Inspect 10 × 9 ft classroom and small outdoor area against current applicable premises/safety norms; do not assume adequate.', '[ ] Verify available staff, qualifications, supervision, child pickup, water, toilets, first aid, fire and safeguarding procedures.', '[ ] Retain the client-attested usage-rights and written guardian-consent records for the 12 supplied photos; verify permissions for any additional uploads, and confirm WhatsApp ownership before enabling.'] },
      { heading: 'External delivery', bullets: ['[ ] GitHub remote and repository access — not supplied; no push made.', '[ ] WordPress host/domain/admin account — not supplied; no live deployment made.', '[ ] HTTPS, admin MFA, backups, SMTP delivery, cache/sitemap/robots and final mobile/desktop QA — deployment tasks.', '[ ] Final release URL — none verified.'] },
    ],
  },
  {
    folder: 'parent-resources',
    file: 'ADMISSION-PROCESS-GUIDE',
    title: 'Admission Process Guide / प्रवेश प्रक्रिया मार्गदर्शिका',
    subtitle: 'Parent information · Owner must confirm current details',
    language: 'en',
    sections: [
      { heading: '1. Contact the school', paragraphs: ['Use the supplied phone 8825183628 or email gahonsh@gmail.com to ask whether enquiries are being accepted. Confirm that these details are current before sending personal information.'] },
      { heading: '2. Arrange a visit and ask questions', bullets: ['Ask about age eligibility, available places, actual school hours, fees, payment receipts and required documents.', 'Visit the learning room, outdoor area, toilets and handwashing/water arrangements. Meet the responsible staff and ask about supervision, safe collection, first aid and emergency contacts.', 'Ask the school to explain how any paper application and child information will be stored, who can access it and how long it is retained.'] },
      { heading: '3. Choose the admission route', bullets: ['The blank printable admission form is the offline option. Fill only information the school needs and hand it directly to the school after asking how records are protected.', 'An online admission form may appear on the website only if the school owner has approved the privacy/retention process and an administrator enabled it. Read the notice before deciding. It emails child/guardian details to the WordPress administrator; hosting/email providers may retain copies.', 'Do not submit online until HTTPS, encrypted mail transport and the school-controlled inbox are verified. The website’s acceptance message does not confirm delivery. Do not enter medical details or identity documents online; contact the school directly for sensitive matters. The general enquiry form is not for child information.'] },
      { heading: '4. Confirm the decision in writing', bullets: ['Request written confirmation of any place offered, applicable fee schedule, due dates, receipt process, school hours and the documents the school actually requires.', 'Do not treat this guide, a website page or a proposed timetable as an admission offer, fee quote, recognition certificate or proof of school compliance.', 'Photo permission is separate from admission. Signing the admission form does not grant photo consent.'] },
      { heading: 'Owner and district checks', paragraphs: ['The school must confirm the current admission process, eligibility and documents. The applicable Jharkhand recognition, age and fee requirements need current written confirmation from the competent district authority. This guide is an information aid, not legal advice.'] },
    ],
  },
  {
    folder: 'educational-resources',
    file: 'CHILD-SAFETY-POLICY',
    title: 'Child Safety and Safeguarding Policy',
    subtitle: 'DRAFT TEMPLATE · Requires owner and competent-authority review',
    language: 'en',
    sections: [
      { heading: 'Status and adoption', paragraphs: ['This is a draft policy template, not an adopted school policy and not evidence that any safety control is operating. The owner must fill in named responsible roles, emergency contacts and reporting routes, consult current Jharkhand requirements and applicable child-protection law, obtain competent review, train staff and formally approve a dated version before use.'] },
      { heading: 'Commitment and respectful conduct', bullets: ['Treat every child with dignity; prohibit corporal punishment, humiliating treatment, discrimination, harassment and unsupervised one-to-one contact outside approved arrangements.', 'Use age-appropriate language, activities and boundaries. Staff and volunteers must follow a written code of conduct and promptly raise safety concerns.', 'Do not promise secrecy to a child reporting harm. Listen calmly, record the child’s words factually, avoid leading questions and report through the approved safeguarding route.'] },
      { heading: 'Supervision, premises and handover', bullets: ['Assign a named adult to supervise each area and transition; maintain attendance and head counts during indoor, outdoor and movement activities.', 'Inspect rooms, play equipment, exits, water, toilets and access points before use. Remove or isolate hazards and record corrective actions.', 'Release a child only to a person authorised by the parent/guardian and verified using the school’s written identity-check procedure. Record any approved change.'] },
      { heading: 'Health, first aid and emergencies', bullets: ['Document how staff respond to injury, illness, allergy, missing-child, fire, severe weather and evacuation scenarios; post verified local emergency contacts where staff can access them.', 'Keep first-aid supplies and trained responsible persons according to applicable requirements; inform parents promptly and record incidents factually.', 'Use written cleaning, handwashing, drinking-water, food/allergy and illness-notification procedures approved by the school. Do not claim facilities or training until verified.'] },
      { heading: 'Photos, privacy and records', bullets: ['Use a child’s identifiable photo only for a defined purpose after checking image rights and obtaining separate, informed, written permission from every required parent/guardian.', 'Do not publish children’s full names, contact details, health information, location routines or identity documents. Restrict records to authorised personnel and set a retention/deletion process.', 'Do not use the admission form as photo consent. A guardian must be able to decline photo use without affecting admission.'] },
      { heading: 'Reporting, review and approval', bullets: ['Follow current statutory reporting duties and the competent authority’s instructions immediately; do not delay an urgent report while conducting an internal inquiry.', 'Record the date, facts, actions and authorised recipients securely. Protect the child from retaliation and limit disclosure to those who need to act.', 'Owner: __________________  Safeguarding lead: __________________  Emergency contact: __________________', 'Approved by: __________________  Approval date: __________________  Review date: __________________'] },
    ],
  },
  {
    folder: 'educational-resources',
    file: 'TEACHER-AND-STAFF-GUIDELINES',
    title: 'Teacher and Staff Guidelines',
    subtitle: 'Draft operating guidance · Verify applicable requirements before adoption',
    language: 'en',
    sections: [
      { heading: 'Purpose and status', paragraphs: ['These are practical draft guidelines, not a claim about GAHONSH staffing, qualifications or current practice. The owner must confirm applicable qualification, staffing and record requirements with the competent district authority and adopt role-specific procedures before use.'] },
      { heading: 'Daily preparation and learning', bullets: ['Prepare a clean, age-appropriate activity space and check materials for sharp edges, choking hazards and breakage before children arrive.', 'Offer play, conversation, stories, songs, early language and numeracy, creative work, movement and quiet transitions. Participation should be supportive, not punitive or high-pressure.', 'Treat the 180-minute timetable as a proposed example. Follow the actual school-approved schedule and adapt for age, weather, wellbeing and safe supervision.'] },
      { heading: 'Supervision and child protection', bullets: ['Know which adult is responsible for each group and area; count children at transitions and keep sight/sound supervision appropriate to the activity.', 'Use respectful interactions and approved physical-contact boundaries. Never use corporal punishment, threats, humiliation, discriminatory treatment or private messaging with a child.', 'Follow the owner-approved safeguarding, authorised pickup, incident reporting and emergency procedures. Escalate immediate danger to the appropriate authority/emergency service.'] },
      { heading: 'Health, hygiene and communication', bullets: ['Model handwashing, safe drinking-water habits and tidy activity areas; follow the school’s written cleaning and food/allergy procedures.', 'Share a child’s personal or health information only with authorised people and only when needed for care. Do not post child images or identifying details on personal accounts.', 'Give parents factual, respectful updates through the school-approved channel. Record incidents objectively and promptly; do not speculate or promise confidentiality.'] },
      { heading: 'Training and records to confirm', bullets: ['Owner to document each staff member’s role, identity verification, qualifications, references, safeguarding orientation, first-aid training and renewal dates as required by current rules.', 'Maintain attendance, emergency contacts, authorised collection and incident records only with controlled access and a retention schedule approved by the owner.', 'Staff name/role: __________________  Training reviewed: __________________  Date: __________________'] },
    ],
  },
  {
    folder: 'educational-resources',
    file: 'HEALTH-AND-HYGIENE-CHECKLIST',
    title: 'Health and Hygiene Checklist / स्वास्थ्य और स्वच्छता जाँच-सूची',
    subtitle: 'Bilingual inspection worksheet · Record evidence; do not assume compliance',
    language: 'hi',
    sections: [
      { heading: 'How to use / उपयोग', paragraphs: ['Complete this checklist during an on-site review. Mark each item Yes / हाँ, No / नहीं or N/A / लागू नहीं; write the evidence, issue, owner and due date. This is a working worksheet, not a certificate or proof that the school meets a legal standard. Current requirements must be confirmed with the competent authority.'] },
      { heading: 'Water and handwashing / पानी और हाथ धोना', bullets: ['Safe drinking water is available and its source/checking method is recorded. / पीने के पानी का स्रोत और जाँच दर्ज है।', 'Children can reach soap and handwashing facilities with safe adult support. / साबुन और हाथ धोने की सुविधा सुरक्षित रूप से उपलब्ध है।', 'Water containers, taps and handwashing areas are clean and maintained. / पानी के बर्तन, नल और हाथ धोने की जगह साफ व चालू हैं।'] },
      { heading: 'Cleaning and sanitation / सफाई और शौचालय', bullets: ['A written cleaning schedule names the responsible person and frequency. / सफाई का लिखित समय और जिम्मेदार व्यक्ति तय है।', 'Child-accessible toilets are clean, private, safe and checked. / बच्चों के उपयोग के शौचालय साफ, सुरक्षित और नियमित जाँचे जाते हैं।', 'Waste is removed safely; cleaning products are stored out of children’s reach. / कचरा सुरक्षित हटता है और सफाई सामग्री बच्चों की पहुँच से दूर है।'] },
      { heading: 'Food, allergies and illness / भोजन, एलर्जी और बीमारी', bullets: ['Snack/food handling, handwashing and allergy communication are defined before food is offered. / भोजन से पहले स्वच्छता और एलर्जी की जानकारी की प्रक्रिया तय है।', 'Parents know how illness, medication requests and return-to-school decisions are handled. / बीमारी, दवा अनुरोध और वापसी की प्रक्रिया अभिभावकों को बताई जाती है।', 'Do not administer medication unless the owner has an approved, lawful process and required parent authorisation. / स्वीकृत प्रक्रिया और आवश्यक अभिभावक अनुमति के बिना दवा न दें।'] },
      { heading: 'First aid and emergency readiness / प्राथमिक उपचार और आपात तैयारी', bullets: ['First-aid kit condition, responsible trained staff and emergency contact process are checked against applicable rules. / प्राथमिक उपचार, प्रशिक्षित जिम्मेदार व्यक्ति और आपात संपर्क लागू नियमों से मिलाएँ।', 'Emergency exits/routes are accessible and drills/actions are recorded as required. / आपात निकास और अभ्यास/कार्रवाई लागू जरूरत के अनुसार दर्ज हों।', 'Injury/illness incidents are reported promptly to parents and recorded factually. / चोट/बीमारी की सूचना शीघ्र और तथ्यात्मक रूप में दर्ज हो।'] },
      { heading: 'Evidence and corrective action / प्रमाण और सुधार', table: { headers: ['Item / विषय', 'Evidence / प्रमाण', 'Owner + due date / जिम्मेदार + तारीख'], rows: [['Water / पानी', '________________', '________________'], ['Cleaning / सफाई', '________________', '________________'], ['First aid / प्राथमिक उपचार', '________________', '________________'], ['Open issue / बाकी सुधार', '________________', '________________']] } },
    ],
  },
  {
    folder: 'documentation',
    file: 'WEBSITE-ADMIN-USER-MANUAL',
    title: 'Website Administrator User Manual',
    subtitle: 'WordPress setup, content review and safe operations',
    language: 'en',
    sections: [
      { heading: 'Before you begin', bullets: ['Use a supported WordPress/PHP host over HTTPS. Create a unique administrator account, enable MFA and keep credentials private.', 'Back up the WordPress database, uploads and theme before changing pages or code. Test updates on staging first.', 'The supplied source is a theme, not a complete hosted WordPress installation. This project has not been deployed to a public host.'] },
      { heading: 'Install the theme and create pages', bullets: ['In Appearance → Themes → Add New → Upload Theme, select `gahonsh-play-school-theme.zip` and activate it.', 'On activation or the first administrator visit after a theme update, the theme attempts to create only missing page slugs. It does not replace existing pages. Confirm the operation in WordPress and inspect Settings → Reading to select Home as the front page if needed.', 'The Teachers and Learning Gallery links can fall back to Home until the admin-only page-creation hook has run successfully. Sign in as an authorised administrator and verify both records and URLs.'] },
      { heading: 'Edit site content and language', bullets: ['Bilingual theme copy is maintained in `inc/site-content.php`; editing a blank WordPress page body does not replace that structured copy.', 'Review both Hindi and English strings together. Update internal links only after the destination page exists.', 'Confirm contact, fees, hours, admissions, facilities and regulatory statements with the school owner and competent authority before publication.'] },
      { heading: 'Photos and downloadable resources', bullets: ['The theme includes 12 client-supplied activity photos in responsive WebP variants. The client attested to usage rights and written guardian consent; keep the records on file. The pictures are illustrative and do not verify school pupils or facilities.', 'For new media, verify rights and consent, write meaningful alt text and check the media consent attestation before using a featured image. Do not upload reference-site screenshots or children’s names.', 'PDF downloads are allowlisted in `functions.php` and must exist in the theme `downloads/` folder. Preserve exact filenames or update the allowlist.'] },
      { heading: 'Contact and WhatsApp settings', bullets: ['Set a school-controlled administrator email in Settings → General. General contact enquiries send parent name, phone, optional email and message to this inbox; messages are not stored in the site database. Do not request child details in that form.', 'Test outbound mail on staging using synthetic data. A successful `wp_mail` call does not confirm delivery.', 'Appearance → Customize → School contact settings accepts an international phone number for WhatsApp. Leave blank unless the owner confirms the account belongs to the school.'] },
      { heading: 'Online admission activation (optional)', bullets: ['Keep online admission disabled unless the school owner approves in writing which child/guardian details may be emailed, who handles them, the retention period and the deletion-request contact.', 'In Appearance → Customize → School contact settings, enter the approved retention/deletion statement. Verify HTTPS, encrypted mail transport and a school-controlled administrator inbox, then enable the online admission checkbox.', 'Run staging tests with synthetic data for accepted/rejected fields, consent, spam honeypot, rate limiting, email receipt and failure messaging. Do not use real child data until these checks and the owner privacy review are complete.', 'The site does not save online admission payloads in the WordPress database, but email/hosting providers may retain copies. Restrict inbox access; do not collect medical details or identity documents online. Keep the printable form as an offline option.'] },
      { heading: 'Release checklist', bullets: ['After login, verify all 12 page records, navigation destinations and Hindi/English routes.', 'Test mobile menu, carousel controls, printable admission/timetable, PDF downloads and general contact email on staging. If online admission is approved, test it separately with synthetic data.', 'Check WordPress sitemap, search indexing settings, canonical/hreflang, HTTPS, backups, error logs, mail delivery and current PHP/WordPress support before release.', 'Never claim production deployment, recognition, facilities or compliance until independently verified.'] },
    ],
  },
  {
    folder: 'quality-assurance',
    file: 'SEO-AUDIT-REPORT',
    title: 'SEO Audit Report',
    subtitle: 'Local source and browser review · 6 December 2026',
    language: 'en',
    sections: [
      { heading: 'Scope and limits', paragraphs: ['Reviewed the WordPress theme source and LocalWP routes. The final route matrix covers all 12 pages in Hindi and English at 375px and 1440px. This is not a crawl of a public domain. No Google Search Console, indexing report, backlink check, production status-code crawl, schema validation or Lighthouse/Core Web Vitals trace was available.'] },
      { heading: 'Verified implementation', bullets: ['Theme-generated title, description, canonical, en-IN/hi-IN and x-default hreflang, and Open Graph title/description/url are present and covered by source regression tests.', 'All 12 routes returned HTTP 200 in both languages at 375px and 1440px; no broken images or horizontal overflow were found.', 'Teachers and Gallery missing-page routes were fixed and both published WordPress page records were verified through the LocalWP REST API.', 'The WordPress sitemap and robots.txt returned HTTP 200 on LocalWP. No public deployment or Search Console data was available.', 'Hindi/English switch is first-party and does not rely on an external translation service.'] },
      { heading: 'Responsive smoke test', table: { headers: ['Viewport width', 'Route matrix', 'Horizontal overflow'], rows: [['375 px', '12 routes × Hindi/English: all 200', 'Not observed'], ['1440 px', '12 routes × Hindi/English: all 200', 'Not observed'], ['Additional prior smoke widths', '1920, 1366, 1024, 768, 430, 390, 360 px', 'Not observed']] } },
      { heading: 'Recommendations', bullets: ['Keep one descriptive H1 per page, human-readable page titles/descriptions and accurate language-specific alternate URLs.', 'Verify that all page slugs exist before submitting the sitemap. Add no ratings, opening hours, credentials, testimonials or structured data without verified evidence.', 'After domain approval, test redirects, canonical host, robots.txt, sitemap, image caching/compression and real mobile performance.'] },
    ],
  },
  {
    folder: 'quality-assurance',
    file: 'SECURITY-AUDIT-REPORT',
    title: 'Security Audit Report',
    subtitle: 'Bounded source-code review · Not a penetration test · 6 December 2026',
    language: 'en',
    sections: [
      { heading: 'Scope and method', paragraphs: ['Reviewed the custom theme’s PHP form handling, output escaping, media consent gate, page-creation hook, downloadable resource allowlist and client-side behavior. Ran the project regression tests and PHP syntax lint. No authenticated WordPress/database, production host, plugin inventory, dependency scanner, dynamic penetration test or external security test was available. This report does not certify the site secure.'] },
      { heading: 'Controls observed in source', bullets: ['Contact handler checks a WordPress nonce, sanitizes and bounds inputs, allowlists enquiry topics, uses a honeypot and short-lived HMAC-keyed transient rate limit, validates email, and sends to the configured administrator email without database persistence.', 'The separate admission handler is public but gated off by default; enabling requires a Customizer retention/deletion statement and explicit opt-in. It requires a nonce and consent, validates/bounds values, blocks a hidden honeypot, rate-limits using an HMAC-keyed transient, and emails details without inserting the submission into WordPress tables.', 'The printable admission form is retained. The online form excludes medical details and identity-document uploads; email/hosting providers may still process or retain submitted data. HTTPS, encrypted mail transport, inbox access, owner approval and actual delivery remain deployment checks.', 'Theme output uses WordPress escaping/sanitization helpers in reviewed templates. Download links are allowlisted and only emitted when the local file exists.', 'Featured images are rendered only after an administrator records the photo-rights/guardian-consent attestation and alt text. This is a publication workflow control, not access control for files already publicly uploaded.'] },
      { heading: 'Findings register', bullets: ['SEC-01 | MEDIUM | Parent enquiry transmits contact details and message by email. Root cause: the requested contact form uses the configured WordPress admin inbox. Mitigation: HTTPS at host, synthetic-data staging tests, least-privilege inbox, retention policy and no child/health data in the form. Status: deployment verification required.', 'SEC-02 | MEDIUM | Missing page creation, administrator email and WordPress permissions were not verified against a connected database. Root cause: no authenticated admin session was available. Mitigation: owner-only admin review, MFA and backup before activation. Status: PENDING.', 'SEC-03 | LOW | Photo consent records are not bundled or independently inspected. Root cause: records remain with the owner. Mitigation: retain signed permissions and verify scope/expiry before publishing identifiable children. Status: OWNER ACTION.', 'SEC-04 | LOW | SMTP, HTTPS headers, backups, WordPress core/plugins, server logs and rate-limit behavior are host-level controls not tested in LocalWP code review. Status: BLOCKED on production/staging access.'] },
      { heading: 'Regression and syntax results', bullets: ['The final Node built-in regression test count and result are recorded in the QA report.', 'PHP 8.5.12 syntax lint: all eight theme PHP files pass.', 'PDF/download and image-source exclusions are covered by project tests; no production exploitability claim is made.'] },
      { heading: 'Release conditions', bullets: ['Run an authenticated staging test for nonce rejection, validation, throttling, mail success/failure, capability boundaries and page creation.', 'Use a supported WordPress/PHP version, HTTPS, MFA, backups, patched core/plugins, least-privilege accounts and protected administrator email.', 'Obtain a qualified security review before a high-risk production deployment or collection of sensitive child information. Keep the online enquiry limited to parent contact details.'] },
    ],
  },
];

function escapeHtml(value) {
  return String(value).replace(/[&<>"']/g, (char) => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
  })[char]);
}

function renderSection(section) {
  let html = `<section><h2>${escapeHtml(section.heading)}</h2>`;
  if (section.paragraphs) {
    html += section.paragraphs.map((paragraph) => `<p>${escapeHtml(paragraph)}</p>`).join('');
  }
  if (section.bullets) {
    html += `<ul>${section.bullets.map((item) => `<li>${escapeHtml(item)}</li>`).join('')}</ul>`;
  }
  if (section.table) {
    html += `<table><thead><tr>${section.table.headers.map((cell) => `<th>${escapeHtml(cell)}</th>`).join('')}</tr></thead><tbody>`;
    html += section.table.rows.map((row) => `<tr>${row.map((cell) => `<td>${escapeHtml(cell)}</td>`).join('')}</tr>`).join('');
    html += '</tbody></table>';
  }
  if (section.links) {
    html += `<ul>${section.links.map(([label, url]) => `<li><a href="${escapeHtml(url)}">${escapeHtml(label)}</a><br><small>${escapeHtml(url)}</small></li>`).join('')}</ul>`;
  }
  html += '</section>';
  return html;
}

function renderDocument(doc) {
  const sections = doc.sections.map(renderSection).join('\n');
  const lang = doc.language === 'hi' ? 'hi-IN' : 'en-IN';
  const font = doc.language === 'hi' ? '"Nirmala UI", "Noto Sans Devanagari", Mangal, sans-serif' : 'Arial, sans-serif';
  const logoData = fs.readFileSync(path.join(root, 'website', 'wordpress-theme', 'assets', 'brand', 'gahonsh-logo-192.png')).toString('base64');
  return `<!doctype html>
<html lang="${lang}"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>${escapeHtml(doc.title)}</title>
<style>
@page { size: A4; margin: 17mm 16mm 18mm; }
* { box-sizing: border-box; }
body { margin: 0; color: #233a32; font: 10.5pt/1.58 ${font}; }
header { border-bottom: 3px solid #245c4b; padding-bottom: 12px; margin-bottom: 22px; }
.document-logo { display: block; width: 54px; height: 54px; object-fit: contain; margin: 0 0 8px; }
.brand { color: #245c4b; font-size: 9pt; font-weight: 700; letter-spacing: .06em; }
h1 { color: #174636; font-size: 24pt; line-height: 1.25; margin: 11px 0 5px; }
.subtitle { color: #62726c; font-size: 10pt; margin: 0; }
.meta { color: #62726c; font-size: 8pt; margin-top: 5px; }
h2 { color: #245c4b; font-size: 14pt; line-height: 1.3; margin: 20px 0 7px; break-after: avoid; }
p { margin: 0 0 9px; }
ul { margin: 0 0 10px; padding-left: 20px; }
li { margin: 0 0 5px; }
table { width: 100%; border-collapse: collapse; margin: 10px 0 16px; font-size: 9pt; }
th, td { padding: 7px; border: 1px solid #cfddd3; text-align: left; vertical-align: top; }
th { background: #e9f4ed; color: #174636; }
tr { break-inside: avoid; }
a { color: #174636; overflow-wrap: anywhere; }
small { font-size: 8pt; color: #62726c; }
footer { border-top: 1px solid #cfddd3; margin-top: 22px; padding-top: 8px; color: #62726c; font-size: 8pt; }
@media screen { body { max-width: 800px; margin: 28px auto; padding: 28px; box-shadow: 0 4px 30px #dce7df; } }
</style></head>
<body><header><img class="document-logo" src="data:image/png;base64,${logoData}" alt="GAHONSH logo"><div class="brand">GAHONSH COACHING CENTER · CHILD PLAY SCHOOL</div><h1>${escapeHtml(doc.title)}</h1><p class="subtitle">${escapeHtml(doc.subtitle)}</p><p class="meta">Version ${escapeHtml(doc.version || '1.0')}</p></header>
<main>${sections}</main><footer>GAHONSH COACHING CENTER · Source handover · 6 December 2026 · Verify school and district details before public use.</footer></body></html>`;
}

fs.mkdirSync(out, { recursive: true });
for (const doc of docs) {
  const directory = path.join(root, doc.folder);
  fs.mkdirSync(directory, { recursive: true });
  fs.writeFileSync(path.join(out, `${doc.file}.html`), renderDocument(doc), 'utf8');
}
fs.writeFileSync(path.join(out, 'manifest.json'), JSON.stringify(
  docs,
  null,
  2,
), 'utf8');
console.log(`Generated ${docs.length} editable HTML sources.`);

const deliveryDocs = JSON.parse(fs.readFileSync(deliveryManifestPath, 'utf8'));
for (const doc of deliveryDocs) {
  const directory = path.join(root, doc.folder);
  fs.mkdirSync(directory, { recursive: true });
  fs.writeFileSync(path.join(directory, `${doc.file}.html`), renderDocument(doc), 'utf8');
}
fs.writeFileSync(
  path.join(root, 'PROJECT_DELIVERY', 'documentation-manifest.json'),
  JSON.stringify(deliveryDocs, null, 2),
  'utf8',
);
console.log(`Generated ${deliveryDocs.length} additional editable handover sources.`);
