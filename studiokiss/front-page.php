<?php
/**
 * Front page: gallery banner, menu block, booking form, services, studios.
 *
 * @package StudioKiss
 */

get_header();

/* Собираем изображения для анимированного баннера галереи. */
$gallery_query = studiokiss_get_gallery( -1 );
$gallery_images = array();
if ( $gallery_query->have_posts() ) {
	while ( $gallery_query->have_posts() ) {
		$gallery_query->the_post();
		$image_url = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'sk-card' ) : '';
		$full_url  = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'full' ) : '';
		$gallery_images[] = array(
			'url'   => $image_url ? $image_url : studiokiss_image_uri( 'service-wedding.jpg' ),
			'full'  => $full_url ? $full_url : studiokiss_image_uri( 'service-wedding.jpg' ),
			'title' => get_the_title(),
		);
	}
	wp_reset_postdata();
}
// Ограничиваем баннер восемью работами, чтобы он оставался лёгким.
$gallery_images = array_slice( $gallery_images, 0, 8 );
if ( ! $gallery_images ) {
	$gallery_images[] = array(
		'url'   => studiokiss_image_uri( 'hero.jpg' ),
		'full'  => studiokiss_image_uri( 'hero.jpg' ),
		'title' => 'StudioKiss',
	);
}
$gallery_total = count( $gallery_images );
$gallery_index = 0;
while ( count( $gallery_images ) < 6 ) {
	$gallery_images[] = $gallery_images[ $gallery_index % $gallery_total ];
	$gallery_index++;
}

$sk_phone   = studiokiss_opt( 'sk_phone' );
$sk_email   = studiokiss_opt( 'sk_email' );
$sk_address = studiokiss_opt( 'sk_address' );
$sk_hours   = studiokiss_opt( 'sk_hours' );
$services_url = studiokiss_page_url( 'services' );
$about_url    = studiokiss_page_url( 'about' );
$contacts_url = studiokiss_page_url( 'contacts' );
?>

<section class="home-hero">
	<?php
	get_template_part(
		'template-parts/gallery-marquee',
		null,
		array( 'images' => $gallery_images )
	);
	?>
	<div class="home-hero__overlay" aria-hidden="true"></div>

	<div class="container home-hero__content">
		<p class="eyebrow eyebrow--light"><?php echo esc_html( studiokiss_opt( 'sk_hero_eyebrow' ) ); ?></p>
		<h1 class="home-hero__title"><?php echo esc_html( studiokiss_opt( 'sk_hero_title' ) ); ?></h1>
		<p class="home-hero__subtitle"><?php echo esc_html( studiokiss_opt( 'sk_hero_subtitle' ) ); ?></p>
		<div class="home-hero__actions">
			<a class="btn btn--primary btn--lg" href="#booking">
				<?php esc_html_e( 'Заказать мероприятие', 'studiokiss' ); ?>
				<?php echo studiokiss_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
			<a class="btn btn--ghost btn--lg" href="<?php echo esc_url( $services_url ); ?>"><?php esc_html_e( 'Смотреть услуги', 'studiokiss' ); ?></a>
		</div>
	</div>

	<div class="container home-hero__meta">
		<div class="home-hero__stat"><strong>3</strong><span><?php esc_html_e( 'интерьерные студии', 'studiokiss' ); ?></span></div>
		<div class="home-hero__stat"><strong>1500+</strong><span><?php esc_html_e( 'съёмок каждый год', 'studiokiss' ); ?></span></div>
		<div class="home-hero__stat"><strong>4.9</strong><span><?php esc_html_e( 'средняя оценка гостей', 'studiokiss' ); ?></span></div>
	</div>
</section>

<section class="section section--paper home-menu" aria-labelledby="home-menu-title">
	<div class="container">
		<div class="section__head section__head--split">
			<div>
				<p class="eyebrow"><?php esc_html_e( 'Навигация', 'studiokiss' ); ?></p>
				<h2 class="section__title" id="home-menu-title"><?php esc_html_e( 'С чего начнём?', 'studiokiss' ); ?></h2>
			</div>
			<p class="section__lead"><?php esc_html_e( 'Три коротких пути к знакомству со StudioKiss: узнать о нас, выбрать услугу или сразу связаться с командой.', 'studiokiss' ); ?></p>
		</div>

		<div class="menu-cards">
			<a class="menu-card" href="<?php echo esc_url( $about_url ); ?>" data-reveal>
				<span class="menu-card__num">01</span>
				<span class="menu-card__icon" aria-hidden="true"><?php echo studiokiss_icon( 'star' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="menu-card__title"><?php esc_html_e( 'О нас', 'studiokiss' ); ?></span>
				<span class="menu-card__text"><?php esc_html_e( 'Познакомьтесь с командой, философией студии и пространством, в котором рождаются ваши истории.', 'studiokiss' ); ?></span>
				<span class="menu-card__more"><?php esc_html_e( 'Узнать о студии', 'studiokiss' ); ?> <?php echo studiokiss_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</a>
			<a class="menu-card menu-card--accent" href="<?php echo esc_url( $services_url ); ?>" data-reveal>
				<span class="menu-card__num">02</span>
				<span class="menu-card__icon" aria-hidden="true"><?php echo studiokiss_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="menu-card__title"><?php esc_html_e( 'Наши услуги', 'studiokiss' ); ?></span>
				<span class="menu-card__text"><?php esc_html_e( 'Свадьбы, семейные съёмки, портреты, детские праздники и видеосъёмка — выберите подходящий формат.', 'studiokiss' ); ?></span>
				<span class="menu-card__more"><?php esc_html_e( 'Выбрать услугу', 'studiokiss' ); ?> <?php echo studiokiss_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</a>
			<a class="menu-card" href="<?php echo esc_url( $contacts_url ); ?>" data-reveal>
				<span class="menu-card__num">03</span>
				<span class="menu-card__icon" aria-hidden="true"><?php echo studiokiss_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="menu-card__title"><?php esc_html_e( 'Контакты', 'studiokiss' ); ?></span>
				<span class="menu-card__text"><?php esc_html_e( 'Адрес, телефоны, электронная почта и часы работы — приезжайте в гости или напишите нам.', 'studiokiss' ); ?></span>
				<span class="menu-card__more"><?php esc_html_e( 'Связаться с нами', 'studiokiss' ); ?> <?php echo studiokiss_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</a>
		</div>
	</div>
</section>

<section class="section booking-section" id="booking" aria-labelledby="booking-title">
	<div class="container booking-section__inner">
		<div class="booking-section__intro" data-reveal>
			<p class="eyebrow eyebrow--light"><?php esc_html_e( 'Заказать мероприятие', 'studiokiss' ); ?></p>
			<h2 class="section__title section__title--light" id="booking-title"><?php esc_html_e( 'Расскажите о вашем событии', 'studiokiss' ); ?></h2>
			<p class="booking-section__lead"><?php esc_html_e( 'Оставьте заявку — перезвоним в течение 15 минут, ответим на вопросы, подберём студию и удобную дату. Предварительная консультация бесплатна и ни к чему не обязывает.', 'studiokiss' ); ?></p>

			<ul class="check-list">
				<li><span class="check-list__icon" aria-hidden="true"><?php echo studiokiss_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><?php esc_html_e( 'Ответим в течение 15 минут в рабочее время', 'studiokiss' ); ?></li>
				<li><span class="check-list__icon" aria-hidden="true"><?php echo studiokiss_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><?php esc_html_e( 'Поможем выбрать студию, образ и тайминг съёмки', 'studiokiss' ); ?></li>
				<li><span class="check-list__icon" aria-hidden="true"><?php echo studiokiss_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><?php esc_html_e( 'Забронируем дату и закрепим её за вами', 'studiokiss' ); ?></li>
			</ul>

			<div class="booking-section__contacts">
				<?php if ( $sk_phone ) : ?>
					<a class="booking-section__contact" href="<?php echo esc_url( studiokiss_phone_href( $sk_phone ) ); ?>">
						<span class="booking-section__contact-icon" aria-hidden="true"><?php echo studiokiss_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span><small><?php esc_html_e( 'Позвонить', 'studiokiss' ); ?></small><strong><?php echo esc_html( $sk_phone ); ?></strong></span>
					</a>
				<?php endif; ?>
				<?php if ( $sk_address ) : ?>
					<div class="booking-section__contact">
						<span class="booking-section__contact-icon" aria-hidden="true"><?php echo studiokiss_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span><small><?php esc_html_e( 'Приехать', 'studiokiss' ); ?></small><strong><?php echo esc_html( $sk_address ); ?></strong></span>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<div class="booking-card" data-reveal>
			<div class="booking-card__head">
				<h3 class="booking-card__title"><?php esc_html_e( 'Оставить заявку', 'studiokiss' ); ?></h3>
				<p class="booking-card__hint"><?php esc_html_e( 'Поля со звёздочкой обязательны', 'studiokiss' ); ?></p>
			</div>
			<?php get_template_part( 'template-parts/booking-form' ); ?>
		</div>
	</div>
</section>

<?php
$services_query = studiokiss_get_services( array( 'posts_per_page' => 3 ) );
?>
<section class="section section--paper home-services" aria-labelledby="home-services-title">
	<div class="container">
		<div class="section__head section__head--split">
			<div>
				<p class="eyebrow"><?php esc_html_e( 'Наши услуги', 'studiokiss' ); ?></p>
				<h2 class="section__title" id="home-services-title"><?php esc_html_e( 'Форматы, которые вам подойдут', 'studiokiss' ); ?></h2>
			</div>
			<div class="section__head-aside">
				<p class="section__lead"><?php esc_html_e( 'Показываем три самых популярных формата. Все услуги с фильтром по категориям — на отдельной странице.', 'studiokiss' ); ?></p>
				<a class="link-more link-more--big" href="<?php echo esc_url( $services_url ); ?>">
					<span><?php esc_html_e( 'Все услуги', 'studiokiss' ); ?></span>
					<?php echo studiokiss_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</div>
		</div>

		<?php if ( $services_query->have_posts() ) : ?>
			<div class="services-grid">
				<?php
				while ( $services_query->have_posts() ) :
					$services_query->the_post();
					get_template_part( 'template-parts/service-card', null, array( 'post_id' => get_the_ID() ) );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<p class="empty-state"><?php esc_html_e( 'Услуги скоро появятся. Добавьте их в разделе «Услуги» панели управления.', 'studiokiss' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php $studios_query = studiokiss_get_studios( -1 ); ?>
<section class="section section--cream home-studios" aria-labelledby="home-studios-title">
	<div class="container">
		<div class="section__head section__head--center">
			<p class="eyebrow"><?php esc_html_e( 'Интерьерные студии', 'studiokiss' ); ?></p>
			<h2 class="section__title" id="home-studios-title"><?php esc_html_e( 'Три пространства для вашей истории', 'studiokiss' ); ?></h2>
			<p class="section__lead"><?php esc_html_e( 'Светлый циклорама, винтажный лофт и атмосферный тёмный зал. Арендуйте студию отдельно или вместе с фотографом.', 'studiokiss' ); ?></p>
		</div>
	</div>

	<?php if ( $studios_query->have_posts() ) : ?>
		<div class="studios-marquee" data-marquee>
			<div class="studios-marquee__track">
				<?php
				while ( $studios_query->have_posts() ) :
					$studios_query->the_post();
					get_template_part( 'template-parts/studio-card', null, array( 'post_id' => get_the_ID() ) );
				endwhile;
				$studios_query->rewind_posts();
				while ( $studios_query->have_posts() ) :
					$studios_query->the_post();
					get_template_part(
						'template-parts/studio-card',
						null,
						array(
							'post_id' => get_the_ID(),
							'clone'   => true,
						)
					);
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
		<p class="studios-marquee__hint container"><?php esc_html_e( 'Наведите курсор, чтобы остановить ленту. Нажмите на карточку, чтобы узнать подробности.', 'studiokiss' ); ?></p>
	<?php else : ?>
		<div class="container">
			<p class="empty-state"><?php esc_html_e( 'Интерьерные студии скоро появятся. Добавьте их в разделе «Студии» панели управления.', 'studiokiss' ); ?></p>
		</div>
	<?php endif; ?>

	<div class="container home-studios__actions">
		<a class="btn btn--dark" href="<?php echo esc_url( studiokiss_page_url( 'studios' ) ); ?>">
			<?php esc_html_e( 'Все студии и цены', 'studiokiss' ); ?>
			<?php echo studiokiss_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>
	</div>
</section>

<?php
get_footer();
