# Quality Assurance Check

Run comprehensive QA checks on the codebase or specified files.

## Automated Checks

### 1. PHPCS (Code Standards)
```bash
./vendor/bin/phpcs --report=summary
./vendor/bin/phpcs --report=full {files}
```

### 2. PHPStan (Static Analysis)
```bash
./vendor/bin/phpstan analyse --error-format=table
```

### 3. PHP Syntax Check
```bash
find class -name "*.php" -exec php -l {} \;
```

## Manual Review Areas

### Code Quality
- [ ] No hardcoded values that should be configurable
- [ ] Error handling is appropriate
- [ ] Logging for debugging (but no sensitive data)
- [ ] No dead code or commented-out code blocks

### WordPress Compatibility
- [ ] Compatible with PHP 7.4+
- [ ] Compatible with WordPress 5.0+
- [ ] No deprecated function usage
- [ ] Proper text domain usage for translations

### Security Audit
- [ ] All user input sanitized
- [ ] All output escaped
- [ ] Nonces verified for all forms/AJAX
- [ ] Capability checks in place
- [ ] No direct database queries without prepare()

### Performance
- [ ] No N+1 query problems
- [ ] Proper use of caching
- [ ] Assets properly enqueued and minified
- [ ] No blocking operations in hooks

## Output

1. Summary of automated tool results
2. List of issues found with severity
3. Recommendations for fixes
4. Overall code health assessment

$ARGUMENTS
