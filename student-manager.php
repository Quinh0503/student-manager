<?php
/**
 * Plugin Name: Student Manager
 * Plugin URI:  https://example.com/student-manager
 * Description: Plugin quản lý sinh viên: tạo Custom Post Type, Meta Box và shortcode hiển thị danh sách sinh viên.
 * Version:     1.0.0
 * Author:      Quinh Quinh
 * License:     GPL2
 * Text Domain: student-manager
 */

if (!defined('ABSPATH')) {
    exit;
}

define('SM_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('SM_PLUGIN_URL', plugin_dir_url(__FILE__));

require_once SM_PLUGIN_PATH . 'includes/class-student-cpt.php';
require_once SM_PLUGIN_PATH . 'includes/class-student-metabox.php';
require_once SM_PLUGIN_PATH . 'includes/class-student-shortcode.php';

function sm_init_plugin() {
    new SM_Student_CPT();
    new SM_Student_Metabox();
    new SM_Student_Shortcode();
}
add_action('plugins_loaded', 'sm_init_plugin');

function sm_activate_plugin() {
    $cpt = new SM_Student_CPT();
    $cpt->register_student_cpt();
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'sm_activate_plugin');

function sm_deactivate_plugin() {
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'sm_deactivate_plugin');
