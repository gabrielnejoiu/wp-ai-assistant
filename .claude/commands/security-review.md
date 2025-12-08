# WordPress Security Review

Perform a comprehensive security review of the specified files or recent changes.

## Review Checklist

### 1. Input Sanitization
Search for and verify proper sanitization of all user inputs:
- `$_GET`, `$_POST`, `$_REQUEST` variables
- `$_FILES` uploads
- `$_COOKIE` data
- URL parameters

Required sanitization functions:
- `sanitize_text_field()` - plain text
- `absint()` - integers
- `sanitize_email()` - emails
- `wp_kses_post()` - post content HTML
- `sanitize_file_name()` - file names
- `sanitize_url()` - URLs

### 2. Output Escaping
Verify all output is properly escaped:
- `esc_html()` - text in HTML context
- `esc_attr()` - HTML attributes
- `esc_url()` - URLs
- `esc_js()` - inline JavaScript
- `wp_kses()` - allowed HTML

### 3. Nonce Verification
Check that all forms and AJAX handlers:
- Have nonce fields (`wp_nonce_field()`, `wp_create_nonce()`)
- Verify nonces (`wp_verify_nonce()`, `check_admin_referer()`, `check_ajax_referer()`)

### 4. Capability Checks
Verify permission checks before sensitive operations:
- `current_user_can()` with appropriate capability
- `is_admin()` alone is NOT sufficient

### 5. SQL Injection Prevention
Check database queries:
- Use `$wpdb->prepare()` for all queries with variables
- No direct variable concatenation in SQL strings
- Proper use of `%s`, `%d`, `%f` placeholders

### 6. File Operations
Review file handling:
- Path traversal prevention
- File type validation
- Upload directory restrictions

## Instructions

1. Run PHPCS security rules: `./vendor/bin/phpcs --standard=WordPress-Security {file_path}`
2. Search for potentially unsafe patterns
3. Report findings with severity levels (Critical, High, Medium, Low)
4. Suggest specific fixes with code examples

$ARGUMENTS
