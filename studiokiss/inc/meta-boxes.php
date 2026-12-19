<?php
/**
 * Native meta boxes for services, studios and requests.
 *
 * @package StudioKiss
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register meta boxes.
 */
function studiokiss_add_meta_boxes() {
	add_meta_box(
		'sk_service_details',
		__( 'Детали услуги', 'studiokiss' ),
		'studiokiss_service_meta_box',
		'sk_service',
		'normal',
		'high'
	);
	add_meta_box(
		'sk_studio_details',
		__( 'Детали студии', 'studiokiss' ),
		'studiokiss_studio_meta_box',
		'sk_studio',
		'normal',
		'high'
	);
	add_meta_box(
		'sk_request_details',
		__( 'Данные заявки', 'studiokiss' ),
		'studiokiss_request_meta_box',
		'sk_request',
		'side',
		'high'
	);
}
add_action( 'add_meta_boxes', 'studiokiss_add_meta_boxes' );

/**
 * Service meta box markup.
 *
 * @param WP_Post $post Current post.
 */
function studiokiss_service_meta_box( $post ) {
	wp_nonce_field( 'studiokiss_save_service', 'sk_service_nonce' );
	$price    = get_post_meta( $post->ID, '_sk_price', true );
	$duration = get_post_meta( $post->ID, '_sk_duration', true );
	$short    = get_post_meta( $post->ID, '_sk_short', true );
	$includes = get_post_meta( $post->ID, '_sk_includes', true );
	?>
	<div class="sk-fields">
		<p>
			<label for="sk_price"><strong><?php esc_html_e( 'Стоимость', 'studiokiss' ); ?></strong></label><br>
			<input type="text" id="sk_price" name="sk_price" class="widefat" value="<?php echo esc_attr( $price ); ?>" placeholder="<?php esc_attr_e( 'Например: от 12 000 ₽', 'studiokiss' ); ?>">
			<span class="description"><?php esc_html_e( 'Выводится на карточке услуги и на странице услуги.', 'studiokiss' ); ?></span>
		</p>
		<p>
			<label for="sk_duration"><strong><?php esc_html_e( 'Длительность', 'studiokiss' ); ?></strong></label><br>
			<input type="text" id="sk_duration" name="sk_duration" class="widefat" value="<?php echo esc_attr( $duration ); ?>" placeholder="<?php esc_attr_e( 'Например: 1,5 часа', 'studiokiss' ); ?>">
		</p>
		<p>
			<label for="sk_short"><strong><?php esc_html_e( 'Краткое описание', 'studiokiss' ); ?></strong></label><br>
			<textarea id="sk_short" name="sk_short" class="widefat" rows="3" maxlength="300"><?php echo esc_textarea( $short ); ?></textarea>
			<span class="description"><?php esc_html_e( 'Показывается на карточках услуги. Если пусто, берётся «Краткое содержание» записи.', 'studiokiss' ); ?></span>
		</p>
		<p>
			<label for="sk_includes"><strong><?php esc_html_e( 'Что входит в услугу', 'studiokiss' ); ?></strong></label><br>
			<textarea id="sk_includes" name="sk_includes" class="widefat" rows="4" placeholder="<?php esc_attr_e( 'Каждый пункт с новой строки', 'studiokiss' ); ?>"><?php echo esc_textarea( $includes ); ?></textarea>
		</p>
	</div>
	<?php
}

/**
 * Studio meta box markup.
 *
 * @param WP_Post $post Current post.
 */
function studiokiss_studio_meta_box( $post ) {
	wp_nonce_field( 'studiokiss_save_studio', 'sk_studio_nonce' );
	$price    = get_post_meta( $post->ID, '_sk_price', true );
	$area     = get_post_meta( $post->ID, '_sk_area', true );
	$capacity = get_post_meta( $post->ID, '_sk_capacity', true );
	$short    = get_post_meta( $post->ID, '_sk_short', true );
	$features = get_post_meta( $post->ID, '_sk_features', true );
	?>
	<div class="sk-fields">
		<p>
			<label for="sk_studio_price"><strong><?php esc_html_e( 'Стоимость аренды', 'studiokiss' ); ?></strong></label><br>
			<input type="text" id="sk_studio_price" name="sk_studio_price" class="widefat" value="<?php echo esc_attr( $price ); ?>" placeholder="<?php esc_attr_e( 'Например: 2 000 ₽/час', 'studiokiss' ); ?>">
		</p>
		<p>
			<label for="sk_area"><strong><?php esc_html_e( 'Площадь', 'studiokiss' ); ?></strong></label><br>
			<input type="text" id="sk_area" name="sk_area" class="widefat" value="<?php echo esc_attr( $area ); ?>" placeholder="<?php esc_attr_e( 'Например: 85 м²', 'studiokiss' ); ?>">
		</p>
		<p>
			<label for="sk_capacity"><strong><?php esc_html_e( 'Вместимость', 'studiokiss' ); ?></strong></label><br>
			<input type="text" id="sk_capacity" name="sk_capacity" class="widefat" value="<?php echo esc_attr( $capacity ); ?>" placeholder="<?php esc_attr_e( 'Например: до 15 гостей', 'studiokiss' ); ?>">
		</p>
		<p>
			<label for="sk_studio_short"><strong><?php esc_html_e( 'Краткое описание', 'studiokiss' ); ?></strong></label><br>
			<textarea id="sk_studio_short" name="sk_studio_short" class="widefat" rows="3" maxlength="300"><?php echo esc_textarea( $short ); ?></textarea>
			<span class="description"><?php esc_html_e( 'Показывается в анимированном баннере студий на главной.', 'studiokiss' ); ?></span>
		</p>
		<p>
			<label for="sk_features"><strong><?php esc_html_e( 'Оснащение и особенности', 'studiokiss' ); ?></strong></label><br>
			<textarea id="sk_features" name="sk_features" class="widefat" rows="4" placeholder="<?php esc_attr_e( 'Каждый пункт с новой строки', 'studiokiss' ); ?>"><?php echo esc_textarea( $features ); ?></textarea>
		</p>
	</div>
	<?php
}

/**
 * Request meta box markup (read only).
 *
 * @param WP_Post $post Current post.
 */
function studiokiss_request_meta_box( $post ) {
	$fields = array(
		'event' => __( 'Мероприятие', 'studiokiss' ),
		'name'  => __( 'ФИО', 'studiokiss' ),
		'phone' => __( 'Телефон', 'studiokiss' ),
		'email' => __( 'Электронная почта', 'studiokiss' ),
		'date'  => __( 'Предполагаемая дата', 'studiokiss' ),
	);
	echo '<div class="sk-fields">';
	foreach ( $fields as $key => $label ) {
		$value = get_post_meta( $post->ID, '_sk_' . $key, true );
		echo '<p><strong>' . esc_html( $label ) . ':</strong><br>' . esc_html( $value ? $value : '—' ) . '</p>';
	}
	echo '</div>';
}

/**
 * Save service meta.
 *
 * @param int $post_id Post ID.
 */
function studiokiss_save_service_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( ! isset( $_POST['sk_service_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['sk_service_nonce'] ) ), 'studiokiss_save_service' ) ) {
		return;
	}
	$fields = array(
		'_sk_price'    => 'sk_price',
		'_sk_duration' => 'sk_duration',
		'_sk_short'    => 'sk_short',
		'_sk_includes' => 'sk_includes',
	);
	foreach ( $fields as $meta_key => $field ) {
		$value = isset( $_POST[ $field ] ) ? wp_unslash( $_POST[ $field ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		if ( '_sk_includes' === $meta_key || '_sk_short' === $meta_key ) {
			$value = sanitize_textarea_field( $value );
		} else {
			$value = sanitize_text_field( $value );
		}
		if ( '' === $value ) {
			delete_post_meta( $post_id, $meta_key );
		} else {
			update_post_meta( $post_id, $meta_key, $value );
		}
	}
}
add_action( 'save_post_sk_service', 'studiokiss_save_service_meta' );

/**
 * Save studio meta.
 *
 * @param int $post_id Post ID.
 */
function studiokiss_save_studio_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( ! isset( $_POST['sk_studio_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['sk_studio_nonce'] ) ), 'studiokiss_save_studio' ) ) {
		return;
	}
	$fields = array(
		'_sk_price'    => 'sk_studio_price',
		'_sk_area'     => 'sk_area',
		'_sk_capacity' => 'sk_capacity',
		'_sk_short'    => 'sk_studio_short',
		'_sk_features' => 'sk_features',
	);
	foreach ( $fields as $meta_key => $field ) {
		$value = isset( $_POST[ $field ] ) ? wp_unslash( $_POST[ $field ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		if ( '_sk_short' === $meta_key || '_sk_features' === $meta_key ) {
			$value = sanitize_textarea_field( $value );
		} else {
			$value = sanitize_text_field( $value );
		}
		if ( '' === $value ) {
			delete_post_meta( $post_id, $meta_key );
		} else {
			update_post_meta( $post_id, $meta_key, $value );
		}
	}
}
add_action( 'save_post_sk_studio', 'studiokiss_save_studio_meta' );
