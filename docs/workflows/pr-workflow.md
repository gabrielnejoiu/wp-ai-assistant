# AI-Assisted PR Workflow

## Goal

Create PRs that pass code review on the first submission with minimal revision cycles.

---

## The Complete PR Workflow

```
┌─────────────────────────────────────────────────────────────────┐
│                    AI-ASSISTED PR WORKFLOW                       │
├─────────────────────────────────────────────────────────────────┤
│                                                                  │
│  ┌─────────┐   ┌─────────┐   ┌─────────┐   ┌─────────┐         │
│  │ DEVELOP │──▶│  SELF   │──▶│   QA    │──▶│ PREPARE │──▶ PR   │
│  │         │   │ REVIEW  │   │  PASS   │   │   PR    │         │
│  └─────────┘   └─────────┘   └─────────┘   └─────────┘         │
│       │             │             │             │               │
│       ▼             ▼             ▼             ▼               │
│  AI: Coder    AI: Review    AI: QA        AI: Write            │
│  Agent        Agent         Agent         Description          │
│                                                                  │
└─────────────────────────────────────────────────────────────────┘
```

---

## Step 1: Development Phase

### Before Writing Code

```
You: "I'm about to implement [FEATURE] from ticket [ID].
     Before I start:
     1. Analyze the ticket requirements
     2. Identify affected files
     3. Note any security considerations
     4. Suggest implementation approach"
```

### During Development

```
You: "Implement [COMPONENT] following:
     - Existing patterns in [REFERENCE]
     - WordPress security best practices
     - PSR-12 coding standards

     After implementation, immediately review for:
     - Security issues
     - Missing error handling
     - Edge cases"
```

### Code Quality Check (Continuous)

```bash
# Run as you code
./vendor/bin/phpcs --standard=phpcs.xml [file]
./vendor/bin/phpstan analyse [file]
```

---

## Step 2: Self-Review Phase

### AI Code Review

```
You: "Act as a senior code reviewer.
     Review my changes in [FILES].

     Check for:
     1. Security vulnerabilities (critical)
     2. Logic errors
     3. WordPress best practice violations
     4. Performance issues
     5. Code style issues

     Provide blocking and non-blocking feedback."
```

### Apply Feedback

```
You: "Apply the following fixes from the review:
     1. [Fix 1]
     2. [Fix 2]
     3. [Fix 3]

     Then re-review to confirm fixes."
```

### Security Deep Dive

```
You: "/security-review [files]"
```

Fix any security issues before proceeding.

---

## Step 3: QA Phase

### Run Full QA

```
You: "/qa [files]"
```

### QA Agent Review

```
You: "Act as QA Agent. Test my implementation:

     Functional Requirements:
     - [Requirement 1]
     - [Requirement 2]

     Check:
     1. Happy path works
     2. Error cases handled
     3. Edge cases covered
     4. No regressions

     Provide manual test scenarios."
```

### Automated Checks

```bash
# Full test suite
./vendor/bin/phpcs
./vendor/bin/phpstan analyse
php -l [files]

# All must pass before PR
```

---

## Step 4: PR Preparation

### Generate Commit Message

```
You: "Generate a commit message for these changes:
     - Follow conventional commit format
     - Be concise but descriptive
     - Include ticket reference"
```

### Generate PR Description

```
You: "Generate a PR description for my changes.

     Ticket: [TICKET_ID]
     Changes: [FILES_CHANGED]

     Include:
     1. Summary of changes
     2. Security considerations
     3. Test plan
     4. Screenshots (if UI changes)"
```

### PR Description Template

```markdown
## Summary
[1-3 sentences describing what this PR does]

## Ticket
[Link to ticket]

## Changes
- `file1.php`: [What changed]
- `file2.php`: [What changed]

## Security Considerations
- [How security was addressed]
- [Any potential risks and mitigations]

## Test Plan
- [ ] [Test scenario 1]
- [ ] [Test scenario 2]
- [ ] [Test scenario 3]

## Screenshots
[If applicable]

## Checklist
- [ ] Code follows project coding standards
- [ ] All automated tests pass
- [ ] Security review completed
- [ ] Documentation updated (if needed)
```

---

## Step 5: Pre-Submit Verification

### Final Checklist

```
You: "/pre-commit"
```

### Manual Verification

```
Before submitting, verify:
- [ ] All PHPCS errors resolved
- [ ] All PHPStan warnings addressed
- [ ] Security review passed
- [ ] QA checklist complete
- [ ] PR description is clear
- [ ] Commit message is meaningful
```

---

## Post-Submit: Handling Review Feedback

### When You Receive Feedback

```
You: "I received this code review feedback:
     [FEEDBACK]

     For each point:
     1. Acknowledge the issue
     2. Implement the fix
     3. Explain what was changed

     Then verify no regressions."
```

### Learning from Feedback

```
You: "Analyze this code review feedback:
     [FEEDBACK]

     1. What could AI have caught?
     2. What should be added to CLAUDE.md?
     3. What new check should be automated?
     4. How to prevent this in future PRs?"
```

---

## PR Success Metrics

### Track These Metrics

| Metric | Target | How to Measure |
|--------|--------|----------------|
| First-Pass Approval | >80% | PRs approved without changes |
| Revision Cycles | <2 | Average revisions per PR |
| Review Comments | <5 | Average comments per PR |
| Security Issues | 0 | Security issues found in review |
| Merge Time | <2 days | Time from PR open to merge |

### Weekly Review

```
Every Friday:
1. Count PRs submitted
2. Count PRs approved first-pass
3. Note revision reasons
4. Update AI configuration to catch issues
```

---

## Quick Reference

### PR Workflow Commands

```bash
# Step 1: During development
./vendor/bin/phpcs [file]

# Step 2: Self-review
/review [files]
/security-review [files]

# Step 3: QA
/qa [files]

# Step 4: Prepare
/pre-commit

# Step 5: Submit
git add .
git commit -m "feat: [description]"
git push origin [branch]
gh pr create
```

### Prompt Templates

**For Self-Review:**
```
Review my changes in [FILES] as a senior developer.
Focus on security, logic, and WordPress best practices.
Provide blocking and non-blocking feedback.
```

**For PR Description:**
```
Generate PR description for ticket [ID].
Include summary, changes, test plan, and security notes.
```

**For Handling Feedback:**
```
Implement these review fixes: [FEEDBACK]
Verify no regressions after each fix.
```

---

## Common PR Issues and Prevention

| Issue | Prevention |
|-------|------------|
| Missing nonce | /security-review catches this |
| Unescaped output | PHPCS WordPress security rules |
| N+1 queries | /qa performance check |
| Breaking changes | AI regression analysis |
| Missing tests | QA agent test scenarios |
| Unclear description | AI-generated PR description |
