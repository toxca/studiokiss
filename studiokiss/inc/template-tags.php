<?php
/**
 * Reusable template helpers.
 *
 * @package StudioKiss
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default values for theme options.
 *
 * @return array
 */
function studiokiss_defaults() {
	return array(
		'sk_phone'         => '+7 (495) 123-45-67',
		'sk_phone2'        => '+7 (916) 123-45-67',
		'sk_email'         => 'hello@studiokiss.ru',
		'sk_address'       => 'Москва, ул. Большая Садовая, 5, студия 3',
		'sk_hours'         => 'Ежедневно, 9:00–22:00',
		'sk_requisites'    => 'ООО «СтудиоКисс» · ИНН 7701234567 · ОГРН 1237700123456',
		'sk_social_vk'     => 'https://vk.com/studiokiss',
		'sk_social_tg'     => 'https://t.me/studiokiss',
		'sk_social_wa'     => 'https://wa.me/74951234567',
		'sk_hero_eyebrow'  => 'Фотостудия StudioKiss · Москва',
		'sk_hero_title'    => 'Ваши эмоции — наша главная работа',
		'sk_hero_subtitle' => 'Свадьбы, семейные и детские съёмки, портреты, праздники и три интерьерные студии в центре Москвы. Помогаем прожить момент и сохраняем его навсегда.',
	);
}

/**
 * Get a theme option with a sensible default.
 *
 * @param string $key     Theme mod key.
 * @param mixed  $default Optional custom default.
 * @return mixed
 */
function studiokiss_opt( $key, $default = null ) {
	$defaults = studiokiss_defaults();
	if ( null === $default ) {
		$default = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	}
	return get_theme_mod( $key, $default );
}

/**
 * URL of a bundled theme image.
 *
 * @param string $filename Image file name.
 * @return string
 */
function studiokiss_image_uri( $filename ) {
	return STUDIOKISS_URI . '/assets/img/' . ltrim( $filename, '/' );
}

/**
 * Path of a bundled theme image.
 *
 * @param string $filename Image file name.
 * @return string
 */
function studiokiss_image_path( $filename ) {
	return STUDIOKISS_DIR . '/assets/img/' . ltrim( $filename, '/' );
}

/**
 * Build a safe tel: link.
 *
 * @param string $phone Raw phone number.
 * @return string
 */
function studiokiss_phone_href( $phone ) {
	$clean = preg_replace( '/[^0-9+]/', '', (string) $phone );
	return 'tel:' . $clean;
}

/**
 * Get service/studio meta with a fallback.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Meta key without the "_sk_" prefix (e.g. "price").
 * @param string $default Default value.
 * @return string
 */
function studiokiss_meta( $post_id, $key, $default = '' ) {
	$value = get_post_meta( $post_id, '_sk_' . ltrim( $key, '_' ), true );
	return ( '' !== $value && null !== $value ) ? $value : $default;
}

/**
 * Social networks configured in the Customizer.
 *
 * @return array
 */
function studiokiss_socials() {
	$items = array(
		'vk' => array(
			'label' => 'VK',
			'name'  => __( 'ВКонтакте', 'studiokiss' ),
			'url'   => studiokiss_opt( 'sk_social_vk' ),
		),
		'tg' => array(
			'label' => 'TG',
			'name'  => __( 'Telegram', 'studiokiss' ),
			'url'   => studiokiss_opt( 'sk_social_tg' ),
		),
		'wa' => array(
			'label' => 'WA',
			'name'  => __( 'WhatsApp', 'studiokiss' ),
			'url'   => studiokiss_opt( 'sk_social_wa' ),
		),
	);
	return array_filter(
		$items,
		static function ( $item ) {
			return ! empty( $item['url'] );
		}
	);
}

/**
 * Print social network buttons.
 *
 * @param string $class Extra wrapper class.
 */
function studiokiss_social_links( $class = '' ) {
	$socials = studiokiss_socials();
	if ( ! $socials ) {
		return;
	}
	echo '<div class="socials ' . esc_attr( $class ) . '">';
	foreach ( $socials as $key => $item ) {
		printf(
			'<a class="socials__link socials__link--%1$s" href="%2$s" target="_blank" rel="noopener noreferrer" aria-label="%3$s"><span aria-hidden="true">%4$s</span></a>',
			esc_attr( $key ),
			esc_url( $item['url'] ),
			esc_attr( $item['name'] ),
			esc_html( $item['label'] )
		);
	}
	echo '</div>';
}

/**
 * Inline SVG icons.
 *
 * @param string $name Icon name.
 * @return string
 */
function studiokiss_icon( $name ) {
	$icons = array(
		'arrow'    => '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>',
		'phone'    => '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"/></svg>',
		'mail'     => '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="m3 6 9 7 9-7"/></svg>',
		'pin'      => '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>',
		'clock'    => '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>',
		'check'    => '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m4 12 5 5L20 6"/></svg>',
		'calendar' => '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M16 3v4M8 3v4M3 11h18"/></svg>',
		'star'     => '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true" focusable="false"><path d="m12 2.5 2.9 6 6.6.9-4.8 4.6 1.2 6.5-5.9-3.1-5.9 3.1 1.2-6.5L2.5 9.4l6.6-.9L12 2.5Z"/></svg>',
		'close'    => '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6 6 18"/></svg>',
	);
	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Site logo or text brand.
 */
function studiokiss_brand() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	?>
	<a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
		<span class="site-brand__mark" aria-hidden="true">SK</span>
		<span class="site-brand__text">
			<span class="site-brand__name">Studio<em>Kiss</em></span>
			<span class="site-brand__tagline"><?php esc_html_e( 'фотостудия в Москве', 'studiokiss' ); ?></span>
		</span>
	</a>
	<?php
}

/**
 * Fallback menu when no menu is assigned yet.
 */
function studiokiss_menu_fallback() {
	$items = array(
		'about'    => __( 'О нас', 'studiokiss' ),
		'services' => __( 'Наши услуги', 'studiokiss' ),
		'gallery'  => __( 'Галерея работ', 'studiokiss' ),
		'studios'  => __( 'Студии', 'studiokiss' ),
		'contacts' => __( 'Контакты', 'studiokiss' ),
	);
	echo '<ul class="menu">';
	foreach ( $items as $slug => $label ) {
		echo '<li class="menu-item"><a href="' . esc_url( studiokiss_page_url( $slug ) ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * URL of a seeded service page with a safe fallback.
 *
 * @param string $slug Page slug.
 * @return string
 */
function studiokiss_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return get_permalink( $page );
	}
	return home_url( '/' . $slug . '/' );
}

/**
 * Breadcrumbs for inner pages.
 */
function studiokiss_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}
	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Хлебные крошки', 'studiokiss' ) . '">';
	echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Главная', 'studiokiss' ) . '</a>';
	echo '<span class="breadcrumbs__sep" aria-hidden="true">/</span>';
	if ( is_singular() ) {
		echo '<span aria-current="page">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_archive() ) {
		echo '<span aria-current="page">' . esc_html( wp_strip_all_tags( get_the_archive_title() ) ) . '</span>';
	} elseif ( is_search() ) {
		echo '<span aria-current="page">' . esc_html__( 'Поиск', 'studiokiss' ) . '</span>';
	} else {
		echo '<span aria-current="page">' . esc_html__( 'Блог', 'studiokiss' ) . '</span>';
	}
	echo '</nav>';
}

/**
 * Query services.
 *
 * @param array $args Optional query arguments.
 * @return WP_Query
 */
function studiokiss_get_services( $args = array() ) {
	$defaults = array(
		'post_type'      => 'sk_service',
		'posts_per_page' => 3,
		'post_status'    => 'publish',
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
	);
	return new WP_Query( array_merge( $defaults, $args ) );
}

/**
 * Query studios.
 *
 * @param int $limit Number of posts, -1 for all.
 * @return WP_Query
 */
function studiokiss_get_studios( $limit = -1 ) {
	return new WP_Query(
		array(
			'post_type'      => 'sk_studio',
			'posts_per_page' => $limit,
			'post_status'    => 'publish',
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
		)
	);
}

/**
 * Query gallery items.
 *
 * @param int $limit Number of posts, -1 for all.
 * @return WP_Query
 */
function studiokiss_get_gallery( $limit = -1 ) {
	return new WP_Query(
		array(
			'post_type'      => 'sk_gallery',
			'posts_per_page' => $limit,
			'post_status'    => 'publish',
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
		)
	);
}

/**
 * Get image URL for a card (featured image or bundled fallback).
 *
 * @param int    $post_id  Post ID.
 * @param string $size     Image size.
 * @param string $fallback Fallback file name.
 * @return string
 */
function studiokiss_card_image_url( $post_id, $size = 'sk-card', $fallback = 'service-portrait.jpg' ) {
	if ( has_post_thumbnail( $post_id ) ) {
		$url = get_the_post_thumbnail_url( $post_id, $size );
		if ( $url ) {
			return $url;
		}
	}
	return studiokiss_image_uri( $fallback );
}

/**
 * Card image markup.
 *
 * @param int    $post_id  Post ID.
 * @param string $fallback Fallback file name.
 * @param string $class    Extra CSS class.
 * @param string $size     Image size.
 */
function studiokiss_card_image( $post_id, $fallback = 'service-portrait.jpg', $class = '', $size = 'sk-card' ) {
	$alt = get_the_title( $post_id );
	if ( has_post_thumbnail( $post_id ) ) {
		echo get_the_post_thumbnail( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			$post_id,
			$size,
			array(
				'class'   => trim( 'card-img ' . $class ),
				'loading' => 'lazy',
				'alt'     => esc_attr( $alt ),
			)
		);
		return;
	}
	printf(
		'<img class="card-img %1$s" src="%2$s" alt="%3$s" loading="lazy" width="720" height="540">',
		esc_attr( $class ),
		esc_url( studiokiss_image_uri( $fallback ) ),
		esc_attr( $alt )
	);
}

/**
 * Get a trimmed excerpt for any post.
 *
 * @param int $post_id Post ID.
 * @param int $words   Word limit.
 * @return string
 */
function studiokiss_excerpt( $post_id, $words = 22 ) {
	$post = get_post( $post_id );
	if ( ! $post ) {
		return '';
	}
	$text = '' !== trim( (string) $post->post_excerpt ) ? $post->post_excerpt : $post->post_content;
	$text = wp_strip_all_tags( strip_shortcodes( $text ) );
	return wp_trim_words( $text, $words, '…' );
}

/**
 * Output pagination for a custom query or page template.
 *
 * @param int    $current Current page.
 * @param int    $total   Total pages.
 * @param array  $args    Query args to preserve.
 * @param string $base    Base URL of the page with the list. Defaults to the queried page.
 */
function studiokiss_pagination( $current, $total, $args = array(), $base = '' ) {
	$current = max( 1, (int) $current );
	$total   = (int) $total;
	if ( $total < 2 ) {
		return;
	}
	if ( '' === $base ) {
		$base = get_permalink( get_queried_object_id() );
	}
	$query = array();
	foreach ( $args as $key => $value ) {
		if ( '' !== $value && null !== $value ) {
			$query[] = rawurlencode( $key ) . '=' . rawurlencode( $value );
		}
	}
	$query[] = 'sk_page=%#%';
	$base    = remove_query_arg( array( 'sk_page' ), $base );
	$base   .= ( false === strpos( $base, '?' ) ? '?' : '&' ) . implode( '&', $query );

	$links = paginate_links(
		array(
			'base'      => $base,
			'format'    => '',
			'current'   => $current,
			'total'     => $total,
			'mid_size'  => 1,
			'prev_text' => __( '← Назад', 'studiokiss' ),
			'next_text' => __( 'Вперёд →', 'studiokiss' ),
			'type'      => 'array',
		)
	);
	if ( ! $links ) {
		return;
	}
	echo '<nav class="pagination" aria-label="' . esc_attr__( 'Навигация по страницам', 'studiokiss' ) . '"><ul class="pagination__list">';
	foreach ( $links as $link ) {
		echo '<li class="pagination__item">' . wp_kses_post( $link ) . '</li>';
	}
	echo '</ul></nav>';
}

/**
 * Get the current custom pagination value from the query string.
 *
 * @return int
 */
function studiokiss_current_page() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	return isset( $_GET['sk_page'] ) ? max( 1, absint( $_GET['sk_page'] ) ) : 1;
}

/**
 * Get the selected service category slug from the query string.
 *
 * @return string
 */
function studiokiss_current_service_cat() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$cat = isset( $_GET['sk_cat'] ) ? sanitize_title( wp_unslash( $_GET['sk_cat'] ) ) : '';
	if ( $cat && ! term_exists( $cat, 'sk_service_cat' ) ) {
		return '';
	}
	return $cat;
}

/**
 * Render page hero header.
 *
 * @param array $args Eyebrow, title, lead, class.
 */
function studiokiss_page_hero( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'eyebrow' => '',
			'title'   => get_the_title(),
			'lead'    => '',
			'class'   => '',
		)
	);
	?>
	<section class="page-hero <?php echo esc_attr( $args['class'] ); ?>">
		<div class="container page-hero__inner">
			<?php studiokiss_breadcrumbs(); ?>
			<?php if ( $args['eyebrow'] ) : ?>
				<p class="eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></p>
			<?php endif; ?>
			<h1 class="page-hero__title"><?php echo esc_html( $args['title'] ); ?></h1>
			<?php if ( $args['lead'] ) : ?>
				<p class="page-hero__lead"><?php echo esc_html( $args['lead'] ); ?></p>
			<?php endif; ?>
		</div>
	</section>
	<?php
}
