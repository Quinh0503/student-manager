<?php
if (!defined('ABSPATH')) {
    exit;
}

class SM_Student_Shortcode {
    public function __construct() {
        add_shortcode('danh_sach_sinh_vien', array($this, 'render_student_list'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
    }

    public function enqueue_assets() {
        wp_enqueue_style(
            'sm-student-style',
            SM_PLUGIN_URL . 'assets/student-manager.css',
            array(),
            '1.0.0'
        );
    }

    public function render_student_list() {
        $args = array(
            'post_type'      => 'student',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'orderby'        => 'date',
            'order'          => 'DESC'
        );

        $query = new WP_Query($args);

        ob_start();
        ?>
        <table class="sm-student-table">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>MSSV</th>
                    <th>Họ tên</th>
                    <th>Lớp</th>
                    <th>Ngày sinh</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($query->have_posts()) : ?>
                    <?php $stt = 1; ?>
                    <?php while ($query->have_posts()) : $query->the_post(); ?>
                        <?php
                        $student_id = get_the_ID();
                        $mssv = get_post_meta($student_id, '_sm_mssv', true);
                        $major = get_post_meta($student_id, '_sm_major', true);
                        $dob = get_post_meta($student_id, '_sm_dob', true);
                        ?>
                        <tr>
                            <td><?php echo esc_html($stt); ?></td>
                            <td><?php echo esc_html($mssv); ?></td>
                            <td><?php echo esc_html(get_the_title()); ?></td>
                            <td><?php echo esc_html($major); ?></td>
                            <td><?php echo esc_html($dob); ?></td>
                        </tr>
                        <?php $stt++; ?>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                <?php else : ?>
                    <tr>
                        <td colspan="5">Chưa có sinh viên nào.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php
        return ob_get_clean();
    }
}
