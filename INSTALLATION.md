# WP AI Assistant - Installation & Quick Start Guide

## 🚀 Quick Start (5 Minutes)

### Step 1: Install the Plugin

**Option A: Upload via WordPress Admin (Recommended)**
```bash
# Zip the plugin folder
cd /Users/gabriel.nejoiu/Desktop/Projects/hackathon
zip -r wp-ai-assistant.zip wp-ai-assistant/

# Then in WordPress:
1. Go to Plugins → Add New → Upload Plugin
2. Choose wp-ai-assistant.zip
3. Click "Install Now"
4. Click "Activate Plugin"
```

**Option B: Manual Installation**
```bash
# Copy plugin to WordPress plugins directory
cp -r wp-ai-assistant /path/to/wordpress/wp-content/plugins/

# Then activate via WordPress admin or WP-CLI:
wp plugin activate wp-ai-assistant
```

### Step 2: Get Claude API Key

1. Visit https://console.anthropic.com/
2. Sign up (you get $5 free credit!)
3. Go to "API Keys" section
4. Click "Create Key"
5. Copy the key (starts with `sk-ant-api03-...`)

### Step 3: Configure Plugin

1. In WordPress admin, go to **AI Assistant** → **Settings**
2. Paste your API key in the "Claude API Key" field
3. Click "Save Settings"
4. Done! Look for the purple chat bubble in bottom-right corner 🎉

## 📋 What You Just Built

### Plugin Structure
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
└── README.md                     # Documentation
```

### Key Features Implemented

✅ **Chat Widget**
- Floating bubble in bottom-right
- Context-aware conversations
- Message history
- Quick action suggestions

✅ **Site Scanner**
- Analyzes WordPress core, plugins, theme
- Detects custom post types, taxonomies
- Identifies plugin features
- Caches data for 24 hours

✅ **Context Detection**
- Knows which admin page you're on
- Identifies active plugin context
- Detects user expertise level
- Provides relevant suggestions

✅ **AI Integration**
- Claude 3.5 Sonnet API
- System prompts with site knowledge
- Conversation history tracking
- Error handling and fallbacks

✅ **Visual Navigation**
- Element highlighting
- Tooltip walkthroughs
- Step-by-step guides
- Smooth scrolling

✅ **Smash Balloon Integration**
- Special knowledge of SB plugins
- Context-aware recommendations
- Cross-sell opportunities
- Feature discovery

## 🧪 Testing Your Installation

### 1. Basic Chat Test
```
1. Click the purple chat bubble
2. Type: "What plugins do I have installed?"
3. AI should list your actual plugins
```

### 2. Context Test
```
1. Go to Plugins page
2. Open chat
3. Type: "What can I do on this page?"
4. AI should provide plugin-specific help
```

### 3. Visual Navigation Test
```
1. Open chat
2. Type: "Show me where the settings are"
3. AI should highlight and guide you
```

### 4. Smash Balloon Test (if SB plugins installed)
```
1. Open chat
2. Type: "How do I use Instagram Feed?"
3. AI should provide specific guidance
```

## 🎯 Demo Scenarios for Hackathon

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

## 🐛 Troubleshooting

### Chat Widget Not Showing
```bash
# Check if plugin is activated
wp plugin list | grep wp-ai-assistant

# Check for JavaScript errors
# Open browser console (F12) and look for errors

# Verify API key is set
wp option get wpai_claude_api_key
```

### AI Not Responding
```bash
# Check API key validity
# Go to AI Assistant → Settings
# Re-enter API key and save

# Check error logs
tail -f wp-content/debug.log

# Verify server can reach Anthropic API
curl -I https://api.anthropic.com
```

### Site Scan Issues
```bash
# Manually trigger scan
# Go to AI Assistant → Settings
# Click "Refresh Scan Now"

# Or via WP-CLI:
wp eval "do_action('wpai_trigger_site_scan');"

# Check scan data
wp option get wpai_site_scan_data --format=json
```

## 📊 Database Tables Created

The plugin creates 3 tables:

```sql
-- Conversation history
CREATE TABLE wp_wpai_conversations (
    id bigint(20) NOT NULL AUTO_INCREMENT,
    user_id bigint(20) NOT NULL,
    role varchar(20) NOT NULL,
    content longtext NOT NULL,
    context longtext DEFAULT NULL,
    created_at datetime DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

-- Site scan data
CREATE TABLE wp_wpai_site_data (
    id bigint(20) NOT NULL AUTO_INCREMENT,
    data_key varchar(100) NOT NULL,
    data_value longtext NOT NULL,
    last_updated datetime DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY data_key (data_key)
);

-- Analytics
CREATE TABLE wp_wpai_analytics (
    id bigint(20) NOT NULL AUTO_INCREMENT,
    user_id bigint(20) NOT NULL,
    event_type varchar(50) NOT NULL,
    event_data longtext DEFAULT NULL,
    created_at datetime DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);
```

## 🔧 Configuration Options

### Available Settings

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

## 📈 Performance Notes

### Caching
- Site scan cached for 24 hours
- Conversation history limited to last 20 messages
- API responses not cached (real-time)

### Resource Usage
- Database: ~1-5MB for average site
- API calls: ~1-2 seconds per chat message
- JavaScript: ~50KB minified
- CSS: ~15KB

### Optimization Tips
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

## 🎉 You're All Set!

The plugin is now ready to use. Try asking it questions and watch the magic happen!

### Next Steps

1. **Test extensively** - Try different questions and scenarios
2. **Customize prompts** - Adjust AI behavior for your needs
3. **Gather feedback** - See how users respond
4. **Iterate** - Improve based on real usage

### For Hackathon Presentation

1. **Demo the plugin** live on a WordPress site
2. **Show before/after** setup experience
3. **Highlight unique features** (visual navigation, context awareness)
4. **Explain business impact** (support reduction, plugin discovery)
5. **Share the vision** (first universal WordPress AI assistant)

## 📞 Need Help?

- Check `README.md` for detailed documentation
- Look at code comments for implementation details
- Review `WP-AI-Assistant.md` for strategic overview

**Good luck with your hackathon!** 🚀
