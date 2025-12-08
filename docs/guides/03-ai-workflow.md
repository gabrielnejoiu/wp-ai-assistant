# AI Development Workflow - From Adaptive to Transformative

## The AI-Assisted Development Process

This guide establishes a systematic workflow for AI-powered development that consistently produces high-quality code with minimal revision.

---

## The 5-Phase Workflow

```
┌─────────────────────────────────────────────────────────────────────┐
│                    AI-ASSISTED DEVELOPMENT FLOW                      │
├─────────────────────────────────────────────────────────────────────┤
│                                                                      │
│  ┌──────────┐   ┌──────────┐   ┌──────────┐   ┌──────────┐   ┌────────┐
│  │ ANALYZE  │──▶│  PLAN    │──▶│ IMPLEMENT│──▶│   QA     │──▶│  PR    │
│  │          │   │          │   │          │   │          │   │        │
│  │ Context  │   │ Strategy │   │ Code     │   │ Validate │   │ Submit │
│  │ Gather   │   │ Design   │   │ Generate │   │ Test     │   │ Review │
│  └──────────┘   └──────────┘   └──────────┘   └──────────┘   └────────┘
│       │              │              │              │              │
│       ▼              ▼              ▼              ▼              ▼
│  AI: Explore    AI: Think     AI: Generate   AI: QA Agent   AI: Review
│  Codebase       Through       Code           Test & Fix     Agent
│                                                                      │
└─────────────────────────────────────────────────────────────────────┘
```

---

## Phase 1: ANALYZE - Context Gathering

**Goal:** Understand the task completely before writing any code.

### AI Prompts for Analysis

```
"I need to implement [feature]. Before we start:
1. Search the codebase for related functionality
2. Identify files that will be affected
3. Find existing patterns we should follow
4. List potential security considerations"
```

### Checklist

- [ ] Understand the user story/ticket requirements
- [ ] Identify affected files and components
- [ ] Review existing related code
- [ ] Note security requirements
- [ ] Identify edge cases

### Example

```
You: "I need to add a new review source integration for Trustpilot.
      Analyze the codebase to understand how integrations are structured."

Claude: [Explores codebase]
- Found integration pattern in class/Common/Integrations/
- Existing integrations: Google, Yelp, Facebook
- Pattern: Each has Provider class + API handler
- Security: OAuth token storage, API key validation
- Files to create: TrustpilotProvider.php, TrustpilotAPI.php
```

---

## Phase 2: PLAN - Strategy Design

**Goal:** Design the implementation before writing code.

### AI Prompts for Planning

```
"Based on the analysis, create an implementation plan:
1. List all files to create/modify
2. Define the order of changes
3. Identify dependencies between changes
4. Note any breaking changes
5. Suggest test scenarios"
```

### Sequential Thinking MCP

The sequential-thinking MCP is critical here:

```
You: "Think through step-by-step how to implement the Trustpilot integration"

Claude (via sequential-thinking):
Step 1: Create TrustpilotProvider class extending BaseProvider
Step 2: Implement OAuth authentication flow
Step 3: Create API handler for fetching reviews
Step 4: Add admin settings fields
Step 5: Register in ServiceContainer
Step 6: Add frontend rendering support
...
```

### Plan Documentation

Create a plan that can be reviewed:

```markdown
## Implementation Plan: Trustpilot Integration

### Files to Create
1. `class/Common/Integrations/Trustpilot/TrustpilotProvider.php`
2. `class/Common/Integrations/Trustpilot/TrustpilotAPI.php`

### Files to Modify
1. `class/Common/ServiceContainer.php` - Register new provider
2. `templates/admin/settings-sources.php` - Add Trustpilot option

### Order of Implementation
1. API handler (no dependencies)
2. Provider class (depends on API)
3. ServiceContainer registration
4. Admin UI
5. Frontend rendering

### Security Considerations
- API key stored encrypted
- Nonce verification on settings save
- Output escaped in templates

### Test Scenarios
- [ ] Connect with valid API key
- [ ] Handle invalid API key gracefully
- [ ] Fetch and display reviews
- [ ] Handle API rate limits
```

---

## Phase 3: IMPLEMENT - Code Generation

**Goal:** Generate high-quality code following the plan.

### Effective Implementation Prompts

```
"Implement [component] following:
1. The plan we created
2. Existing patterns in [reference file]
3. WordPress security best practices
4. PSR-12 + WordPress coding standards

Include:
- Proper error handling
- Input sanitization
- Output escaping
- Nonce verification where needed
- PHPDoc comments"
```

### Iterative Implementation

Don't generate everything at once:

```
1. Generate core functionality
2. Review output
3. Request adjustments
4. Generate next component
5. Repeat
```

### Code Review During Implementation

```
You: "Generate the TrustpilotAPI class"
Claude: [Generates code]

You: "Before we continue, review this code for:
      - Security issues
      - WordPress best practice violations
      - Missing error handling"
Claude: [Reviews and suggests improvements]

You: "Apply those fixes"
Claude: [Updates code]
```

---

## Phase 4: QA - Validate and Test

**Goal:** Catch bugs before human review.

### Automated QA Workflow

```bash
# Run all QA checks
/qa

# Run security-specific review
/security-review class/Common/Integrations/Trustpilot/

# Pre-commit validation
/pre-commit
```

### AI-Powered Testing Prompts

```
"Test the implementation:
1. Run PHPCS and fix any violations
2. Run PHPStan and address warnings
3. Manually review security checklist
4. Identify potential edge cases
5. Suggest manual test scenarios"
```

### QA Agent Workflow

```
You: "Act as a QA engineer. Review the Trustpilot integration for:
      - Functional correctness
      - Security vulnerabilities
      - Edge cases
      - Error handling
      - User experience issues"

Claude (QA Agent mode):
## QA Report: Trustpilot Integration

### Issues Found
1. [HIGH] Missing rate limit handling in API calls
2. [MEDIUM] No user feedback on connection failure
3. [LOW] Typo in error message

### Recommendations
1. Add try-catch with retry logic
2. Display admin notice on failure
3. Fix typo in line 45

### Manual Test Scenarios
- [ ] Connect with expired API key
- [ ] Test with 0 reviews
- [ ] Test with 1000+ reviews
```

### Security-Specific QA

```
You: "/security-review class/Common/Integrations/Trustpilot/"

Claude:
## Security Audit Results

### Sanitization Check
✅ Line 23: sanitize_text_field() on API key
✅ Line 45: absint() on review count
⚠️  Line 67: Missing sanitization on business_id

### Escaping Check
✅ Line 89: esc_html() on review text
✅ Line 92: esc_url() on profile link
⚠️  Line 95: Missing esc_attr() on data attribute

### Nonce Verification
✅ Admin settings form has nonce
✅ AJAX handlers verify nonce

### Recommendations
1. Add sanitize_text_field() to business_id (line 67)
2. Add esc_attr() to data-business-id attribute (line 95)
```

---

## Phase 5: PR - Submit for Review

**Goal:** PRs that pass review with minimal revision.

### Pre-PR Checklist

```
You: "Prepare this implementation for PR:
      1. Ensure all QA checks pass
      2. Write a clear commit message
      3. Generate PR description
      4. List testing instructions"
```

### AI-Generated PR Description

```markdown
## Summary
- Adds Trustpilot as a new review source
- Implements OAuth authentication flow
- Fetches and displays Trustpilot reviews

## Changes
- `class/Common/Integrations/Trustpilot/TrustpilotProvider.php` (new)
- `class/Common/Integrations/Trustpilot/TrustpilotAPI.php` (new)
- `class/Common/ServiceContainer.php` (modified)
- `templates/admin/settings-sources.php` (modified)

## Security Considerations
- API keys stored using WordPress options (encrypted)
- All user input sanitized
- All output properly escaped
- Nonce verification on all forms

## Test Plan
- [ ] Connect Trustpilot account with valid API key
- [ ] Verify reviews display correctly
- [ ] Test with invalid API key (should show error)
- [ ] Test disconnection flow
- [ ] Verify no JavaScript errors in console

## Screenshots
[Attach screenshots of admin settings and frontend display]
```

---

## Workflow Timing

### Feature Development (Example)

| Phase | Time | Activities |
|-------|------|------------|
| Analyze | 5-10 min | Read requirements, explore code |
| Plan | 10-15 min | Design implementation, identify risks |
| Implement | 20-40 min | Generate code iteratively |
| QA | 10-15 min | Run checks, fix issues |
| PR | 5-10 min | Write description, final review |

**Total: 50-90 minutes** vs 2-3 hours without AI

---

## Measuring Success

### Metrics to Track

1. **PR Revision Rate**
   - Target: < 2 revision cycles
   - Measure: Comments requiring code changes

2. **QA Return Rate**
   - Target: < 10% return rate
   - Measure: PRs returned by QA team

3. **Velocity**
   - Target: 2-3x improvement
   - Measure: Story points per sprint

4. **Code Quality**
   - Target: 0 critical issues
   - Measure: PHPCS/PHPStan errors

### Weekly Review

```
Every Friday, review:
- PRs submitted this week
- Revision cycles required
- Issues found in code review
- What could AI have caught?
```

---

## Common Pitfalls to Avoid

### 1. Skipping Analysis Phase
**Problem:** Jumping into implementation without understanding context
**Solution:** Always start with "Analyze the codebase for X"

### 2. Not Validating AI Output
**Problem:** Trusting AI code without review
**Solution:** Always run QA checks, review security manually

### 3. Vague Prompts
**Problem:** "Fix the bug" → unclear output
**Solution:** Provide specific file, line, expected behavior

### 4. Ignoring Patterns
**Problem:** AI creates inconsistent code
**Solution:** Reference existing code in prompts

### 5. Skipping QA Phase
**Problem:** PRs returned for obvious issues
**Solution:** Always run /qa and /security-review before PR

---

## Quick Reference Card

```
┌─────────────────────────────────────────────────┐
│              QUICK WORKFLOW GUIDE               │
├─────────────────────────────────────────────────┤
│ 1. ANALYZE                                      │
│    "Analyze the codebase for [feature]"         │
│    "What files handle [functionality]?"         │
│                                                 │
│ 2. PLAN                                         │
│    "Create implementation plan for [feature]"   │
│    "Think through [problem] step by step"       │
│                                                 │
│ 3. IMPLEMENT                                    │
│    "Implement [component] following [pattern]"  │
│    "Review this code for security issues"       │
│                                                 │
│ 4. QA                                           │
│    /qa                                          │
│    /security-review [path]                      │
│    /pre-commit                                  │
│                                                 │
│ 5. PR                                           │
│    "Generate PR description for these changes"  │
│    "Create commit message for [changes]"        │
└─────────────────────────────────────────────────┘
```

---

## Next Steps

1. Practice this workflow on your next task
2. Set up [agents](../agents/) for specialized QA
3. Customize [workflows](../workflows/) for your team
4. Track metrics and iterate
