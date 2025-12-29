# Security Policy

## Supported Versions

We release patches for security vulnerabilities for the following versions:

| Version | Supported          |
| ------- | ------------------ |
| 1.0.x   | :white_check_mark: |
| < 1.0   | :x:                |

## Reporting a Vulnerability

The INSIA Media ERP development team takes security bugs seriously. We appreciate your efforts to responsibly disclose your findings.

### Where to Report

**DO NOT** create public GitHub issues for security vulnerabilities.

Instead, please report security vulnerabilities to:
- **Email:** security@insiamedia.com
- **Subject Line:** [SECURITY] Brief description of the issue
- **Slack (Internal):** Direct message to @security-team

### What to Include

Please provide the following information:

1. **Type of Issue**
   - SQL Injection
   - XSS (Cross-Site Scripting)
   - CSRF (Cross-Site Request Forgery)
   - Authentication Bypass
   - Authorization Issues
   - File Upload Vulnerabilities
   - Other (please specify)

2. **Component/Location**
   - Specific file(s) affected
   - URL or route where vulnerability exists
   - Module (User Management, HR, Attendance, Payroll, etc.)

3. **Description**
   - Clear description of the vulnerability
   - Potential impact
   - Attack scenario

4. **Steps to Reproduce**
   - Detailed steps to reproduce the issue
   - Proof of Concept (PoC) code if available
   - Screenshots or videos if helpful

5. **Suggested Fix** (Optional)
   - Proposed solution or mitigation
   - Code patches if available

### Response Timeline

- **Initial Response:** Within 48 hours
- **Status Update:** Weekly updates on progress
- **Fix Timeline:** 
  - Critical: Within 7 days
  - High: Within 14 days
  - Medium: Within 30 days
  - Low: Next release cycle

### Disclosure Policy

- We will acknowledge your report within 48 hours
- We will provide an estimated timeline for the fix
- Once fixed, we will notify you before public disclosure
- We follow **Coordinated Disclosure** - we'll work with you on timing
- Credit will be given in CHANGELOG.md (unless you prefer to remain anonymous)

---

## Security Best Practices

### For Developers

#### 1. Authentication & Authorization

```php
// ✅ Good - Use middleware protection
Route::middleware(['auth', 'can:employees.view'])->group(function () {
    Route::get('/employees', [EmployeeController::class, 'index']);
});

// ❌ Bad - No protection
Route::get('/employees', [EmployeeController::class, 'index']);
```

#### 2. Input Validation

```php
// ✅ Good - Validate all input
$validated = $request->validate([
    'email' => 'required|email|max:255',
    'password' => 'required|min:8|confirmed',
]);

// ❌ Bad - No validation
$email = $request->input('email');
$password = $request->input('password');
```

#### 3. Output Escaping

```blade
{{-- ✅ Good - Escaped output --}}
{{ $employee->full_name }}

{{-- ❌ Bad - Raw output (XSS vulnerable) --}}
{!! $employee->full_name !!}
```

#### 4. SQL Injection Prevention

```php
// ✅ Good - Use Eloquent or Query Builder
Employee::where('email', $email)->first();

// ❌ Bad - Raw SQL with concatenation
DB::select("SELECT * FROM employees WHERE email = '$email'");
```

#### 5. CSRF Protection

```blade
{{-- ✅ Good - Include CSRF token --}}
<form method="POST" action="/employees">
    @csrf
    <!-- form fields -->
</form>

{{-- ❌ Bad - No CSRF token --}}
<form method="POST" action="/employees">
    <!-- form fields -->
</form>
```

#### 6. Password Security

```php
// ✅ Good - Hash passwords
use Illuminate\Support\Facades\Hash;

$user->password = Hash::make($request->password);

// ❌ Bad - Plain text password
$user->password = $request->password;
```

#### 7. File Upload Security

```php
// ✅ Good - Validate file type and size
$request->validate([
    'document' => 'required|file|mimes:pdf,doc,docx|max:5120',
]);

// Store in private directory
$path = $request->file('document')->store('documents', 'private');

// ❌ Bad - No validation, public storage
$path = $request->file('document')->store('documents');
```

#### 8. Authorization Checks

```php
// ✅ Good - Check authorization
public function update(Request $request, Employee $employee)
{
    $this->authorize('update', $employee);
    // Update logic
}

// ❌ Bad - No authorization check
public function update(Request $request, Employee $employee)
{
    // Update logic
}
```

### For Administrators

#### 1. Environment Configuration

```env
# ✅ Production settings
APP_ENV=production
APP_DEBUG=false
APP_KEY=<strong-random-key>

# ❌ Development settings in production
APP_ENV=local
APP_DEBUG=true
```

#### 2. Database Security

- Use strong database passwords (minimum 16 characters)
- Create separate database user for application (not root)
- Grant only necessary privileges
- Enable SSL for database connections (production)

```sql
-- ✅ Good - Limited privileges
CREATE USER 'insia_user'@'localhost' IDENTIFIED BY 'strong_password_here';
GRANT SELECT, INSERT, UPDATE, DELETE ON insiamedia_erp.* TO 'insia_user'@'localhost';

-- ❌ Bad - Too many privileges
GRANT ALL PRIVILEGES ON *.* TO 'insia_user'@'%';
```

#### 3. File Permissions

```bash
# ✅ Good
chmod 755 /var/www/insiamedia-erp
chmod 775 /var/www/insiamedia-erp/storage
chmod 775 /var/www/insiamedia-erp/bootstrap/cache

# ❌ Bad - Too permissive
chmod 777 /var/www/insiamedia-erp
```

#### 4. HTTPS Configuration

```nginx
# ✅ Good - Force HTTPS
server {
    listen 80;
    server_name erp.insiamedia.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    # SSL configuration
}
```

#### 5. Regular Updates

```bash
# ✅ Good - Regular dependency updates
composer update --prefer-stable
npm update

# Check for security advisories
composer audit
npm audit
```

---

## Security Checklist

### Application Security

- [x] All routes protected with authentication middleware
- [x] Permission-based access control implemented
- [x] CSRF protection enabled on all forms
- [x] XSS protection (output escaping)
- [x] SQL Injection protection (using Eloquent ORM)
- [x] Password hashing with bcrypt
- [x] File upload validation (type, size)
- [x] Private storage for sensitive documents
- [x] Input validation on all forms
- [x] Error messages don't expose sensitive info

### Production Security

- [ ] APP_DEBUG=false in production
- [ ] APP_ENV=production
- [ ] Strong APP_KEY generated
- [ ] HTTPS enabled with valid SSL certificate
- [ ] Database credentials secured (not default/weak)
- [ ] File permissions set correctly (755/775)
- [ ] Session cookies set to secure (HTTPS only)
- [ ] Rate limiting enabled on login attempts
- [ ] Fail2Ban configured
- [ ] Regular backups enabled and tested
- [ ] Server firewall configured (UFW)
- [ ] Unnecessary services disabled
- [ ] Error logs monitored regularly

### Infrastructure Security

- [ ] Server OS up to date
- [ ] PHP version supported and updated
- [ ] MySQL version supported and updated
- [ ] Nginx/Apache configuration hardened
- [ ] SSH access secured (key-based, no root login)
- [ ] Intrusion detection system (optional)
- [ ] DDoS protection (optional)
- [ ] Web Application Firewall (optional)

---

## Security Headers

Add these headers in Nginx configuration:

```nginx
# Security Headers
add_header X-Frame-Options "SAMEORIGIN";
add_header X-XSS-Protection "1; mode=block";
add_header X-Content-Type-Options "nosniff";
add_header Referrer-Policy "strict-origin-when-cross-origin";
add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;
add_header Content-Security-Policy "default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval' cdn.jsdelivr.net; style-src 'self' 'unsafe-inline' fonts.googleapis.com; font-src 'self' fonts.gstatic.com; img-src 'self' data:;";
```

---

## Vulnerability Scanning

### Tools to Use

1. **PHP Security Checker**
   ```bash
   composer require --dev enlightn/security-checker
   php artisan security-check
   ```

2. **NPM Audit**
   ```bash
   npm audit
   npm audit fix
   ```

3. **OWASP ZAP** (Web Application Scanner)
   - Download from https://www.zaproxy.org/
   - Run automated scan on staging environment

4. **Laravel Security Checker**
   ```bash
   composer require --dev enlightn/enlightn
   php artisan enlightn
   ```

### Regular Scans

- **Weekly:** npm audit, composer audit
- **Monthly:** OWASP ZAP scan on staging
- **Quarterly:** Full penetration testing (if budget allows)

---

## Incident Response

In case of a security breach:

1. **Immediate Actions (within 1 hour)**
   - Isolate affected system
   - Enable maintenance mode: `php artisan down`
   - Preserve logs and evidence
   - Notify security team

2. **Investigation (within 24 hours)**
   - Identify breach scope
   - Determine data compromised
   - Find vulnerability source
   - Document timeline

3. **Containment & Recovery**
   - Apply security patch
   - Reset compromised credentials
   - Restore from backup if needed
   - Deploy fixed version

4. **Post-Incident**
   - Write incident report
   - Notify affected users (if applicable)
   - Update security policies
   - Conduct training if needed

---

## Security Contacts

- **Security Team:** security@insiamedia.com
- **Development Lead:** dev-lead@insiamedia.com
- **IT Operations:** ops@insiamedia.com
- **Emergency Hotline:** +62-xxx-xxxx-xxxx

---

## Acknowledgments

We would like to thank the following security researchers for responsibly disclosing vulnerabilities:

- (List will be updated as issues are reported and fixed)

---

## Additional Resources

- [OWASP Top 10](https://owasp.org/www-project-top-ten/)
- [Laravel Security Best Practices](https://laravel.com/docs/11.x/security)
- [PHP Security Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/PHP_Configuration_Cheat_Sheet.html)
- [Web Security Testing Guide](https://owasp.org/www-project-web-security-testing-guide/)

---

**Last Updated:** January 15, 2024  
**Version:** 1.0
