# Feature Branch Workflow

Create a feature branch, make changes, and push with AI-generated commits.

## Usage

```
/feature <branch-name> [base-branch]
```

- `branch-name`: Name for the feature branch (will be prefixed with `feature/` if not already)
- `base-branch`: Branch to base from (default: `main` or `master`)

## Process

### Step 1: Setup Branch

```bash
# Fetch latest
git fetch origin

# Determine base branch
git branch -r | grep -E 'origin/(main|master)$' | head -1

# Create and checkout feature branch
git checkout -b feature/<name> origin/<base>
```

### Step 2: Work on Feature

After branch is created, the developer works on changes...

### Step 3: Commit and Push (when ready)

When changes are ready, analyze and commit:

```bash
# Check what changed
git status
git diff

# Stage changes
git add -A

# Generate commit message based on changes
# (AI analyzes diff and creates appropriate message)

# Commit
git commit -m "<generated message>"

# Push with upstream tracking
git push -u origin HEAD
```

### Step 4: Create PR (optional)

```bash
# Create PR using GitHub CLI
gh pr create --title "<title>" --body "<body>"
```

## Arguments

$ARGUMENTS

## Examples

```
/feature user-auth
→ Creates feature/user-auth from main

/feature fix-scanner develop
→ Creates feature/fix-scanner from develop

/feature feature/new-widget
→ Creates feature/new-widget (prefix already included)
```

## After Feature is Complete

Use `/push` to commit and push changes, or `/pr` to create a pull request.
