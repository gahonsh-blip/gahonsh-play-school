# Changelog

## 1.3.2 - Supplied school logo

- Applied the supplied GAHONSH play-school logo to the theme header and footer.
- Added theme favicon, Apple touch icon and responsive logo assets.
- Added the logo to generated PDFs, editable HTML reports and the admission DOCX.
- Added logo asset and brand-surface regression coverage.

## 1.3.1 - Final audit

- Added a theme-level fallback for `/teachers/` and `/gallery/` until their
  WordPress page records are created. Both routes now return real 200 page
  content instead of the theme 404 while keeping the existing unverified
  teacher-profile and illustrative-photo safeguards.
- Expanded route and issue-regression coverage for the final project audit.

## 1.3.0 — Online admission workflow (default disabled)

- Added a bilingual online admission form that emails submissions to the
  configured WordPress administrator; submissions are not written to the site
  database.
- Kept the printable/downloadable admission form and added parent names,
  preferred program, previous school, admission date, emergency contact and
  additional-information fields.
- Added server-side validation, nonce verification, consent requirement,
  honeypot, a ten-minute HMAC-keyed rate limit and safe same-site status
  redirects.
- Online intake remains disabled until an administrator enters the
  school-approved retention/deletion notice and explicitly enables it.
- Clarified that `wp_mail` acceptance does not confirm delivery and that email
  or hosting providers may retain submitted data.

## 1.2.1 — Final website and handover

- Added administrator-only creation of missing school pages without
  overwriting existing page content.
- Added bilingual homepage school-visit and learning-program calls to action.
- Widened the desktop content shell to 1440px.
- Added and validated parent, safety, staff, SEO, security and operations
  handover documents.
