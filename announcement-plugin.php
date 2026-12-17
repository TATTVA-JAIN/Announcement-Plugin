
cat > announcement-plugin.php <<'PHP'
<?php
/*
Plugin Name: Announcement Plugin
Description: Add and display up to 5 announcements.
Version: 3.0
Author: Tattva
*/
if (!defined('ABSPATH')) {
    exit;
}

function announcement_menu() {
    add_menu_page(
        'Announcements',
        'Add Announcement',
        'manage_options',
        'announcement',
        'announcement_page'
    );
}

add_action('admin_menu', 'announcement_menu');

function announcement_page() {
    if (!current_user_can('manage_options')) {
        return;
    }

    $stored = get_option('announcement_messages', false);

    if ($stored === false) {
        $old_message = get_option('announcement_message', '');
        $stored = !empty($old_message) ? array($old_message) : array();
        update_option('announcement_messages', $stored);
    }

    if (!is_array($stored)) {
        $stored = array();
    }

    $announcements = array_slice(
        array_pad(array_values($stored), 5, ''),
        0,
        5
    );

    if (isset($_POST['announcements'])) {
        check_admin_referer('save_announcement');

        $updated = array();

        for ($i = 0; $i < 5; $i++) {
            $message = isset($_POST['announcements'][$i])
                ? wp_unslash($_POST['announcements'][$i])
                : '';

            if (!is_string($message)) {
                $message = '';
            }

            $updated[] = sanitize_text_field($message);
        }

        update_option('announcement_messages', $updated);
        delete_option('announcement_message');

        $announcements = $updated;

        echo '<div class="notice notice-success"><p>Announcements saved successfully.</p></div>';
    }

    echo '<h2>Add Announcements</h2>';
    echo '<form method="post">';

    wp_nonce_field('save_announcement');

    for ($i = 0; $i < 5; $i++) {
        echo '<p>';
        echo '<label>Announcement ' . ($i + 1) . '</label><br>';
        echo '<input type="text" name="announcements[]" value="' . esc_attr($announcements[$i]) . '" placeholder="Enter announcement" style="width:400px; max-width:100%;">';
        echo '</p>';
    }

    submit_button('Save Announcements');

    echo '</form>';
}

function display_announcement() {
    $announcements = get_option('announcement_messages', array());

    if (!is_array($announcements)) {
        return '';
    }

    $output = '<ul>';

    foreach ($announcements as $announcement) {
        if (!empty($announcement)) {
            $output .= '<li>' . esc_html($announcement) . '</li>';
        }
    }

    $output .= '</ul>';

    return $output;
}

add_shortcode('announcement', 'display_announcement');
PHP
