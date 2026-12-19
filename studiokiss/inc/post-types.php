<?php
/**
 * Custom post types and taxonomies.
 *
 * @package StudioKiss
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register post types and taxonomies.
 */
function studiokiss_register_post_types() {
	register_post_type(
		'sk_service',
		array(
			'labels'          => array(
				'name'               => __( 'Услуги', 'studiokiss' ),
				'singular_name'      => __( 'Услуга', 'studiokiss' ),
				'add_new'            => __( 'Добавить услугу', 'studiokiss' ),
				'add_new_item'       => __( 'Новая услуга', 'studiokiss' ),
				'edit_item'          => __( 'Редактировать услугу', 'studiokiss' ),
				'new_item'           => __( 'Новая услуга', 'studiokiss' ),
				'view_item'          => __( 'Смотреть услугу', 'studiokiss' ),
				'search_items'       => __( 'Искать услуги', 'studiokiss' ),
				'not_found'          => __( 'Услуги не найдены', 'studiokiss' ),
				'not_found_in_trash' => __( 'В корзине услуг нет', 'studiokiss' ),
				'all_items'          => __( 'Все услуги', 'studiokiss' ),
				'menu_name'          => __( 'Услуги', 'studiokiss' ),
			),
			'public'          => true,
			'has_archive'     => false,
			'show_in_rest'    => true,
			'menu_icon'       => 'dashicons-camera-alt',
			'menu_position'   => 20,
			'supports'        => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			'rewrite'         => array(
				'slug'       => 'service',
				'with_front' => false,
			),
		)
	);

	register_taxonomy(
		'sk_service_cat',
		array( 'sk_service' ),
		array(
			'labels'            => array(
				'name'          => __( 'Категории услуг', 'studiokiss' ),
				'singular_name' => __( 'Категория услуг', 'studiokiss' ),
				'add_new_item'  => __( 'Добавить категорию', 'studiokiss' ),
				'edit_item'     => __( 'Редактировать категорию', 'studiokiss' ),
				'menu_name'     => __( 'Категории', 'studiokiss' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array(
				'slug'       => 'service-category',
				'with_front' => false,
			),
		)
	);

	register_post_type(
		'sk_studio',
		array(
			'labels'        => array(
				'name'          => __( 'Интерьерные студии', 'studiokiss' ),
				'singular_name' => __( 'Студия', 'studiokiss' ),
				'add_new_item'  => __( 'Добавить студию', 'studiokiss' ),
				'edit_item'     => __( 'Редактировать студию', 'studiokiss' ),
				'all_items'     => __( 'Все студии', 'studiokiss' ),
				'menu_name'     => __( 'Студии', 'studiokiss' ),
			),
			'public'        => true,
			'has_archive'   => false,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-admin-home',
			'menu_position' => 21,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			'rewrite'       => array(
				'slug'       => 'studio',
				'with_front' => false,
			),
		)
	);

	register_post_type(
		'sk_gallery',
		array(
			'labels'        => array(
				'name'          => __( 'Галерея работ', 'studiokiss' ),
				'singular_name' => __( 'Работа', 'studiokiss' ),
				'add_new_item'  => __( 'Добавить работу', 'studiokiss' ),
				'edit_item'     => __( 'Редактировать работу', 'studiokiss' ),
				'all_items'     => __( 'Все работы', 'studiokiss' ),
				'menu_name'     => __( 'Галерея', 'studiokiss' ),
			),
			'public'        => true,
			'has_archive'   => false,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-format-gallery',
			'menu_position' => 22,
			'supports'      => array( 'title', 'thumbnail', 'excerpt', 'page-attributes' ),
			'rewrite'       => array(
				'slug'       => 'gallery-item',
				'with_front' => false,
			),
		)
	);

	register_post_type(
		'sk_request',
		array(
			'labels'              => array(
				'name'          => __( 'Заявки на мероприятие', 'studiokiss' ),
				'singular_name' => __( 'Заявка', 'studiokiss' ),
				'edit_item'     => __( 'Заявка', 'studiokiss' ),
				'all_items'     => __( 'Заявки', 'studiokiss' ),
				'menu_name'     => __( 'Заявки', 'studiokiss' ),
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_icon'           => 'dashicons-email-alt',
			'menu_position'       => 23,
			'supports'            => array( 'title' ),
			'capability_type'     => 'post',
			'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'        => true,
		)
	);
}
add_action( 'init', 'studiokiss_register_post_types' );

/**
 * Flush rewrite rules when the theme is activated.
 */
function studiokiss_flush_rewrites() {
	studiokiss_register_post_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'studiokiss_flush_rewrites' );
