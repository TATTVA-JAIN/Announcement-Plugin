<?php
/*
Plugin Name: Announcement Plugin
Description: Add and display announcements.
Version: 1.0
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
    if (isset($_POST['message'])) {
        check_admin_referer('save_announcement');
        update_option('announcement_message', sanitize_text_field($_POST['message']));
    }

    echo '<h2>Add Announcement</h2>';
    echo '<form method="post">';
    wp_nonce_field('save_announcement');
    echo '<input type="text" name="message" placeholder="Enter announcement">';
    submit_button('Add Announcement');
    echo '</form>';
}

function display_announcement() {
    return esc_html(get_option('announcement_message', ''));
}

add_shortcode('announcement', 'display_announcement');
