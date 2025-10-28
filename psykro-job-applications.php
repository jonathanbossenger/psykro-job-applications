<?php
/**
 * Plugin Name:       Psykro Job Applications
 * Plugin URI:        https://github.com/jonathanbossenger/psykro-job-applications
 * Description:       WordPress plugin for managing job applications with custom applicant role and form submission
 * Version:           1.0.0
 * Requires at least: 6.8
 * Requires PHP:      8.1
 * Author:            Psykro
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       psykro-job-applications
 */

// Exit if accessed directly.
if (! defined('ABSPATH') ) {
    exit;
}

/**
 * Register custom applicant user role
 */
function psykro_job_apps_register_applicant_role()
{
    add_role(
        'applicant',
        __('Applicant', 'psykro-job-applications'),
        array(
        'read'         => true,
        'upload_files' => true,
        )
    );
}
register_activation_hook(__FILE__, 'psykro_job_apps_register_applicant_role');

/**
 * Register job application custom post type
 */
function psykro_job_apps_register_post_type()
{
    $labels = array(
    'name'               => __('Job Applications', 'psykro-job-applications'),
    'singular_name'      => __('Job Application', 'psykro-job-applications'),
    'menu_name'          => __('Job Applications', 'psykro-job-applications'),
    'add_new'            => __('Add New', 'psykro-job-applications'),
    'add_new_item'       => __('Add New Application', 'psykro-job-applications'),
    'edit_item'          => __('Edit Application', 'psykro-job-applications'),
    'new_item'           => __('New Application', 'psykro-job-applications'),
    'view_item'          => __('View Application', 'psykro-job-applications'),
    'search_items'       => __('Search Applications', 'psykro-job-applications'),
    'not_found'          => __('No applications found', 'psykro-job-applications'),
    'not_found_in_trash' => __('No applications found in trash', 'psykro-job-applications'),
    );

    $args = array(
    'labels'              => $labels,
    'public'              => false,
    'show_ui'             => true,
    'show_in_menu'        => true,
    'menu_icon'           => 'dashicons-id',
    'capability_type'     => 'post',
    'capabilities'        => array(
    'create_posts' => 'do_not_allow',
    ),
    'map_meta_cap'        => true,
    'hierarchical'        => false,
    'supports'            => array( 'title', 'custom-fields' ),
    'has_archive'         => false,
    'rewrite'             => false,
    'query_var'           => false,
    'show_in_rest'        => false,
    );

    register_post_type('job_application', $args);
}
add_action('init', 'psykro_job_apps_register_post_type');

/**
 * Register custom meta fields for job applications
 */
function psykro_job_apps_register_meta()
{
    register_post_meta(
        'job_application',
        'applicant_email',
        array(
        'type'         => 'string',
        'single'       => true,
        'show_in_rest' => false,
        )
    );

    register_post_meta(
        'job_application',
        'applicant_phone',
        array(
        'type'         => 'string',
        'single'       => true,
        'show_in_rest' => false,
        )
    );

    register_post_meta(
        'job_application',
        'applicant_resume_url',
        array(
        'type'         => 'string',
        'single'       => true,
        'show_in_rest' => false,
        )
    );

    register_post_meta(
        'job_application',
        'applicant_user_id',
        array(
        'type'         => 'integer',
        'single'       => true,
        'show_in_rest' => false,
        )
    );
}
add_action('init', 'psykro_job_apps_register_meta');

/**
 * Add custom columns to job applications list
 */
function psykro_job_apps_custom_columns( $columns )
{
    $new_columns = array(
    'cb'               => $columns['cb'],
    'title'            => __('Applicant Name', 'psykro-job-applications'),
    'applicant_email'  => __('Email', 'psykro-job-applications'),
    'applicant_phone'  => __('Phone', 'psykro-job-applications'),
    'applicant_resume' => __('Resume', 'psykro-job-applications'),
    'date'             => __('Date', 'psykro-job-applications'),
    );

    return $new_columns;
}
add_filter('manage_job_application_posts_columns', 'psykro_job_apps_custom_columns');

/**
 * Populate custom columns
 */
function psykro_job_apps_custom_column_content( $column, $post_id )
{
    switch ( $column ) {
    case 'applicant_email':
        echo esc_html(get_post_meta($post_id, 'applicant_email', true));
        break;
    case 'applicant_phone':
        echo esc_html(get_post_meta($post_id, 'applicant_phone', true));
        break;
    case 'applicant_resume':
        $resume_url = get_post_meta($post_id, 'applicant_resume_url', true);
        if ($resume_url ) {
            echo '<a href="' . esc_url($resume_url) . '" target="_blank">' . __('View Resume', 'psykro-job-applications') . '</a>';
        }
        break;
    }
}
add_action('manage_job_application_posts_custom_column', 'psykro_job_apps_custom_column_content', 10, 2);

/**
 * Handle form submission via AJAX
 */
function psykro_job_apps_handle_submission()
{
    // Check nonce
    if (! isset($_POST['nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'psykro_job_application') ) {
        wp_send_json_error(array( 'message' => __('Security check failed', 'psykro-job-applications') ));
    }

    // Check if user is logged in
    if (! is_user_logged_in() ) {
        wp_send_json_error(array( 'message' => __('You must be logged in to submit an application', 'psykro-job-applications') ));
    }

    // Get current user
    $current_user = wp_get_current_user();

    // Validate user has applicant role
    if (! in_array('applicant', $current_user->roles, true) && ! in_array('administrator', $current_user->roles, true) ) {
        wp_send_json_error(array( 'message' => __('You must be an applicant to submit an application', 'psykro-job-applications') ));
    }

    // Sanitize input
    $full_name = isset($_POST['fullName']) ? sanitize_text_field(wp_unslash($_POST['fullName'])) : '';
    $email     = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $phone     = isset($_POST['phone']) ? sanitize_text_field(wp_unslash($_POST['phone'])) : '';

    // Validate required fields
    if (empty($full_name) || empty($email) || empty($phone) ) {
        wp_send_json_error(array( 'message' => __('Please fill in all required fields', 'psykro-job-applications') ));
    }

    // Handle file upload
    $resume_url = '';
    if (! empty($_FILES['resume']['name']) ) {
        // Check file type
        $file_type = wp_check_filetype(sanitize_file_name(wp_unslash($_FILES['resume']['name'])));
        if ('pdf' !== $file_type['ext'] ) {
            wp_send_json_error(array( 'message' => __('Only PDF files are allowed', 'psykro-job-applications') ));
        }

        // Upload file
        include_once ABSPATH . 'wp-admin/includes/file.php';
        $upload = wp_handle_upload(
            $_FILES['resume'],
            array(
            'test_form' => false,
            'mimes'     => array( 'pdf' => 'application/pdf' ),
            )
        );

        if (isset($upload['error']) ) {
            wp_send_json_error(array( 'message' => $upload['error'] ));
        }

        $resume_url = $upload['url'];
    } else {
        wp_send_json_error(array( 'message' => __('Resume PDF is required', 'psykro-job-applications') ));
    }

    // Create post
    $post_id = wp_insert_post(
        array(
        'post_title'  => $full_name,
        'post_type'   => 'job_application',
        'post_status' => 'publish',
        'meta_input'  => array(
                'applicant_email'      => $email,
                'applicant_phone'      => $phone,
                'applicant_resume_url' => $resume_url,
                'applicant_user_id'    => $current_user->ID,
        ),
        )
    );

    if (is_wp_error($post_id) ) {
        wp_send_json_error(array( 'message' => __('Failed to submit application', 'psykro-job-applications') ));
    }

    wp_send_json_success(array( 'message' => __('Application submitted successfully!', 'psykro-job-applications') ));
}
add_action('wp_ajax_psykro_submit_job_application', 'psykro_job_apps_handle_submission');

/**
 * Register blocks
 */
function psykro_job_apps_block_init()
{
    if (function_exists('wp_register_block_types_from_metadata_collection') ) {
        wp_register_block_types_from_metadata_collection(
            __DIR__ . '/build',
            __DIR__ . '/build/blocks-manifest.php'
        );
    }
}
add_action('init', 'psykro_job_apps_block_init');

/**
 * Localize script for AJAX
 */
function psykro_job_apps_localize_script()
{
    if (has_block('psykro/job-application-form') ) {
        wp_localize_script(
            'psykro-job-application-form-view-script',
            'psykroJobAppData',
            array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('psykro_job_application'),
            )
        );
    }
}
add_action('wp_enqueue_scripts', 'psykro_job_apps_localize_script');
