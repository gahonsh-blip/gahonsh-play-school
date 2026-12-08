const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');

const root = path.resolve(__dirname, '..');
const theme = path.join(root, 'website', 'wordpress-theme');
const read = (file) => fs.readFileSync(path.join(theme, file), 'utf8');
const readProject = (file) => fs.readFileSync(path.join(root, file), 'utf8');

test('all twelve requested page slugs are available for theme setup', () => {
  const content = read('inc/site-content.php');
  for (const slug of [
    'home', 'about', 'programs', 'daily-routine', 'child-safety',
    'admissions', 'fees-facilities', 'parents', 'rules-guidelines', 'contact',
    'teachers', 'gallery',
  ]) {
    assert.match(content, new RegExp(`'${slug}'\\s*=>`), `missing page ${slug}`);
  }
});

test('school spelling is GAHONSH throughout brand, theme slug and language cookie', () => {
  const files = [
    'README.md', 'website/wordpress-theme/style.css', 'website/wordpress-theme/functions.php',
    'website/wordpress-theme/header.php', 'website/wordpress-theme/footer.php',
    'website/wordpress-theme/front-page.php', 'website/wordpress-theme/page.php',
    'website/wordpress-theme/index.php', 'website/wordpress-theme/inc/site-content.php',
    'website/wordpress-theme/assets/site.js', 'website/wordpress-theme/assets/site.css',
    'docs/GOVERNMENT-SOURCES.md', 'docs/QA-AND-HANDOVER.md',
  ];
  const projectCopy = files.map(readProject).join('\n');
  const formerSpelling = ['GA', 'HANS'].join('');
  assert.doesNotMatch(projectCopy, new RegExp(`\\b${formerSpelling}\\b`, 'i'));
  assert.match(projectCopy, /GAHONSH COACHING CENTER/);
  assert.match(projectCopy, /gahonsh-play-school/);
  assert.match(projectCopy, /gahonsh_lang/);
  assert.match(projectCopy, /gahonsh@gmail\.com/);
});

test('the proposed daily schedule adds up to exactly three hours', () => {
  const content = read('inc/site-content.php');
  const schedule = content.split("'schedule' => array(")[1].split('),\n        ),')[0];
  const durations = Array.from(schedule.matchAll(/'minutes'\s*=>\s*(\d+)/g), (match) => Number(match[1]));
  assert.equal(durations.length, 9);
  assert.equal(durations.reduce((total, minutes) => total + minutes, 0), 180);
});

test('Hindi and English switch is retained without a third-party translator', () => {
  const functions = read('functions.php');
  const header = read('header.php');
  const script = read('assets/site.js');
  assert.match(functions, /in_array\(\$requested, array\('en', 'hi'\), true\)/);
  assert.match(header, /gahonsh_language_url/);
  assert.match(script, /gahonsh_lang=\$\{htmlLanguage\}/);
  assert.match(functions, /isset\(\$_GET\['lang'\]\)\s*&&\s*is_string/);
  assert.match(functions, /document_title_parts/);
  assert.doesNotMatch(script, /\bfetch\s*\(/);
});

test('printable admission form remains available and online intake is disabled until owner approval', () => {
  const page = read('page.php');
  const script = read('assets/site.js');
  const functions = read('functions.php');
  const styles = read('assets/site.css');
  assert.match(page, /data-print-form/);
  assert.match(page, /function gahonsh_print_field/);
  assert.doesNotMatch(page.split('function gahonsh_print_field')[1], /\bname\s*=/i);
  assert.match(script, /window\.print\(\)/);
  assert.match(page, /name="action" value="gahonsh_admission"/);
  assert.match(page, /wp_nonce_field\('gahonsh_admission'/);
  assert.match(page, /name="privacy_consent" value="1" required/);
  for (const field of [
    'child_name', 'child_dob', 'child_gender', 'father_name', 'mother_name',
    'guardian_name', 'guardian_phone', 'guardian_email', 'address',
    'emergency_name', 'emergency_phone', 'program', 'previous_school',
    'admission_date', 'additional_info',
  ]) {
    assert.match(page, new RegExp(`name="${field}"`), `missing online field ${field}`);
  }
  assert.match(functions, /'default'\s*=>\s*false/);
  assert.match(functions, /function gahonsh_online_admissions_ready\(\)[\s\S]*?gahonsh_admission_retention_notice/);
  assert.match(functions, /admin_post_nopriv_gahonsh_admission/);
  assert.match(functions, /check_admin_referer\('gahonsh_admission'/);
  assert.match(functions, /if \(!is_ssl\(\)\)[\s\S]*?gahonsh_admission_redirect\('unavailable'/);
  assert.match(functions, /gahonsh_valid_admission_date\(\$fields\['child_dob'\], false\)/);
  assert.match(functions, /gahonsh_valid_admission_date\(\$fields\['admission_date'\], true\)/);
  assert.match(functions, /hash_hmac\('sha256', \$ip, wp_salt\('auth'\)\)/);
  assert.match(functions, /sanitize_textarea_field/);
  assert.match(functions, /gahonsh_admission_redirect\('accepted'/);
  assert.match(functions, /set_transient\(\$rate_key, 1, 10 \* MINUTE_IN_SECONDS\)/);
  assert.match(functions, /wp_mail\(\$recipient, sprintf\(/);
  assert.doesNotMatch(functions, /INSERT INTO|wp_insert_post\([^)]*admission/i);
  assert.match(styles, /\.online-admission-panel \{ display: none !important; \}/);
});

test('theme upload instructions reference the actual installable ZIP path', () => {
  const readme = readProject('README.md');
  assert.match(readme, /upload `website\/gahonsh-play-school-theme\.zip`/);
  assert.doesNotMatch(readme, /upload `website\/wordpress-theme\/gahonsh-play-school-theme\.zip`/);
  assert.match(readme, /disabled by default/);
  assert.match(readProject('CHANGELOG.md'), /1\.3\.0/);
  assert.match(readProject('LICENSE'), /GPL-2\.0-or-later/);
  assert.match(readProject('THIRD-PARTY-NOTICES.md'), /Photographs/);
});

test('government copy distinguishes guidance from approval and withholds unverified fees', () => {
  const content = read('inc/site-content.php');
  const page = read('page.php');
  assert.match(content, /A verified fee schedule was not provided/);
  assert.doesNotMatch(content, /₹\s*\d/);
  assert.match(content, /not legal advice or proof/);
  assert.match(content, /3–4 instructional hours daily/);
  assert.match(content, /no admission below age three/);
  assert.match(content, /not, on their own, proof of a school’s recognition/);
  assert.match(page, /fee_note/);
  assert.match(page, /jharkhand\.jharkhand\.gov\.in/);
  assert.match(page, /ncpcr\.gov\.in/);
  assert.match(page, /ncert\.nic\.in/);
});

test('child safety copy includes supervision, hygiene, family communication and school contact', () => {
  const content = read('inc/site-content.php');
  assert.match(content, /Safe spaces and supervision/);
  assert.match(content, /Health, hygiene and emergencies/);
  assert.match(content, /Parent communication and collection/);
  assert.match(content, /Emergency contact/);
  assert.match(content, /School main contact: 8825183628/);
});

test('WordPress page template initializes the current queried page before reading its slug', () => {
  const page = read('page.php');
  assert.match(page, /get_header\(\);\s*if \(have_posts\(\)\) \{\s*the_post\(\);/);
});

test('theme updates create only missing pages when an administrator opens WordPress', () => {
  const functions = read('functions.php');
  const pageCreator = functions.slice(
    functions.indexOf('function gahonsh_create_pages_on_theme_switch'),
    functions.indexOf('function gahonsh_create_pages_after_theme_update'),
  );
  const updater = functions.slice(functions.indexOf('function gahonsh_create_pages_after_theme_update'));
  assert.match(pageCreator, /get_page_by_path\(\$slug, OBJECT, 'page'\)/);
  assert.match(pageCreator, /if \(\$existing\) \{\s*if \(\$slug === 'home'\)[\s\S]*?continue;/);
  assert.match(pageCreator, /is_wp_error\(\$page_id\)/);
  assert.match(updater, /current_user_can\('manage_options'\)/);
  assert.match(updater, /get_option\('gahonsh_pages_theme_version'\)/);
  assert.match(updater, /foreach \(gahonsh_site_pages\(\) as \$slug => \$page\)/);
  assert.match(updater, /if \(!get_page_by_path\(\$slug, OBJECT, 'page'\)\)/);
  assert.match(updater, /add_action\('admin_init', 'gahonsh_create_pages_after_theme_update'\)/);
});

test('teachers and gallery routes have a virtual-page fallback instead of a 404', () => {
  const functions = read('functions.php');
  const page = read('page.php');
  assert.match(functions, /function gahonsh_virtual_page_slug/);
  assert.match(functions, /in_array\(\$slug, array\('teachers', 'gallery'\), true\)/);
  assert.match(functions, /template_include/);
  assert.match(functions, /status_header\(200\)/);
  assert.match(functions, /template_redirect/);
  assert.match(functions, /gahonsh_render_virtual_page/);
  assert.match(functions, /wp_insert_post/);
  assert.match(functions, /new WP_Query/);
  assert.match(page, /global \$gahonsh_virtual_page_slug/);
  assert.match(page, /\$gahonsh_virtual_page_slug\s*\?/);
});

test('homepage leads with a school-visit request and learning-program link in both languages', () => {
  const home = read('front-page.php');
  assert.match(home, /Arrange a School Visit/);
  assert.match(home, /स्कूल भ्रमण की बात करें/);
  assert.match(home, /gahonsh_page_url\('contact'\)/);
  assert.match(home, /Explore Learning Programs/);
  assert.match(home, /सीखने के कार्यक्रम देखें/);
  assert.match(home, /gahonsh_page_url\('programs'\)/);
});

test('contact enquiry uses a nonce, validates input, rate-limits and does not persist messages', () => {
  const functions = read('functions.php');
  const page = read('page.php');
  assert.match(page, /wp_nonce_field\('gahonsh_contact'/);
  assert.match(page, /method="post"/);
  assert.match(page, /name="enquiry_topic"/);
  assert.match(page, /add_query_arg\('enquiry_topic', 'admissions'/);
  assert.match(page, /enquiry_privacy/);
  assert.match(functions, /check_admin_referer\('gahonsh_contact'/);
  assert.match(functions, /sanitize_textarea_field/);
  assert.match(functions, /strlen\(\$phone_digits\) < 7/);
  assert.match(functions, /in_array\(\$topic, array\('general', 'admissions'\), true\)/);
  assert.match(functions, /is_email\(\$email\)/);
  assert.match(functions, /set_transient\(\$rate_key, 1, 10 \* MINUTE_IN_SECONDS\)/);
  assert.match(functions, /wp_mail\(\$recipient, \$subject, \$body, \$headers\)/);
  assert.doesNotMatch(functions, /INSERT INTO|wp_insert_post\([^)]*contact/i);
});

test('teacher page avoids fabricated profiles and the gallery shows the supplied set', () => {
  const content = read('inc/site-content.php');
  const photos = read('inc/photos.php');
  const footer = read('footer.php');
  assert.match(content, /'teachers'\s*=>\s*array\([\s\S]*?'gallery'\s*=>\s*array\(/);
  assert.match(content, /has not supplied verified staff names/);
  assert.match(content, /No unverified profiles/);
  assert.match(photos, /'gallery' => array\([\s\S]*?'classroom-colouring', 'guided-painting'/);
  assert.match(footer, /'teachers', 'gallery'/);
});

test('SEO metadata supplies language-aware canonical, hreflang, description and social summary', () => {
  const functions = read('functions.php');
  const readme = readProject('README.md');
  assert.match(functions, /name="description"/);
  assert.match(functions, /rel="canonical"/);
  assert.match(functions, /hreflang="en-IN"/);
  assert.match(functions, /hreflang="hi-IN"/);
  assert.match(functions, /property="og:description"/);
  assert.match(functions, /hreflang="x-default"/);
  assert.match(functions, /WPSEO_VERSION/);
  assert.match(readme, /wp-sitemap/);
  assert.match(functions, /mb_substr\(\$description, 0, 157, 'UTF-8'\)/);
});

test('school photographs require an admin consent attestation and alt text', () => {
  const functions = read('functions.php');
  const home = read('front-page.php');
  const page = read('page.php');
  assert.match(functions, /_gahonsh_photo_authorized/);
  assert.match(functions, /_wp_attachment_image_alt/);
  assert.match(functions, /current_user_can\('edit_post'/);
  assert.match(home, /gahonsh_authorized_featured_image/);
  assert.match(page, /gahonsh_authorized_featured_image/);
});

test('the supplied GAHONSH logo is bundled across theme brand surfaces', () => {
  const header = read('header.php');
  const footer = read('footer.php');
  const functions = read('functions.php');
  const brand = path.join(theme, 'assets', 'brand');
  assert.match(header, /gahonsh-logo-192\.png/);
  assert.match(footer, /gahonsh-logo-192\.png/);
  assert.match(functions, /favicon-32x32\.png/);
  assert.match(functions, /apple-touch-icon\.png/);
  for (const file of [
    'gahonsh-logo.png',
    'gahonsh-logo-512.png',
    'gahonsh-logo-192.png',
    'favicon-32x32.png',
    'favicon-16x16.png',
    'apple-touch-icon.png',
  ]) {
    assert.ok(fs.existsSync(path.join(brand, file)), `missing logo asset ${file}`);
  }
});

test('all supplied child photos are optimized, described and labelled illustrative', () => {
  const photoSource = read('inc/photos.php');
  const entries = Array.from(photoSource.matchAll(/^\s+'([a-z0-9-]+)' => array\(\r?\n\s+'sizes'/gm));
  assert.equal(entries.length, 12);
  assert.equal(new Set(entries.map((match) => match[1])).size, 12);
  const galleries = photoSource.slice(photoSource.indexOf('function gahonsh_render_photo_gallery'));
  let totalBytes = 0;

  for (const [, slug] of entries) {
    const files = fs.readdirSync(path.join(theme, 'assets', 'images'))
      .filter((name) => name.startsWith(`${slug}-`) && name.endsWith('.webp'));
    assert.ok(files.length >= 2, `responsive WebP variants missing for ${slug}`);
    assert.match(galleries, new RegExp(`'${slug}'`), `photo not placed in a page gallery: ${slug}`);
    for (const file of files) {
      const filePath = path.join(theme, 'assets', 'images', file);
      const bytes = fs.readFileSync(filePath);
      assert.equal(bytes.subarray(0, 4).toString('ascii'), 'RIFF');
      assert.equal(bytes.subarray(8, 12).toString('ascii'), 'WEBP');
      totalBytes += bytes.length;
    }
  }

  assert.ok(totalBytes < 2 * 1024 * 1024, `responsive photos exceed 2 MiB: ${totalBytes}`);
  assert.equal(fs.readdirSync(path.join(theme, 'assets', 'images')).filter((name) => name.endsWith('.jfif')).length, 0);
  assert.match(photoSource, /Illustrative photographs/);
  assert.match(photoSource, /may not show GAHONSH pupils, staff, premises or current activities/);
  assert.match(photoSource, /srcset=/);
  assert.match(photoSource, /loading=/);
  assert.match(read('page.php'), /gahonsh_render_page_photo_gallery/);
  assert.match(read('front-page.php'), /gahonsh_render_photo_gallery\('home'\)/);
});

test('PDF resource routes are allowlisted and only resolve files installed in theme', () => {
  const functions = read('functions.php');
  assert.match(functions, /PARENT-ADMISSION-FORM\.pdf/);
  assert.match(functions, /in_array\(\$file_name, \$allowed, true\)/);
  assert.match(functions, /file_exists\(get_template_directory\(\) \. '\/downloads\/' \. \$file_name\)/);
});

test('WhatsApp is opt-in and its number is restricted to international digits', () => {
  const functions = read('functions.php');
  const page = read('page.php');
  assert.match(functions, /gahonsh_whatsapp_phone/);
  assert.match(functions, /\[1-9\]\[0-9\]\{9,14\}/);
  assert.match(page, /if \(\$whatsapp_url\)/);
});

test('complete NCF PDF and third-party reference images are not bundled', () => {
  const files = fs.readdirSync(path.join(root, 'website', 'wordpress-theme'));
  assert.doesNotMatch(files.join('\n'), /NCF.*\.pdf/i);
  assert.doesNotMatch(read('front-page.php'), /downloads\/.*(?:LittleBuds|Little.?Scholar)/i);
});

test('all requested reports and handouts have editable sources and real PDFs', () => {
  const manifest = JSON.parse(readProject('documentation/editable-source/manifest.json'));
  assert.equal(manifest.length, 22);
  for (const item of manifest) {
    const pdfPath = path.join(root, item.folder, `${item.file}.pdf`);
    const htmlPath = path.join(root, 'documentation', 'editable-source', `${item.file}.html`);
    assert.ok(fs.statSync(pdfPath).size > 1000, `PDF is missing or empty: ${item.file}`);
    assert.ok(fs.statSync(htmlPath).size > 500, `editable source is missing: ${item.file}`);
    assert.equal(fs.readFileSync(pdfPath).subarray(0, 4).toString('ascii'), '%PDF');
  }
});

test('requested admission, safety, staff, admin and audit documents are included', () => {
  const manifest = JSON.parse(readProject('documentation/editable-source/manifest.json'));
  const files = new Set(manifest.map((item) => item.file));
  for (const file of [
    'ADMISSION-PROCESS-GUIDE',
    'CHILD-SAFETY-POLICY',
    'TEACHER-AND-STAFF-GUIDELINES',
    'HEALTH-AND-HYGIENE-CHECKLIST',
    'WEBSITE-ADMIN-USER-MANUAL',
    'SEO-AUDIT-REPORT',
    'SECURITY-AUDIT-REPORT',
  ]) {
    assert.ok(files.has(file), `missing requested document: ${file}`);
  }
});

test('numbered handover includes supplemental PDFs, editable forms and ten folders', () => {
  const delivery = path.join(root, 'PROJECT_DELIVERY');
  const manifest = JSON.parse(readProject('PROJECT_DELIVERY/documentation-manifest.json'));
  assert.equal(manifest.length, 15);
  for (const item of manifest) {
    const pdfPath = path.join(root, item.folder, `${item.file}.pdf`);
    const htmlPath = path.join(root, item.folder, `${item.file}.html`);
    assert.ok(fs.statSync(pdfPath).size > 1000, `supplemental PDF missing: ${item.file}`);
    assert.ok(fs.statSync(htmlPath).size > 500, `editable source missing: ${item.file}`);
  }
  const formFolder = path.join(delivery, '05_ADMISSION_FORMS');
  const docx = fs.readFileSync(path.join(formFolder, 'Editable_Admission_Form.docx'));
  assert.equal(docx.subarray(0, 4).toString('ascii'), 'PK\u0003\u0004');
  assert.ok(fs.statSync(path.join(formFolder, 'ADMISSION_FORM_ENGLISH.pdf')).size > 1000);
  assert.ok(fs.statSync(path.join(formFolder, 'ADMISSION_FORM_HINDI.pdf')).size > 1000);
  for (let index = 1; index <= 10; index += 1) {
    const prefix = String(index).padStart(2, '0');
    assert.ok(
      fs.readdirSync(delivery).some((name) => name.startsWith(`${prefix}_`)),
      `delivery category ${prefix} is missing`,
    );
  }
});

test('final checklist exact filenames and the three new handover documents exist', () => {
  const exactFiles = [
    'PROJECT_DELIVERY/05_ADMISSION_FORMS/Admission-Form-Hindi.pdf',
    'PROJECT_DELIVERY/05_ADMISSION_FORMS/Admission-Form-English.pdf',
    'PROJECT_DELIVERY/07_PARENT_RESOURCES/Daily-Timetable-Hindi.pdf',
    'PROJECT_DELIVERY/07_PARENT_RESOURCES/Daily-Timetable-English.pdf',
    'PROJECT_DELIVERY/07_PARENT_RESOURCES/Parent-Handbook-Hindi.pdf',
    'PROJECT_DELIVERY/07_PARENT_RESOURCES/Parent-Handbook-English.pdf',
    'PROJECT_DELIVERY/02_RESEARCH_AND_GOVERNMENT_GUIDELINES/JHARKHAND-PRESCHOOL-GUIDELINES.pdf',
    'PROJECT_DELIVERY/02_RESEARCH_AND_GOVERNMENT_GUIDELINES/NATIONAL-ECCE-GUIDELINES.pdf',
    'PROJECT_DELIVERY/01_PROJECT_SUMMARY/School-Information-Sheet.pdf',
    'docs/DEPLOYMENT-GUIDE.md',
    'docs/WORDPRESS-ADMIN-GUIDE.md',
    'docs/GOVERNMENT-SOURCES-REFERENCES.md',
    'docs/SCHOOL-REGISTRATION-STATUS.md',
    'docs/SECURITY-AUDIT.md',
    'docs/SEO-AUDIT.md',
    'docs/RESPONSIVE-TEST-REPORT.md',
    'docs/ACCESSIBILITY-REPORT.md',
    'docs/KNOWN-ISSUES.md',
    'docs/FINAL-DELIVERY-CHECKLIST.md',
  ];
  for (const file of exactFiles) {
    assert.ok(fs.existsSync(path.join(root, file)), `missing final checklist file: ${file}`);
  }
});

test('photo carousel supports pause, reduced motion and native print', () => {
  const script = read('assets/site.js');
  const css = read('assets/site.css');
  const photos = read('inc/photos.php');
  const home = read('front-page.php');
  assert.match(css, /@media \(min-width: 1200px\)/);
  assert.match(css, /@media \(max-width: 470px\)/);
  assert.match(script, /data-carousel-toggle/);
  assert.match(script, /prefers-reduced-motion/);
  assert.match(script, /data-carousel-next/);
  assert.match(photos, /data-carousel/);
  assert.match(home, /gahonsh_render_photo_carousel/);
  assert.match(css, /@media print/);
  assert.match(css, /prefers-reduced-motion: reduce/);
});
