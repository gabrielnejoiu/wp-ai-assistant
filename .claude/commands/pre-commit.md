# Pre-Commit Check

Run all necessary checks before committing changes.

## Automated Checks

### 1. Code Standards
```bash
make review-before-commit
```

### 2. PHPStan Analysis
```bash
./vendor/bin/phpstan analyse --no-progress
```

### 3. PHP Syntax Validation
```bash
git diff --cached --name-only --diff-filter=ACM | grep '\.php$' | xargs -I{} php -l {}
```

## Manual Verification

### Security Checklist
- [ ] All new user inputs are sanitized
- [ ] All new outputs are escaped
- [ ] Nonces added for new forms/AJAX
- [ ] Capability checks for privileged operations

### Code Quality
- [ ] No debug code (var_dump, print_r, console.log)
- [ ] No hardcoded credentials or API keys
- [ ] Meaningful commit message prepared
- [ ] Related tests updated (if applicable)

### WordPress Standards
- [ ] Text strings are translatable
- [ ] Hooks follow naming convention (sbr_*)
- [ ] No PHP notices/warnings in error log

## Commit Guidelines

Format:
```
Type: Short description (max 50 chars)

Longer description if needed. Explain what and why,
not how (the code shows how).

Fixes #123
```

Types:
- `Add:` New feature
- `Fix:` Bug fix
- `Update:` Enhancement to existing feature
- `Remove:` Removed functionality
- `Refactor:` Code restructuring
- `Docs:` Documentation only
- `Style:` Code style/formatting

## Run Check

Execute all automated checks and report status.

$ARGUMENTS
