<?php

if ( ! defined('ABSPATH') ) {
    exit; // Exit if accessed directly.
}


add_filter( 'comment_form_fields', 'dostart_comment_field_to_bottom' );

/**
 * Comment Field to Bottom
 * @param $fields
 * @return mixed
 */
function dostart_comment_field_to_bottom( $fields ) {
	if ( ! isset( $fields['comment'] ) ) {
		return $fields;
	}
	$comment_field = $fields['comment'];
	unset( $fields['comment'] );
	$fields['comment'] = $comment_field;
	return $fields;
}


/**
 * Hide Dostart Theme Notice.
 */
add_action( 'wp_ajax_dostart_admin_notice_ajax_object_save', 'dostart_admin_notice_ajax_object_callback' );

function dostart_admin_notice_ajax_object_callback() {
   

	check_ajax_referer('dostart_theme_notice_status');

	if ( ! current_user_can('edit_theme_options') ) {
		wp_send_json_error( array( 'message' => 'forbidden' ), 403 );
	}

	update_option('dostart_theme_notice', 1);
	wp_send_json_success( array( 'message' => 'success' ) );

}




