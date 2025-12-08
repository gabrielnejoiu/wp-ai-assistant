# Create Pull Request with AI-Generated Description

Commit all changes, push, and create a PR with AI-generated title and description.

## Process

### Step 1: Ensure Changes are Committed

```bash
# Check for uncommitted changes
git status --porcelain
```

If there are uncommitted changes, first run the commit process:
- Stage all changes
- Generate commit message from diff
- Commit

### Step 2: Gather PR Information

```bash
# Get current branch
git branch --show-current

# Get base branch (usually main/master)
git remote show origin | grep 'HEAD branch' | cut -d' ' -f5

# Get all commits on this branch vs base
git log origin/main..HEAD --oneline

# Get full diff vs base
git diff origin/main...HEAD --stat
```

### Step 3: Generate PR Content

Based on the commits and changes, generate:

**PR Title:** Clear, concise description of the feature/fix
- Format: `<type>: <description>` or descriptive title
- Examples:
  - "Add conversation export feature"
  - "Fix chat widget not appearing on settings page"
  - "Refactor site scanner for better performance"

**PR Body:**
```markdown
## Summary
<1-3 bullet points describing what this PR does>

## Changes
<List of significant changes by file/component>

## Type of Change
- [ ] Bug fix (non-breaking change that fixes an issue)
- [ ] New feature (non-breaking change that adds functionality)
- [ ] Breaking change (fix or feature that would cause existing functionality to change)
- [ ] Documentation update

## Testing
<How to test these changes>

## Screenshots (if applicable)
<Add screenshots for UI changes>

## Checklist
- [ ] My code follows the project's coding standards
- [ ] I have run `/qa` and `/security-review`
- [ ] I have added tests that prove my fix/feature works
- [ ] New and existing tests pass locally

---
🤖 Generated with [Claude Code](https://claude.com/claude-code)
```

### Step 4: Push and Create PR

```bash
# Ensure branch is pushed
git push -u origin HEAD

# Create PR
gh pr create --title "<title>" --body "<body>"
```

### Step 5: Output

Report:
1. PR URL
2. PR title
3. Files changed
4. Commits included

## Arguments

$ARGUMENTS

- `--draft`: Create as draft PR
- `--base <branch>`: Specify base branch
- `--reviewer <user>`: Add reviewer
