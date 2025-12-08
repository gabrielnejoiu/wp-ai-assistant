# Prompt Templates Library

## Quick Reference

Copy-paste these templates for common tasks.

---

## Analysis Templates

### Codebase Analysis

```
Analyze the codebase for [TOPIC/FEATURE]:
1. What existing code handles this?
2. What patterns are used?
3. What files will be affected?
4. What dependencies exist?
5. What are the risks?

Focus on: [SPECIFIC AREA]
```

### Ticket Analysis

```
Analyze ticket [ID]:

Requirements:
[PASTE TICKET CONTENT]

Clarify:
1. What exactly needs to be built?
2. What are the acceptance criteria?
3. What edge cases exist?
4. What's out of scope?
```

### Impact Analysis

```
Analyze the impact of changing [FILE/FUNCTION]:
1. What code depends on this?
2. What could break?
3. What tests need updating?
4. Is it backward compatible?
5. What's the safest approach?
```

---

## Implementation Templates

### New Feature

```
Implement [FEATURE]:

Context:
- Related code: [FILES]
- Pattern to follow: [REFERENCE]
- Requirements: [LIST]

Include:
- Security measures (sanitization, escaping, nonces)
- Error handling
- PHPDoc documentation
- WordPress best practices

After implementation, review for issues.
```

### New Service Class

```
Create a new service class for [PURPOSE]:

Location: class/Common/Services/[Name]Service.php
Namespace: SmashBalloon\Reviews\Common\Services

Follow pattern from: [EXISTING_SERVICE]

Include:
- Constructor with dependency injection
- register() method for hooks
- Proper error handling
- PHPDoc comments

Then register in ServiceContainer.
```

### New Admin Page

```
Create admin page for [PURPOSE]:

Menu: [PARENT_MENU or top-level]
Capability: [manage_options/etc]
Slug: sbr-[slug]

Include:
- Menu registration
- Page rendering
- Nonce field in form
- Capability check
- Proper asset enqueueing
- Settings save handling

Follow pattern from: class/Common/Admin/[Existing].php
```

### New AJAX Handler

```
Create AJAX handler for [ACTION]:

Action name: sbr_[action_name]
Public: [yes/no]
Capability: [capability]

Request Parameters:
- [param1]: [type] - [validation]
- [param2]: [type] - [validation]

Response Format:
{ success: true, data: { ... } }

Include:
- Nonce verification
- Capability check
- Input sanitization
- Error handling
- JSON response
```

### New REST Endpoint

```
Create REST endpoint for [PURPOSE]:

Route: /sbr/v1/[route]
Methods: [GET/POST/PUT/DELETE]
Permission: [capability]

Parameters:
- [param1]: [type] - [description]

Include:
- Route registration
- Permission callback
- Argument validation
- Sanitization callback
- Response formatting

Follow WP REST API best practices.
```

---

## Review Templates

### Code Review

```
Review this code as a senior developer:

Files: [LIST]
Focus: [SECURITY/PERFORMANCE/QUALITY/ALL]

Check:
1. Security vulnerabilities
2. Logic correctness
3. WordPress best practices
4. Performance implications
5. Code maintainability

Output:
- Must fix (blocking)
- Should fix (non-blocking)
- Nitpicks
- Positive feedback
```

### Security Review

```
Security audit for [FILES]:

Check for:
1. SQL injection (verify prepare())
2. XSS (verify escaping)
3. CSRF (verify nonces)
4. Authorization (verify capabilities)
5. Data exposure

Output:
- Severity: Critical/High/Medium/Low
- Location: file:line
- Issue: description
- Fix: specific code
```

### PR Review

```
Review this PR:

Changes:
[LIST OF CHANGES]

Ticket: [TICKET_ID]

Review for:
1. Does it meet requirements?
2. Any security issues?
3. Any performance concerns?
4. Is it maintainable?
5. Is it tested?

Provide: Approve/Request Changes with reasoning
```

---

## Debugging Templates

### Bug Investigation

```
Debug this issue:

Symptom: [WHAT'S HAPPENING]
Expected: [WHAT SHOULD HAPPEN]
Steps to reproduce:
1. [STEP 1]
2. [STEP 2]
3. [STEP 3]

Environment:
- WordPress: [VERSION]
- PHP: [VERSION]
- Theme: [THEME]

What I've tried:
- [ATTEMPT 1]: [RESULT]

Find the root cause and solution.
```

### AJAX Debug

```
Debug AJAX issue:

Action: sbr_[action]
Request URL: [URL]
Request Data: [DATA]
Response: [RESPONSE/ERROR]

Check:
1. Is action registered?
2. Is nonce valid?
3. Is user authorized?
4. Is handler executing?
5. What's the error?
```

### Hook Debug

```
Debug hook not firing:

Hook: [HOOK_NAME]
Type: [action/filter]
Callback: [FUNCTION]
Priority: [NUMBER]

Check:
1. Is hook name correct?
2. Is callback callable?
3. Is timing correct?
4. Are there conflicts?
5. Is it conditionally loaded?
```

---

## QA Templates

### Full QA

```
QA test [COMPONENT/FEATURE]:

Requirements:
- [REQ 1]
- [REQ 2]

Test:
1. All requirements work
2. Error cases handled
3. Edge cases covered
4. Security verified
5. Performance acceptable

Output:
- Pass/Fail status
- Issues found
- Manual test scenarios
- Edge cases to verify
```

### Regression Test

```
Check for regressions after [CHANGES]:

Changed files:
- [FILE 1]
- [FILE 2]

Verify:
1. No existing functionality broken
2. All related features still work
3. No new errors introduced
4. Performance not degraded

List specific tests to run manually.
```

---

## Documentation Templates

### PHPDoc Class

```
Generate PHPDoc for [CLASS]:

Include:
- Class description
- @since tag
- @package tag
- Method documentation with:
  - @param types and descriptions
  - @return type and description
  - @throws if applicable
```

### Inline Comments

```
Add inline comments to [CODE]:

Comment:
- Complex logic explanation
- Security measure reasoning
- Performance optimization notes
- Edge case handling

Keep comments concise and meaningful.
```

### PR Description

```
Generate PR description:

Ticket: [ID]
Type: [feature/bugfix/refactor]
Changes: [FILES]

Include:
1. Summary (2-3 sentences)
2. Changes list
3. Security considerations
4. Test plan
5. Screenshots (if UI)
```

---

## Refactoring Templates

### Extract Method

```
Extract method from [FILE:LINES]:

Current code:
[CODE BLOCK]

Extract to method named [NAME].
Ensure:
- Single responsibility
- Clear parameters
- Good return type
- PHPDoc
```

### Improve Performance

```
Optimize performance in [FILE/FUNCTION]:

Current issues:
- [ISSUE 1]
- [ISSUE 2]

Improve:
- Query efficiency
- Caching
- Algorithm complexity
- Memory usage

Maintain same functionality.
```

### Modernize Code

```
Modernize [CODE] to use current best practices:

Update to:
- PHP 7.4+ features (typed properties, etc.)
- WordPress 5.0+ APIs
- PSR-12 standards

Keep backward compatible with [MIN_VERSION].
```

---

## Usage Tips

1. **Be Specific**: Replace [PLACEHOLDERS] with actual values
2. **Provide Context**: Include relevant files and patterns
3. **Set Constraints**: Specify what must be maintained
4. **Request Format**: Ask for specific output structure
5. **Iterate**: Refine prompts based on output quality
