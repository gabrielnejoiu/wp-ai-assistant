# WP AI Assistant

![Version](https://img.shields.io/badge/version-1.0.0-blue.svg)
![WordPress](https://img.shields.io/badge/wordpress-5.8%2B-blue.svg)
![PHP](https://img.shields.io/badge/php-7.4%2B-blue.svg)
![License](https://img.shields.io/badge/license-GPL--2.0%2B-blue.svg)

Your intelligent WordPress companion that helps you discover features, solve problems, and optimize your site. Powered by AI.

## 🎯 Overview

WP AI Assistant is a revolutionary WordPress plugin that provides context-aware assistance throughout the WordPress admin interface. It understands your entire site - plugins, theme, configuration - and helps you navigate, troubleshoot, and optimize using conversational AI.

### Key Features

✅ **Intelligent Chat Assistant** - Context-aware AI that knows where you are and what you're doing
✅ **Site Knowledge Base** - Automatically scans and indexes your WordPress installation
✅ **Visual Navigation** - Highlights UI elements and guides you through complex tasks
✅ **Plugin Discovery** - Helps you understand and use your installed plugins
✅ **Smart Recommendations** - Suggests relevant  plugins when helpful
✅ **Security Monitoring** - Proactive alerts for updates and vulnerabilities (coming soon)
✅ **24/7 Support** - Never wait for support tickets again

## 📸 Screenshots
![WP AI Assistant Screenshot](screenshot.png)

### Chat Widget
The floating chat bubble is always accessible in the bottom-right corner of your admin pages.

### Context-Aware Assistance
The AI knows which page you're on and provides relevant help automatically.

### Visual Walkthroughs
Step-by-step visual guidance with element highlighting.

## 📁 Plugin Structure

```
wp-ai-assistant/
├── wp-ai-assistant.php          # Main plugin file
├── includes/                     # Core functionality
│   ├── class-wpai-site-scanner.php      # Scans WordPress site
│   ├── class-wpai-context-detector.php  # Detects user location
│   ├── class-wpai-ai-handler.php        # Claude API integration
│   ├── class-wpai-knowledge-base.php    # Site knowledge manager
│   └── [other core classes]
├── admin/                        # Admin interface
│   ├── class-wpai-admin.php            # Admin page handler
│   ├── class-wpai-ajax.php             # AJAX endpoints
│   ├── views/                           # Admin templates
│   ├── css/                             # Styles
│   └── js/                              # Scripts
└── README.md                     # This documentation
```

## 🚀 Installation & Quick Start (5 Minutes)

### Step 1: Install the Plugin

**Option A: WordPress Admin (Recommended)**

1. Go to `Plugins` → `Add New` in your WordPress admin
2. Search for "WP AI Assistant"
3. Click `Install Now`
4. Click `Activate Plugin`

**Option B: Upload ZIP**

1. Download the plugin ZIP file
2. Go to `Plugins` → `Add New` → `Upload Plugin`
3. Choose the ZIP file and click `Install Now`
4. Activate the plugin

**Option C: Manual / From Source**

```bash
# Clone the repository
git clone https://github.com/gabrielnejoiu/wp-ai-assistant

# Move to WordPress plugins directory
mv wp-ai-assistant /path/to/wordpress/wp-content/plugins/

# Activate via WordPress admin or WP-CLI
wp plugin activate wp-ai-assistant
```

### Step 2: Get a Claude API Key

1. Visit [Anthropic Console](https://console.anthropic.com/)
2. Sign up (you get **$5 free credit!**)
3. Navigate to "API Keys"
4. Click "Create Key"
5. Copy the key (starts with `sk-ant-api03-...`)

**Note**: Typical usage costs ~$0.01 per conversation.

### Step 3: Configure the Plugin

1. Go to `AI Assistant` → `Settings` in WordPress admin
2. Paste your Claude API key in the field
3. Click "Save Settings"
4. **Done!** Look for the purple chat bubble in the bottom-right corner 🎉

### Step 4: Initial Site Scan

The plugin automatically scans your site on activation. To manually trigger a scan:

1. Go to `AI Assistant` → `Settings`
2. Click `Refresh Scan Now`
3. Wait for the scan to complete

## 🧪 Testing Your Installation

### Basic Chat Test
1. Click the purple chat bubble
2. Type: "What plugins do I have installed?"
3. AI should list your actual plugins

### Context Test
1. Go to the Plugins page
2. Open chat
3. Type: "What can I do on this page?"
4. AI should provide plugin-specific help

### Visual Navigation Test
1. Open chat
2. Type: "Show me where the settings are"
3. AI should highlight and guide you

### Smash Balloon Test (if SB plugins installed)
1. Open chat
2. Type: "How do I use Instagram Feed?"
3. AI should provide specific guidance

## 💬 Usage

### Starting a Conversation

1. Look for the purple chat bubble in the bottom-right corner
2. Click it to open the chat window
3. Type your question or request
4. Press Enter or click the send button

### Example Questions

```
"What plugins do I have installed?"
"How do I create a custom menu?"
"Show me how to optimize images"
"Why aren't my emails sending?"
"What security updates are available?"
"How can I display Instagram feeds on my site?"
```

### Context-Aware Help

The AI automatically knows:
- Which admin page you're currently on
- What plugins you have installed
- Your WordPress configuration
- Your theme and its features
- Custom post types and taxonomies

So you can ask contextual questions like:
- "What can I do on this page?"
- "How do I use this plugin?"
- "Show me where this setting is"

### Visual Navigation

The AI can guide you visually through tasks:
```
"Show me how to create a new post"
"Guide me through plugin installation"
"Where is the theme customizer?"
```

The AI will highlight relevant buttons, menus, and fields as it guides you.

## 🛠️ Advanced Features

### Site Scanner

The Site Scanner analyzes your entire WordPress installation:

- **WordPress Core**: Version, multisite status, language
- **Plugins**: All installed plugins with features and settings
- **Theme**: Active theme with supported features
- **Post Types**: Custom post types and their capabilities
- **Taxonomies**: Custom taxonomies
- **Shortcodes**: Registered shortcodes
- **Users**: User roles and capabilities

View detailed scan results at `AI Assistant` → `Site Scanner`

### Knowledge Base

The plugin builds a comprehensive knowledge base by:
- Reading plugin readme files
- Detecting plugin features and capabilities
- Identifying settings pages
- Analyzing theme support
- Tracking installed features

This knowledge is used to provide accurate, site-specific assistance.

###  Plugin Integration

WP AI Assistant has special knowledge about  plugins:

- **Instagram Feed** - Display Instagram posts, Stories, and Reels
- **Facebook Feed** - Show Facebook posts, photos, and videos
- **Reviews Feed** - Display Google, Yelp, and Facebook reviews
- **YouTube Feed** - Embed YouTube video feeds
- **Twitter Feed** - Display Twitter feeds and mentions
- **Social Wall** - Combine all social media in one feed

The AI can help you:
- Set up these plugins
- Configure advanced features
- Troubleshoot issues
- Optimize performance
- Upgrade when beneficial

## 📊 Settings

### General Settings

**Claude API Key**
Your API key from Anthropic (required)

**Enable AI Assistant**
Toggle the chat widget on/off

**Show Assistant On**
Choose which admin pages display the assistant:
- All admin pages
- Dashboard only
- Posts/Pages only
- Plugins page only
- Settings pages only

**Collect Usage Analytics**
Allow anonymous usage data collection to improve the AI (recommended)

**Proactive Suggestions**
Enable AI-initiated suggestions for improvements and relevant plugins

### Available Options

| Setting | Type | Default | Description |
|---------|------|---------|-------------|
| `wpai_claude_api_key` | string | empty | Claude API key (required) |
| `wpai_enabled` | boolean | true | Enable/disable chat widget |
| `wpai_show_on_pages` | array | ['all'] | Which admin pages show chat |
| `wpai_collect_analytics` | boolean | true | Collect usage analytics |
| `wpai_proactive_suggestions` | boolean | true | Allow AI suggestions |

### Programmatic Configuration

```php
// Set API key via code
update_option('wpai_claude_api_key', 'sk-ant-api03-...');

// Disable on specific pages
update_option('wpai_show_on_pages', ['dashboard', 'posts']);

// Trigger manual scan
do_action('wpai_trigger_site_scan');

// Get scan data
$scan_data = get_option('wpai_site_scan_data');
```

## 🎯 Demo Scenarios

### Scenario 1: New User Onboarding
```
User: "I'm new to WordPress. Where do I start?"
AI: Provides guided tour with visual highlighting
```

### Scenario 2: Plugin Discovery
```
User: "What plugins do I have?"
AI: Lists all plugins with descriptions and features
```

### Scenario 3: Problem Solving
```
User: "How do I add a menu to my site?"
AI: Step-by-step guide with visual navigation
```

### Scenario 4: Feature Discovery
```
User: "I want to show Instagram on my site"
AI: Recommends Instagram Feed, shows how to set up
```

### Scenario 5: Contextual Help
```
[User is on WooCommerce Products page]
User: "How do I add variations?"
AI: Provides WooCommerce-specific instructions
```

## 📊 Database Schema

The plugin creates 3 database tables on activation:

```sql
-- Conversation history
CREATE TABLE {prefix}_wpai_conversations (
    id bigint(20) NOT NULL AUTO_INCREMENT,
    user_id bigint(20) NOT NULL,
    role varchar(20) NOT NULL,
    content longtext NOT NULL,
    context longtext DEFAULT NULL,
    created_at datetime DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

-- Site scan data
CREATE TABLE {prefix}_wpai_site_data (
    id bigint(20) NOT NULL AUTO_INCREMENT,
    data_key varchar(100) NOT NULL,
    data_value longtext NOT NULL,
    last_updated datetime DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY data_key (data_key)
);

-- Analytics
CREATE TABLE {prefix}_wpai_analytics (
    id bigint(20) NOT NULL AUTO_INCREMENT,
    user_id bigint(20) NOT NULL,
    event_type varchar(50) NOT NULL,
    event_data longtext DEFAULT NULL,
    created_at datetime DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);
```

## 📈 Performance Notes

### Caching
- Site scan cached for 24 hours
- Conversation history limited to last 20 messages
- API responses are real-time (not cached)

### Resource Usage
- Database: ~1-5MB for average site
- API calls: ~1-2 seconds per chat message
- JavaScript: ~50KB minified
- CSS: ~15KB

### Optimization Filters

```php
// Adjust cache duration
add_filter('wpai_scan_cache_duration', function() {
    return 12 * HOUR_IN_SECONDS; // 12 hours instead of 24
});

// Limit conversation history
add_filter('wpai_conversation_history_limit', function() {
    return 10; // Last 10 messages instead of 20
});
```

## 🔧 Troubleshooting

### Chat Widget Not Appearing

1. **Check API Key**: Go to Settings and verify your API key is entered
2. **Check if Enabled**: Ensure "Enable AI Assistant" is checked
3. **Clear Cache**: Clear browser cache and WordPress cache
4. **Check Console**: Open browser developer console for JavaScript errors

**CLI Debugging:**
```bash
# Check if plugin is activated
wp plugin list | grep wp-ai-assistant

# Verify API key is set
wp option get wpai_claude_api_key
```

### AI Not Responding

1. **Verify API Key**: Make sure your API key is valid
2. **Check Credits**: Log into Anthropic Console to check remaining credits
3. **Network Issues**: Verify your server can reach api.anthropic.com
4. **Error Logs**: Check `wp-content/debug.log` for errors

**CLI Debugging:**
```bash
# Check error logs
tail -f wp-content/debug.log

# Verify server can reach Anthropic API
curl -I https://api.anthropic.com
```

### Site Scan Issues

1. Go to AI Assistant → Settings
2. Click "Refresh Scan Now"

**CLI Debugging:**
```bash
# Manually trigger scan
wp eval "do_action('wpai_trigger_site_scan');"

# Check scan data
wp option get wpai_site_scan_data --format=json
```

### Inaccurate Responses

1. **Refresh Site Scan**: Go to Settings → Click "Refresh Scan Now"
2. **Clear Conversation**: Click "Clear History" in the chat footer
3. **Provide Context**: Include more details in your question

### Performance Issues

1. **Limit Conversation History**: Clear old conversations regularly
2. **Disable on Unneeded Pages**: Adjust "Show Assistant On" setting
3. **Check Caching**: Scan data is cached for 24 hours automatically

## 🔒 Privacy & Security

### Data Collection

**What We Collect**:
- Your WordPress site metadata (version, plugins, theme)
- User questions and AI responses (stored locally)
- Anonymous usage analytics (if enabled)

**What We DON'T Collect**:
- Personal user data
- Post/page content (unless explicitly shared in conversation)
- Customer data or form submissions
- Passwords or sensitive credentials

### Data Storage

- All conversations stored locally in your WordPress database
- API key encrypted and stored securely
- No data shared with third parties except Anthropic (for AI processing)
- Complies with GDPR requirements

### Security Features

- API keys encrypted at rest
- HTTPS-only API communication
- Nonce verification for all AJAX requests
- Input sanitization and XSS prevention
- Role-based access control

## 🔌 Developer Documentation

### Hooks & Filters

```php
// Modify system prompt
add_filter('wpai_system_prompt', function($prompt, $context) {
    $prompt .= "\nCustom instructions here.";
    return $prompt;
}, 10, 2);

// Modify AI response
add_filter('wpai_ai_response', function($response, $message, $context) {
    // Process response
    return $response;
}, 10, 3);

// Add custom context
add_filter('wpai_context_data', function($context) {
    $context['custom_data'] = get_custom_data();
    return $context;
});

// After site scan
add_action('wpai_after_site_scan', function($scan_data) {
    // Do something with scan data
});
```

### JavaScript API

```javascript
// Access the AI Assistant instance
if (window.WPAIAssistant) {
    // Programmatically send message
    WPAIAssistant.sendMessage('Your question here');

    // Open chat window
    WPAIAssistant.toggleChat();

    // Add custom message
    WPAIAssistant.addMessage('assistant', 'Custom message');
}

// Use Visual Navigator
if (window.WPAINavigator) {
    // Highlight an element
    WPAINavigator.highlight('#selector', 3000);

    // Show tooltip
    WPAINavigator.showTooltip('#selector', 'Message here', 'top');

    // Create walkthrough
    WPAINavigator.walkthrough([
        {
            selector: '#element1',
            message: 'Step 1 instructions',
            action: function() { /* optional */ }
        },
        {
            selector: '#element2',
            message: 'Step 2 instructions'
        }
    ]);
}
```

### REST API Endpoints

```php
// Get site context
POST /wp-admin/admin-ajax.php
action=wpai_get_context

// Send chat message
POST /wp-admin/admin-ajax.php
action=wpai_chat
message=Your question
history=[conversation_history]
context={context_object}

// Trigger site scan
POST /wp-admin/admin-ajax.php
action=wpai_trigger_scan

// Clear conversation history
POST /wp-admin/admin-ajax.php
action=wpai_clear_history
```

## 📝 Changelog

### Version 1.0.0 (2025-01-07)
- Initial release
- Chat widget with context-aware AI
- Site scanner and knowledge base
- Visual navigation system
-  plugin integration
- Settings page and admin interface
- Multi-language support
- Analytics tracking

## 🤝 Contributing

We welcome contributions! Here's how you can help:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

### Development Setup

```bash
# Clone repository
git clone git@github.com:gabrielnejoiu/wp-ai-assistant.git
cd wp-ai-assistant

# Install in WordPress
ln -s $(pwd) /path/to/wordpress/wp-content/plugins/wp-ai-assistant

# Activate plugin
wp plugin activate wp-ai-assistant
```

## 📄 License

This plugin is licensed under the GPL v2 or later.

```
WP AI Assistant
Copyright (C) 2025 

This program is free software; you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation; either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.
```

## 💡 Support

### Documentation
- [Getting Started Guide]
- [FAQs](https://github.com/gabrielnejoiu/wp-ai-assistant)
- [Video Tutorials](https://github.com/gabrielnejoiu/wp-ai-assistant)

### Get Help
- **WordPress Forums**: [https://github.com/gabrielnejoiu/wp-ai-assistant](https://github.com/gabrielnejoiu/wp-ai-assistant)
- **GitHub Issues**: [https://github.com/gabrielnejoiu/wp-ai-assistant)
- **Support**: Visit our [GitHub repository](https://github.com/gabrielnejoiu/wp-ai-assistant) for support

## 🙏 Credits

### Built With
- [Claude AI](https://anthropic.com) by Anthropic
- [WordPress](https://wordpress.org)
- jQuery

---

**Made with ❤️ for the WordPress community**
