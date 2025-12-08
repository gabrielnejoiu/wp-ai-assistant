# AI Development Metrics

This directory contains weekly and monthly metrics reports for tracking AI-assisted development progress.

## Metrics We Track

### Code Quality Metrics

| Metric | Target | Description |
|--------|--------|-------------|
| PHPCS Errors | 0 | Coding standard violations |
| PHPStan Errors | 0 | Static analysis issues |
| Security Issues | 0 | Vulnerabilities found in review |

### PR Quality Metrics

| Metric | Target | Description |
|--------|--------|-------------|
| First-Pass Approval | >80% | PRs approved without revision |
| Revision Cycles | <2 | Average revisions per PR |
| Review Comments | <5 | Average comments per PR |
| Merge Time | <2 days | Time from PR open to merge |

### Velocity Metrics

| Metric | Target | Description |
|--------|--------|-------------|
| Velocity Multiplier | 2-3x | Compared to baseline |
| Features/Sprint | Track | Number of features shipped |
| Bug Rate | Decreasing | Bugs introduced per feature |

### Team Metrics

| Metric | Target | Description |
|--------|--------|-------------|
| Wiki Contributions | Weekly | Knowledge sharing activity |
| Peer Help Sessions | Track | Collaboration frequency |
| Onboarding Time | <1 week | Time to productive |

## Report Structure

### Weekly Reports

File: `weekly-YYYY-MM-DD.md`

Contents:
- PRs submitted/merged
- Issues found/resolved
- Velocity assessment
- Learnings captured
- Blockers encountered

### Monthly Reports

File: `monthly-YYYY-MM.md`

Contents:
- Aggregate statistics
- Trend analysis
- Goal progress
- Process improvements
- Team achievements

## Generating Reports

Use the `/metrics` command:

```bash
claude
/metrics weekly   # Generate weekly report
/metrics monthly  # Generate monthly report
```

Or generate manually by reviewing:
1. GitHub PR history
2. Code review comments
3. QA return rate
4. Team feedback

## Report Template

```markdown
# [Weekly/Monthly] Metrics Report - [Date]

## Summary

| Metric | Actual | Target | Status |
|--------|--------|--------|--------|
| First-Pass Approval | X% | >80% | Pass/Fail |
| Avg Revision Cycles | X | <2 | Pass/Fail |
| Security Issues | X | 0 | Pass/Fail |
| Velocity Multiplier | Xx | 2-3x | Pass/Fail |

## Highlights

- [Achievement 1]
- [Achievement 2]

## Areas for Improvement

- [Issue 1]: [Action plan]
- [Issue 2]: [Action plan]

## Process Changes

- [Change made and impact]

## Next Period Goals

1. [Goal 1]
2. [Goal 2]
```

## Historical Data

| Period | First-Pass % | Avg Revisions | Velocity |
|--------|--------------|---------------|----------|
| [Date] | [%] | [#] | [x] |

## Using Metrics

### Personal Development

Track your own metrics to:
- Identify strengths
- Find improvement areas
- Measure progress over time

### Team Health

Use aggregate metrics to:
- Spot systemic issues
- Celebrate improvements
- Guide process changes

### Stakeholder Communication

Metrics demonstrate:
- AI investment ROI
- Quality improvements
- Velocity gains
