<?php
/**
 * Plugin Name: LP Custom Enhancer
 * Description: Custom UI + Stats cho LearnPress
 * Version: 1.0
 * Author: PP
 */


 if (defined('REST_REQUEST') && REST_REQUEST) {
    return;
}

 function lp_custom_notification_bar() {
    // ❗ Không chạy trong REST API
    if (defined('REST_REQUEST') && REST_REQUEST) return;

    if (is_singular('lp_course')) {

        if (is_user_logged_in()) {
            $user = wp_get_current_user();
            $message = "Chào " . $user->display_name . ", bạn đã sẵn sàng bắt đầu bài học hôm nay chưa?";
        } else {
            $message = "Đăng nhập để lưu tiến độ học tập!";
        }

        echo '<div style="
            position: sticky;
            top: 0;
            left: 0;
            width: 100%;
            background: #ff9800;
            color: white;
            padding: 10px;
            text-align: center;
            font-weight: bold;
            z-index: 9999;
        ">';
        echo $message;
        echo '</div>';
    }
}

add_action('wp_head', 'lp_custom_notification_bar');

// Shortcode hiển thị thông tin khóa học
function lp_course_info_shortcode($atts) {

    // ❗ tránh chạy trong REST API
    if (defined('REST_REQUEST') && REST_REQUEST) {
        return '';
    }

    $atts = shortcode_atts([
        'id' => 0
    ], $atts);

    $course_id = intval($atts['id']);

    if (!$course_id) return "Thiếu course ID";

    // 1. Đếm lesson (an toàn hơn)
    $lesson_count = 0;

    $args = [
        'post_type' => 'lp_lesson',
        'posts_per_page' => -1,
        'meta_query' => [
            [
                'key' => '_lp_course',
                'value' => $course_id
            ]
        ]
    ];

    $lessons = get_posts($args);
    $lesson_count = count($lessons);

    // 2. Duration
    $duration = get_post_meta($course_id, '_lp_duration', true);

    // 3. Trạng thái user (an toàn)
    $status = "Chưa đăng nhập";

    if (is_user_logged_in() && function_exists('learn_press_get_current_user')) {

        $user = learn_press_get_current_user();

        if ($user && method_exists($user, 'has_enrolled_course')) {

            if ($user->has_enrolled_course($course_id)) {
                $status = "Đã đăng ký";

                if (method_exists($user, 'has_completed_course') && $user->has_completed_course($course_id)) {
                    $status = "Đã hoàn thành";
                }
            } else {
                $status = "Chưa đăng ký";
            }
        }
    }

    // Output
    ob_start();
    ?>
    <div style="border:1px solid #ccc; padding:10px; margin-top:10px;">
        <p><strong>Số bài học:</strong> <?php echo $lesson_count; ?></p>
        <p><strong>Thời gian:</strong> <?php echo $duration ? $duration : 'N/A'; ?></p>
        <p><strong>Trạng thái:</strong> <?php echo $status; ?></p>
    </div>
    <?php
    return ob_get_clean();
}

add_shortcode('lp_course_info', 'lp_course_info_shortcode');

function lp_custom_styles() {

    // ❗ tránh lỗi REST API
    if (defined('REST_REQUEST') && REST_REQUEST) return;

    echo '<style>
    
    /* Nút Enroll */
    .lp-button,
    button.enroll-course {
        background-color: #4CAF50 !important;
        color: #fff !important;
        border: none !important;
    }

    /* Hover Enroll */
    .lp-button:hover,
    button.enroll-course:hover {
        background-color: #45a049 !important;
    }

    /* Nút Finish Course */
    .lp-button.finish-course,
    button.finish-course {
        background-color: #ff9800 !important;
        color: #fff !important;
        border: none !important;
    }

    /* Hover Finish */
    .lp-button.finish-course:hover,
    button.finish-course:hover {
        background-color: #e68900 !important;
    }

    </style>';
}

add_action('wp_head', 'lp_custom_styles');