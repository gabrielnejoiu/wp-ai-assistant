<?php
/**
 * Admin settings page template.
 *
 * @package    WP_AI_Assistant
 * @subpackage WP_AI_Assistant/admin/views
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap wpai-admin-page">
    <h1><?php echo esc_html(get_admin_page_title()); ?></h1>

    <?php settings_errors(); ?>

    <div class="wpai-admin-content">
        <div class="wpai-main-column">
            <form method="post" action="options.php">
                <?php
                settings_fields('wpai_settings');
                do_settings_sections('wp-ai-assistant');
                submit_button(__('Save Settings', 'wp-ai-assistant'));
                ?>
            </form>

            <?php
            // Check if API key is configured
            $api_key = get_option('wpai_claude_api_key');
            if (empty($api_key)):
            ?>
                <div class="notice notice-warning">
                    <p>
                        <strong><?php esc_html_e('API Key Required', 'wp-ai-assistant'); ?></strong><br>
                        <?php esc_html_e('Please add your Claude API key above to enable the AI Assistant.', 'wp-ai-assistant'); ?>
                    </p>
                </div>
            <?php else: ?>
                <div class="notice notice-success">
                    <p>
                        <strong><?php esc_html_e('AI Assistant is Active!', 'wp-ai-assistant'); ?></strong><br>
                        <?php esc_html_e('Look for the chat bubble in the bottom-right corner of your admin pages.', 'wp-ai-assistant'); ?>
                    </p>
                </div>
            <?php endif; ?>

            <div class="wpai-card">
                <h2><?php esc_html_e('How to Get an API Key', 'wp-ai-assistant'); ?></h2>
                <ol>
                    <li><?php esc_html_e('Visit the', 'wp-ai-assistant'); ?> <a href="https://console.anthropic.com/" target="_blank">Anthropic Console</a></li>
                    <li><?php esc_html_e('Sign up or log in to your account', 'wp-ai-assistant'); ?></li>
                    <li><?php esc_html_e('Go to "API Keys" section', 'wp-ai-assistant'); ?></li>
                    <li><?php esc_html_e('Create a new API key', 'wp-ai-assistant'); ?></li>
                    <li><?php esc_html_e('Copy the key and paste it above', 'wp-ai-assistant'); ?></li>
                </ol>
                <p class="description">
                    <?php esc_html_e('New accounts get $5 free credit. Typical usage costs ~$0.01 per conversation.', 'wp-ai-assistant'); ?>
                </p>
            </div>

            <div class="wpai-card">
                <h2><?php esc_html_e('Site Information', 'wp-ai-assistant'); ?></h2>
                <?php
                $scanner = new WPAI_Site_Scanner();
                $site_data = $scanner->get_scan_data();
                $last_scan = get_option('wpai_last_scan_time');
                ?>

                <?php if ($site_data): ?>
                    <p>
                        <strong><?php esc_html_e('Last Scan:', 'wp-ai-assistant'); ?></strong>
                        <?php echo $last_scan ? esc_html(human_time_diff($last_scan, time()) . ' ago') : esc_html__('Never', 'wp-ai-assistant'); ?>
                    </p>

                    <ul class="wpai-stats">
                        <li>
                            <span class="wpai-stat-label"><?php esc_html_e('WordPress Version:', 'wp-ai-assistant'); ?></span>
                            <span class="wpai-stat-value"><?php echo esc_html($site_data['wordpress']['version']); ?></span>
                        </li>
                        <li>
                            <span class="wpai-stat-label"><?php esc_html_e('Active Plugins:', 'wp-ai-assistant'); ?></span>
                            <span class="wpai-stat-value">
                                <?php
                                $active_count = 0;
                                if (isset($site_data['plugins'])) {
                                    foreach ($site_data['plugins'] as $plugin) {
                                        if ($plugin['is_active']) {
                                            $active_count++;
                                        }
                                    }
                                }
                                echo esc_html($active_count);
                                ?>
                            </span>
                        </li>
                        <li>
                            <span class="wpai-stat-label"><?php esc_html_e('Active Theme:', 'wp-ai-assistant'); ?></span>
                            <span class="wpai-stat-value"><?php echo isset($site_data['theme']['name']) ? esc_html($site_data['theme']['name']) : 'Unknown'; ?></span>
                        </li>
                    </ul>

                    <button type="button" class="button" id="wpai-trigger-scan">
                        <?php esc_html_e('Refresh Scan Now', 'wp-ai-assistant'); ?>
                    </button>

                    <p class="description">
                        <?php esc_html_e('The AI uses this data to provide personalized assistance. Scans run automatically daily.', 'wp-ai-assistant'); ?>
                    </p>
                <?php else: ?>
                    <p><?php esc_html_e('No scan data available. Click below to scan now.', 'wp-ai-assistant'); ?></p>
                    <button type="button" class="button button-primary" id="wpai-trigger-scan">
                        <?php esc_html_e('Scan Site Now', 'wp-ai-assistant'); ?>
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <div class="wpai-sidebar">
            <div class="wpai-card wpai-card-highlight">
                <h3><?php esc_html_e('About WP AI Assistant', 'wp-ai-assistant'); ?></h3>
                <p><?php esc_html_e('Your intelligent WordPress companion that helps you:', 'wp-ai-assistant'); ?></p>
                <ul class="wpai-features-list">
                    <li><?php esc_html_e('Discover and use plugin features', 'wp-ai-assistant'); ?></li>
                    <li><?php esc_html_e('Navigate the admin interface', 'wp-ai-assistant'); ?></li>
                    <li><?php esc_html_e('Troubleshoot issues', 'wp-ai-assistant'); ?></li>
                    <li><?php esc_html_e('Learn WordPress best practices', 'wp-ai-assistant'); ?></li>
                    <li><?php esc_html_e('Get plugin recommendations', 'wp-ai-assistant'); ?></li>
                </ul>
            </div>

            <div class="wpai-card">
                <h3><?php esc_html_e('Quick Start', 'wp-ai-assistant'); ?></h3>
                <ol class="wpai-quick-start">
                    <li><?php esc_html_e('Add your Claude API key above', 'wp-ai-assistant'); ?></li>
                    <li><?php esc_html_e('Look for the chat bubble icon', 'wp-ai-assistant'); ?></li>
                    <li><?php esc_html_e('Click it and start asking questions!', 'wp-ai-assistant'); ?></li>
                </ol>
            </div>

            <div class="wpai-card">
                <h3><?php esc_html_e('Example Questions', 'wp-ai-assistant'); ?></h3>
                <ul class="wpai-examples">
                    <li>"<?php esc_html_e('What plugins do I have installed?', 'wp-ai-assistant'); ?>"</li>
                    <li>"<?php esc_html_e('How do I optimize images?', 'wp-ai-assistant'); ?>"</li>
                    <li>"<?php esc_html_e('Show me how to create a menu', 'wp-ai-assistant'); ?>"</li>
                    <li>"<?php esc_html_e('What security issues should I fix?', 'wp-ai-assistant'); ?>"</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    $('#wpai-trigger-scan').on('click', function() {
        var $button = $(this);
        $button.prop('disabled', true).text('<?php esc_attr_e('Scanning...', 'wp-ai-assistant'); ?>');

        $.post(ajaxurl, {
            action: 'wpai_trigger_scan',
            nonce: '<?php echo esc_js(wp_create_nonce('wpai_admin_nonce')); ?>'
        }, function(response) {
            if (response.success) {
                alert('<?php esc_html_e('Site scan completed successfully!', 'wp-ai-assistant'); ?>');
                location.reload();
            } else {
                alert('<?php esc_html_e('Scan failed. Please try again.', 'wp-ai-assistant'); ?>');
                $button.prop('disabled', false).text('<?php esc_attr_e('Refresh Scan Now', 'wp-ai-assistant'); ?>');
            }
        });
    });
});
</script>

<style>
.wpai-admin-page {
    max-width: 1400px;
}

.wpai-admin-content {
    display: flex;
    gap: 30px;
    margin-top: 20px;
}

.wpai-main-column {
    flex: 1;
}

.wpai-sidebar {
    width: 350px;
    flex-shrink: 0;
}

.wpai-card {
    background: #fff;
    border: 1px solid #ccd0d4;
    border-radius: 4px;
    padding: 20px;
    margin-bottom: 20px;
}

.wpai-card h2,
.wpai-card h3 {
    margin-top: 0;
}

.wpai-card-highlight {
    background: #f0f6fc;
    border-color: #0073aa;
}

.wpai-stats {
    list-style: none;
    padding: 0;
    margin: 15px 0;
}

.wpai-stats li {
    padding: 10px 0;
    border-bottom: 1px solid #e5e5e5;
    display: flex;
    justify-content: space-between;
}

.wpai-stats li:last-child {
    border-bottom: none;
}

.wpai-stat-label {
    font-weight: 600;
}

.wpai-features-list,
.wpai-examples,
.wpai-quick-start {
    margin: 10px 0;
    padding-left: 20px;
}

.wpai-features-list li,
.wpai-examples li,
.wpai-quick-start li {
    margin-bottom: 8px;
}

.wpai-examples li {
    font-style: italic;
    color: #555;
}

@media (max-width: 960px) {
    .wpai-admin-content {
        flex-direction: column;
    }

    .wpai-sidebar {
        width: 100%;
    }
}
</style>
