# Getting Started with AI-Assisted Development

Welcome to the team! This guide will get you up to speed with our AI-assisted development workflow.

## Day 1: Setup

### 1. Install Claude Code

```bash
npm install -g @anthropic/claude-code
claude --version
```

### 2. Clone and Configure

```bash
git clone <repo-url>
cd wp-ai-assistant
```

The project already includes:
- `.claude/` - Commands and settings
- `.mcp.json` - MCP server configuration
- `CLAUDE.md` - Project context

### 3. Verify Setup

```bash
claude
```

Try these commands:
```
/qa                    # Run quality checks
What is this project?  # Test context awareness
```

## Day 2-3: Learn the Workflow

### The 5-Phase Process

Every feature follows this pattern:

```
ANALYZE → PLAN → IMPLEMENT → QA → PR
```

### Watch the Screencasts

1. [Setup](../screencasts/01-setup.md) - How everything works
2. [First Task](../screencasts/02-first-task.md) - Your first AI-assisted task
3. [Workflow](../screencasts/04-workflow.md) - Complete workflow demo

### Practice: Small Task

Pick a small bug or task and work through it:

```
1. Read the ticket/issue
2. Ask Claude to analyze: "Analyze the codebase for [issue]"
3. Ask for a plan: "Create a plan to fix [issue]"
4. Implement with Claude's help
5. Run /qa
6. Fix any issues
7. Submit PR
```

## Week 1: Build Confidence

### Essential Commands

| Command | Purpose |
|---------|---------|
| `/qa [files]` | Quality checks |
| `/security-review [files]` | Security audit |
| `/pre-commit` | Pre-PR validation |
| `/code-review [files]` | Code review simulation |
| `/debug [description]` | Debug assistance |

### Key Prompts

**Starting a task:**
```
I need to implement [feature]. Before we start:
1. Search the codebase for related functionality
2. Identify files that will be affected
3. Find existing patterns to follow
4. List security considerations
```

**Implementation:**
```
Implement [component] following:
1. Existing patterns in [reference file]
2. WordPress security best practices
3. Our coding standards from CLAUDE.md
```

**Self-review:**
```
Review this code as a senior developer.
Focus on security, logic, and WordPress best practices.
Provide blocking and non-blocking feedback.
```

## Week 2-4: Proficiency

### Goals

- [ ] Complete 3+ features using the workflow
- [ ] Achieve first-pass PR approval
- [ ] Contribute to wiki with a learning
- [ ] Help onboard another team member

### Tracking Progress

Use `/metrics` to track your AI-assisted development metrics.

Key metrics to watch:
- PR revision rate (target: <2 cycles)
- First-pass approval rate (target: >80%)
- Time saved per task

## Tips from the Team

### Do's

- **Do** read CLAUDE.md thoroughly
- **Do** run /qa before every PR
- **Do** provide context in prompts
- **Do** iterate on AI output
- **Do** share learnings in wiki

### Don'ts

- **Don't** blindly accept AI code
- **Don't** skip the QA phase
- **Don't** forget security reviews
- **Don't** use vague prompts
- **Don't** work in isolation - ask questions!

## Getting Help

1. Check [Troubleshooting](./troubleshooting.md)
2. Search [FAQ](./faq.md)
3. Ask in team chat
4. Pair with experienced team member

## Next Steps

- Read [Best Practices](./best-practices.md)
- Review [Agent Documentation](../agents/)
- Watch remaining screencasts
- Start your first AI-assisted task!
