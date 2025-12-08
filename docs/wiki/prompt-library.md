# Prompt Library

Proven effective prompts for AI-assisted WordPress development.

## Analysis Prompts

### Codebase Analysis

```
I need to implement [FEATURE]. Before we start:
1. Search the codebase for related functionality
2. Identify files that will be affected
3. Find existing patterns we should follow
4. List potential security considerations
5. Note any edge cases to consider
```

### Bug Investigation

```
I'm investigating a bug where [DESCRIPTION].

Please:
1. Search for related code
2. Trace the data flow for [OPERATION]
3. Identify potential causes
4. Suggest investigation steps

Context:
- Error message: [ERROR]
- Steps to reproduce: [STEPS]
- Environment: [ENV DETAILS]
```

### Performance Analysis

```
Analyze [FILE/FUNCTION] for performance issues:
1. Identify any N+1 query patterns
2. Check for unnecessary database calls
3. Find opportunities for caching
4. Note any blocking operations
5. Suggest optimizations
```

## Planning Prompts

### Implementation Planning

```
Based on your analysis, create an implementation plan:
1. List all files to create/modify
2. Define the order of changes
3. Identify dependencies between changes
4. Note any breaking changes
5. Suggest test scenarios

Format as a checklist I can follow.
```

### Architecture Design

```
Design the architecture for [FEATURE]:
1. Identify required components
2. Define interfaces between components
3. Consider extensibility
4. Note security requirements
5. Suggest database schema changes (if any)

Follow WordPress plugin architecture patterns.
```

## Implementation Prompts

### Standard Implementation

```
Implement [COMPONENT] following:
1. The plan we created
2. Existing patterns in [REFERENCE FILE]
3. WordPress security best practices
4. PSR-12 + WordPress coding standards

Include:
- Proper error handling
- Input sanitization
- Output escaping
- Nonce verification where needed
- PHPDoc comments
```

### AJAX Handler

```
Create an AJAX handler for [ACTION] that:
1. Verifies nonce with check_ajax_referer()
2. Checks capabilities with current_user_can()
3. Sanitizes all input
4. Handles errors gracefully
5. Returns proper JSON response

Follow the pattern in [REFERENCE HANDLER].
```

### WordPress Hook

```
Create a WordPress [action/filter] handler for [HOOK]:
1. Follow WordPress coding standards
2. Include proper docblock
3. Add error handling
4. Consider performance (early return if not applicable)

Hook priority: [PRIORITY]
Expected data: [DESCRIPTION]
```

## Review Prompts

### Self-Review

```
Review this code as a senior developer:

Focus on:
1. Security vulnerabilities (critical)
2. Logic errors
3. WordPress best practice violations
4. Performance issues
5. Code style issues

Provide:
- Blocking issues (must fix)
- Non-blocking suggestions (nice to have)
```

### Security Review

```
Perform a security audit on [FILES]:

Check for:
1. SQL injection (missing prepare())
2. XSS (missing escaping)
3. CSRF (missing nonces)
4. Authorization (missing capability checks)
5. Data exposure (sensitive data handling)

For each issue, provide:
- Severity (Critical/High/Medium/Low)
- Location (file:line)
- Proof of concept
- Fix recommendation
```

## Refactoring Prompts

### Code Improvement

```
Refactor [FILE/FUNCTION] to:
1. Improve readability
2. Reduce complexity
3. Follow single responsibility principle
4. Add proper error handling

Maintain:
- All existing functionality
- Backward compatibility
- WordPress coding standards
```

### Pattern Application

```
Refactor [CODE] to use [PATTERN]:

Current implementation: [DESCRIPTION]
Desired pattern: [PATTERN NAME]

Requirements:
- No breaking changes
- Maintain test coverage
- Improve maintainability
```

## Documentation Prompts

### Code Documentation

```
Add documentation to [FILE]:
1. Class-level docblock explaining purpose
2. Method docblocks with @param and @return
3. Inline comments for complex logic only
4. WordPress action/filter documentation

Follow WordPress documentation standards.
```

### PR Description

```
Generate a PR description for these changes:

Ticket: [TICKET_ID]
Changed files: [FILES]

Include:
1. Summary (1-3 sentences)
2. List of changes by file
3. Security considerations
4. Test plan with specific scenarios
5. Any breaking changes
```

## Debugging Prompts

### Systematic Debug

```
Debug this issue: [DESCRIPTION]

Follow this process:
1. Understand: What should happen vs what happens?
2. Reproduce: Exact steps to see the issue
3. Isolate: What variables affect this?
4. Investigate: Trace the data flow
5. Fix: Propose solution
6. Verify: How to confirm fix works

Provide a debug report with findings.
```

### Error Analysis

```
Analyze this error:

[ERROR MESSAGE/STACK TRACE]

Determine:
1. What triggered the error
2. Root cause
3. Potential fixes
4. How to prevent recurrence
```

## Testing Prompts

### Test Scenario Generation

```
Generate test scenarios for [FEATURE]:

Include:
1. Happy path tests
2. Edge cases
3. Error scenarios
4. Security tests
5. Performance considerations

Format as a checklist for manual testing.
```

### QA Checklist

```
Create a QA checklist for [FEATURE]:

Categories:
- Functional correctness
- Security verification
- WordPress compatibility
- Browser/device testing
- Accessibility basics

Include specific things to verify, not generic items.
```

## Tips for Prompt Writing

### Be Specific

Instead of "fix the bug", say:
"Fix the bug in WPAI_Ajax::handle_chat() at line 45 where..."

### Provide Context

Include:
- File names and line numbers
- Error messages
- Expected vs actual behavior
- Environment details

### Reference Patterns

"Follow the pattern in [specific file]" produces more consistent code.

### Iterate

Don't regenerate from scratch. Build on previous output:
"This is good, but please also add..."

### Set Constraints

Be explicit about what NOT to do:
"Don't add extra features or future-proofing. Just solve this specific problem."
