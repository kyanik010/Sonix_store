<?php
/**
 * Secure Contact Form Submission Handler via admin-post.php
 *
 * @package SONIX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sonix_handle_contact_submission() {
	if ( ! isset( $_POST['sonix_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sonix_contact_nonce'] ) ), 'sonix_contact_submit' ) ) {
		wp_die( esc_html__( 'فشل التحقق الأمني للطلب.', 'sonix' ), 403 );
	}

	$name     = isset( $_POST['contact_name'] ) ? sanitize_text_field( wp_unslash( $_POST['contact_name'] ) ) : '';
	$email    = isset( $_POST['contact_email'] ) ? sanitize_email( wp_unslash( $_POST['contact_email'] ) ) : '';
	$whatsapp = isset( $_POST['contact_whatsapp'] ) ? sanitize_text_field( wp_unslash( $_POST['contact_whatsapp'] ) ) : '';
	$topic    = isset( $_POST['contact_topic'] ) ? sanitize_text_field( wp_unslash( $_POST['contact_topic'] ) ) : '';
	$message  = isset( $_POST['contact_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['contact_message'] ) ) : '';
	$redirect = isset( $_POST['redirect_to'] ) ? esc_url_raw( wp_unslash( $_POST['redirect_to'] ) ) : sonix_get_page_url( 'contact', 'page-templates/template-contact.php' );

	if ( empty( $name ) || empty( $email ) || ! is_email( $email ) || empty( $message ) ) {
		wp_safe_redirect( add_query_arg( 'contact_status', 'error', $redirect ) );
		exit;
	}

	$admin_email = get_option( 'admin_email' );
	$subject     = sprintf( '[%s] رسالة جديدة من %s', get_bloginfo( 'name' ), $name );
	$body        = "الاسم: {$name}\n"
		. "البريد الإلكتروني: {$email}\n"
		. "رقم الواتساب: {$whatsapp}\n"
		. "نوع الاستفسار: {$topic}\n\n"
		. "نص الرسالة:\n{$message}\n";

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);

	wp_mail( $admin_email, $subject, $body, $headers );

	wp_safe_redirect( add_query_arg( 'contact_status', 'sent', $redirect ) );
	exit;
}
add_action( 'admin_post_sonix_contact_form', 'sonix_handle_contact_submission' );
add_action( 'admin_post_nopriv_sonix_contact_form', 'sonix_handle_contact_submission' );
