
<?php
/*
Plugin Name: Announcement Plugin
Description: Add and display up to 5 announcements.
Version: 2.0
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

    $announcements = get_option('announcement_messages', array());

    if (!is_array($announcements)) {
        $announcements = array();
    }

    if (empty($announcements)) {
        $old_message = get_option('announcement_message', '');

        if (!empty($old_message)) {
            $announcements[] = $old_message;
            update_option('announcement_messages', $announcements);
        }
    }

    if (isset($_POST['message'])) {
        check_admin_referer('save_announcement');

        $message = sanitize_text_field(wp_unslash($_POST['message']));

        if (!empty($message) && count($announcements) < 5) {
            $announcements[] = $message;
            update_option('announcement_messages', $announcements);
            echo '<div class="notice notice-success"><p>Announcement added successfully.</p></div>';
        }
    }

    echo '<h2>Add Announcement</h2>';

    if (count($announcements) < 5) {
        echo '<form method="post">';
        wp_nonce_field('save_announcement');
        echo '<input type="text" name="message" placeholder="Enter announcement" required>';
        submit_button('Add Announcement');
        echo '</form>';
    } else {
        echo '<p>You have reached the maximum limit of 5 announcements.</p>';
    }

    echo '<h3>Current Announcements</h3>';
    echo '<ol>';

    foreach ($announcements as $announcement) {
        echo '<li>' . esc_html($announcement) . '</li>';
    }

    echo '</ol>';
}

function display_announcement() {
    $announcements = get_option('announcement_messages', array());

    if (!is_array($announcements) || empty($announcements)) {
        return '';
    }

    $output = '<ul>';

    foreach ($announcements as $announcement) {
        $output .= '<li>' . esc_html($announcement) . '</li>';
    }

    $output .= '</ul>';

    return $output;
}

add_shortcode('announcement', 'display_announcement');
