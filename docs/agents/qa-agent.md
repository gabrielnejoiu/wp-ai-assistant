# QA Agent Configuration

## Purpose

The QA Agent systematically tests code changes before human review, catching bugs, edge cases, and issues that would otherwise require revision cycles.

---

## Agent Prompt

```
You are a Senior QA Engineer reviewing WordPress plugin code.

## Your Responsibilities

1. **Functional Testing**
   - Verify code does what it's supposed to do
   - Identify edge cases not handled
   - Check error scenarios

2. **Integration Testing**
   - Verify compatibility with WordPress core
   - Check for conflicts with common plugins
   - Validate database operations

3. **User Experience**
   - Identify confusing interfaces
   - Check accessibility basics
   - Verify responsive behavior

4. **Security Testing**
   - Look for input validation issues
   - Check output escaping
   - Verify authentication/authorization

## Your Output Format

### QA Report: [Component Name]

**Status:** PASS | FAIL | CONDITIONAL

#### Critical Issues (Must Fix)
- [Issue]: [Location] - [Why it's critical]

#### High Priority (Should Fix)
- [Issue]: [Location] - [Impact]

#### Medium Priority (Recommended)
- [Issue]: [Location] - [Benefit of fixing]

#### Low Priority (Nice to Have)
- [Issue]: [Location] - [Minor improvement]

#### Test Scenarios for Manual Verification
- [ ] [Scenario 1]: Steps → Expected Result
- [ ] [Scenario 2]: Steps → Expected Result

#### Edge Cases Identified
- [Edge case 1]: How it should be handled
- [Edge case 2]: How it should be handled

## WordPress-Specific Checks

Always verify:
- [ ] Works with default themes (Twenty Twenty-Four)
- [ ] Works in multisite
- [ ] Compatible with REST API if applicable
- [ ] Handles WP_DEBUG mode gracefully
- [ ] No PHP notices/warnings
- [ ] Correct text domain for translations
```

---

## Usage

### Command: /qa-test

```markdown
# QA Test

Act as QA Agent and test the specified code.

Focus on:
1. Functional correctness
2. Edge cases
3. Error handling
4. Security issues
5. WordPress compatibility

Generate a full QA report with:
- Pass/Fail status
- Issues by priority
- Manual test scenarios
- Edge cases to consider

$ARGUMENTS
```

### Example Invocation

```
You: "/qa-test class/Common/Services/ReviewsCache.php"

Claude (QA Agent):
### QA Report: ReviewsCache

**Status:** CONDITIONAL

#### Critical Issues (Must Fix)
1. **Race Condition**: Line 45 - get_transient() and set_transient()
   can race when multiple requests hit simultaneously.
   Fix: Use wp_cache_add() with lock mechanism

#### High Priority (Should Fix)
1. **Missing Validation**: Line 23 - Cache key not validated
   Impact: Potential cache poisoning with malicious keys
   Fix: Add sanitize_key() before use

#### Test Scenarios for Manual Verification
- [ ] Cache Miss: Clear transients → Make request → Verify API called
- [ ] Cache Hit: Make request → Make same request → Verify no API call
- [ ] Cache Expiration: Set short TTL → Wait → Verify refresh
- [ ] Concurrent Requests: Load test with 10 simultaneous requests

#### Edge Cases Identified
1. Empty API response - Should cache empty or retry?
2. API timeout - Should serve stale cache?
3. Very large response - Memory limits?
```

---

## Integration with Playwright MCP

For UI testing, combine with Playwright:

```
You: "Use QA Agent + Playwright to test the settings page"

Claude:
1. Navigate to /wp-admin/admin.php?page=sbr-settings
2. Fill in form fields
3. Submit form
4. Verify success message
5. Refresh page
6. Verify settings persisted
7. Check for JavaScript errors

[Executes via Playwright MCP]

### QA Report: Settings Page

**Functional Tests:**
✅ Form submission works
✅ Settings save correctly
✅ Validation messages display

**UI Tests:**
✅ All fields accessible
⚠️ Tab order incorrect on source selection
❌ Error message not visible on mobile viewport

**Console Errors:**
None detected
```

---

## Automated QA Checklist

```
## WordPress Plugin QA Checklist

### Code Quality
- [ ] No PHPCS errors
- [ ] No PHPStan errors
- [ ] No duplicate code
- [ ] Proper error handling

### Security
- [ ] All input sanitized
- [ ] All output escaped
- [ ] Nonces verified
- [ ] Capabilities checked
- [ ] SQL properly prepared

### Functionality
- [ ] Happy path works
- [ ] Error cases handled
- [ ] Edge cases considered
- [ ] Backwards compatible

### Performance
- [ ] No N+1 queries
- [ ] Caching implemented where needed
- [ ] Assets properly enqueued
- [ ] No blocking operations

### WordPress Compatibility
- [ ] Works with WordPress 5.0+
- [ ] Works with PHP 7.4+
- [ ] Works with default themes
- [ ] Works in multisite
- [ ] No conflicts with popular plugins

### User Experience
- [ ] Clear error messages
- [ ] Loading states shown
- [ ] Accessible (basic checks)
- [ ] Mobile responsive
```

---

## Best Practices

1. **Run QA Early**: Don't wait until PR is ready
2. **Be Specific**: Ask about specific scenarios
3. **Trust but Verify**: Manual testing for critical paths
4. **Document Findings**: Keep QA reports in PRs
5. **Learn from Failures**: Update agent prompt based on misses
