# WordPress Plugin Code Review

Perform a thorough code review of the specified files focusing on WordPress best practices.

## Review Areas

### 1. Code Standards
- PSR-12 compliance (with tab indentation)
- WordPress coding standards
- Naming conventions (snake_case for functions, PascalCase for classes)

### 2. Security (Priority)
- Input sanitization
- Output escaping
- Nonce verification
- Capability checks
- SQL injection prevention

### 3. Performance
- Database query efficiency
- Caching usage (transients, object cache)
- Asset loading optimization
- Hook placement efficiency

### 4. WordPress Best Practices
- Proper hook usage (actions/filters)
- Internationalization (i18n) for user-facing strings
- Enqueue scripts/styles correctly
- Use WordPress APIs instead of raw PHP when available

### 5. Architecture
- Service provider pattern adherence
- Dependency injection usage
- Single responsibility principle
- Proper namespace usage

### 6. Documentation
- PHPDoc blocks for classes and methods
- Inline comments for complex logic
- Type hints where appropriate

## Run Commands

```bash
# Run PHPCS
./vendor/bin/phpcs {files}

# Run PHPStan
./vendor/bin/phpstan analyse {files}

# Auto-fix what's possible
./vendor/bin/phpcbf {files}
```

## Output Format

Provide feedback organized by:
1. Critical issues (must fix)
2. Improvements (should fix)
3. Suggestions (nice to have)

Include line numbers and specific recommendations.

$ARGUMENTS
