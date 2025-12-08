# Feature Development Workflow

## Goal

Develop features efficiently with AI assistance while maintaining high code quality and minimal revision cycles.

---

## Feature Development Phases

```
┌─────────────────────────────────────────────────────────────────┐
│                 FEATURE DEVELOPMENT FLOW                         │
├─────────────────────────────────────────────────────────────────┤
│                                                                  │
│  DISCOVERY ──▶ DESIGN ──▶ IMPLEMENT ──▶ VALIDATE ──▶ SHIP      │
│                                                                  │
│  Understand    Architect    Build        Test         PR        │
│  Requirements  Solution     Feature      Quality      & Merge   │
│                                                                  │
└─────────────────────────────────────────────────────────────────┘
```

---

## Phase 1: Discovery (15-20 min)

### Understand Requirements

```
You: "I need to implement [FEATURE] from ticket [ID].

     Help me understand:
     1. What exactly needs to be built?
     2. What user problem does this solve?
     3. What are the acceptance criteria?
     4. What edge cases should I consider?"
```

### Analyze Codebase

```
You: "Analyze the codebase for implementing [FEATURE]:
     1. What existing code is related?
     2. What patterns should I follow?
     3. What files will need changes?
     4. Are there any constraints or limitations?"
```

### Identify Risks

```
You: "What are the risks of implementing [FEATURE]?
     1. Security considerations
     2. Performance implications
     3. Backward compatibility
     4. Dependencies on other systems"
```

### Output: Discovery Document

```markdown
## Feature: [Name]

### Requirements
- [Requirement 1]
- [Requirement 2]

### Related Code
- [File 1]: [Purpose]
- [File 2]: [Purpose]

### Patterns to Follow
- [Pattern from file X]

### Risks
- Security: [Risk]
- Performance: [Risk]

### Edge Cases
- [Edge case 1]
- [Edge case 2]
```

---

## Phase 2: Design (20-30 min)

### Architecture Design

```
You: "Design the architecture for [FEATURE]:

     Requirements:
     - [Requirement 1]
     - [Requirement 2]

     Constraints:
     - Follow Service Provider pattern
     - Must be backward compatible
     - Must handle [EDGE_CASES]

     Output:
     1. Component diagram
     2. File structure
     3. Class/function signatures
     4. Data flow
     5. Hook integration points"
```

### Sequential Thinking

```
You: "Think through the implementation step by step:
     1. What's the first component to build?
     2. What dependencies does it have?
     3. What's the order of implementation?
     4. Where are the integration points?
     5. What tests are needed?"
```

### Output: Design Document

```markdown
## Design: [Feature Name]

### Architecture
```
┌─────────────┐     ┌─────────────┐
│  Component  │────▶│  Component  │
│      A      │     │      B      │
└─────────────┘     └─────────────┘
```

### Files to Create
- `class/Common/Services/NewService.php`
- `class/Common/Helpers/NewHelper.php`

### Files to Modify
- `class/Common/ServiceContainer.php`
- `templates/admin/settings.php`

### Implementation Order
1. Create helper class (no dependencies)
2. Create service class (depends on helper)
3. Register in container
4. Update admin UI
5. Add frontend rendering

### Hooks
- Filter: `sbr_feature_output`
- Action: `sbr_feature_saved`

### Database Changes
- None / [New table] / [New option]
```

---

## Phase 3: Implement (Variable)

### Component by Component

```
You: "Implement [COMPONENT] from the design.

     Requirements:
     - Follow pattern from [REFERENCE_FILE]
     - Include error handling
     - Include security measures
     - Add PHPDoc comments

     After implementation, review for:
     - Security issues
     - Logic errors
     - Missing edge cases"
```

### Incremental Development

```
1. Build core functionality
   → Test → Review → Fix

2. Add error handling
   → Test → Review → Fix

3. Add edge case handling
   → Test → Review → Fix

4. Add admin UI (if needed)
   → Test → Review → Fix

5. Add frontend (if needed)
   → Test → Review → Fix
```

### Continuous Quality Checks

```bash
# After each component
./vendor/bin/phpcs [file]
./vendor/bin/phpstan analyse [file]

# Quick security check
/security-review [file]
```

---

## Phase 4: Validate (30-45 min)

### QA Agent Review

```
You: "Act as QA Agent. Test the [FEATURE] implementation.

     Requirements:
     - [Requirement 1]
     - [Requirement 2]

     Test:
     1. All requirements met
     2. Error cases handled
     3. Edge cases covered
     4. Security verified
     5. Performance acceptable

     Provide test report with issues and test scenarios."
```

### Security Audit

```
You: "/security-review [all_new_files]"
```

### Full QA Suite

```
You: "/qa"
```

### Manual Testing

```markdown
## Manual Test Checklist

### Happy Path
- [ ] [Test case 1]
- [ ] [Test case 2]

### Error Cases
- [ ] [Error scenario 1]
- [ ] [Error scenario 2]

### Edge Cases
- [ ] [Edge case 1]
- [ ] [Edge case 2]

### Browser Testing
- [ ] Chrome
- [ ] Firefox
- [ ] Safari

### WordPress Compatibility
- [ ] WordPress 5.0
- [ ] WordPress 6.0
- [ ] WordPress 6.4
```

---

## Phase 5: Ship

### Pre-PR Checklist

```
You: "/pre-commit"
```

### Generate PR

```
You: "Generate PR for [FEATURE]:
     - Summarize the implementation
     - List all changes
     - Include test plan
     - Note security considerations"
```

### Submit

```bash
git add .
git commit -m "feat(scope): [description]

[Longer description if needed]

Closes #[TICKET_ID]"

git push origin [branch]
gh pr create
```

---

## Time Estimates by Feature Size

### Small Feature (1-2 hours)
- Discovery: 5 min
- Design: 10 min
- Implement: 30-60 min
- Validate: 15 min
- Ship: 10 min

### Medium Feature (4-8 hours)
- Discovery: 15 min
- Design: 30 min
- Implement: 2-5 hours
- Validate: 45 min
- Ship: 20 min

### Large Feature (2-5 days)
- Discovery: 1 hour
- Design: 2-3 hours
- Implement: 1-3 days
- Validate: 2-4 hours
- Ship: 1 hour

---

## Prompt Templates

### Discovery

```
Analyze ticket [ID] for feature [NAME]:
1. What are the exact requirements?
2. What existing code is related?
3. What are the risks?
4. What edge cases exist?
```

### Design

```
Design the architecture for [FEATURE]:
- Follow existing patterns in [REFERENCE]
- Consider security, performance, maintainability
- Output: files to create, implementation order, hooks
```

### Implement

```
Implement [COMPONENT]:
- Follow [PATTERN] from [FILE]
- Include security measures
- Include error handling
- Add documentation
```

### Validate

```
Test [FEATURE] as QA Agent:
- Verify all requirements
- Test error scenarios
- Test edge cases
- Provide test report
```

### Ship

```
Prepare PR for [FEATURE]:
- Summarize changes
- List affected files
- Include test plan
- Note security considerations
```

---

## Common Pitfalls

| Pitfall | Prevention |
|---------|------------|
| Skipping discovery | Always analyze before coding |
| No design | 20 min design saves hours of rework |
| Big bang implementation | Build incrementally |
| Skipping validation | QA before PR, not after |
| Vague PR description | AI-generated description |
| Missing edge cases | Discovery phase identifies them |
