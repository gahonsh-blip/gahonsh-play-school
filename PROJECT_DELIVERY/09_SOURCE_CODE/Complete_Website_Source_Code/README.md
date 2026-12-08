# GAHONSH Preschool Website Project

Bilingual Hindi/English WordPress source, parent resources, official-guidance
research, QA notes and editable PDF source files.

## Project layout

- `website/wordpress-theme/` — installable custom WordPress theme.
- `documentation/` — final reports, technical notes, research/design and owner
  guides in PDF, with editable HTML sources under `editable-source/`.
- `parent-resources/` — blank bilingual admission form and Hindi/English parent
  handbooks.
- `educational-resources/` — Hindi/English three-hour timetable and bilingual
  child-safety checklist.
- `research/` — government-guidelines research summary.
- `quality-assurance/` — QA/bug-fix report and status checklist.
- `PROJECT_DELIVERY/` — the expanded, numbered handover folders, bilingual
  forms, editable admission DOCX, code, research and final reports.
- `tests/` — Node test suite for content, security guardrails and interactions.
- `scripts/` — editable document/PDF generation and checking tools.

The project ZIP is `GAHONSH-PRESCHOOL-COMPLETE-PROJECT.zip`. The standalone
theme upload is `website/gahonsh-play-school-theme.zip`.

## WordPress installation

1. Use supported WordPress, PHP 7.4+ and HTTPS hosting. Confirm the host’s PHP
   version and backups before installation.
2. In WordPress, go to **Appearance → Themes → Add New → Upload Theme** and
   upload `website/gahonsh-play-school-theme.zip`.
3. Activate **Gahonsh Child Play School**. On activation, or the first
   administrator visit after a theme update, it creates only missing school
   pages; existing pages are left unchanged. Select **Home** in Settings →
   Reading if WordPress already had a front page. Theme 1.3.2 also provides an
   idempotent public fallback so `/teachers/` and `/gallery/` never return a 404
   before WordPress has created their page records.
4. Configure and verify a school-controlled administrator email in Settings →
   General. The general enquiry form emails parent contact details and a message
   to this address. Test mail delivery on staging.
5. Online admission intake is **disabled by default**. In Appearance → Customize
   → School contact settings, enter the school-approved retention/deletion
   notice and only enable the form after written owner approval, HTTPS, encrypted
   mail transport and the school-controlled inbox are verified. The form emails
   child and guardian details; it does not save them in the WordPress database,
   but hosting and email providers may process/retain copies. A successful
   `wp_mail` result does not prove delivery. Do not collect medical details or
   identity documents through the form. Keep the printable form available.
6. In Appearance → Customize → School contact settings, configure WhatsApp
   only after confirming the number is an active school account. Blank keeps
   the WhatsApp link hidden.
7. Publish only verified school details and permissions. Review [government
   research](docs/GOVERNMENT-SOURCES.md) and [QA/handover
   limitations](docs/QA-AND-HANDOVER.md). Check `/wp-sitemap.xml` after
   installation.

## Pages, language and forms

The theme covers the ten requested pages plus **Teachers** and **Learning
Gallery**. Navigation/content is bilingual; the language choice is kept in a
first-party cookie. The homepage photo carousel and learning galleries use 12
supplied, responsive WebP photos. You confirmed that every included image has
appropriate use rights and written guardian consent; the images are labelled
illustrative and may not depict GAHONSH pupils, staff or premises. Keep the
actual licence and consent records on file. The supplied reference-site
screenshots and their photos/logos are not used in the theme. Any additional
photo uploaded through WordPress still requires the media rights/consent
attestation and meaningful alt text.

The printable admission sheet remains available. A separate online admission
form exists but is disabled until school approval and secure email/retention
configuration are complete; when enabled, it sends child and guardian details
to the configured WordPress administrator and does not store them in the site
database. The email provider may retain copies. Do not enter medical details or
identity documents online. The separate general enquiry form accepts parent
contact information only; do not include child names, health details or
identity documents there.

The timetable is a proposed 180-minute example, not an NCERT-prescribed
timetable. No fee amount is published because a verified schedule was not
provided. The website does not claim the school is registered, recognised,
licensed or compliant.

## School details to verify

The school name, address (Upar Balalong, Arki, Khunti, Jharkhand 835225), phone
(8825183628) and email (gahonsh@gmail.com) were supplied for this project and
have not been independently verified. Confirm them, current fees, operating
hours, admission eligibility, facilities and emergency arrangements with the
school before public launch. Confirm the classroom and outdoor area against
current district requirements; do not assume they meet the rules.

## Tests and document generation

Run the website checks:

```powershell
node --test tests/*.test.js
node --check website/wordpress-theme/assets/site.js
```

PHP CLI and WordPress are not bundled with the project. PHP 8.5.12 `php -l`
passed for all eight theme PHP files. The LocalWP site is available for browser
review, but its database was not reachable through the standalone Windows PHP
CLI; page creation, administrator-only updates and real mail still need an
authenticated WordPress/LocalWP test before production.

Editable HTML for requested reports is generated by:

```powershell
node scripts/generate-deliverables.js
```

To re-render the PDFs, install the free packages listed in
`scripts/requirements-pdf.txt`, set `GAHONSH_HINDI_FONT` to an installed Hindi
TrueType font collection (default Windows path:
`C:\Windows\Fonts\Nirmala.ttc`), and run:

```powershell
python -m pip install -r scripts/requirements-pdf.txt -r scripts/requirements-docx.txt
python scripts/render-pdfs.py
python scripts/create-admission-docx.py
python scripts/check-deliverables.py
```

The numbered `PROJECT_DELIVERY/` structure is prepared from the manifests and
source PDFs. Rebuild the theme archive first, prepare the handover folders, then
rebuild the complete project archive so it includes the numbered delivery:

```powershell
.\scripts\package-delivery.ps1
node scripts/prepare-project-delivery.mjs
.\scripts\package-delivery.ps1
```

Read [the deliverables index](docs/DELIVERABLES-INDEX.md),
[change log](CHANGELOG.md), [license notice](LICENSE), and
[third-party notices](THIRD-PARTY-NOTICES.md) for handover scope.

The full 360-page NCERT NCF-FS document is not included in the project.
If replacing the 12 bundled photo assets, use the optimizer on a folder
containing those 12 `.jfif` originals and review the bilingual alt/caption
catalogue in `website/wordpress-theme/inc/photos.php`:

```powershell
python -m pip install -r scripts/requirements-images.txt
python scripts/optimize-photo-assets.py C:\path\to\authorized-photos
```

## Deployment and cost status

No GitHub remote, production WordPress, hosting account, domain or production
URL was provided. Nothing was pushed or deployed to production. LocalWP is a
development environment, not the public deployment.
WordPress/PHP hosting, domain, email delivery and backup services may have
recurring charges; obtain the school owner’s written approval before purchase.
Never put credentials in this repository or chat.
