# WP AI Assistant - Project Context

## Overview

WP AI Assistant is a WordPress plugin that provides an intelligent, context-aware AI assistant within the WordPress admin interface. It uses Claude AI to help users navigate, troubleshoot, and optimize their WordPress sites.

## Architecture

### Design Pattern
- **Object-Oriented PHP** with WordPress conventions
- **AJAX-based** communication with Claude API
- **Modular structure** with separate concerns

### Directory Structure
```
wp-ai-assistant/
├── wp-ai-assistant.php           # Main plugin file, hooks registration
├── includes/                      # Core PHP classes
│   ├── class-wpai-site-scanner.php      # Scans WordPress installation
│   ├── class-wpai-context-detector.php  # Detects current admin context
│   ├── class-wpai-ai-handler.php        # Claude API integration
│   ├── class-wpai-knowledge-base.php    # Site knowledge management
│   ├── class-wpai-visual-navigator.php  # UI highlighting system
│   └── class-wpai-analytics.php         # Usage tracking
├── admin/                         # Admin interface
│   ├── class-wpai-admin.php             # Admin pages & settings
│   ├── class-wpai-ajax.php              # AJAX endpoint handlers
│   ├── views/                           # PHP templates
│   ├── css/                             # Admin stylesheets
│   └── js/                              # Admin JavaScript
├── docs/                          # AI Development documentation
│   ├── guides/                          # Setup & workflow guides
│   ├── agents/                          # Agent configurations
│   ├── workflows/                       # Development workflows
│   └── templates/                       # Prompt templates
└── README.md                      # Main documentation
```

## Coding Standards

### PHP Standards
- WordPress Coding Standards
- PHP 7.4+ compatibility
- Prefix all functions/classes with `wpai_` or `WPAI_`

### Security Requirements (CRITICAL)

1. **Input Sanitization** - Always sanitize:
   ```php
   sanitize_text_field($_POST['data']);
   absint($_GET['id']);
   wp_kses_post($content);
   ```

2. **Output Escaping** - Always escape:
   ```php
   esc_html($text);
   esc_attr($attribute);
   esc_url($url);
   wp_json_encode($data);  // For JavaScript
   ```

3. **Nonce Verification** - All AJAX/forms:
   ```php
   check_ajax_referer('wpai_nonce', 'nonce');
   wp_verify_nonce($_POST['nonce'], 'wpai_action');
   ```

4. **Capability Checks**:
   ```php
   if (!current_user_can('manage_options')) {
       wp_die('Unauthorized');
   }
   ```

## Key Components

### Site Scanner (`class-wpai-site-scanner.php`)
Analyzes the WordPress installation:
- WordPress core version and config
- Installed plugins and their features
- Active theme and capabilities
- Custom post types and taxonomies
- User roles and capabilities

### Context Detector (`class-wpai-context-detector.php`)
Determines current user context:
- Current admin page/screen
- Active plugin being configured
- User's recent actions
- Detected expertise level

### AI Handler (`class-wpai-ai-handler.php`)
Manages Claude API communication:
- Builds system prompts with site context
- Handles conversation history
- Processes AI responses
- Error handling and fallbacks

### Visual Navigator (`class-wpai-visual-navigator.php`)
Provides UI guidance:
- Element highlighting
- Tooltip walkthroughs
- Step-by-step guides
- Smooth scroll navigation

## Database Tables

```sql
-- Conversations
{prefix}_wpai_conversations (id, user_id, role, content, context, created_at)

-- Site Data Cache
{prefix}_wpai_site_data (id, data_key, data_value, last_updated)

-- Analytics
{prefix}_wpai_analytics (id, user_id, event_type, event_data, created_at)
```

## WordPress Options

| Option | Purpose |
|--------|---------|
| `wpai_claude_api_key` | Claude API key (encrypted) |
| `wpai_enabled` | Enable/disable assistant |
| `wpai_show_on_pages` | Pages to show assistant |
| `wpai_site_scan_data` | Cached site scan results |
| `wpai_collect_analytics` | Analytics opt-in |

## Hooks

### Actions
- `wpai_after_site_scan` - After site scan completes
- `wpai_before_ai_request` - Before calling Claude API
- `wpai_after_ai_response` - After receiving response

### Filters
- `wpai_system_prompt` - Modify AI system prompt
- `wpai_ai_response` - Process AI response
- `wpai_context_data` - Add custom context
- `wpai_scan_cache_duration` - Cache duration

## AJAX Endpoints

| Action | Purpose | Auth |
|--------|---------|------|
| `wpai_chat` | Send message to AI | Yes |
| `wpai_get_context` | Get current context | Yes |
| `wpai_trigger_scan` | Trigger site scan | Admin |
| `wpai_clear_history` | Clear conversation | Yes |

## Development Commands

```bash
# Activate plugin
wp plugin activate wp-ai-assistant

# Check plugin status
wp plugin list | grep wp-ai-assistant

# Trigger site scan
wp eval "do_action('wpai_trigger_site_scan');"

# View scan data
wp option get wpai_site_scan_data --format=json

# Clear conversation history
wp eval "do_action('wpai_clear_all_conversations');"
```

## Testing Checklist

- [ ] Chat widget appears on all admin pages
- [ ] AI responds with site-specific knowledge
- [ ] Visual navigation highlights correct elements
- [ ] Context detection works on different pages
- [ ] Settings save and load correctly
- [ ] Site scan captures all plugins/themes
- [ ] Conversation history persists
- [ ] Error handling works (invalid API key, network errors)

## Common Patterns

### Adding New AJAX Endpoint
```php
// In class-wpai-ajax.php
add_action('wp_ajax_wpai_new_action', [$this, 'handle_new_action']);

public function handle_new_action() {
    check_ajax_referer('wpai_nonce', 'nonce');

    if (!current_user_can('manage_options')) {
        wp_send_json_error('Unauthorized', 403);
    }

    $data = sanitize_text_field($_POST['data'] ?? '');

    // Process...

    wp_send_json_success($result);
}
```

### Adding Context Data
```php
add_filter('wpai_context_data', function($context) {
    $context['custom_info'] = get_custom_data();
    return $context;
});
```

### Modifying AI Behavior
```php
add_filter('wpai_system_prompt', function($prompt, $context) {
    $prompt .= "\n\nAdditional instruction: Always be friendly.";
    return $prompt;
}, 10, 2);
```

## Security Considerations

1. **API Key Storage**: Encrypted in database, never exposed to frontend
2. **AJAX Security**: All endpoints verify nonce and capabilities
3. **Data Privacy**: Conversations stored locally, only sent to Anthropic
4. **XSS Prevention**: All output escaped, JSON encoded for JS
5. **CSRF Protection**: Nonces on all forms and AJAX requests

---

## AI-Assisted Development Setup

This project includes a complete AI-assisted development environment for reaching **Adaptive** and **Transformative** developer levels.

### Available Slash Commands

| Command | Purpose |
|---------|---------|
| `/qa [files]` | Run comprehensive quality checks |
| `/security-review [files]` | Security audit |
| `/code-review [files]` | Code review simulation |
| `/debug [issue]` | Systematic debugging |
| `/pre-commit` | Pre-PR validation |
| `/metrics` | Track AI development metrics |
| `/e2e-test` | Run Playwright E2E tests |
| `/new-service [name]` | Generate new service class |
| `/wp-docs [topic]` | Look up WordPress documentation |
| `/push [files]` | AI-generated commit message + push |
| `/feature <name>` | Create feature branch |
| `/pr [options]` | Create PR with AI description |

### Git Workflow Commands

Quick git operations with AI-generated messages:

```bash
/push                    # Commit all changes with AI message
/push --dry-run          # Preview commit message
/feature user-auth       # Create feature/user-auth branch
/pr                      # Create PR with AI description
/pr --draft              # Create draft PR
```

Shell scripts also available in `bin/`:
- `git-smart-commit` - AI commit messages
- `git-feature` - Feature branch management
- `git-ai-pr` - PR creation

### MCP Servers Configured

| Server | Purpose |
|--------|---------|
| `context7` | Documentation lookup for any library |
| `sequential-thinking` | Complex multi-step reasoning |
| `filesystem` | File operations |
| `memory` | Persistent context within session |
| `playwright` | E2E browser testing |
| `github` | GitHub/PR operations |

### Development Workflow

Follow the 5-phase workflow for all non-trivial tasks:

```
1. ANALYZE  → "Analyze the codebase for [feature]"
2. PLAN     → "Create implementation plan"
3. IMPLEMENT → "Implement following [pattern]"
4. QA       → /qa and /security-review
5. PR       → /pre-commit, create PR
```

### Git Hooks

Pre-commit hooks automatically run:
- PHP syntax checking
- PHPCS (if available)
- PHPStan (if available)
- Security quick checks

Commit messages must follow conventional commit format:
- `feat(scope): description`
- `fix(scope): description`
- `docs: description`

### Documentation

| Directory | Content |
|-----------|---------|
| `docs/guides/` | Setup and workflow guides |
| `docs/agents/` | Agent configurations (QA, Security, Debug, Review) |
| `docs/workflows/` | PR and feature workflows |
| `docs/wiki/` | Team knowledge base |
| `docs/screencasts/` | Video tutorial scripts |
| `docs/metrics/` | Development metrics reports |
| `docs/templates/` | Reusable prompt templates |

### Metrics to Track

| Metric | Target | Description |
|--------|--------|-------------|
| First-Pass Approval | >80% | PRs approved without revision |
| Revision Cycles | <2 | Average revisions per PR |
| Security Issues | 0 | Vulnerabilities in production |
| Velocity Multiplier | 2-3x | Speed improvement vs baseline |

### Quick Start for New Team Members

```bash
# 1. Start Claude Code
claude

# 2. Verify setup
/qa

# 3. Read the guides
# See docs/wiki/getting-started.md

# 4. Complete first task using workflow
```

### IDE Integration

VS Code settings are included in `.vscode/`:
- PHP IntelliSense configuration
- Recommended extensions
- Debug configurations
- Format-on-save settings
