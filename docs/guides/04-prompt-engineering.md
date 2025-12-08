# Prompt Engineering for WordPress Development

## The Art of Effective AI Prompts

The difference between a mediocre AI output and excellent code often comes down to how you phrase your request. This guide provides battle-tested prompt patterns for WordPress development.

---

## Core Principles

### 1. Be Specific, Not Vague

```
❌ BAD: "Fix the bug"

✅ GOOD: "Fix the nonce verification bug in
         class/Common/Admin/AjaxHandler.php:45
         The save_settings AJAX action is missing check_ajax_referer().
         Use the existing pattern from handle_connection() at line 78."
```

### 2. Provide Context

```
❌ BAD: "Add caching"

✅ GOOD: "Add transient caching to the reviews API response in
         class/Common/Services/ReviewsAPI.php

         Context:
         - API responses are ~2KB each
         - We fetch reviews every page load
         - Cache should expire every 6 hours
         - Use existing caching pattern from FeedCache.php"
```

### 3. Reference Existing Code

```
❌ BAD: "Create a new admin page"

✅ GOOD: "Create a new admin page for analytics
         following the exact pattern used in
         class/Common/Admin/SettingsPage.php

         Include:
         - Menu registration in admin_menu hook
         - Capability check for manage_options
         - Enqueue scripts/styles conditionally
         - Nonce field in form"
```

### 4. Specify Output Format

```
❌ BAD: "Review this code"

✅ GOOD: "Review this code and provide:
         1. Security issues (Critical/High/Medium/Low)
         2. WordPress best practice violations
         3. Performance concerns
         4. Specific fix for each issue with code example"
```

---

## Prompt Templates by Task

### Feature Development

```
I need to implement [FEATURE NAME].

Context:
- Purpose: [What the feature does]
- Location: [Where it should be implemented]
- Related code: [Files to reference for patterns]

Requirements:
- [Requirement 1]
- [Requirement 2]
- [Requirement 3]

Constraints:
- Follow WordPress security best practices
- Use existing patterns from [REFERENCE FILE]
- Maintain backward compatibility with [VERSION]

Expected Output:
- PHP classes with full implementation
- PHPDoc comments
- Inline comments for complex logic
```

### Bug Fix

```
Fix the bug in [FILE:LINE].

Current Behavior:
[What currently happens]

Expected Behavior:
[What should happen]

Steps to Reproduce:
1. [Step 1]
2. [Step 2]
3. [Step 3]

Root Cause Analysis:
[If known, explain why the bug occurs]

Additional Context:
- This affects [SCOPE]
- Related to [RELATED FUNCTIONALITY]
- Must not break [DEPENDENCY]
```

### Code Review

```
Review this code for [FILE/COMMIT]:

Review Focus:
1. Security vulnerabilities (XSS, SQL injection, CSRF)
2. WordPress coding standards compliance
3. Performance implications
4. Error handling completeness
5. Edge cases

Output Format:
## Critical Issues
- [Issue]: [Location] - [Fix]

## Improvements
- [Suggestion]: [Location] - [Benefit]

## Questions
- [Clarification needed]

Include severity level and specific code fixes.
```

### Refactoring

```
Refactor [COMPONENT] in [FILE].

Current State:
[Description of current implementation]

Problems:
- [Problem 1]
- [Problem 2]

Goals:
- [Goal 1 - e.g., improve testability]
- [Goal 2 - e.g., reduce complexity]

Constraints:
- Maintain same public API
- Don't break existing functionality
- Keep backward compatibility

Follow the [PATTERN] pattern used in [REFERENCE FILE].
```

### Security Audit

```
Perform a security audit on [FILES/COMPONENT].

Check for:
1. SQL Injection
   - All $wpdb queries use prepare()
   - No direct variable concatenation in SQL

2. XSS (Cross-Site Scripting)
   - All output is escaped (esc_html, esc_attr, esc_url)
   - wp_kses used for HTML output

3. CSRF
   - All forms have nonce fields
   - All handlers verify nonces

4. Authorization
   - current_user_can() checks present
   - Proper capability checks

5. Input Validation
   - All $_GET, $_POST, $_REQUEST sanitized
   - Type validation where needed

Output Format:
## Vulnerability Report

| Severity | Type | Location | Issue | Fix |
|----------|------|----------|-------|-----|
| CRITICAL | SQLi | file:42 | ... | ... |

Include specific code fixes for each issue.
```

### Documentation Generation

```
Generate documentation for [CLASS/FUNCTION].

Include:
1. Purpose and overview
2. Parameters (with types and descriptions)
3. Return value
4. Usage examples
5. Related functions/classes
6. Changelog/version info

Format: PHPDoc standard

Example:
/**
 * [Brief description]
 *
 * [Longer description if needed]
 *
 * @since [VERSION]
 * @param [type] $[name] [description]
 * @return [type] [description]
 * @throws [Exception] [when]
 */
```

---

## WordPress-Specific Prompts

### Hook Implementation

```
Create a [filter/action] hook for [PURPOSE].

Hook Name: sbr_[hook_name]
Location: [FILE:LINE]

Hook Parameters:
- $[param1]: [type] - [description]
- $[param2]: [type] - [description]

Default Behavior:
[What happens if no callback is registered]

Example Callback:
[Provide example of how to use the hook]

Follow naming convention: sbr_{component}_{action}
```

### Admin Settings Field

```
Add a new settings field for [SETTING NAME].

Field Type: [text/select/checkbox/etc.]
Section: [Which settings section]
Capability: [Required capability]

Validation:
- [Validation rule 1]
- [Validation rule 2]

Sanitization:
- Use [sanitize_function]

Storage:
- Option name: sbr_[option_name]
- Default value: [DEFAULT]

Include:
- Field registration
- Render callback
- Sanitization callback
- JavaScript validation (if needed)

Follow pattern in [REFERENCE_FILE].
```

### AJAX Handler

```
Create an AJAX handler for [ACTION].

Action Name: sbr_[action_name]
Logged-in Only: [yes/no]
Capability Required: [capability]

Request Parameters:
- [param1]: [type] - [validation]
- [param2]: [type] - [validation]

Response Format:
{
  "success": true,
  "data": { ... }
}

Include:
- wp_ajax_{action} hook registration
- Nonce verification with check_ajax_referer()
- Capability check with current_user_can()
- Input sanitization
- Error handling
- Success response

Follow pattern in class/Common/Admin/AjaxHandler.php
```

### Database Query

```
Create a database query for [PURPOSE].

Query Type: [SELECT/INSERT/UPDATE/DELETE]
Table: $wpdb->[table]

Parameters:
- $[param1]: [type] - [description]

Security Requirements:
- Use $wpdb->prepare() for all variables
- Use correct placeholders (%s, %d, %f)
- No direct variable concatenation

Return:
- [What the query returns]
- [Error handling behavior]

Example:
$results = $wpdb->get_results(
    $wpdb->prepare(
        "SELECT * FROM {$wpdb->posts} WHERE ID = %d",
        $post_id
    )
);
```

---

## Prompt Chaining

For complex tasks, chain prompts together:

### Chain 1: Analysis → Plan → Implementation

```
Prompt 1: "Analyze the codebase for how [FEATURE] is currently implemented"
[Wait for response]

Prompt 2: "Based on this analysis, create a plan to add [NEW CAPABILITY]"
[Wait for response]

Prompt 3: "Implement step 1 of the plan: [SPECIFIC COMPONENT]"
[Wait for response]

Prompt 4: "Review the implementation for security issues"
[Wait for response]

Prompt 5: "Apply fixes and implement step 2"
[Continue...]
```

### Chain 2: Bug Investigation

```
Prompt 1: "Find all occurrences of [PATTERN] in the codebase"
[Wait for response]

Prompt 2: "Which of these could cause [SYMPTOM]?"
[Wait for response]

Prompt 3: "Trace the data flow from [INPUT] to [OUTPUT]"
[Wait for response]

Prompt 4: "Generate a fix for the root cause"
[Wait for response]

Prompt 5: "What tests should we add to prevent regression?"
```

---

## Anti-Patterns to Avoid

### 1. The Kitchen Sink Prompt

```
❌ BAD: "Create a complete user authentication system with registration,
        login, password reset, social login, 2FA, session management,
        role-based access control, and API token authentication"
```

Break into smaller, focused prompts.

### 2. The Mind Reader Prompt

```
❌ BAD: "Make it better"
```

Specify what "better" means: faster, more secure, more readable, etc.

### 3. The History Ignorer

```
❌ BAD: [After discussing implementation]
        "Now add the feature we talked about"
```

✅ GOOD: "Implement the caching feature as planned: use transients with
         6-hour expiration in ReviewsAPI.php"

### 4. The Copy-Paste Trap

```
❌ BAD: "Generate code" → Copy → Paste → Done
```

✅ GOOD: "Generate code" → Review → Test → Adjust → Integrate

### 5. The Missing Context

```
❌ BAD: "Why isn't this working?"
```

✅ GOOD: "The save_settings AJAX returns 403.
         - Nonce is present in request (verified in Network tab)
         - User has manage_options capability (verified)
         - Error occurs at line 45 of AjaxHandler.php
         - check_ajax_referer() is called but fails

         What could cause nonce verification to fail?"

---

## Power Prompts

### The Comprehensive Feature Prompt

```
I need to implement [FEATURE] for WordPress.

## Background
[Why this feature is needed]

## Requirements
- Functional: [What it should do]
- Security: [Security requirements]
- Performance: [Performance requirements]
- UX: [User experience requirements]

## Constraints
- Must work with WordPress [VERSION]+
- Must work with PHP [VERSION]+
- Must follow patterns in [REFERENCE]
- Must be backward compatible with [EXISTING]

## Files to Create/Modify
- Create: [NEW_FILE_1]
- Create: [NEW_FILE_2]
- Modify: [EXISTING_FILE]

## Implementation Order
1. [First step]
2. [Second step]
3. [Third step]

## Testing Criteria
- [ ] [Test case 1]
- [ ] [Test case 2]
- [ ] [Test case 3]

Let's start with [FIRST_COMPONENT].
```

### The Debugging Deep Dive

```
Debug this issue:

## Symptom
[What the user experiences]

## Expected Behavior
[What should happen]

## Actual Behavior
[What actually happens]

## Environment
- WordPress: [VERSION]
- PHP: [VERSION]
- Theme: [THEME]
- Other plugins: [PLUGINS]

## Steps to Reproduce
1. [Step 1]
2. [Step 2]
3. [Step 3]

## What I've Tried
- [Attempt 1]: [Result]
- [Attempt 2]: [Result]

## Relevant Code
[CODE SNIPPET]

## Error Messages
[ERRORS]

## Questions
1. What is the root cause?
2. What's the fix?
3. How do we prevent this in the future?
```

---

## Quick Reference: Prompt Modifiers

Add these to any prompt to improve output:

| Modifier | Effect |
|----------|--------|
| "Follow the pattern in [FILE]" | Ensures consistency |
| "Include error handling for [CASES]" | Better robustness |
| "Add PHPDoc comments" | Documentation |
| "Ensure WordPress security best practices" | Security focus |
| "Optimize for performance" | Performance focus |
| "Make it testable" | Better architecture |
| "Keep it simple" | Avoids over-engineering |
| "Explain your reasoning" | Understanding decisions |

---

## Next Steps

1. Practice with the templates
2. Build your own prompt library
3. Track which prompts produce best results
4. Iterate and improve
