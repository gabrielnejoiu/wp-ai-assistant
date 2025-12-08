# Troubleshooting Guide

Common issues and solutions for AI-assisted development.

## Claude Code Issues

### "Command not found: claude"

**Cause:** Claude Code not in PATH or not installed.

**Solution:**
```bash
# Check if installed
npm list -g @anthropic/claude-code

# Reinstall if needed
npm install -g @anthropic/claude-code

# Verify PATH includes npm global bin
echo $PATH | grep -o '[^:]*npm[^:]*'
```

### "MCP server failed to start"

**Cause:** MCP server package not available or npx issue.

**Solution:**
```bash
# Clear npx cache
npx clear-npx-cache

# Try running the server directly
npx -y @upstash/context7-mcp@latest

# Check .mcp.json syntax
cat .mcp.json | jq .
```

### Claude Not Using Project Context

**Cause:** CLAUDE.md not being read.

**Solution:**
1. Ensure CLAUDE.md is in project root
2. Check file permissions
3. Restart Claude Code session
4. Explicitly reference: "According to CLAUDE.md..."

### Slow Response Times

**Cause:** Large context or network issues.

**Solution:**
- Clear conversation: Start fresh session
- Be more specific: Reduce scope of questions
- Check network: `curl -I https://api.anthropic.com`

## Slash Command Issues

### "/qa not working"

**Cause:** Command file not found or malformed.

**Solution:**
```bash
# Verify command exists
ls -la .claude/commands/qa.md

# Check file contents
cat .claude/commands/qa.md

# Ensure proper markdown format
```

### Command Produces Unexpected Results

**Cause:** Command prompt not clear enough.

**Solution:**
1. Review command file in `.claude/commands/`
2. Add more specific instructions
3. Include example outputs
4. Test with explicit file paths

## Git Hook Issues

### Pre-commit Hook Not Running

**Cause:** Hooks not executable or husky not configured.

**Solution:**
```bash
# Make hooks executable
chmod +x .husky/pre-commit
chmod +x .husky/_/husky.sh

# Initialize husky
npx husky install

# Test hook manually
.husky/pre-commit
```

### Hook Fails on Valid Code

**Cause:** False positives in security checks.

**Solution:**
```bash
# Skip hooks for this commit (use sparingly!)
git commit --no-verify -m "message"

# Better: Fix the hook logic in .husky/pre-commit
```

## Code Generation Issues

### AI Generates Outdated Code

**Cause:** AI using patterns from older WordPress versions.

**Solution:**
```
"Use WordPress 6.x patterns. Specifically:
- Block editor APIs (not classic editor)
- REST API (not admin-ajax where appropriate)
- Modern PHP 8.x syntax"
```

### AI Ignores Security Requirements

**Cause:** Security not emphasized in prompt.

**Solution:**
```
"Generate code with WordPress security best practices:
- All input MUST use sanitize_* functions
- All output MUST use esc_* functions
- All AJAX MUST verify nonces
- All actions MUST check capabilities

This is non-negotiable."
```

### AI Over-Engineers Solutions

**Cause:** Prompt too open-ended.

**Solution:**
```
"Implement the simplest solution that works.
- No extra abstractions
- No unused features
- No future-proofing
- Just what's needed for this task"
```

### AI Generates Code with Wrong Style

**Cause:** Style not specified.

**Solution:**
```
"Follow these coding standards:
- Tabs for indentation (not spaces)
- Snake_case for functions
- PascalCase for classes
- WordPress coding standards"
```

## PHPCS/PHPStan Issues

### PHPCS Not Installed

**Solution:**
```bash
composer require --dev squizlabs/php_codesniffer
composer require --dev wp-coding-standards/wpcs
./vendor/bin/phpcs --config-set installed_paths vendor/wp-coding-standards/wpcs
```

### PHPStan Errors on Valid Code

**Cause:** Missing stubs or wrong level.

**Solution:**
```bash
# Install WordPress stubs
composer require --dev szepeviktor/phpstan-wordpress

# Create phpstan.neon
cat > phpstan.neon << 'EOF'
includes:
    - vendor/szepeviktor/phpstan-wordpress/extension.neon
parameters:
    level: 5
    paths:
        - includes/
        - admin/
EOF
```

## MCP Server Issues

### context7 Not Returning Results

**Cause:** Library not in context7 database.

**Solution:**
```
# Use explicit library lookup
"Using context7, look up documentation for WordPress hooks"

# Or use web search fallback
"Search the web for WordPress add_action documentation"
```

### playwright MCP Connection Failed

**Cause:** Browser not available.

**Solution:**
```bash
# Install playwright browsers
npx playwright install

# Test playwright works
npx playwright test --version
```

### memory MCP Not Persisting

**Cause:** Memory server stateless between sessions.

**Solution:**
- Memory persists within session only
- For cross-session: Document in files
- Use CLAUDE.md for permanent context

## Common Error Messages

### "Invalid API key"

**Solution:**
1. Check API key in environment
2. Verify key hasn't expired
3. Check rate limits on Anthropic console

### "Context length exceeded"

**Solution:**
- Start new session
- Be more concise in prompts
- Reference files instead of pasting content

### "Rate limit exceeded"

**Solution:**
- Wait and retry
- Reduce request frequency
- Check Anthropic dashboard for limits

## Getting More Help

1. Search this troubleshooting guide
2. Check [FAQ](./faq.md)
3. Review [Claude Code docs](https://docs.anthropic.com/claude-code)
4. Ask in team chat
5. File an issue if it's a bug
