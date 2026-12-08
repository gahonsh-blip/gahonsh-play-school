import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const delivery = path.join(root, 'PROJECT_DELIVERY');
const theme = path.join(root, 'website', 'wordpress-theme');
const generatedSource = path.join(root, 'documentation', 'editable-source');

const folders = [
  '01_PROJECT_SUMMARY',
  '02_RESEARCH_AND_GOVERNMENT_GUIDELINES',
  '03_WEBSITE_DESIGN_AND_STRUCTURE',
  '04_USER_GUIDES',
  '05_ADMISSION_FORMS',
  '06_FEES_AND_FACILITIES',
  '07_PARENT_RESOURCES',
  '08_STAFF_AND_SAFETY',
  '09_SOURCE_CODE',
  '10_FINAL_DELIVERY',
];

for (const folder of folders) {
  fs.mkdirSync(path.join(delivery, folder), { recursive: true });
}

function copyFile(sourceRelative, targetRelative) {
  const source = path.join(root, sourceRelative);
  const target = path.join(delivery, targetRelative);
  if (!fs.existsSync(source)) {
    throw new Error(`Required delivery source is missing: ${sourceRelative}`);
  }
  fs.mkdirSync(path.dirname(target), { recursive: true });
  fs.copyFileSync(source, target);
  return target;
}

function copyPdfAndHtml(sourceFolder, sourceName, targetFolder, targetName) {
  copyFile(
    path.join(sourceFolder, `${sourceName}.pdf`),
    path.join(targetFolder, `${targetName}.pdf`),
  );
  const sourceHtml = path.join(generatedSource, `${sourceName}.html`);
  if (fs.existsSync(sourceHtml)) {
    copyFile(
      path.relative(root, sourceHtml),
      path.join(targetFolder, `${targetName}.html`),
    );
  }
}

const legacyDocuments = [
  ['documentation', 'PROJECT-FINAL-REPORT-ENGLISH', '01_PROJECT_SUMMARY', 'Complete_Project_Report_English'],
  ['documentation', 'PROJECT-FINAL-REPORT-HINDI', '01_PROJECT_SUMMARY', 'Complete_Project_Report_Hindi'],
  ['research', 'GOVERNMENT-GUIDELINES-RESEARCH', '02_RESEARCH_AND_GOVERNMENT_GUIDELINES', 'Government_Guidelines_Research'],
  ['documentation', 'WEBSITE-RESEARCH-AND-DESIGN-REPORT', '03_WEBSITE_DESIGN_AND_STRUCTURE', 'Website_Research_and_Design_Report'],
  ['documentation', 'WEBSITE-TECHNICAL-DOCUMENTATION', '03_WEBSITE_DESIGN_AND_STRUCTURE', 'Website_Technical_Documentation'],
  ['documentation', 'WEBSITE-USER-GUIDE-ENGLISH', '04_USER_GUIDES', 'Website_User_Guide_English'],
  ['documentation', 'WEBSITE-USER-GUIDE-HINDI', '04_USER_GUIDES', 'Website_User_Guide_Hindi'],
  ['documentation', 'WEBSITE-ADMIN-USER-MANUAL', '04_USER_GUIDES', 'Website_Admin_User_Manual'],
  ['parent-resources', 'PARENT-ADMISSION-FORM', '05_ADMISSION_FORMS', 'Admission_Form_Blank_Bilingual'],
  ['parent-resources', 'ADMISSION-PROCESS-GUIDE', '05_ADMISSION_FORMS', 'Admission_Process_Guide'],
  ['parent-resources', 'PARENT-HANDBOOK-ENGLISH', '07_PARENT_RESOURCES', 'Parent_Handbook_English'],
  ['parent-resources', 'PARENT-HANDBOOK-HINDI', '07_PARENT_RESOURCES', 'Parent_Handbook_Hindi'],
  ['educational-resources', 'DAILY-ACTIVITY-TIMETABLE-ENGLISH', '07_PARENT_RESOURCES', 'Daily_Timetable_English'],
  ['educational-resources', 'DAILY-ACTIVITY-TIMETABLE-HINDI', '07_PARENT_RESOURCES', 'Daily_Timetable_Hindi'],
  ['educational-resources', 'CHILD-SAFETY-GUIDELINES', '07_PARENT_RESOURCES', 'Child_Safety_Guidelines'],
  ['educational-resources', 'CHILD-SAFETY-POLICY', '08_STAFF_AND_SAFETY', 'Child_Safety_Policy_Draft'],
  ['educational-resources', 'TEACHER-AND-STAFF-GUIDELINES', '08_STAFF_AND_SAFETY', 'Teacher_and_Staff_Guidelines_Draft'],
  ['educational-resources', 'HEALTH-AND-HYGIENE-CHECKLIST', '08_STAFF_AND_SAFETY', 'Health_and_Hygiene_Checklist'],
  ['quality-assurance', 'SEO-AUDIT-REPORT', '10_FINAL_DELIVERY', 'SEO_Audit_Report'],
  ['quality-assurance', 'SECURITY-AUDIT-REPORT', '10_FINAL_DELIVERY', 'Security_Audit_Report'],
  ['quality-assurance', 'FINAL-DELIVERY-CHECKLIST', '10_FINAL_DELIVERY', 'Final_Delivery_Checklist'],
  ['quality-assurance', 'QA-AND-BUG-FIX-REPORT', '10_FINAL_DELIVERY', 'QA_and_Bug_Fix_Report'],
];

for (const [sourceFolder, sourceName, targetFolder, targetName] of legacyDocuments) {
  copyPdfAndHtml(sourceFolder, sourceName, targetFolder, targetName);
}

const completeSource = path.join(delivery, '09_SOURCE_CODE', 'Complete_Website_Source_Code');
fs.mkdirSync(completeSource, { recursive: true });
fs.cpSync(path.join(root, 'website'), path.join(completeSource, 'website'), {
  recursive: true,
  force: true,
});
for (const folder of ['docs', 'tests', 'scripts']) {
  fs.cpSync(path.join(root, folder), path.join(completeSource, folder), {
    recursive: true,
    force: true,
    filter: (source) => !/(^|[\\/])(__pycache__|node_modules|\.git|\.venv)([\\/]|$)|\.pyc$/i.test(source),
  });
}
copyFile('README.md', '09_SOURCE_CODE/Complete_Website_Source_Code/README.md');
for (const file of ['CHANGELOG.md', 'LICENSE', 'THIRD-PARTY-NOTICES.md']) {
  copyFile(file, `09_SOURCE_CODE/Complete_Website_Source_Code/${file}`);
}
copyFile('docs/DELIVERABLES-INDEX.md', '10_FINAL_DELIVERY/Deliverables_Index.md');

const assets = path.join(delivery, '09_SOURCE_CODE', 'CSS_JS_PHP_Assets');
fs.mkdirSync(assets, { recursive: true });
fs.cpSync(theme, path.join(assets, 'wordpress-theme'), {
  recursive: true,
  force: true,
  filter: (source) => /\.(php|css|js|webp|pdf)$/i.test(source) || fs.statSync(source).isDirectory(),
});
copyFile(
  'website/gahonsh-play-school-theme.zip',
  '09_SOURCE_CODE/Installable_WordPress_Theme.zip',
);
const customPlugins = path.join(delivery, '09_SOURCE_CODE', 'Custom_Plugins_If_Any');
fs.mkdirSync(customPlugins, { recursive: true });
fs.writeFileSync(
  path.join(customPlugins, 'README.txt'),
  'No custom WordPress plugins are required. The supplied functionality is implemented in the custom theme. Do not install an unreviewed plugin to enable core pages or forms.\n',
  'utf8',
);

fs.writeFileSync(
  path.join(delivery, 'STATUS-MATRIX.md'),
  `# Delivery status\n\n` +
    `- Website source: bilingual custom WordPress theme, twelve page definitions.\n` +
    `- Parent documents: Hindi/English handbooks and timetables, safety guidance, bilingual admission PDF, separate English/Hindi admission PDFs, editable DOCX.\n` +
    `- Online admission email form: implemented but disabled by default; owner privacy/retention approval, secure mail configuration and authenticated staging test are pending.\n` +
    `- Online submissions do not write the payload to the WordPress database; the configured email/hosting providers may retain copies.\n` +
    `- Research: Jharkhand Rules, NCPCR play-school guidance and NCERT NCF-FS references, with current applicability caveats.\n` +
    `- QA: automated tests and PHP syntax lint are recorded in the final report.\n` +
    `- LocalWP: development browser can be used; database/admin-dependent page creation and real mail require authenticated WordPress verification.\n` +
    `- Production: no public host, domain, credentials or GitHub remote was supplied; no production deployment or remote push is claimed.\n` +
    `- Owner confirmation: school identity/contact, fees, hours, admissions, facilities, staff, emergency arrangements and photo-consent records.\n`,
  'utf8',
);

fs.writeFileSync(
  path.join(delivery, '00_README.md'),
  `# GAHONSH Child Play School — Project Delivery\n\n` +
    `This is the numbered handover package for the bilingual WordPress website. ` +
    `It contains editable HTML sources beside generated PDFs where available, a bilingual admission DOCX, source code and QA/research reports.\n\n` +
    `## Folder guide\n\n` +
    `1. \`01_PROJECT_SUMMARY\` — project reports, scope and requirement matrix.\n` +
    `2. \`02_RESEARCH_AND_GOVERNMENT_GUIDELINES\` — official-source research and verification log.\n` +
    `3. \`03_WEBSITE_DESIGN_AND_STRUCTURE\` — technical and page-structure documentation.\n` +
    `4. \`04_USER_GUIDES\` — Hindi and English owner guides.\n` +
    `5. \`05_ADMISSION_FORMS\` — bilingual, English and Hindi printable forms and editable DOCX.\n` +
    `6. \`06_FEES_AND_FACILITIES\` — blank fee-verification and facility-safety worksheets.\n` +
    `7. \`07_PARENT_RESOURCES\` — parent handbooks, timetable and child-safety guide.\n` +
    `8. \`08_STAFF_AND_SAFETY\` — blank staff/supervision and incident templates.\n` +
    `9. \`09_SOURCE_CODE\` — complete source, theme ZIP, PHP/CSS/JS assets; no custom plugin is needed.\n` +
    `10. \`10_FINAL_DELIVERY\` — QA, final report, checklist and pending items.\n\n` +
    `## Important limits\n\n` +
    `No fee amount, recognition, facility-safety status, staff credential or school compliance claim is made. ` +
    `The client attested to the supplied photos' use rights and written guardian consent; keep the records. ` +
    `The admission sheets are printable. A separate online admission form is disabled by default and must remain off until the owner approves privacy/retention, HTTPS and encrypted mail are verified, and the administrator configures the school-approved retention statement. If enabled, it emails child/guardian details without storing the payload in the website database; providers may retain copies. ` +
    `LocalWP is a development site, not production. No GitHub remote or public hosting details were supplied, so no remote push or production deployment is claimed.\n\n` +
    `See \`STATUS-MATRIX.md\`, \`10_FINAL_DELIVERY/Deliverables_Index.md\`, \`10_FINAL_DELIVERY/Final_Delivery_Report.pdf\` and \`10_FINAL_DELIVERY/Pending_Items_and_Known_Limitations.pdf\` for current handover status.\n`,
  'utf8',
);

console.log(`Prepared numbered delivery folders under ${delivery}`);
