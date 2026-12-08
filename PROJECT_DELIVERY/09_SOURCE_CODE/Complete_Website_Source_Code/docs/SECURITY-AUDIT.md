# GAHONSH Security Audit

## Source controls observed

- WordPress nonce checks for contact and admission handlers
- Server-side field allowlists and length limits
- Email/phone/date validation
- Honeypot spam field
- HMAC-keyed short-lived request throttling
- Consent checkbox for online admission
- Same-site safe redirects
- No online admission payload stored in WordPress database
- No passwords, API keys or private credentials stored in theme files
- Public downloadable PDF routes are allowlisted

## High-priority release checks

- Verify HTTPS and secure mail transport
- Confirm school-controlled administrator mailbox
- Test production caching, nonce behavior and rate limits
- Configure WordPress administrator MFA
- Configure backups and least-privilege administrator accounts
- Verify e-mail privacy/retention with the hosting and mail providers
- Retest contact/admission handlers with synthetic data

## Release status

Source controls are implemented, but production/staging runtime security
testing is pending. This is not a penetration-test certificate.
