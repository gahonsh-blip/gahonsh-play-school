# GAHONSH Project File Inventory and Missing-List

Date: 7 December 2026

Final checklist status: 37 generated PDFs plus exact-name aliases and final
Markdown handover documents have been added. Remaining functional items are
owner/runtime/deployment checks, not missing source documents.

## Inventory result

The project folder was checked against the client checklist. Exact filenames and
equivalent deliverables were both considered.

| Deliverable | Actual result | Existing location |
|---|---|---|
| Installable theme ZIP | Present; version 1.3.2 | `website/gahonsh-play-school-theme.zip` |
| Complete project ZIP | Present | `GAHONSH-PRESCHOOL-COMPLETE-PROJECT.zip` |
| Supplied logo | Present | `website/wordpress-theme/assets/brand/gahonsh-logo.png` |
| README | Present | `README.md` |
| Changelog | Present | `CHANGELOG.md` |
| Final QA/handover report | Present | `docs/QA-AND-HANDOVER.md` |
| Hindi admission PDF | Present under equivalent name | `PROJECT_DELIVERY/05_ADMISSION_FORMS/ADMISSION_FORM_HINDI.pdf` |
| English admission PDF | Present under equivalent name | `PROJECT_DELIVERY/05_ADMISSION_FORMS/ADMISSION_FORM_ENGLISH.pdf` |
| Editable admission DOCX | Present | `PROJECT_DELIVERY/05_ADMISSION_FORMS/Editable_Admission_Form.docx` |
| Hindi timetable | Present | `educational-resources/DAILY-ACTIVITY-TIMETABLE-HINDI.pdf` |
| English timetable | Present | `educational-resources/DAILY-ACTIVITY-TIMETABLE-ENGLISH.pdf` |
| Hindi parent handbook | Present | `parent-resources/PARENT-HANDBOOK-HINDI.pdf` |
| English parent handbook | Present | `parent-resources/PARENT-HANDBOOK-ENGLISH.pdf` |
| Government guidelines PDF | Present | `research/GOVERNMENT-GUIDELINES-RESEARCH.pdf` |
| Government source references | Present | `docs/GOVERNMENT-SOURCES.md` |
| Technical documentation | Present | `documentation/WEBSITE-TECHNICAL-DOCUMENTATION.pdf` |
| WordPress admin guide | Present under equivalent name | `documentation/WEBSITE-ADMIN-USER-MANUAL.pdf` |
| Security audit | Present | `quality-assurance/SECURITY-AUDIT-REPORT.pdf` |
| SEO audit | Present | `quality-assurance/SEO-AUDIT-REPORT.pdf` |
| QA/bug-fix report | Present | `quality-assurance/QA-AND-BUG-FIX-REPORT.pdf` |
| Final delivery checklist | Present under equivalent name | `quality-assurance/FINAL-DELIVERY-CHECKLIST.pdf` |
| Pending-items list | Present under equivalent name | `PROJECT_DELIVERY/10_FINAL_DELIVERY/PENDING_ITEMS_AND_KNOWN_LIMITATIONS.pdf` |

## Missing exact filenames
The exact checklist filenames are now created or represented by exact alias
documents. `School-Information-Sheet.pdf`,
`JHARKHAND-PRESCHOOL-GUIDELINES.pdf` and
`NATIONAL-ECCE-GUIDELINES.pdf` are present in their numbered folders.

## Equivalent documents already covering missing items

These are existing deliverables, so exact duplicate files should not be added.

- Installation and WordPress overview: `README.md`
- Technical WordPress work: `documentation/WEBSITE-TECHNICAL-DOCUMENTATION.pdf`
- Administrator work: `documentation/WEBSITE-ADMIN-USER-MANUAL.pdf`
- Government research: `research/GOVERNMENT-GUIDELINES-RESEARCH.pdf`
- Official source links: `docs/GOVERNMENT-SOURCES.md`
- Security: `quality-assurance/SECURITY-AUDIT-REPORT.pdf`
- SEO: `quality-assurance/SEO-AUDIT-REPORT.pdf`
- QA: `quality-assurance/QA-AND-BUG-FIX-REPORT.pdf`
- Checklist: `quality-assurance/FINAL-DELIVERY-CHECKLIST.pdf`
- Known/pending items:
  `PROJECT_DELIVERY/10_FINAL_DELIVERY/PENDING_ITEMS_AND_KNOWN_LIMITATIONS.pdf`

## Genuine owner/verifier gaps

- Theme installation on the supplied LocalWP site: source hash comparison
  was completed for the theme files, but authenticated WordPress admin setup
  and owner review remain required.
- `/admissions/` and the separate `wp_mail` admission submission are disabled
  and have not been end-to-end tested with real mail.
- Contact email delivery has not been end-to-end tested.
- Final mobile/desktop, formal accessibility and saved screenshot review require
  owner-approved staging or production access.
- School name, address, phone, email, fees, hours, admission rules, facilities,
  staff, emergency arrangements and photo-consent records require written
  owner confirmation.
- Jharkhand applicability and current school registration/recognition status
  require written district/competent-authority verification.
- GitHub remote is absent; no push or remote repository was created.
- Production host/domain credentials were not supplied; no deployment or live
  website testing was performed.
