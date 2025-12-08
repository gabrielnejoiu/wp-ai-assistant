# Claude Code Setup - Complete Configuration Guide

## Overview

Claude Code is Anthropic's official CLI tool for AI-assisted development. This guide covers the complete setup optimized for WordPress plugin development.

---

## Installation

### Prerequisites
- Node.js 18+
- npm or yarn
- Git

### Install Claude Code
```bash
# Install globally
npm install -g @anthropic-ai/claude-code

# Verify installation
claude --version

# Login (first time)
claude auth login
```

---

## Project Configuration Structure

```
sb-reviews/
├── CLAUDE.md              # Project context (auto-loaded)
├── .claude/
│   ├── settings.json      # MCP servers, permissions
│   └── commands/          # Custom slash commands
│       ├── qa.md
│       ├── security-review.md
│       ├── code-review.md
│       ├── pre-commit.md
│       ├── new-service.md
│       ├── wp-docs.md
│       └── debug.md
└── wp-ai-assistant/       # This documentation
```

---

## CLAUDE.md - Project Context File

The `CLAUDE.md` file is automatically read by Claude Code when you start a session. It provides:

### What to Include

1. **Project Overview**
   - What the project does
   - Tech stack
   - Key dependencies

2. **Architecture**
   - Design patterns used
   - Directory structure
   - Important files

3. **Coding Standards**
   - Style guide (PSR-12, WordPress)
   - Naming conventions
   - Security requirements

4. **Development Workflow**
   - Build commands
   - Test commands
   - Deployment process

5. **Common Patterns**
   - How to add new features
   - How to write tests
   - How to handle errors

### Example Structure

```markdown
# Project Name

## Overview
Brief description...

## Architecture
- Design pattern: Service Provider
- Namespace: SmashBalloon\Reviews\

## Directory Structure
```
src/
├── Services/
├── Controllers/
└── Models/
```

## Security Requirements
- Always sanitize input
- Always escape output
- Always verify nonces

## Commands
- `make build` - Build project
- `make test` - Run tests
```

---

## settings.json - Configuration

Location: `.claude/settings.json`

### Complete Configuration

```json
{
  "$schema": "https://claude.ai/schemas/claude-code-settings.json",

  "permissions": {
    "allow": [
      "Bash(composer *)",
      "Bash(make *)",
      "Bash(./vendor/bin/phpcs*)",
      "Bash(./vendor/bin/phpcbf*)",
      "Bash(./vendor/bin/phpstan*)",
      "Bash(npm *)",
      "Bash(git *)",
      "Bash(wp *)",
      "Bash(php -l *)",
      "Read",
      "Write",
      "Edit"
    ],
    "deny": [
      "Bash(rm -rf /)",
      "Bash(sudo *)",
      "Bash(* > /etc/*)",
      "Bash(*DROP TABLE*)",
      "Bash(*DELETE FROM*)"
    ]
  },

  "mcpServers": {
    "context7": {
      "command": "npx",
      "args": ["-y", "@upstash/context7-mcp@latest"],
      "description": "Documentation lookup"
    },
    "sequential-thinking": {
      "command": "npx",
      "args": ["-y", "@modelcontextprotocol/server-sequential-thinking"],
      "description": "Enhanced reasoning"
    },
    "filesystem": {
      "command": "npx",
      "args": ["-y", "@modelcontextprotocol/server-filesystem", "/path/to/project"],
      "description": "File operations"
    },
    "memory": {
      "command": "npx",
      "args": ["-y", "@modelcontextprotocol/server-memory"],
      "description": "Persistent context"
    }
  }
}
```

### Permission Patterns

```json
{
  "permissions": {
    "allow": [
      // Exact command
      "Bash(npm install)",

      // Wildcard suffix
      "Bash(git *)",

      // Wildcard prefix
      "Bash(*test*)",

      // Tool type
      "Read",
      "Write",
      "Edit"
    ],
    "deny": [
      // Block dangerous commands
      "Bash(rm -rf *)",
      "Bash(sudo *)"
    ]
  }
}
```

---

## Custom Slash Commands

### Creating Commands

Location: `.claude/commands/command-name.md`

### Command Structure

```markdown
# Command Title

Description of what this command does.

## Steps
1. First step
2. Second step

## Commands to Run
```bash
./vendor/bin/phpcs
```

## Output Format
How results should be presented.

$ARGUMENTS
```

The `$ARGUMENTS` placeholder is replaced with whatever the user types after the command.

### Example: QA Command

File: `.claude/commands/qa.md`

```markdown
# Quality Assurance Check

Run comprehensive QA checks.

## Automated Checks

### PHPCS
```bash
./vendor/bin/phpcs --report=summary
```

### PHPStan
```bash
./vendor/bin/phpstan analyse
```

## Manual Review
- [ ] No hardcoded values
- [ ] Error handling appropriate
- [ ] No debug code

$ARGUMENTS
```

### Using Commands

```bash
# In Claude Code session:
/qa                          # Run QA on whole project
/qa class/Services/Cache.php # Run QA on specific file
/security-review             # Run security audit
/pre-commit                  # Pre-commit checks
```

---

## Claude Code Features

### Slash Commands (Built-in)

| Command | Description |
|---------|-------------|
| `/help` | Show help |
| `/clear` | Clear conversation |
| `/compact` | Compact conversation history |
| `/config` | View/edit configuration |
| `/cost` | Show token usage and cost |
| `/doctor` | Diagnose issues |
| `/init` | Initialize project config |
| `/memory` | Manage memory |
| `/mcp` | MCP server status |
| `/review` | Code review mode |

### Keyboard Shortcuts

| Shortcut | Action |
|----------|--------|
| `Ctrl+C` | Cancel current operation |
| `Ctrl+D` | Exit Claude Code |
| `Tab` | Autocomplete |
| `↑/↓` | Navigate history |

### Special Syntax

```bash
# Reference a file
@filename.php

# Reference multiple files
@file1.php @file2.php

# Reference a directory
@src/

# Reference git diff
@git:diff

# Reference recent commits
@git:log
```

---

## Session Management

### Starting a Session

```bash
# Start in current directory
claude

# Start in specific directory
claude --cwd /path/to/project

# Start with specific model
claude --model claude-3-opus

# Start in review mode
claude --review
```

### Session Context

Claude Code maintains context throughout a session:
- Files you've read
- Changes you've made
- Decisions discussed
- Errors encountered

### Resuming Work

```bash
# Continue previous session
claude --continue

# Start fresh
claude --no-continue
```

---

## Optimizing Claude Code

### 1. Provide Clear Context

```
# Instead of:
"Fix the bug"

# Say:
"Fix the nonce verification bug in class/Common/Admin/AjaxHandler.php:45
where the nonce check is missing for the save_settings action"
```

### 2. Use Structured Requests

```
# Structure your requests:
Task: [What you want to do]
Context: [Relevant background]
Constraints: [Limitations or requirements]
Expected Output: [What you expect to receive]
```

### 3. Leverage CLAUDE.md

Update `CLAUDE.md` with:
- Recent architectural decisions
- Current sprint focus
- Known issues to avoid
- Team conventions

### 4. Use Commands Effectively

```bash
# Before starting work
/qa                    # Know current state

# During development
@filename.php          # Reference files
/wp-docs function_name # Look up docs

# Before committing
/pre-commit            # Full validation
/security-review       # Security check
```

---

## Team Configuration

### Shared vs Local Settings

**Commit to Git (shared):**
- `CLAUDE.md`
- `.claude/commands/*.md`
- `.claude/settings.json` (without API keys)

**Keep Local:**
- API keys (use environment variables)
- Personal preferences
- Local path configurations

### Team Onboarding

```bash
# New team member setup:
1. Clone repo
2. Run: claude
3. Claude Code loads CLAUDE.md and .claude/ automatically
4. Ready to work with shared configuration
```

---

## Troubleshooting

### Claude Code Won't Start

```bash
# Check Node.js version
node --version  # Need 18+

# Reinstall
npm uninstall -g @anthropic-ai/claude-code
npm install -g @anthropic-ai/claude-code

# Check auth
claude auth status
```

### MCP Server Issues

```bash
# Check server status
/mcp

# Restart servers
/mcp restart

# Check specific server
/mcp status context7
```

### Slow Performance

1. Reduce number of MCP servers
2. Clear conversation history: `/clear`
3. Compact context: `/compact`
4. Check file sizes being processed

### Commands Not Working

```bash
# Verify command file exists
ls .claude/commands/

# Check command syntax
cat .claude/commands/qa.md

# Ensure proper $ARGUMENTS placeholder
```

---

## Next Steps

1. Read [03-ai-workflow.md](./03-ai-workflow.md) for development processes
2. Set up your [agents](../agents/) for specialized tasks
3. Practice [workflows](../workflows/) until automatic
