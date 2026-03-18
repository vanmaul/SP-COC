# Security Policy

## Supported Versions

| Version | Supported          |
| ------- | ------------------ |
| 1.0.x   | :white_check_mark: |

## Reporting a Vulnerability

If you discover a security vulnerability within OCMS, please send an email to security@example.com. All security vulnerabilities will be promptly addressed.

### Please include:
- Description of the vulnerability
- Steps to reproduce
- Potential impact
- Suggested fix (if any)

### Response Time:
- Initial response: Within 48 hours
- Fix timeline: Based on severity
  - Critical: 1-7 days
  - High: 7-14 days
  - Medium: 14-30 days
  - Low: 30-90 days

## Security Best Practices

### For Developers:
1. Never commit sensitive data (.env files, credentials)
2. Always use parameterized queries (Eloquent ORM)
3. Validate all user inputs
4. Use CSRF protection for forms
5. Keep dependencies up to date
6. Follow Laravel security guidelines

### For Deployment:
1. Use HTTPS in production
2. Set `APP_DEBUG=false` in production
3. Use strong database passwords
4. Regularly backup database
5. Monitor application logs
6. Keep PHP and MySQL updated
7. Use firewall rules
8. Implement rate limiting

### For Users:
1. Use strong passwords (min 8 characters)
2. Don't share credentials
3. Logout after use
4. Report suspicious activities
5. Change password regularly

## Known Security Measures

- ✅ Password hashing (Bcrypt)
- ✅ CSRF protection
- ✅ SQL injection prevention (Eloquent)
- ✅ XSS protection (Blade escaping)
- ✅ Authentication & Authorization (RBAC)
- ✅ Soft deletes (audit trail)
- ✅ Activity logging
- ✅ Input validation
- ✅ Rate limiting (planned)
- ✅ Two-factor authentication (planned)

## Disclosure Policy

- We follow responsible disclosure
- Security fixes released as patches
- Credit given to reporters (if desired)
- Public disclosure after fix released

---

**Contact:** security@example.com  
**PGP Key:** [Link to PGP key]  
**Last Updated:** 2026-02-26
