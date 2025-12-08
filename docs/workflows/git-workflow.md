# Git Workflow with AI-Generated Commits

Streamlined git workflow with AI-generated commit messages and PR descriptions.

## Quick Reference

| Task | Claude Code | Shell Script |
|------|-------------|--------------|
| Commit with AI message | `/push` | `git-smart-commit` |
| Commit and push | `/push` | `git-smart-commit --push` |
| Create feature branch | `/feature name` | `git-feature name` |
| Create PR | `/pr` | `git-ai-pr` |
| Preview changes | `/push --dry-run` | `git-smart-commit --dry-run` |

---

## Method 1: Claude Code Commands (Recommended)

### `/push` - Smart Commit and Push

Analyzes your changes and generates a conventional commit message.

```bash
# In Claude Code
/push                    # Commit all changes
/push src/file.php       # Commit specific file
/push --dry-run          # Preview without committing
/push --amend            # Amend last commit
```

**What it does:**
1. Analyzes `git diff` to understand changes
2. Determines commit type (feat, fix, docs, etc.)
3. Identifies scope from changed files
4. Generates descriptive commit message
5. Stages, commits, and optionally pushes

**Example output:**
```
feat(chat): add conversation export functionality

- Add export_conversations() method to WPAI_Ajax
- Add export button to chat widget footer
- Support JSON and CSV export formats

🤖 Generated with Claude Code
Co-Authored-By: Claude <noreply@anthropic.com>
```

### `/feature` - Create Feature Branch

Creates a properly named feature branch from the base.

```bash
/feature user-auth              # Creates feature/user-auth from main
/feature fix-scanner develop    # Creates feature/fix-scanner from develop
```

### `/pr` - Create Pull Request

Commits changes, pushes, and creates a PR with AI-generated description.

```bash
/pr                      # Create PR to main
/pr --draft              # Create as draft
/pr --base develop       # PR to specific branch
/pr --reviewer @user     # Add reviewer
```

---

## Method 2: Shell Scripts

For use outside Claude Code or in CI/CD pipelines.

### Installation

Add scripts to your PATH:

```bash
# Option 1: Symlink to /usr/local/bin
ln -s $(pwd)/bin/git-smart-commit /usr/local/bin/
ln -s $(pwd)/bin/git-feature /usr/local/bin/
ln -s $(pwd)/bin/git-ai-pr /usr/local/bin/

# Option 2: Add bin to PATH
echo 'export PATH="$PATH:/path/to/wp-ai-assistant/bin"' >> ~/.zshrc
source ~/.zshrc
```

### `git-smart-commit`

```bash
git-smart-commit                    # Commit all changes
git-smart-commit src/file.php       # Commit specific file
git-smart-commit --push             # Commit and push
git-smart-commit --dry-run          # Preview message
git-smart-commit --amend            # Amend last commit
```

### `git-feature`

```bash
git-feature user-auth               # Create feature/user-auth
git-feature fix-bug develop         # From develop branch
git-feature --list                  # List feature branches
git-feature --finish                # Merge current feature to base
git-feature --delete branch-name    # Delete feature branch
```

### `git-ai-pr`

```bash
git-ai-pr                           # Create PR
git-ai-pr --draft                   # Create draft PR
git-ai-pr --base develop            # PR to develop
git-ai-pr --reviewer @username      # Add reviewer
git-ai-pr --dry-run                 # Preview without creating
```

---

## Complete Workflow Example

### Starting a New Feature

```bash
# 1. Create feature branch
/feature add-export-feature

# Output:
# Creating branch: feature/add-export-feature
# Based on: origin/main
# Ready to work on: feature/add-export-feature

# 2. Make your changes...
# (edit files, write code)

# 3. Commit and push when ready
/push

# Output:
# Analyzing changes...
# Generated commit message:
# ─────────────────────────────────────────
# feat(admin): add conversation export feature
#
# - Add export_conversations() to WPAI_Ajax
# - Create export button in chat widget
# - Support JSON and CSV formats
#
# 🤖 Generated with Claude Code
# ─────────────────────────────────────────
# Created commit: abc1234
# Pushed to origin/feature/add-export-feature

# 4. Create PR
/pr

# Output:
# PR Title: Add export feature
# Creating PR...
# PR created: https://github.com/user/repo/pull/123
```

### Quick Bug Fix

```bash
# 1. Create fix branch
/feature fix-chat-nonce

# 2. Make fix...

# 3. Commit and push in one go
/push

# 4. Create PR
/pr
```

### Iterative Development

```bash
# Multiple commits on same branch
/push                    # First commit
# ... more changes ...
/push                    # Second commit
# ... more changes ...
/push                    # Third commit

# Then create PR with all commits
/pr
```

---

## Commit Message Format

Generated commits follow the Conventional Commits specification:

```
<type>(<scope>): <description>

[optional body]

🤖 Generated with Claude Code
Co-Authored-By: Claude <noreply@anthropic.com>
```

### Types

| Type | Description |
|------|-------------|
| `feat` | New feature |
| `fix` | Bug fix |
| `docs` | Documentation changes |
| `style` | Formatting, whitespace |
| `refactor` | Code restructuring |
| `perf` | Performance improvement |
| `test` | Adding/updating tests |
| `chore` | Maintenance tasks |

### Scopes

Automatically detected from changed files:
- `core` - includes/ directory
- `admin` - admin/ directory
- `js` - JavaScript files
- `css` - CSS files
- `docs` - Documentation
- `test` - Test files

---

## PR Description Format

Generated PR descriptions include:

```markdown
## Summary
- Bullet points of what the PR does

## Changes
- File-by-file changes

## Type of Change
- [ ] Bug fix
- [x] New feature
- [ ] Breaking change

## Testing
- Steps to test

## Checklist
- [x] Code follows standards
- [ ] Tests added
- [ ] Docs updated

🤖 Generated with Claude Code
```

---

## Tips

### Get Better Commit Messages

1. **Make focused changes**: One feature/fix per commit
2. **Use meaningful file names**: Helps with scope detection
3. **Write clear code**: Comments help AI understand intent

### Preview Before Committing

Always use `--dry-run` first if unsure:

```bash
/push --dry-run
# Review the message
/push  # If it looks good
```

### Amending Commits

To update the last commit (only your own):

```bash
# Make more changes...
/push --amend
```

### Handling Multiple PRs

```bash
# PR 1
/feature feature-a
# work...
/push
/pr

# PR 2 (while PR 1 is in review)
git checkout main
/feature feature-b
# work...
/push
/pr
```

---

## Troubleshooting

### "Not a git repository"

Make sure you're in the project root:
```bash
cd /path/to/wp-ai-assistant
```

### "No changes to commit"

All changes are already committed. Check status:
```bash
git status
```

### "Cannot amend commit by another author"

You can only amend your own commits. Create a new commit instead.

### PR Creation Fails

Ensure GitHub CLI is installed and authenticated:
```bash
gh auth status
gh auth login  # If not authenticated
```

---

## Integration with CI/CD

These scripts can be used in CI/CD pipelines:

```yaml
# GitHub Actions example
- name: Smart Commit
  run: |
    ./bin/git-smart-commit --push

- name: Create PR
  run: |
    ./bin/git-ai-pr --draft
```
