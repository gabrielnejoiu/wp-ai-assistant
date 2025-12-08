# Frequently Asked Questions

## General Questions

### What is AI-assisted development?

AI-assisted development uses AI tools (like Claude Code) to help write, review, and improve code. The AI handles routine tasks while humans focus on architecture, design decisions, and verification.

### Will AI replace developers?

No. AI is a tool that amplifies developer productivity. You still need:
- Architectural decisions
- Security verification
- Business logic understanding
- Code review and approval
- Testing and validation

The goal is 2-3x velocity, not replacement.

### How accurate is AI-generated code?

Accuracy varies by task:
- **Boilerplate/patterns**: Very accurate (90%+)
- **Business logic**: Good but needs review (70-80%)
- **Security-sensitive code**: Always verify manually
- **Complex algorithms**: May need iteration

Always run QA checks and review code before committing.

## Workflow Questions

### When should I use AI assistance?

**Good candidates:**
- Implementing standard patterns
- Writing boilerplate code
- Code reviews and QA
- Documentation
- Debugging
- Refactoring

**Human-first tasks:**
- Architecture decisions
- Security-critical code
- Performance optimization
- Complex business logic

### How much context should I provide?

More context = better results. Include:
- What you're trying to accomplish
- Relevant file names and line numbers
- Constraints and requirements
- Examples of desired patterns
- Security requirements

### Should I always use the 5-phase workflow?

For non-trivial tasks, yes. For simple changes (typo fix, config change), you can skip to implementation.

Rule of thumb: If it touches more than 2-3 files, use the full workflow.

## Tool Questions

### What MCP servers do we use?

| Server | Purpose |
|--------|---------|
| context7 | Documentation lookup |
| sequential-thinking | Complex reasoning |
| filesystem | File operations |
| memory | Session context |
| playwright | E2E testing |
| github | PR operations |

### What's the difference between slash commands and prompts?

**Slash commands** (`/qa`, `/security-review`):
- Pre-defined workflows
- Consistent output format
- Repeatable processes

**Direct prompts**:
- Flexible, custom requests
- One-off tasks
- Exploratory work

### Can I create my own slash commands?

Yes! Add a markdown file to `.claude/commands/`:

```markdown
# My Custom Command

Description of what this command does.

## Instructions for Claude

[What Claude should do when this command runs]

$ARGUMENTS
```

## Code Quality Questions

### How do I ensure AI code is secure?

1. Always run `/security-review` on sensitive code
2. Verify these are present:
   - Input sanitization
   - Output escaping
   - Nonce verification
   - Capability checks
3. Manual review for critical paths
4. Automated PHPCS with security rules

### What if AI generates code that doesn't pass PHPCS?

Ask AI to fix it:
```
"Fix the following PHPCS errors in [file]:
[paste errors]"
```

Or run auto-fix:
```bash
./vendor/bin/phpcbf [file]
```

### How do I handle AI hallucinations?

AI sometimes generates plausible but incorrect code:
- Always test the code
- Verify function/class names exist
- Check WordPress Codex for correct APIs
- Run PHPStan to catch type errors

## Performance Questions

### How do I measure velocity gains?

Track these metrics:
1. Time per feature (vs your baseline)
2. PR revision cycles
3. First-pass approval rate
4. Story points per sprint

Use `/metrics` for tracking assistance.

### Why is Claude slow sometimes?

Possible causes:
- Large context (long conversation)
- Complex queries
- Network latency
- API rate limits

Solutions:
- Start fresh session
- Be more specific
- Break into smaller requests

### How can I work faster with AI?

1. **Batch similar tasks**: Handle multiple related changes in one prompt
2. **Reuse prompts**: Save effective prompts for reuse
3. **Trust the workflow**: Don't skip QA (it saves time overall)
4. **Use slash commands**: Consistent, repeatable processes

## Team Questions

### How do we share learnings?

1. Add to wiki (`docs/wiki/`)
2. Share in team chat
3. Update CLAUDE.md for project-wide learnings
4. Create screencasts for complex topics

### How do we onboard new team members?

1. Direct them to [Getting Started](./getting-started.md)
2. Pair on first few tasks
3. Review their first AI-assisted PRs closely
4. Encourage questions

### What if team members have different skill levels?

AI helps level the playing field:
- Junior devs: AI helps with patterns and best practices
- Senior devs: AI handles boilerplate, focus on architecture
- Everyone: Same QA standards, consistent output

## Troubleshooting Questions

### Why isn't my slash command working?

Check:
1. File exists in `.claude/commands/`
2. File has `.md` extension
3. File is valid markdown
4. Claude Code has been restarted

### AI doesn't know about my project

Ensure:
1. CLAUDE.md exists in project root
2. Content is current and accurate
3. Claude Code is running from project directory

### MCP server won't connect

Try:
```bash
# Clear npx cache
npx clear-npx-cache

# Restart Claude Code
claude

# Check .mcp.json syntax
cat .mcp.json | jq .
```

## Getting Help

### Where can I get more help?

1. This FAQ
2. [Troubleshooting Guide](./troubleshooting.md)
3. Team chat
4. [Claude Code docs](https://docs.anthropic.com/claude-code)
5. Pair with experienced team member

### How do I report issues with our setup?

1. Document the issue clearly
2. Include reproduction steps
3. Note any error messages
4. File in project issues or team chat
