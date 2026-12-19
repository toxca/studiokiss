<?php
/**
 * Demo content: pages, menus, services, studios and gallery.
 * Runs once when the theme is activated.
 *
 * @package StudioKiss
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Seed demo content on theme activation.
 */
function studiokiss_seed_demo_content() {
	if ( get_option( 'studiokiss_demo_seeded' ) === STUDIOKISS_VERSION ) {
		return;
	}

	/* ---------- 1. Pages ---------- */
	$pages = array(
		'home'     => array(
			'title'    => 'Главная',
			'template' => 'page-templates/template-home.php',
			'content'  => '',
		),
		'about'    => array(
			'title'    => 'О нас',
			'template' => 'page-templates/template-about.php',
			'content'  => 'StudioKiss — это пространство, где рождаются тёплые и искренние кадры. Мы верим, что лучшая фотография — та, на которой вы остаётесь собой.',
		),
		'gallery'  => array(
			'title'    => 'Галерея работ',
			'template' => 'page-templates/template-gallery.php',
			'content'  => 'Истории наших гостей: свадьбы, семейные и детские съёмки, портреты и праздники.',
		),
		'order'    => array(
			'title'    => 'Заказать мероприятие',
			'template' => 'page-templates/template-order.php',
			'content'  => 'Оставьте заявку — и мы свяжемся с вами в течение 15 минут, чтобы обсудить детали, подобрать студию и удобное время.',
		),
		'services' => array(
			'title'    => 'Наши услуги',
			'template' => 'page-templates/template-services.php',
			'content'  => 'Фотосессии для всей семьи, свадьбы, детские праздники, портреты и видеосъёмка — выберите формат, который подходит именно вам.',
		),
		'studios'  => array(
			'title'    => 'Интерьерные студии',
			'template' => 'page-templates/template-studios.php',
			'content'  => 'Три съёмочных пространства в центре Москвы: светлый циклорама, винтажный лофт и атмосферный тёмный зал.',
		),
		'contacts' => array(
			'title'    => 'Контакты',
			'template' => 'page-templates/template-contacts.php',
			'content'  => 'Мы всегда на связи: позвоните, напишите на почту или загляните в студию — будем рады познакомиться.',
		),
	);

	$page_ids = array();
	foreach ( $pages as $slug => $page_data ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$page_ids[ $slug ] = $existing->ID;
			continue;
		}
		$page_id = wp_insert_post(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'post_title'     => $page_data['title'],
				'post_name'      => $slug,
				'post_content'   => $page_data['content'],
				'comment_status' => 'closed',
				'ping_status'    => 'closed',
				'page_template'  => $page_data['template'],
				'meta_input'     => array(
					'_wp_page_template' => $page_data['template'],
				),
			)
		);
		if ( $page_id && ! is_wp_error( $page_id ) ) {
			$page_ids[ $slug ] = $page_id;
		}
	}

	if ( ! empty( $page_ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['home'] );
		update_option( 'page_for_posts', 0 );
	}

	/* ---------- 2. Service categories ---------- */
	$service_cats = array(
		'photosessions' => 'Фотосессии',
		'events'        => 'Мероприятия',
		'video'         => 'Видеосъёмка',
	);
	$term_ids     = array();
	foreach ( $service_cats as $slug => $name ) {
		$term = term_exists( $slug, 'sk_service_cat' );
		if ( ! $term ) {
			$term = wp_insert_term( $name, 'sk_service_cat', array( 'slug' => $slug ) );
		}
		if ( ! is_wp_error( $term ) ) {
			$term_ids[ $slug ] = is_array( $term ) ? (int) $term['term_id'] : (int) $term;
		}
	}

	/* ---------- 3. Services ---------- */
	$services = array(
		array(
			'title'    => 'Свадебная фотосессия',
			'cat'      => 'photosessions',
			'image'    => 'service-wedding.jpg',
			'price'    => 'от 25 000 ₽',
			'duration' => '3 часа',
			'short'    => 'Тёплая и искренняя съёмка самого важного дня: сборы, церемония, прогулка и праздничный вечер.',
			'content'  => 'Мы не заставляем позировать и не превращаем свадьбу в фотосессию. Наша задача — бережно сохранить настоящие эмоции: волнение перед церемонией, счастливые взгляды, объятия и первый танец. Подскажем, как расслабиться перед камерой, и поможем выстроить удобный тайминг дня.',
			'includes' => "Съёмка до 3 часов\nПомощь с таймингом и локациями\nОбработка 80–100 лучших кадров\nОнлайн-галерея для скачивания\nПечать 10 фотографий 15×20",
			'menu'     => 1,
		),
		array(
			'title'    => 'Семейная фотосессия',
			'cat'      => 'photosessions',
			'image'    => 'service-family.jpg',
			'price'    => 'от 12 000 ₽',
			'duration' => '1,5 часа',
			'short'    => 'Искренние кадры для всей семьи: играем, обнимаемся и ловим моменты, которые захочется пересматривать.',
			'content'  => 'Семейная съёмка проходит легко и без напряжения — особенно если в семье есть малыши. Мы заранее продумываем сценарий, подбираем образы и оставляем время на отдых и перекус. В кадре останутся не только улыбки, но и объятия, смех и маленькие семейные традиции.',
			'includes' => "Съёмка 1,5 часа в студии или на локации\nПодбор образов и помощь с позированием\nОбработка 50 лучших кадров\nОнлайн-галерея для скачивания",
			'menu'     => 2,
		),
		array(
			'title'    => 'Портретная съёмка',
			'cat'      => 'photosessions',
			'image'    => 'service-portrait.jpg',
			'price'    => 'от 8 000 ₽',
			'duration' => '1 час',
			'short'    => 'Ваш личный портрет в мягком свете: помогаем выбрать образ, подобрать ракурсы и почувствовать себя уверенно.',
			'content'  => 'Портретная съёмка — это возможность увидеть себя по-новому. Вместе подберём образ, продумаем свет и фон, а во время съёмки я подскажу простые позы и помогу расслабиться. Подходит для личного портфолио, обновления аватара и просто для хорошего настроения.',
			'includes' => "Съёмка 1 час\n2 образа на выбор\nОбработка 25 кадров\nПомощь с выбором лучших фотографий",
			'menu'     => 3,
		),
		array(
			'title'    => 'Детская фотосессия',
			'cat'      => 'photosessions',
			'image'    => 'service-kids.jpg',
			'price'    => 'от 9 000 ₽',
			'duration' => '1 час',
			'short'    => 'Бережная съёмка в игровом формате: ребёнок играет, смеётся и даже не замечает камеру.',
			'content'  => 'На детских съёмках мы не торопим и не просим «сидеть смирно». Играем, пускаем мыльные пузыри, читаем книжки и ловим естественные эмоции. Родители могут присоединиться к кадру — такие фотографии особенно дороги.',
			'includes' => "Съёмка 1 час\nИгровые реквизиты и декор\nОбработка 40 лучших кадров\nОнлайн-галерея для скачивания",
			'menu'     => 4,
		),
		array(
			'title'    => 'Праздник в студии',
			'cat'      => 'events',
			'image'    => 'service-event.jpg',
			'price'    => 'от 18 000 ₽',
			'duration' => '4 часа',
			'short'    => 'День рождения, годовщина или девичник в красивом пространстве с фотографом и продуманным декором.',
			'content'  => 'Проведём праздник в одной из наших интерьерных студий. Поможем с оформлением, сервировкой и сценарием, а фотограф запечатлит лучшие моменты вечера. Гости смогут фотографироваться в фотозоне и получать кадры сразу после праздника.',
			'includes' => "Аренда студии 4 часа\nОформление и фотозона\nФотограф на всё мероприятие\n80 обработанных фотографий",
			'menu'     => 5,
		),
		array(
			'title'    => 'Видеосъёмка мероприятия',
			'cat'      => 'video',
			'image'    => 'service-video.jpg',
			'price'    => 'от 30 000 ₽',
			'duration' => '4 часа',
			'short'    => 'Живой фильм о вашем событии: эмоции гостей, красивые планы и монтаж в тёплой кинематографичной манере.',
			'content'  => 'Видеограф работает в паре с фотографом или самостоятельно. Снимаем на современную технику, подбираем музыкальное сопровождение и делаем монтаж, который хочется пересматривать. По желанию подготовим короткую версию для социальных сетей.',
			'includes' => "Съёмка 4 часа\nМонтаж фильма 3–5 минут\nКороткая версия для соцсетей\nИсходники по запросу",
			'menu'     => 6,
		),
	);

	foreach ( $services as $item ) {
		$existing = get_posts(
			array(
				'post_type'      => 'sk_service',
				'name'           => sanitize_title( $item['title'] ),
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		if ( $existing ) {
			continue;
		}
		$post_id = wp_insert_post(
			array(
				'post_type'    => 'sk_service',
				'post_status'  => 'publish',
				'post_title'   => $item['title'],
				'post_content' => $item['content'],
				'post_excerpt' => $item['short'],
				'menu_order'   => $item['menu'],
				'meta_input'   => array(
					'_sk_price'    => $item['price'],
					'_sk_duration' => $item['duration'],
					'_sk_short'    => $item['short'],
					'_sk_includes' => $item['includes'],
				),
			)
		);
		if ( $post_id && ! is_wp_error( $post_id ) ) {
			if ( isset( $term_ids[ $item['cat'] ] ) ) {
				wp_set_object_terms( $post_id, array( (int) $term_ids[ $item['cat'] ] ), 'sk_service_cat' );
			}
			studiokiss_import_image( $item['image'], $post_id, $item['title'] );
		}
	}

	/* ---------- 4. Studios ---------- */
	$studios = array(
		array(
			'title'    => 'Лофт «Терракота»',
			'image'    => 'studio-loft.jpg',
			'price'    => '2 000 ₽/час',
			'area'     => '85 м²',
			'capacity' => 'до 15 гостей',
			'short'    => 'Просторный лофт с панорамными окнами, кирпичной стеной и тёплым деревом — идеален для съёмок и праздников.',
			'content'  => 'Лофт «Терракота» — самое большое пространство StudioKiss. Панорамные окна дают мягкий естественный свет в течение всего дня, а кирпичная стена и деревянные детали создают уютную атмосферу. В зале есть зона с диваном, обеденный стол, гримёрка и место для фотозоны.',
			'features' => "Панорамные окна в пол\nКирпичная стена и деревянный пол\nЗона отдыха с диваном\nГримёрка и вешалки для одежды\nПрофессиональный свет и отражатели",
			'menu'     => 1,
		),
		array(
			'title'    => 'Белый циклорама «Свет»',
			'image'    => 'studio-white.jpg',
			'price'    => '1 800 ₽/час',
			'area'     => '60 м²',
			'capacity' => 'до 10 гостей',
			'short'    => 'Воздушная белая студия с циклорамой и большими окнами: чистая классика для портретов, семьи и каталогов.',
			'content'  => 'Белая студия «Свет» — универсальное пространство для портретных, семейных и коммерческих съёмок. Циклорама позволяет получить чистый белый фон без теней, а большие окна с лёгкими шторами наполняют зал мягким рассеянным светом.',
			'features' => "Белый циклорама без стыков\nБольшие окна с тюлем\nИмпульсный и постоянный свет\nОдежда для съёмок и реквизит\nЗеркало и гримёрный столик",
			'menu'     => 2,
		),
		array(
			'title'    => 'Тёмный зал «Вечер»',
			'image'    => 'studio-dark.jpg',
			'price'    => '2 200 ₽/час',
			'area'     => '50 м²',
			'capacity' => 'до 8 гостей',
			'short'    => 'Атмосферный зал с тёмными стенами и драматичным светом — для кинематографичных портретов и вечерних историй.',
			'content'  => 'Тёмный зал «Вечер» создан для смелых и атмосферных кадров. Глубокие оттенки стен, бархатная мебель и управляемый свет позволяют рисовать светом и создавать настоящие киноистории. Здесь особенно хорошо получаются портреты, love story и предметная съёмка.',
			'features' => "Тёмные стены и бархатная мебель\nУправляемый студийный свет\nДым-машина по запросу\nГримёрная зона\nКоллекция реквизита для образов",
			'menu'     => 3,
		),
	);

	foreach ( $studios as $item ) {
		$existing = get_posts(
			array(
				'post_type'      => 'sk_studio',
				'name'           => sanitize_title( $item['title'] ),
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		if ( $existing ) {
			continue;
		}
		$post_id = wp_insert_post(
			array(
				'post_type'    => 'sk_studio',
				'post_status'  => 'publish',
				'post_title'   => $item['title'],
				'post_content' => $item['content'],
				'post_excerpt' => $item['short'],
				'menu_order'   => $item['menu'],
				'meta_input'   => array(
					'_sk_price'    => $item['price'],
					'_sk_area'     => $item['area'],
					'_sk_capacity' => $item['capacity'],
					'_sk_short'    => $item['short'],
					'_sk_features' => $item['features'],
				),
			)
		);
		if ( $post_id && ! is_wp_error( $post_id ) ) {
			studiokiss_import_image( $item['image'], $post_id, $item['title'] );
		}
	}

	/* ---------- 5. Gallery ---------- */
	$gallery_items = array(
		array( 'Свадьба в старом городе', 'service-wedding.jpg', 'Съёмка для семейной пары из Москвы.' ),
		array( 'Семейный выходной у озера', 'service-family.jpg', 'Тёплая семейная фотосессия на природе.' ),
		array( 'Портрет в тёплом свете', 'service-portrait.jpg', 'Портретная съёмка в студии «Терракота».' ),
		array( 'Детская съёмка в саду', 'service-kids.jpg', 'Искренние эмоции и цветочный венок.' ),
		array( 'Праздничный вечер', 'service-event.jpg', 'Оформление стола для годовщины.' ),
		array( 'Съёмка в белой студии', 'studio-white.jpg', 'Пространство «Свет» до начала мероприятия.' ),
		array( 'Винтажный лофт', 'studio-loft.jpg', 'Уголок для портретов в стиле лофт.' ),
		array( 'Атмосфера вечера', 'studio-dark.jpg', 'Тёмный зал «Вечер» в закатном свете.' ),
		array( 'Букеты для гостей', 'gallery-bouquet.jpg', 'Флористическое оформление праздника.' ),
		array( 'Свадебные клятвы', 'gallery-cliff.jpg', 'Кадр со съёмки на закате.' ),
		array( 'Обручальные кольца', 'gallery-rings.jpg', 'Детали, которые хочется помнить.' ),
		array( 'Портретная съёмка', 'gallery-makeup.jpg', 'Работа со светом и деталями образа.' ),
		array( 'Смех и радость', 'gallery-laugh.jpg', 'Съёмка в поле в золотой час.' ),
		array( 'Мама и малыш', 'gallery-mother.jpg', 'Трогательная семейная история.' ),
		array( 'Знакомство с фотографом', 'about.jpg', 'Наша команда всегда рядом.' ),
	);

	$gallery_order = 0;
	foreach ( $gallery_items as $item ) {
		$gallery_order++;
		$existing = get_posts(
			array(
				'post_type'      => 'sk_gallery',
				'name'           => sanitize_title( $item[0] ),
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		if ( $existing ) {
			continue;
		}
		$post_id = wp_insert_post(
			array(
				'post_type'    => 'sk_gallery',
				'post_status'  => 'publish',
				'post_title'   => $item[0],
				'post_excerpt' => $item[2],
				'menu_order'   => $gallery_order,
			)
		);
		if ( $post_id && ! is_wp_error( $post_id ) ) {
			studiokiss_import_image( $item[1], $post_id, $item[0] );
		}
	}

	/* ---------- 6. Menus ---------- */
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( empty( $locations['primary'] ) && ! empty( $page_ids ) ) {
		$primary_menu = wp_create_nav_menu( 'StudioKiss — главное меню' );
		if ( ! is_wp_error( $primary_menu ) ) {
			$primary_items = array( 'home', 'about', 'services', 'gallery', 'studios', 'order', 'contacts' );
			foreach ( $primary_items as $slug ) {
				if ( empty( $page_ids[ $slug ] ) ) {
					continue;
				}
				$title = ( 'home' === $slug ) ? 'Главная' : $pages[ $slug ]['title'];
				wp_update_nav_menu_item(
					$primary_menu,
					0,
					array(
						'menu-item-title'     => $title,
						'menu-item-object'    => 'page',
						'menu-item-object-id' => $page_ids[ $slug ],
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
					)
				);
			}
			$locations['primary'] = $primary_menu;
		}
	}

	if ( empty( $locations['footer'] ) && ! empty( $page_ids ) ) {
		$footer_menu = wp_create_nav_menu( 'StudioKiss — меню в подвале' );
		if ( ! is_wp_error( $footer_menu ) ) {
			$footer_items = array( 'about', 'services', 'gallery', 'studios', 'contacts' );
			foreach ( $footer_items as $slug ) {
				if ( empty( $page_ids[ $slug ] ) ) {
					continue;
				}
				wp_update_nav_menu_item(
					$footer_menu,
					0,
					array(
						'menu-item-title'     => $pages[ $slug ]['title'],
						'menu-item-object'    => 'page',
						'menu-item-object-id' => $page_ids[ $slug ],
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
					)
				);
			}
			$locations['footer'] = $footer_menu;
		}
	}

	set_theme_mod( 'nav_menu_locations', $locations );
	update_option( 'studiokiss_demo_seeded', STUDIOKISS_VERSION );
}
add_action( 'after_switch_theme', 'studiokiss_seed_demo_content', 20 );

/**
 * Copy a bundled image to the uploads folder and set it as the featured image.
 *
 * @param string $filename File name inside assets/img.
 * @param int    $post_id  Post ID.
 * @param string $title    Attachment title.
 * @return int Attachment ID or 0 on failure.
 */
function studiokiss_import_image( $filename, $post_id, $title = '' ) {
	$source = studiokiss_image_path( $filename );
	if ( ! file_exists( $source ) ) {
		return 0;
	}

	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_sk_imported_file', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'     => $filename, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		)
	);
	if ( $existing ) {
		set_post_thumbnail( $post_id, (int) $existing[0] );
		return (int) $existing[0];
	}

	$upload = wp_upload_bits( $filename, null, file_get_contents( $source ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}

	$filetype = wp_check_filetype( $upload['file'] );
	$attach_id = wp_insert_attachment(
		array(
			'post_mime_type' => $filetype['type'] ? $filetype['type'] : 'image/jpeg',
			'post_title'     => '' !== $title ? $title : pathinfo( $filename, PATHINFO_FILENAME ),
			'post_content'   => '',
			'post_status'    => 'inherit',
		),
		$upload['file'],
		$post_id,
		true
	);
	if ( is_wp_error( $attach_id ) ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	$metadata = wp_generate_attachment_metadata( $attach_id, $upload['file'] );
	if ( $metadata ) {
		wp_update_attachment_metadata( $attach_id, $metadata );
	}
	update_post_meta( $attach_id, '_sk_imported_file', $filename );
	set_post_thumbnail( $post_id, $attach_id );
	return (int) $attach_id;
}
