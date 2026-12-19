<?php
/**
 * Theme setup, assets and menus.
 *
 * @package StudioKiss
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports.
 */
function studiokiss_setup() {
	load_theme_textdomain( 'studiokiss', STUDIOKISS_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_image_size( 'sk-card', 720, 540, true );
	add_image_size( 'sk-portrait', 600, 760, true );
	add_image_size( 'sk-wide', 1400, 800, true );

	register_nav_menus(
		array(
			'primary' => __( 'Главное меню', 'studiokiss' ),
			'footer'  => __( 'Меню в подвале', 'studiokiss' ),
		)
	);

	$GLOBALS['content_width'] = 1240;
}
add_action( 'after_setup_theme', 'studiokiss_setup' );

/**
 * Enqueue styles and scripts.
 */
function studiokiss_assets() {
	wp_enqueue_style(
		'studiokiss-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&family=Manrope:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'studiokiss-main',
		STUDIOKISS_URI . '/assets/css/main.css',
		array( 'studiokiss-fonts' ),
		STUDIOKISS_VERSION
	);

	wp_enqueue_script(
		'studiokiss-main',
		STUDIOKISS_URI . '/assets/js/main.js',
		array(),
		STUDIOKISS_VERSION,
		true
	);

	wp_localize_script(
		'studiokiss-main',
		'studiokissData',
		array(
			'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
			'nonce'    => wp_create_nonce( 'sk_booking' ),
			'messages' => array(
				'sending'  => __( 'Отправляем заявку…', 'studiokiss' ),
				'sending2' => __( 'Отправка…', 'studiokiss' ),
				'error'    => __( 'Не удалось отправить заявку. Пожалуйста, позвоните нам или попробуйте ещё раз.', 'studiokiss' ),
				'required' => __( 'Пожалуйста, заполните обязательные поля: мероприятие, ФИО, телефон и удобную дату.', 'studiokiss' ),
				'email'    => __( 'Проверьте, пожалуйста, адрес электронной почты.', 'studiokiss' ),
			),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'studiokiss_assets' );

/**
 * Mark the document as JS-enabled as early as possible so that
 * scroll-reveal styles do not hide content when scripts are unavailable.
 */
function studiokiss_js_class() {
	echo '<script>document.documentElement.classList.add("js");</script>' . "\n";
}
add_action( 'wp_head', 'studiokiss_js_class', 1 );

/**
 * Preconnect to the fonts CDN for better performance.
 */
function studiokiss_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'studiokiss_resource_hints', 10, 2 );

/**
 * Add a pingback header and theme color.
 */
function studiokiss_head_extras() {
	echo '<meta name="theme-color" content="#2a1c17">' . "\n";
}
add_action( 'wp_head', 'studiokiss_head_extras' );

/**
 * Body classes.
 *
 * @param array $classes Existing classes.
 * @return array
 */
function studiokiss_body_classes( $classes ) {
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}
	if ( is_front_page() ) {
		$classes[] = 'sk-front-page';
	}
	return $classes;
}
add_filter( 'body_class', 'studiokiss_body_classes' );

/**
 * Add a search icon button support to widgets (simple).
 */
function studiokiss_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Боковая колонка', 'studiokiss' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Показывается в блоге и архивах.', 'studiokiss' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'studiokiss_widgets_init' );
