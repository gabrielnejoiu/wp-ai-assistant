# Smart Push - AI-Generated Commits

Automatically generate commit messages and push changes to the current branch.

## Process

### Step 1: Analyze Changes

Run these commands to understand what changed:

```bash
# Get current branch
git branch --show-current

# Check for uncommitted changes
git status --porcelain

# Get staged changes (if any)
git diff --cached --stat

# Get unstaged changes
git diff --stat

# Get detailed diff for commit message generation
git diff
git diff --cached
```

### Step 2: Generate Commit Message

Based on the changes, generate a commit message following this format:

**Conventional Commit Format:**
```
<type>(<scope>): <short description>

<detailed description of what changed and why>

🤖 Generated with [Claude Code](https://claude.com/claude-code)

Co-Authored-By: Claude <noreply@anthropic.com>
```

**Types:**
- `feat`: New feature
- `fix`: Bug fix
- `docs`: Documentation only
- `style`: Formatting, missing semicolons, etc.
- `refactor`: Code change that neither fixes a bug nor adds a feature
- `perf`: Performance improvement
- `test`: Adding tests
- `chore`: Maintenance tasks

**Scope:** The component/area affected (e.g., `chat`, `scanner`, `ajax`, `admin`)

### Step 3: Stage and Commit

```bash
# Stage all changes (or specific files if requested)
git add -A

# Create commit with generated message
git commit -m "<generated message>"
```

### Step 4: Push

```bash
# Push to remote (create upstream if needed)
git push -u origin HEAD
```

## Output

After completion, report:
1. Branch name
2. Files changed
3. Commit hash
4. Commit message used
5. Push status

## Arguments

$ARGUMENTS

- If no arguments: commit all changes
- If file paths provided: only commit those files
- If `--amend`: amend the last commit (only if it's yours)
- If `--dry-run`: show what would be committed without doing it
