# AI Development Metrics Tracker

Track and report AI-assisted development metrics for measuring progress toward Transformative level.

## Metrics to Track

### 1. PR Quality Metrics
```bash
# Get recent PRs and their revision counts
gh pr list --state merged --limit 20 --json number,title,reviews,comments
```

Analyze:
- First-pass approval rate (target: >80%)
- Average revision cycles (target: <2)
- Average review comments (target: <5)

### 2. Code Quality Metrics
```bash
# Run static analysis
./vendor/bin/phpcs --report=summary 2>/dev/null || echo "PHPCS not configured"
./vendor/bin/phpstan analyse --error-format=table 2>/dev/null || echo "PHPStan not configured"
```

### 3. AI Workflow Effectiveness

Review recent commits and PRs to assess:
- [ ] Were AI agents used (QA, Security, Review)?
- [ ] Did PRs pass on first submission?
- [ ] What issues were found in human review that AI could have caught?

## Generate Weekly Report

Create a metrics report covering:

### Summary
| Metric | This Week | Target | Status |
|--------|-----------|--------|--------|
| PRs Submitted | X | - | - |
| First-Pass Approvals | X% | >80% | Pass/Fail |
| Avg Revision Cycles | X | <2 | Pass/Fail |
| Security Issues Found | X | 0 | Pass/Fail |
| QA Returns | X% | <10% | Pass/Fail |

### Velocity Assessment
- Estimated velocity multiplier vs baseline
- Time saved through AI assistance
- Areas for improvement

### AI Workflow Gaps
- Issues found in review that AI should have caught
- Prompts that need improvement
- New checks to add to workflow

### Recommendations
1. [Specific improvement 1]
2. [Specific improvement 2]
3. [Specific improvement 3]

## Output

Generate a comprehensive metrics report saved to:
`docs/metrics/weekly-YYYY-MM-DD.md`

$ARGUMENTS
