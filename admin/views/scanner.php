<?php
/**
 * Site Scanner page template.
 *
 * @package    WP_AI_Assistant
 * @subpackage WP_AI_Assistant/admin/views
 */

if (!defined('ABSPATH')) {
    exit;
}

$scanner = new WPAI_Site_Scanner();
$site_data = $scanner->get_scan_data();
$last_scan = get_option('wpai_last_scan_time');
?>

<div class="wrap wpai-scanner-page">
    <h1><?php esc_html_e('Site Scanner', 'wp-ai-assistant'); ?></h1>

    <p><?php esc_html_e('The AI Assistant uses this data to provide personalized help about your WordPress site.', 'wp-ai-assistant'); ?></p>

    <div class="wpai-scanner-header">
        <div>
            <strong><?php esc_html_e('Last Scan:', 'wp-ai-assistant'); ?></strong>
            <?php echo $last_scan ? esc_html(human_time_diff($last_scan, time()) . ' ago') : esc_html__('Never', 'wp-ai-assistant'); ?>
        </div>
        <button type="button" class="button button-primary" id="wpai-trigger-scan">
            <?php esc_html_e('Refresh Scan Now', 'wp-ai-assistant'); ?>
        </button>
    </div>

    <?php if ($site_data): ?>
        <div class="wpai-scan-results">
            <!-- WordPress Core -->
            <div class="wpai-section">
                <h2><?php esc_html_e('WordPress Core', 'wp-ai-assistant'); ?></h2>
                <table class="wp-list-table widefat fixed striped">
                    <tbody>
                        <tr>
                            <td><strong><?php esc_html_e('Version', 'wp-ai-assistant'); ?></strong></td>
                            <td><?php echo esc_html($site_data['wordpress']['version']); ?></td>
                        </tr>
                        <tr>
                            <td><strong><?php esc_html_e('Multisite', 'wp-ai-assistant'); ?></strong></td>
                            <td><?php echo $site_data['wordpress']['multisite'] ? esc_html__('Yes', 'wp-ai-assistant') : esc_html__('No', 'wp-ai-assistant'); ?></td>
                        </tr>
                        <tr>
                            <td><strong><?php esc_html_e('Language', 'wp-ai-assistant'); ?></strong></td>
                            <td><?php echo esc_html($site_data['wordpress']['language']); ?></td>
                        </tr>
                        <tr>
                            <td><strong><?php esc_html_e('Site URL', 'wp-ai-assistant'); ?></strong></td>
                            <td><?php echo esc_html($site_data['wordpress']['site_url']); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Plugins -->
            <div class="wpai-section">
                <h2><?php esc_html_e('Installed Plugins', 'wp-ai-assistant'); ?></h2>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th><?php esc_html_e('Plugin Name', 'wp-ai-assistant'); ?></th>
                            <th><?php esc_html_e('Version', 'wp-ai-assistant'); ?></th>
                            <th><?php esc_html_e('Status', 'wp-ai-assistant'); ?></th>
                            <th><?php esc_html_e('Features', 'wp-ai-assistant'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($site_data['plugins'] as $plugin): ?>
                            <tr>
                                <td>
                                    <strong><?php echo esc_html($plugin['name']); ?></strong>
                                    <?php if (isset($plugin['is_smashballoon']) && $plugin['is_smashballoon']): ?>
                                        <span class="wpai-badge wpai-badge-sb"><?php esc_html_e('Smash Balloon', 'wp-ai-assistant'); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo esc_html($plugin['version']); ?></td>
                                <td>
                                    <?php if ($plugin['is_active']): ?>
                                        <span class="wpai-badge wpai-badge-active"><?php esc_html_e('Active', 'wp-ai-assistant'); ?></span>
                                    <?php else: ?>
                                        <span class="wpai-badge wpai-badge-inactive"><?php esc_html_e('Inactive', 'wp-ai-assistant'); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    if ($plugin['is_active'] && !empty($plugin['features'])) {
                                        echo esc_html(implode(', ', array_slice($plugin['features'], 0, 3)));
                                        if (count($plugin['features']) > 3) {
                                            echo ' <span class="wpai-more">+' . (count($plugin['features']) - 3) . ' more</span>';
                                        }
                                    } else {
                                        echo '—';
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Theme -->
            <?php if (isset($site_data['theme'])): ?>
            <div class="wpai-section">
                <h2><?php esc_html_e('Active Theme', 'wp-ai-assistant'); ?></h2>
                <table class="wp-list-table widefat fixed striped">
                    <tbody>
                        <tr>
                            <td><strong><?php esc_html_e('Name', 'wp-ai-assistant'); ?></strong></td>
                            <td><?php echo esc_html($site_data['theme']['name']); ?></td>
                        </tr>
                        <tr>
                            <td><strong><?php esc_html_e('Version', 'wp-ai-assistant'); ?></strong></td>
                            <td><?php echo esc_html($site_data['theme']['version']); ?></td>
                        </tr>
                        <tr>
                            <td><strong><?php esc_html_e('Author', 'wp-ai-assistant'); ?></strong></td>
                            <td><?php echo esc_html($site_data['theme']['author']); ?></td>
                        </tr>
                        <?php if ($site_data['theme']['is_child_theme']): ?>
                        <tr>
                            <td><strong><?php esc_html_e('Parent Theme', 'wp-ai-assistant'); ?></strong></td>
                            <td><?php echo esc_html($site_data['theme']['parent_theme']); ?></td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>

            <!-- Custom Post Types -->
            <?php if (!empty($site_data['post_types'])): ?>
            <div class="wpai-section">
                <h2><?php esc_html_e('Custom Post Types', 'wp-ai-assistant'); ?></h2>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th><?php esc_html_e('Name', 'wp-ai-assistant'); ?></th>
                            <th><?php esc_html_e('Label', 'wp-ai-assistant'); ?></th>
                            <th><?php esc_html_e('Public', 'wp-ai-assistant'); ?></th>
                            <th><?php esc_html_e('Hierarchical', 'wp-ai-assistant'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($site_data['post_types'] as $cpt): ?>
                            <tr>
                                <td><code><?php echo esc_html($cpt['name']); ?></code></td>
                                <td><?php echo esc_html($cpt['label']); ?></td>
                                <td><?php echo $cpt['public'] ? '✓' : '—'; ?></td>
                                <td><?php echo $cpt['hierarchical'] ? '✓' : '—'; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="notice notice-info">
            <p><?php esc_html_e('No scan data available. Click "Refresh Scan Now" to scan your site.', 'wp-ai-assistant'); ?></p>
        </div>
    <?php endif; ?>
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
.wpai-scanner-page {
    max-width: 1400px;
}

.wpai-scanner-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 20px 0;
    padding: 15px;
    background: #fff;
    border: 1px solid #ccd0d4;
    border-radius: 4px;
}

.wpai-scan-results {
    margin-top: 20px;
}

.wpai-section {
    margin-bottom: 30px;
    background: #fff;
    border: 1px solid #ccd0d4;
    border-radius: 4px;
    padding: 20px;
}

.wpai-section h2 {
    margin-top: 0;
    padding-bottom: 10px;
    border-bottom: 1px solid #e5e5e5;
}

.wpai-badge {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 3px;
    font-size: 12px;
    font-weight: 600;
}

.wpai-badge-active {
    background: #d4edda;
    color: #155724;
}

.wpai-badge-inactive {
    background: #f8d7da;
    color: #721c24;
}

.wpai-badge-sb {
    background: #667eea;
    color: #fff;
}

.wpai-more {
    color: #666;
    font-style: italic;
}
</style>
