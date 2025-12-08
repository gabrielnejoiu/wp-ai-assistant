# WordPress Documentation Lookup

Fetch WordPress documentation for functions, hooks, classes, or concepts.

## Common Documentation Sources

### WordPress Developer Resources
- Functions: https://developer.wordpress.org/reference/functions/
- Hooks: https://developer.wordpress.org/reference/hooks/
- Classes: https://developer.wordpress.org/reference/classes/

### Key Categories

#### Security Functions
- `wp_nonce_field()` - Generate nonce field
- `wp_verify_nonce()` - Verify nonce
- `check_admin_referer()` - Check admin nonce
- `check_ajax_referer()` - Check AJAX nonce
- `current_user_can()` - Check capabilities
- `sanitize_*()` family - Input sanitization
- `esc_*()` family - Output escaping
- `wp_kses()` - HTML filtering

#### Database
- `$wpdb->prepare()` - Prepared statements
- `$wpdb->insert()` - Insert data
- `$wpdb->update()` - Update data
- `$wpdb->delete()` - Delete data
- `$wpdb->get_results()` - Get multiple rows
- `$wpdb->get_row()` - Get single row

#### Transients (Caching)
- `set_transient()` - Store temporary data
- `get_transient()` - Retrieve temporary data
- `delete_transient()` - Remove temporary data

#### Options
- `get_option()` - Get option value
- `update_option()` - Update option
- `add_option()` - Add new option
- `delete_option()` - Delete option

#### Hooks
- `add_action()` - Add action hook
- `add_filter()` - Add filter hook
- `do_action()` - Execute action
- `apply_filters()` - Apply filters
- `remove_action()` - Remove action
- `remove_filter()` - Remove filter

#### AJAX
- `wp_ajax_{action}` - Admin AJAX hook
- `wp_ajax_nopriv_{action}` - Public AJAX hook
- `wp_send_json_success()` - Success response
- `wp_send_json_error()` - Error response

#### Scripts & Styles
- `wp_enqueue_script()` - Enqueue JS
- `wp_enqueue_style()` - Enqueue CSS
- `wp_localize_script()` - Pass PHP data to JS
- `wp_register_script()` - Register JS
- `wp_register_style()` - Register CSS

## Instructions

Look up documentation for the specified WordPress function, hook, or concept. Provide:
1. Function signature
2. Parameters explanation
3. Return value
4. Usage example in context of this plugin

$ARGUMENTS
