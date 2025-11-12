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
✅ **Smart Recommendations** - Suggests relevant Smash Balloon plugins when helpful
✅ **Security Monitoring** - Proactive alerts for updates and vulnerabilities (coming soon)
✅ **24/7 Support** - Never wait for support tickets again

## 📸 Screenshots

### Chat Widget
The floating chat bubble is always accessible in the bottom-right corner of your admin pages.

### Context-Aware Assistance
The AI knows which page you're on and provides relevant help automatically.

### Visual Walkthroughs
Step-by-step visual guidance with element highlighting.

## 🚀 Installation

### Automatic Installation

1. Go to `Plugins` → `Add New` in your WordPress admin
2. Search for "WP AI Assistant"
3. Click `Install Now`
4. Activate the plugin

### Manual Installation

1. Download the plugin ZIP file
2. Go to `Plugins` → `Add New` → `Upload Plugin`
3. Choose the ZIP file and click `Install Now`
4. Activate the plugin

### From Source

```bash
# Clone the repository
git clone https://github.com/smashballoon/wp-ai-assistant.git

# Move to WordPress plugins directory
mv wp-ai-assistant /path/to/wordpress/wp-content/plugins/

# Activate via WordPress admin or WP-CLI
wp plugin activate wp-ai-assistant
```

## ⚙️ Configuration

### 1. Get a Claude API Key

1. Visit [Anthropic Console](https://console.anthropic.com/)
2. Sign up or log in
3. Navigate to "API Keys"
4. Create a new API key
5. Copy the key (starts with `sk-ant-api03-...`)

**Note**: New accounts get $5 free credit. Typical usage costs ~$0.01 per conversation.

### 2. Configure the Plugin

1. Go to `AI Assistant` → `Settings` in WordPress admin
2. Paste your Claude API key in the field
3. Save settings
4. The chat widget will now appear!

### 3. Initial Site Scan

The plugin automatically scans your site on activation. To manually trigger a scan:

1. Go to `AI Assistant` → `Settings`
2. Click `Refresh Scan Now`
3. Wait for the scan to complete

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

### Smash Balloon Plugin Integration

WP AI Assistant has special knowledge about Smash Balloon plugins:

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

## 🔧 Troubleshooting

### Chat Widget Not Appearing

1. **Check API Key**: Go to Settings and verify your API key is entered
2. **Check if Enabled**: Ensure "Enable AI Assistant" is checked
3. **Clear Cache**: Clear browser cache and WordPress cache
4. **Check Console**: Open browser developer console for JavaScript errors

### AI Not Responding

1. **Verify API Key**: Make sure your API key is valid
2. **Check Credits**: Log into Anthropic Console to check remaining credits
3. **Network Issues**: Verify your server can reach api.anthropic.com
4. **Error Logs**: Check `wp-content/debug.log` for errors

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
- Smash Balloon plugin integration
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
git clone https://github.com/smashballoon/wp-ai-assistant.git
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
Copyright (C) 2025 Smash Balloon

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
- [Getting Started Guide](https://smashballoon.com/wp-ai-assistant/getting-started)
- [FAQs](https://smashballoon.com/wp-ai-assistant/faqs)
- [Video Tutorials](https://smashballoon.com/wp-ai-assistant/tutorials)

### Get Help
- **WordPress Forums**: [wordpress.org/support/plugin/wp-ai-assistant](https://wordpress.org/support/plugin/wp-ai-assistant)
- **GitHub Issues**: [github.com/smashballoon/wp-ai-assistant/issues](https://github.com/smashballoon/wp-ai-assistant/issues)
- **Email**: support@smashballoon.com

### Follow Us
- **Website**: [smashballoon.com](https://smashballoon.com)
- **Twitter**: [@smashballoon](https://twitter.com/smashballoon)
- **Facebook**: [facebook.com/smashballoon](https://facebook.com/smashballoon)

## 🙏 Credits

### Built With
- [Claude AI](https://anthropic.com) by Anthropic
- [WordPress](https://wordpress.org)
- jQuery

### Developed By
[Smash Balloon](https://smashballoon.com) - The #1 social media feed plugins for WordPress

---

**Made with ❤️ for the WordPress community**
