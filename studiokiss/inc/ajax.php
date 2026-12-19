<?php
/**
 * AJAX handler for the booking form.
 *
 * @package StudioKiss
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handle the "Заказать мероприятие" form.
 */
function studiokiss_handle_booking() {
	check_ajax_referer( 'sk_booking', 'nonce' );

	// Honeypot: silently accept bot submissions without doing anything.
	$honeypot = isset( $_POST['website'] ) ? sanitize_text_field( wp_unslash( $_POST['website'] ) ) : '';
	if ( '' !== $honeypot ) {
		wp_send_json_success( array( 'message' => __( 'Спасибо! Заявка отправлена.', 'studiokiss' ) ) );
	}

	$event = isset( $_POST['event'] ) ? sanitize_text_field( wp_unslash( $_POST['event'] ) ) : '';
	$name  = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$phone = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$date  = isset( $_POST['date'] ) ? sanitize_text_field( wp_unslash( $_POST['date'] ) ) : '';

	$errors = array();
	if ( '' === $event ) {
		$errors['event'] = __( 'Выберите мероприятие.', 'studiokiss' );
	}
	if ( '' === $name ) {
		$errors['name'] = __( 'Укажите ваше ФИО.', 'studiokiss' );
	}
	if ( '' === $phone ) {
		$errors['phone'] = __( 'Укажите телефон для связи.', 'studiokiss' );
	}
	if ( '' === $email || ! is_email( $email ) ) {
		$errors['email'] = __( 'Укажите корректный адрес электронной почты.', 'studiokiss' );
	}
	if ( '' === $date ) {
		$errors['date'] = __( 'Укажите предполагаемую дату.', 'studiokiss' );
	}

	if ( $errors ) {
		wp_send_json_error(
			array(
				'message' => __( 'Пожалуйста, проверьте заполнение полей формы.', 'studiokiss' ),
				'errors'  => $errors,
			),
			422
		);
	}

	$admin_email = get_option( 'admin_email' );
	$subject     = sprintf( __( 'Новая заявка на мероприятие — %s', 'studiokiss' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) );
	$lines       = array(
		__( 'Новая заявка с сайта StudioKiss', 'studiokiss' ),
		'',
		__( 'Мероприятие: ', 'studiokiss' ) . $event,
		__( 'ФИО: ', 'studiokiss' ) . $name,
		__( 'Телефон: ', 'studiokiss' ) . $phone,
		__( 'Электронная почта: ', 'studiokiss' ) . $email,
		__( 'Предполагаемая дата: ', 'studiokiss' ) . $date,
		'',
		__( 'Отправлено: ', 'studiokiss' ) . wp_date( 'd.m.Y H:i' ),
		'',
		__( 'Страница отправки: ', 'studiokiss' ) . wp_get_referer(),
	);
	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);

	// Store the request in the admin area even if email delivery is not configured.
	$request_id = wp_insert_post(
		array(
			'post_type'   => 'sk_request',
			'post_status' => 'private',
			'post_title'  => sprintf( '%s — %s', $name, $event ),
			'meta_input'  => array(
				'_sk_event' => $event,
				'_sk_name'  => $name,
				'_sk_phone' => $phone,
				'_sk_email' => $email,
				'_sk_date'  => $date,
			),
		),
		true
	);

	$sent = wp_mail( $admin_email, $subject, implode( "\n", $lines ), $headers );

	if ( is_wp_error( $request_id ) && ! $sent ) {
		wp_send_json_error(
			array(
				'message' => __( 'Не удалось сохранить заявку. Пожалуйста, позвоните нам.', 'studiokiss' ),
			),
			500
		);
	}

	wp_send_json_success(
		array(
			'message' => __( 'Спасибо! Заявка отправлена. Менеджер свяжется с вами в течение 15 минут в рабочее время.', 'studiokiss' ),
		)
	);
}
add_action( 'wp_ajax_sk_booking', 'studiokiss_handle_booking' );
add_action( 'wp_ajax_nopriv_sk_booking', 'studiokiss_handle_booking' );
