# Debug WordPress Issue

Help diagnose and fix WordPress plugin issues.

## Debugging Steps

### 1. Enable WordPress Debug Mode
```php
// In wp-config.php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
define('SCRIPT_DEBUG', true);
```

### 2. Check Error Logs
```bash
# WordPress debug log
tail -f wp-content/debug.log

# PHP error log
tail -f /var/log/php/error.log

# Apache/Nginx logs
tail -f /var/log/apache2/error.log
tail -f /var/log/nginx/error.log
```

### 3. Common Issues

#### AJAX Not Working
- Check nonce is being sent
- Verify nonce action name matches
- Check capability requirements
- Look for JS console errors
- Verify AJAX URL is correct

#### Database Issues
- Check $wpdb->last_error after queries
- Enable SAVEQUERIES: `define('SAVEQUERIES', true);`
- Check table prefixes
- Verify prepare() placeholders match data types

#### Hook Not Firing
- Check hook priority
- Verify hook name spelling
- Check if hook exists (do_action/apply_filters called)
- Verify callback is callable

#### Admin Page Issues
- Check current_user_can() requirements
- Verify menu slug is unique
- Check enqueue hooks (admin_enqueue_scripts)

#### Frontend Display Issues
- Check template hierarchy
- Verify shortcode registration
- Check asset enqueueing
- Look for PHP notices

### 4. Debugging Tools

```php
// In plugin code (REMOVE before commit)
error_log(print_r($variable, true));

// With stack trace
error_log(print_r(debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS), true));

// Query log
global $wpdb;
error_log(print_r($wpdb->queries, true));
```

### 5. Plugin Conflicts
- Deactivate all plugins except this one
- Reactivate one by one
- Test with default theme (Twenty Twenty-Four)

## Instructions

Describe the issue you're experiencing:
1. What's the expected behavior?
2. What's the actual behavior?
3. Steps to reproduce
4. Any error messages?

$ARGUMENTS
