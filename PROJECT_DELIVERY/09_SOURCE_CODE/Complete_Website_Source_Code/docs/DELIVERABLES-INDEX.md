# Deliverables index

This index maps the handover to the project requirements. Generated PDFs and
editable HTML sources are maintained from `scripts/generate-deliverables.js`
and `scripts/project-delivery-docs.json`; rebuild with the commands in the
root [README](../README.md).

## Website and source

- Installable theme: `website/gahonsh-play-school-theme.zip`
- Theme source: `website/wordpress-theme/`
- Complete project archive: `GAHONSH-PRESCHOOL-COMPLETE-PROJECT.zip`
- Numbered handover: `PROJECT_DELIVERY/`
- Root notes: [README](../README.md), [changelog](../CHANGELOG.md),
  [license notice](../LICENSE), and [third-party notices](../THIRD-PARTY-NOTICES.md)

## Reports and guides

- Project summary and final Hindi/English reports: `documentation/`
- Technical documentation and bilingual owner guides: `documentation/`
- Official-guidance research and verification notes: `research/` and `docs/`
- QA, bug-fix, security and SEO reports: `quality-assurance/`
- Parent handbooks and admission materials: `parent-resources/`
- Timetables and child-safety materials: `educational-resources/`
- Staff and school-operation worksheets: `educational-resources/`

The generated handover currently contains 22 core PDFs and 15 supplemental
PDFs, along with editable HTML sources where available and an editable
admission DOCX. Counts must be revalidated after each regeneration with
`python scripts/check-deliverables.py`.

## Online admission status

The bilingual online admission form is implemented in the theme but remains
disabled by default. It sends personal information to the configured WordPress
administrator only after the owner has approved the email and retention
practices, a retention/deletion statement is entered in the Customizer, and the
administrator enables the feature. It does not store submission contents in
the WordPress database. Email-provider retention, transport security and actual
delivery depend on deployment and have not been verified. The printable
admission form remains available as the offline alternative.

## Final inventory documents

- [File inventory and missing-list](FILE-INVENTORY-AND-MISSING-LIST.md)
- [Deployment guide](DEPLOYMENT-GUIDE.md)
- [WordPress admin guide](WORDPRESS-ADMIN-GUIDE.md)
- [School registration status](SCHOOL-REGISTRATION-STATUS.md)
- [Responsive test report](RESPONSIVE-TEST-REPORT.md)
- [Accessibility report](ACCESSIBILITY-REPORT.md)
- [Known issues](KNOWN-ISSUES.md)
- [Final delivery checklist](FINAL-DELIVERY-CHECKLIST.md)
- [Security audit](SECURITY-AUDIT.md)
- [SEO audit](SEO-AUDIT.md)
- [Government sources references](GOVERNMENT-SOURCES-REFERENCES.md)

## Verification still required

- School owner confirmation of identity, contact details, operating details,
  school procedures and privacy/retention wording.
- Current written requirements from the competent Khunti district authority.
- Authenticated WordPress page creation and end-to-end admission/email testing
  with synthetic data on an owner-approved staging site.
- Full accessibility, route-by-route responsive, performance and production
  hosting checks.
- GitHub remote, production domain and deployment are not supplied or claimed.
