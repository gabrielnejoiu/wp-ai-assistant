# Best Practices for AI-Assisted Development

Collected wisdom from the team on getting the most from AI-assisted development.

## Prompting Best Practices

### Be Specific

```
# Bad
"Fix the bug"

# Good
"Fix the bug in WPAI_Ajax::handle_chat() where the nonce
verification fails when the user has special characters
in their message. The error occurs at line 45."
```

### Provide Context

```
# Bad
"Add a new feature"

# Good
"Add a conversation export feature that:
1. Exports chat history as JSON or CSV
2. Follows the existing export pattern in class-wpai-admin.php
3. Adds a button to the chat widget footer
4. Respects user permissions (only export own conversations)"
```

### Reference Existing Code

```
"Implement the new handler following the pattern in
WPAI_Ajax::handle_chat() at line 15-45. Use the same:
- Nonce verification approach
- Error response format
- Capability check pattern"
```

### Iterate, Don't Regenerate

```
# Instead of starting over when code isn't perfect:

"This looks good, but please:
1. Add input validation for the email field
2. Change the error message to be more user-friendly
3. Add a try-catch around the API call"
```

## Workflow Best Practices

### Always Analyze First

Never jump into implementation. Spend 2-3 minutes asking Claude to:
- Find related code
- Identify patterns
- Note security considerations

This saves hours of rework.

### Trust but Verify

AI-generated code is a starting point:
- Always run `/qa`
- Always run `/security-review` for sensitive code
- Manually test critical paths
- Read the code - don't just commit

### Keep Context Fresh

```
# At the start of each session:

"I'm working on [feature]. Here's the current state:
- [What's done]
- [What's remaining]
- [Any blockers]"
```

### Use the Right Agent

| Task | Agent/Command |
|------|---------------|
| Finding bugs | `/debug` |
| Code quality | `/qa` |
| Security issues | `/security-review` |
| Implementation help | Direct prompts |
| PR preparation | `/pre-commit` |

## Code Quality Best Practices

### Security First

Always verify AI-generated code includes:
- [ ] Input sanitization (sanitize_text_field, absint, etc.)
- [ ] Output escaping (esc_html, esc_attr, etc.)
- [ ] Nonce verification
- [ ] Capability checks

```php
// Always require these in AJAX handlers:
check_ajax_referer('wpai_nonce', 'nonce');

if (!current_user_can('manage_options')) {
    wp_send_json_error('Unauthorized', 403);
}

$input = sanitize_text_field($_POST['input']);
```

### Follow WordPress Patterns

Prefer WordPress functions over PHP equivalents:
- `wp_remote_get()` over `file_get_contents()`
- `$wpdb->prepare()` over string concatenation
- `wp_json_encode()` over `json_encode()`
- `sanitize_*()` functions for input

### Keep It Simple

AI can over-engineer. Watch for:
- Unnecessary abstractions
- Extra config options nobody needs
- Defensive code for impossible scenarios

Ask: "Is this simpler than it needs to be?"

## Team Collaboration Best Practices

### Document Discoveries

When you learn something useful:
1. Add to wiki
2. Share in team chat
3. Update CLAUDE.md if appropriate

### Share Effective Prompts

Save prompts that work well in `docs/templates/prompt-templates.md`.

### Review AI-Generated PRs Carefully

When reviewing a colleague's AI-assisted PR:
- Focus on logic and security
- Check for over-engineering
- Verify test coverage
- Look for blind spots AI might have

### Pair on Complex Tasks

For complex features:
1. One person drives with AI
2. Other person reviews in real-time
3. Catch issues earlier
4. Share knowledge faster

## Performance Best Practices

### Batch Similar Tasks

Instead of:
```
"Add validation to field 1"
[wait]
"Add validation to field 2"
[wait]
"Add validation to field 3"
```

Do:
```
"Add validation to fields 1, 2, and 3 following the pattern
in existing-validation.php. Each should have:
- Required check
- Type validation
- Sanitization"
```

### Use MCP Servers Effectively

- **context7**: For documentation lookup
- **sequential-thinking**: For complex multi-step problems
- **memory**: For maintaining context across sessions
- **playwright**: For E2E testing

### Cache Your Context

For long sessions, periodically:
```
"Summarize our progress so far:
- What we've accomplished
- Current state of the code
- What's remaining"
```

Use this summary to start future sessions.

## Common Pitfalls to Avoid

### 1. Accepting First Output

AI's first response is rarely perfect. Always iterate.

### 2. Skipping QA

"It looks fine" isn't good enough. Always run automated checks.

### 3. Vague Problem Descriptions

More context = better solutions.

### 4. Ignoring Security

AI might not prioritize security. Always verify.

### 5. Not Reading the Code

Understand what you're committing. You own it.

### 6. Working Solo

Share learnings, ask for help, pair program.

## Metrics to Track

Personal metrics:
- PR revision rate
- First-pass approval rate
- Time per feature (vs baseline)

Team metrics:
- QA return rate
- Security issues found in production
- Team velocity trend
