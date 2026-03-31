<?php
/**
 * Plugin Name: LearnPress Stats Dashboard
 * Description: Hiển thị thống kê khóa học LearnPress
 * Version: 1.0
 * Author: Tobico
 */

if (!defined('ABSPATH')) exit;

// Tổng số khóa học
function lp_total_courses() {
    $courses = get_posts(array(
        'post_type' => 'lp_course',
        'post_status' => 'publish',
        'numberposts' => -1
    ));
    return count($courses);
}

// Tổng số học viên
function lp_total_students() {
    $users = get_users(array('role' => 'subscriber'));
    return count($users);
}

// Widget dashboard
function lp_stats_dashboard_widget() {
    echo "<h3>📊 Thống kê LearnPress</h3>";
    echo "<p>Tổng khóa học: " . lp_total_courses() . "</p>";
    echo "<p>Tổng học viên: " . lp_total_students() . "</p>";
}

function lp_add_dashboard_widget() {
    wp_add_dashboard_widget(
        'lp_stats_widget',
        'LearnPress Stats',
        'lp_stats_dashboard_widget'
    );
}

add_action('wp_dashboard_setup', 'lp_add_dashboard_widget');
