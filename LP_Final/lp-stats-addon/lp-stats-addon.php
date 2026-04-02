<?php
/**
 * Plugin Name: LearnPress Stats Dashboard
 * Description: Hiển thị thống kê LearnPress
 * Version: 1.0
 * Author: PP
 */

function lp_total_courses() {
    return wp_count_posts('lp_course')->publish;
}

function lp_total_students() {
    global $wpdb;

    $table = $wpdb->prefix . 'learnpress_user_items';

    $result = $wpdb->get_var("
        SELECT COUNT(DISTINCT user_id)
        FROM $table
        WHERE item_type = 'lp_course'
    ");

    return $result ? $result : 0;
}

function lp_total_completed_courses() {
    global $wpdb;

    $table = $wpdb->prefix . 'learnpress_user_items';

    $result = $wpdb->get_var("
        SELECT COUNT(*)
        FROM $table
        WHERE status = 'completed'
        AND item_type = 'lp_course'
    ");

    return $result ? $result : 0;
}

function lp_stats_dashboard_widget() {
    echo "<h3>LearnPress Statistics</h3>";
    echo "<p>Tổng khóa học: " . lp_total_courses() . "</p>";
    echo "<p>Tổng học viên: " . lp_total_students() . "</p>";
    echo "<p>Khóa học hoàn thành: " . lp_total_completed_courses() . "</p>";
}

function lp_add_dashboard_widget() {
    wp_add_dashboard_widget(
        'lp_stats_widget',
        'LearnPress Stats',
        'lp_stats_dashboard_widget'
    );
}

add_action('wp_dashboard_setup', 'lp_add_dashboard_widget');

function lp_total_stats_shortcode() {
    ob_start();
    ?>
    <div style="border:1px solid #ccc; padding:10px;">
        <h3>Thống kê LearnPress</h3>
        <p>Tổng khóa học: <?php echo lp_total_courses(); ?></p>
        <p>Tổng học viên: <?php echo lp_total_students(); ?></p>
        <p>Khóa học hoàn thành: <?php echo lp_total_completed_courses(); ?></p>
    </div>
    <?php
    return ob_get_clean();
}

add_shortcode('lp_total_stats', 'lp_total_stats_shortcode');