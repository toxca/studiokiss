<?php
/**
 * Customizer settings for StudioKiss.
 *
 * @package StudioKiss
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register customizer panel, sections and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function studiokiss_customize_register( $wp_customize ) {
	$defaults = studiokiss_defaults();

	$wp_customize->add_panel(
		'studiokiss_panel',
		array(
			'title'       => __( 'StudioKiss: настройки сайта', 'studiokiss' ),
			'description' => __( 'Контакты, социальные сети, реквизиты и тексты главной страницы.', 'studiokiss' ),
			'priority'    => 20,
		)
	);

	/* Контакты и реквизиты */
	$wp_customize->add_section(
		'studiokiss_contacts',
		array(
			'title' => __( 'Контакты и реквизиты', 'studiokiss' ),
			'panel' => 'studiokiss_panel',
		)
	);

	$contact_fields = array(
		'sk_phone'      => array(
			'label'   => __( 'Телефон (основной)', 'studiokiss' ),
			'sanitize' => 'sanitize_text_field',
		),
		'sk_phone2'     => array(
			'label'   => __( 'Телефон (дополнительный)', 'studiokiss' ),
			'sanitize' => 'sanitize_text_field',
		),
		'sk_email'      => array(
			'label'   => __( 'Электронная почта', 'studiokiss' ),
			'sanitize' => 'sanitize_email',
		),
		'sk_address'    => array(
			'label'   => __( 'Адрес', 'studiokiss' ),
			'sanitize' => 'sanitize_text_field',
		),
		'sk_hours'      => array(
			'label'   => __( 'Часы работы', 'studiokiss' ),
			'sanitize' => 'sanitize_text_field',
		),
		'sk_requisites' => array(
			'label'   => __( 'Реквизиты организации', 'studiokiss' ),
			'sanitize' => 'sanitize_text_field',
		),
	);

	foreach ( $contact_fields as $key => $field ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => isset( $defaults[ $key ] ) ? $defaults[ $key ] : '',
				'sanitize_callback' => $field['sanitize'],
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'   => $field['label'],
				'section' => 'studiokiss_contacts',
				'type'    => 'text',
			)
		);
	}

	/* Социальные сети */
	$wp_customize->add_section(
		'studiokiss_socials',
		array(
			'title'       => __( 'Социальные сети', 'studiokiss' ),
			'description' => __( 'Оставьте поле пустым, чтобы скрыть кнопку.', 'studiokiss' ),
			'panel'       => 'studiokiss_panel',
		)
	);

	$social_fields = array(
		'sk_social_vk' => __( 'ВКонтакте', 'studiokiss' ),
		'sk_social_tg' => __( 'Telegram', 'studiokiss' ),
		'sk_social_wa' => __( 'WhatsApp', 'studiokiss' ),
	);

	foreach ( $social_fields as $key => $label ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => isset( $defaults[ $key ] ) ? $defaults[ $key ] : '',
				'sanitize_callback' => 'esc_url_raw',
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'   => $label,
				'section' => 'studiokiss_socials',
				'type'    => 'url',
			)
		);
	}

	/* Тексты главной */
	$wp_customize->add_section(
		'studiokiss_home',
		array(
			'title' => __( 'Тексты главной страницы', 'studiokiss' ),
			'panel' => 'studiokiss_panel',
		)
	);

	$wp_customize->add_setting(
		'sk_hero_eyebrow',
		array(
			'default'           => $defaults['sk_hero_eyebrow'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'sk_hero_eyebrow',
		array(
			'label'   => __( 'Надзаголовок на главной', 'studiokiss' ),
			'section' => 'studiokiss_home',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'sk_hero_title',
		array(
			'default'           => $defaults['sk_hero_title'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'sk_hero_title',
		array(
			'label'   => __( 'Заголовок на главной', 'studiokiss' ),
			'section' => 'studiokiss_home',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'sk_hero_subtitle',
		array(
			'default'           => $defaults['sk_hero_subtitle'],
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'sk_hero_subtitle',
		array(
			'label'   => __( 'Подзаголовок на главной', 'studiokiss' ),
			'section' => 'studiokiss_home',
			'type'    => 'textarea',
		)
	);
}
add_action( 'customize_register', 'studiokiss_customize_register' );
