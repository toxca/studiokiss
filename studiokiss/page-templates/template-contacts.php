<?php
/**
 * Template Name: Контакты
 *
 * @package StudioKiss
 */

get_header();

studiokiss_page_hero(
	array(
		'eyebrow' => __( 'Контакты', 'studiokiss' ),
		'title'   => get_the_title(),
		'lead'    => __( 'Мы всегда на связи: позвоните, напишите на почту или загляните в студию — будем рады познакомиться.', 'studiokiss' ),
	)
);

$sk_phone      = studiokiss_opt( 'sk_phone' );
$sk_phone2     = studiokiss_opt( 'sk_phone2' );
$sk_email      = studiokiss_opt( 'sk_email' );
$sk_address    = studiokiss_opt( 'sk_address' );
$sk_hours      = studiokiss_opt( 'sk_hours' );
$sk_requisites = studiokiss_opt( 'sk_requisites' );
$sk_map_url    = 'https://yandex.ru/maps/?text=' . rawurlencode( $sk_address . ', Москва' );
?>

<section class="section section--paper contacts-cards">
	<div class="container">
		<div class="contact-grid">
			<article class="contact-card" data-reveal>
				<span class="contact-card__icon" aria-hidden="true"><?php echo studiokiss_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<h2 class="contact-card__title"><?php esc_html_e( 'Адрес', 'studiokiss' ); ?></h2>
				<p><?php echo esc_html( $sk_address ); ?></p>
				<a class="link-more" href="<?php echo esc_url( $sk_map_url ); ?>" target="_blank" rel="noopener noreferrer">
					<span><?php esc_html_e( 'Открыть на карте', 'studiokiss' ); ?></span>
					<?php echo studiokiss_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</article>

			<article class="contact-card" data-reveal>
				<span class="contact-card__icon" aria-hidden="true"><?php echo studiokiss_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<h2 class="contact-card__title"><?php esc_html_e( 'Телефоны', 'studiokiss' ); ?></h2>
				<p class="contact-card__links">
					<?php if ( $sk_phone ) : ?>
						<a href="<?php echo esc_url( studiokiss_phone_href( $sk_phone ) ); ?>"><?php echo esc_html( $sk_phone ); ?></a>
					<?php endif; ?>
					<?php if ( $sk_phone2 ) : ?>
						<a href="<?php echo esc_url( studiokiss_phone_href( $sk_phone2 ) ); ?>"><?php echo esc_html( $sk_phone2 ); ?></a>
					<?php endif; ?>
				</p>
				<?php studiokiss_social_links( 'socials--dark contact-card__socials' ); ?>
			</article>

			<article class="contact-card" data-reveal>
				<span class="contact-card__icon" aria-hidden="true"><?php echo studiokiss_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<h2 class="contact-card__title"><?php esc_html_e( 'Электронная почта', 'studiokiss' ); ?></h2>
				<p><a href="mailto:<?php echo esc_attr( $sk_email ); ?>"><?php echo esc_html( $sk_email ); ?></a></p>
				<p class="contact-card__note"><?php esc_html_e( 'Отвечаем в течение рабочего дня. Для срочных вопросов лучше позвонить.', 'studiokiss' ); ?></p>
			</article>

			<article class="contact-card" data-reveal>
				<span class="contact-card__icon" aria-hidden="true"><?php echo studiokiss_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<h2 class="contact-card__title"><?php esc_html_e( 'Часы работы', 'studiokiss' ); ?></h2>
				<p><?php echo esc_html( $sk_hours ); ?></p>
				<p class="contact-card__note"><?php esc_html_e( 'Съёмки по записи. Администратор на связи ежедневно с 9:00 до 22:00.', 'studiokiss' ); ?></p>
			</article>
		</div>
	</div>
</section>

<section class="section section--cream contacts-location">
	<div class="container contacts-location__grid">
		<div class="contacts-location__info" data-reveal>
			<p class="eyebrow"><?php esc_html_e( 'Как нас найти', 'studiokiss' ); ?></p>
			<h2 class="section__title"><?php esc_html_e( 'В самом центре Москвы', 'studiokiss' ); ?></h2>
			<p><?php echo esc_html( $sk_address ); ?></p>
			<ul class="check-list check-list--dark">
				<li><span class="check-list__icon" aria-hidden="true"><?php echo studiokiss_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><?php esc_html_e( '5 минут пешком от метро «Чеховская» и «Пушкинская»', 'studiokiss' ); ?></li>
				<li><span class="check-list__icon" aria-hidden="true"><?php echo studiokiss_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><?php esc_html_e( 'Бесплатная парковка во дворе для гостей студии', 'studiokiss' ); ?></li>
				<li><span class="check-list__icon" aria-hidden="true"><?php echo studiokiss_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><?php esc_html_e( 'Удобный вход с улицы, есть зона ожидания и гримёрная', 'studiokiss' ); ?></li>
			</ul>
			<p class="contacts-location__req"><strong><?php esc_html_e( 'Реквизиты:', 'studiokiss' ); ?></strong> <?php echo esc_html( $sk_requisites ); ?></p>
		</div>

		<a class="contacts-map" href="<?php echo esc_url( $sk_map_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Открыть адрес студии на карте', 'studiokiss' ); ?>" data-reveal>
			<img class="contacts-map__img" src="<?php echo esc_url( studiokiss_image_uri( 'studio-white.jpg' ) ); ?>" alt="" loading="lazy" width="1200" height="900">
			<span class="contacts-map__overlay" aria-hidden="true"></span>
			<span class="contacts-map__pin" aria-hidden="true"><?php echo studiokiss_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="contacts-map__label">
				<strong>StudioKiss</strong>
				<span><?php echo esc_html( $sk_address ); ?></span>
				<em><?php esc_html_e( 'Открыть в Яндекс.Картах', 'studiokiss' ); ?> →</em>
			</span>
		</a>
	</div>
</section>

<section class="section booking-section booking-section--contacts" id="contact-form" aria-labelledby="contact-form-title">
	<div class="container booking-section__inner">
		<div class="booking-section__intro" data-reveal>
			<p class="eyebrow eyebrow--light"><?php esc_html_e( 'Напишите нам', 'studiokiss' ); ?></p>
			<h2 class="section__title section__title--light" id="contact-form-title"><?php esc_html_e( 'Остались вопросы?', 'studiokiss' ); ?></h2>
			<p class="booking-section__lead"><?php esc_html_e( 'Оставьте заявку — перезвоним, ответим на вопросы и поможем выбрать формат съёмки. Или просто напишите нам в мессенджер.', 'studiokiss' ); ?></p>
			<div class="booking-section__contacts">
				<?php if ( $sk_phone ) : ?>
					<a class="booking-section__contact" href="<?php echo esc_url( studiokiss_phone_href( $sk_phone ) ); ?>">
						<span class="booking-section__contact-icon" aria-hidden="true"><?php echo studiokiss_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span><small><?php esc_html_e( 'Позвонить', 'studiokiss' ); ?></small><strong><?php echo esc_html( $sk_phone ); ?></strong></span>
					</a>
				<?php endif; ?>
				<?php if ( $sk_email ) : ?>
					<a class="booking-section__contact" href="mailto:<?php echo esc_attr( $sk_email ); ?>">
						<span class="booking-section__contact-icon" aria-hidden="true"><?php echo studiokiss_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span><small><?php esc_html_e( 'Написать', 'studiokiss' ); ?></small><strong><?php echo esc_html( $sk_email ); ?></strong></span>
					</a>
				<?php endif; ?>
			</div>
		</div>
		<div class="booking-card" data-reveal>
			<div class="booking-card__head">
				<h3 class="booking-card__title"><?php esc_html_e( 'Задать вопрос', 'studiokiss' ); ?></h3>
				<p class="booking-card__hint"><?php esc_html_e( 'Поля со звёздочкой обязательны', 'studiokiss' ); ?></p>
			</div>
			<?php get_template_part( 'template-parts/booking-form' ); ?>
		</div>
	</div>
</section>

<?php
get_footer();
