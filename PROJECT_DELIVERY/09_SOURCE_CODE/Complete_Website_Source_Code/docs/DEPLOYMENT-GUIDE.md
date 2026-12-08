# GAHONSH Deployment Guide

## 1. Preconditions

- A supported WordPress host with HTTPS.
- PHP, database, file backup and WordPress backup access.
- A school-controlled administrator e-mail address.
- Written approval of school details and privacy wording.
- Domain and DNS access.

## 2. Install

1. Upload `website/gahonsh-play-school-theme.zip` in WordPress:
   **Appearance > Themes > Add New > Upload Theme**.
2. Activate the GAHONSH theme.
3. The theme creates missing core pages automatically; it does not overwrite
   existing page content.
4. Set **Home** in **Settings > Reading** if required.
5. Confirm WordPress site title and permalink settings.

## 3. Configure

- Set a school-controlled administrator e-mail in WordPress General Settings.
- Review every public page for owner-confirmed names, contact details, fees,
  operating hours and facilities.
- Keep the online admission form disabled until HTTPS, owner approval,
  retention wording and mail delivery are verified.
- Configure WhatsApp only after confirming an active school-controlled number.
- Review the supplied logo in Header/Footer and WordPress media settings.

## 4. Staging verification

Use synthetic data only:

- Activate every Hindi/English route.
- Test header navigation and language switching.
- Test timetable printing/download and admission PDF download.
- Test admission/parent e-mail with synthetic values.
- Verify `/teachers/` and `/gallery/`.
- Test the homepage carousel, mobile menu and print form.
- Check sitemap and robots settings.

## 5. Production launch

Only proceed after:

- Current district/school details are confirmed in writing.
- HTTPS is active.
- Admission and enquiry mail are received by the school inbox.
- Backups, administrator MFA and update procedures are active.
- Mobile, desktop, search and security checks pass.

Do not claim that this is deployed or publicly live until the production URL
and host checks are available.
