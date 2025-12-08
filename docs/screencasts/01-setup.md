# Screencast 01: Claude Code Setup

**Duration:** ~5 minutes
**Difficulty:** Beginner
**Prerequisites:** None (fresh start)

## Overview

This screencast walks through setting up Claude Code for AI-assisted WordPress development, from installation to first command.

## Outline

1. Introduction (0:00 - 0:30)
2. Installing Claude Code (0:30 - 1:30)
3. Project Configuration (1:30 - 3:00)
4. Testing the Setup (3:00 - 4:30)
5. Summary (4:30 - 5:00)

## Script

### Introduction

"Welcome to the first screencast in our AI-assisted development series. Today, I'll show you how to set up Claude Code for WordPress plugin development.

By the end of this video, you'll have:
- Claude Code installed
- Your project configured with MCP servers
- A working AI assistant ready for development

Let's get started."

### Installing Claude Code

[Open terminal]

"First, let's install Claude Code. You'll need Node.js installed - version 18 or higher.

Run this command:"

```bash
npm install -g @anthropic/claude-code
```

"Once installed, verify it works:"

```bash
claude --version
```

"You should see the version number. If you get an error, make sure Node.js is in your PATH."

### Project Configuration

[Navigate to project directory]

"Now let's look at the configuration files in our project.

First, CLAUDE.md - this is your project context file:"

[Open CLAUDE.md]

"This file tells Claude everything about your project - coding standards, architecture, security requirements. The better this file, the better Claude's code.

Next, the .claude directory contains commands and settings:"

[Show .claude folder structure]

"settings.json controls permissions - what commands Claude can run."

[Open settings.json]

"And the commands folder has slash commands like /qa and /security-review."

[Show commands folder]

"Finally, .mcp.json configures MCP servers - these extend Claude's capabilities:"

[Open .mcp.json]

"We have:
- context7 for documentation lookup
- sequential-thinking for complex reasoning
- filesystem for file operations
- memory for persistent context
- playwright for E2E testing
- github for PR operations"

### Testing the Setup

"Let's test everything works. Start Claude Code in the project:"

```bash
cd /path/to/wp-ai-assistant
claude
```

[Claude starts]

"Now try a simple command:"

```
/qa
```

"This runs our QA checks. If you see the command execute, everything is working.

Let's try asking Claude about the project:"

```
What plugins does this WordPress plugin integrate with?
```

"Claude should respond using the context from CLAUDE.md."

### Summary

"That's it! You now have Claude Code set up for AI-assisted development.

Key files to remember:
- CLAUDE.md - project context
- .claude/settings.json - permissions
- .claude/commands/ - slash commands
- .mcp.json - MCP server config

In the next screencast, we'll complete our first AI-assisted task using the 5-phase workflow.

Thanks for watching!"

## Key Takeaways

1. Claude Code installs via npm
2. CLAUDE.md provides project context
3. MCP servers extend AI capabilities
4. Slash commands automate workflows
5. Test setup with /qa command

## Resources

- [Claude Code Documentation](https://docs.anthropic.com/claude-code)
- [MCP Server Registry](https://github.com/modelcontextprotocol/servers)
- Project CLAUDE.md for reference
