<?php
if (!defined('ABSPATH')) {
    exit;
}

class SM_Student_Metabox {
    public function __construct() {
        add_action('add_meta_boxes', array($this, 'add_student_metabox'));
        add_action('save_post_student', array($this, 'save_student_metabox'));
    }

    public function add_student_metabox() {
        add_meta_box(
            'sm_student_info',
            'Thông tin sinh viên',
            array($this, 'render_student_metabox'),
            'student',
            'normal',
            'high'
        );
    }

    public function render_student_metabox($post) {
        wp_nonce_field('sm_save_student_info', 'sm_student_nonce');

        $mssv = get_post_meta($post->ID, '_sm_mssv', true);
        $major = get_post_meta($post->ID, '_sm_major', true);
        $dob = get_post_meta($post->ID, '_sm_dob', true);

        $majors = array(
            'CNTT' => 'CNTT',
            'Kinh tế' => 'Kinh tế',
            'Marketing' => 'Marketing'
        );
        ?>
        <table class="form-table">
            <tr>
                <th><label for="sm_mssv">Mã số sinh viên</label></th>
                <td>
                    <input type="text" id="sm_mssv" name="sm_mssv" value="<?php echo esc_attr($mssv); ?>" class="regular-text">
                </td>
            </tr>
            <tr>
                <th><label for="sm_major">Lớp/Chuyên ngành</label></th>
                <td>
                    <select id="sm_major" name="sm_major">
                        <option value="">-- Chọn chuyên ngành --</option>
                        <?php foreach ($majors as $value => $label) : ?>
                            <option value="<?php echo esc_attr($value); ?>" <?php selected($major, $value); ?>>
                                <?php echo esc_html($label); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="sm_dob">Ngày sinh</label></th>
                <td>
                    <input type="date" id="sm_dob" name="sm_dob" value="<?php echo esc_attr($dob); ?>">
                </td>
            </tr>
        </table>
        <?php
    }

    public function save_student_metabox($post_id) {
        if (!isset($_POST['sm_student_nonce'])) {
            return;
        }

        if (!wp_verify_nonce($_POST['sm_student_nonce'], 'sm_save_student_info')) {
            return;
        }

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        if (isset($_POST['sm_mssv'])) {
            update_post_meta($post_id, '_sm_mssv', sanitize_text_field($_POST['sm_mssv']));
        }

        if (isset($_POST['sm_major'])) {
            $allowed_majors = array('CNTT', 'Kinh tế', 'Marketing');
            $major = sanitize_text_field($_POST['sm_major']);
            if (in_array($major, $allowed_majors, true)) {
                update_post_meta($post_id, '_sm_major', $major);
            } else {
                delete_post_meta($post_id, '_sm_major');
            }
        }

        if (isset($_POST['sm_dob'])) {
            update_post_meta($post_id, '_sm_dob', sanitize_text_field($_POST['sm_dob']));
        }
    }
}
