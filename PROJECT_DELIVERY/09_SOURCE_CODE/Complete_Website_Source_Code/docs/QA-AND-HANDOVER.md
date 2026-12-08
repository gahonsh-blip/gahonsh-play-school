# QA और handover रिपोर्ट

## परियोजना स्थिति

- Bilingual WordPress theme और parent-resource source तैयार है।
- Source theme version **1.3.2** में supplied GAHONSH logo और owner-gated
  online admission form है।
  WordPress/LocalWP runtime पर इस नए handler का POST/email flow अभी परीक्षणित
  नहीं है। यह सुविधा default से बंद है।
- Theme version **1.3.2** में 1440px desktop content shell, bilingual homepage
  CTAs और owner-gated online admission form शामिल हैं।
- कुल **12 page definitions** हैं: माँगे गए मूल दस पेज, साथ में Teachers और
  Learning Gallery।
- LocalWP पर theme **1.3.2** overlay की गई; सभी theme files और logo assets
  SHA-256 hashes source से मिलाए गए। Rollback copy यहाँ है:
  `C:\Users\DELL\Local Sites\gahonsh-play-school\backups\gahonsh-play-school-theme-before-1.3.0-update`.
- LocalWP development site का homepage और Daily Routine browser में खुला।
  180-minute timetable और नए responsive photo assets दिखे।
- Updated homepage पर नौ viewport widths में H1, carousel और visit CTA दिखे;
  document width में horizontal overflow नहीं देखा गया।
- Hindi homepage को 375px पर दोबारा जाँचा: H1, carousel और CTA उपलब्ध; horizontal
  overflow नहीं। Carousel का अगला slide और pause control भी browser में काम करते
  देखे गए। Hindi admissions page 375px पर खुला; online form default से छिपा और
  printable form उपलब्ध रहा।
- Admissions page की responsive जाँच 320, 360, 375, 390, 430, 768, 1024, 1440
  और 1920 CSS px पर की गई; horizontal overflow नहीं दिखा।
- Final audit में `/teachers/` और `/gallery/` के 404 और गलत nested page content
  पाए गए। Theme 1.3.2 ने दोनों routes को fix किया; missing pages को public
  WordPress visit पर idempotently बनाया और route data को top-level content से
  जोड़ा। LocalWP REST API ने दोनों published pages verify किए।
- Production URL, hosting/domain credentials और GitHub remote नहीं मिले। कोई
  production deploy या remote push नहीं किया गया।

## Deliverables

- `website/wordpress-theme/` — installable bilingual PHP theme, CSS/JavaScript,
  30 responsive WebP files और सात downloadable parent/education PDFs।
- `PROJECT_DELIVERY/` — दस numbered folders में project reports, government
  source log, page map, Hindi/English guides, forms, facility/staff templates,
  source-code bundle और final QA handover।
- कुल **37 generated PDFs** (22 core documents + 15 supplemental handover
  documents), जिनकी text extraction जाँची गई; Hindi documents में Devanagari
  glyphs जाँचे गए।
- English और Hindi अलग admission PDFs, existing bilingual blank form और
  editable `Editable_Admission_Form.docx`।
- Printable admission form उपलब्ध है। अलग online admission form **default से
  बंद** है; इसे चालू करने से पहले owner की लिखित अनुमति, approved
  retention/deletion सूचना, HTTPS, encrypted email transport और school-owned
  inbox जाँचें। चालू होने पर यह child/guardian details admin email पर भेजेगा,
  database में नहीं रखेगा; email/hosting provider प्रति रख सकते हैं। वास्तविक
  delivery, retention और WordPress POST flow अभी test नहीं हुए।

## Bugs और सुधार

1. `GAHONSH` spelling को theme, page labels, cookie, file/source names और
   reports में एकसमान किया; spelling regression test मौजूद है।
2. ₹150 की unverified fee amount public copy और generated reports से हटाई।
   Fee page और template अब लिखित confirmation माँगते हैं।
3. Teachers और Learning Gallery पेज जोड़े; staff names/credentials नहीं गढ़े।
   Existing ten requested pages हटाए नहीं।
4. Theme update पर missing pages बनाने का administrator-only update hook जोड़ा।
   Theme 1.3.2 ने public fallback भी जोड़ा ताकि बिना authenticated admin के
   Teachers/Gallery 404 न रहें; existing page content overwrite नहीं होता।
5. Admission online email workflow जोड़ा लेकिन default से disabled रखा। Owner
   retention notice, explicit enablement, nonce, consent, validation, honeypot,
   rate limit और safe status redirect आवश्यक हैं; email provider/retention की
   runtime सुरक्षा अभी सत्यापित नहीं।
6. General admission enquiry topic को allowlist/validation में बाँधा; mobile/email input
   की server-side checks हैं। Form nonce, honeypot और short-term rate limit रखे।
7. Photos illustrative-labelled, responsive WebP में हैं; WordPress featured
   photo के लिए rights/guardian-consent attestation और alt text आवश्यक हैं।
8. Print form online submit नहीं करता; user-supplied reference-site photos/logo
   project theme में शामिल नहीं।
9. NCPCR की पुरानी PDF link 404 थी; official replacement link और PDF cover
   update किए। इस pass में 29-page count/cover दिखे, full text/current legal
   status दोबारा verify नहीं हुआ।
10. Supplied GAHONSH play-school logo को theme 1.3.2 में header, footer,
    favicon, Apple touch icon और downloadable documentation branding में लगाया।
    Logo 1254×1254 source से 192px और 512px PNG variants बनाए गए।

## Logo verification

- Hindi और English दोनों languages में 12 routes पर header logo और footer logo
  load हुए; 375px browser matrix में सभी logo images natural 192×192 थे।
- 32×32, 16×16 favicon और 180×180 Apple touch icon HTTP 200 image/png हैं।
- Hindi final project PDF में logo image embedded verify हुआ: 2 pages और 1 image।
- Admission DOCX में logo media entry embed verify हुआ।

## परीक्षण

- `node --test tests/*.test.js` — **27/27 pass** (source/contract tests; WordPress
  runtime integration नहीं)।
- PHP 8.5.12 `php -l` — online admission handler सहित सभी **8 PHP files pass**।
- JavaScript generator/ES module syntax check और project delivery manifest
  JSON validation pass।
- `scripts/check-deliverables.py` — सभी **37 PDFs**, editable sources, Hindi
  glyphs और DOCX signature pass।
- 37 PDFs खोलकर text निकाला गया; Devanagari extraction की जाँच भी शामिल।
- Editable DOCX ZIP/Office file signature और DOCX generation सत्यापित।
- 12 routes को Hindi और English में 375px तथा 1440px पर browser check किया:
  सभी 48 route-language-width combinations HTTP 200 थे। Broken images नहीं
  मिले और horizontal overflow नहीं मिला।
- `/teachers/` तथा `/gallery/` का Hindi/English content और 200 response
  दोबारा verify किया; WordPress REST API में दोनों published pages मिले।
- 7 theme PDF downloads HTTP 200 application/pdf हैं। Jharkhand, NCPCR और NCERT
  official source URLs भी HTTP 200 application/pdf हैं। Unknown random route
  404 रहता है।
- Saved screenshot set, formal contrast audit और assistive-technology test अभी
  pending हैं।
- `PROJECT_DELIVERY` में 22 core और 15 supplemental PDF deliverables तथा
  उपलब्ध matching editable HTML sources शामिल हैं।
- LocalWP में 12 route/page combinations Hindi/English में render हुए। Teachers
  और Gallery missing-page bug fix हुआ और pages REST API से published मिले।

## LocalWP और runtime सीमाएँ

- LocalWP site path: `C:\Users\DELL\Local Sites\gahonsh-play-school\app\public`.
- Theme backup path:
  `C:\Users\DELL\Local Sites\gahonsh-play-school\backups\gahonsh-play-school-theme-before-1.3.0-update`.
- Standalone PHP CLI में `mysqli` extension enable करने के बाद भी WordPress
  database connection नहीं बना; database content नहीं बदला गया।
- Admin page creation, admission/contact nonce/POST, real SMTP/mail delivery और
  database persistence जाँचे नहीं गए। Email test में वास्तविक parent/child
  data का उपयोग नहीं करना। Online admission को verified staging tests और owner
  approval से पहले चालू न करें।
- LocalWP final audit में `/teachers/` और `/gallery/` 200 routes के रूप में
  verify हुए। दोनों published WordPress records REST API से मिले और bilingual
  page content सही render हुआ।
- LocalWP WordPress Site Title अभी theme-folder slug दिखा सकता है; owner को
  WordPress Settings में वास्तविक स्कूल नाम की पुष्टि/सेटिंग करनी है।

## प्रदर्शन और पहुँच

- 30 responsive WebP images पर automated test कुल payload को **2 MiB से कम**
  रखता है। Third-party font/CDN, analytics या framework नहीं जोड़ा।
- LocalWP पर दोबारा माप में WordPress HTML का TTFB homepage पर **3.80–4.00s**,
  About पर **4.02s** और Daily Routine पर **5.56s** रहा; उसी site के CSS/WebP
  static assets का TTFB **49–60ms** था। यह LocalWP-only जाँच है; देरी PHP,
  database या local host layer में हो सकती है, कारण अभी तय नहीं है।
- Performance trace/Lighthouse tools उपलब्ध नहीं थे। इसलिए production Core Web
  Vitals, LCP, CLS, INP, cache/compression headers या score मापा नहीं गया। Host
  या staging पर dynamic response latency की जाँच और performance retest अभी
  आवश्यक है।
- HTTP caching/compression headers, contrast audit और assistive-technology test
  अभी collect नहीं हुए; कोई Core Web Vitals score दावा नहीं किया गया।
- Keyboard navigation, accessible labels, carousel pause, reduced-motion और
  print styles source/tests में शामिल हैं। Production launch से पहले formal
  accessibility review करें।

## Government research की सीमा

- Jharkhand State Play Schools Rules, 2017 के official text का पहले review हुआ;
  current amendment, school classification और district implementation लिखित
  रूप में confirm नहीं।
- NCPCR replacement PDF का official title और 29-page count दिखा; उसका पूरा
  current status इस pass में सत्यापित नहीं।
- NCERT NCF-FS 2022 curriculum guidance है, licence नहीं; full 360-page PDF
  handover ZIP में शामिल नहीं।
- कोई government recognition, registration, licence, approved fee या school
  compliance claim नहीं किया गया।

## Launch से पहले आवश्यक काम

1. Owner school name/Hindi spelling, postal address, phone, email, timings,
   fees, admission criteria, facilities, staff और emergency process लिखित रूप
   में confirm करे।
2. Khunti competent district authority से वर्तमान recognition/registration,
   fee, premises, staffing और child-safety requirements लिखित में लें।
3. WordPress administrator स्वयं LocalWP में login करे; missing page hook चलने
   के बाद Teachers/Gallery तथा सभी bilingual routes verify करे; WordPress Site
   Title में स्कूल का सही नाम सेट करे।
4. Parent enquiry को केवल synthetic test data से staging पर भेजकर mail delivery
   और inbox access जाँचें।
5. LocalWP की धीमी dynamic response को host/PHP/database स्तर पर जाँचकर staging
   और production पर दोबारा मापें।
6. Approved private GitHub repository, production host/domain और written launch
   permission मिलने तक source को remote पर push या production पर deploy न करें।
7. Photo-rights और written guardian-consent records सुरक्षित रखें; identifiable
   child images public करने से पहले actual permission scope जाँचें।
