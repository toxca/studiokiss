<?php
/**
 * Template Name: Заказать мероприятие
 *
 * @package StudioKiss
 */

get_header();

studiokiss_page_hero(
	array(
		'eyebrow' => __( 'Заказать мероприятие', 'studiokiss' ),
		'title'   => get_the_title(),
		'lead'    => __( 'Оставьте заявку — и мы свяжемся с вами в течение 15 минут, чтобы обсудить детали, подобрать студию и удобное время.', 'studiokiss' ),
	)
);

$sk_phone = studiokiss_opt( 'sk_phone' );
$sk_email = studiokiss_opt( 'sk_email' );
$sk_hours = studiokiss_opt( 'sk_hours' );
?>

<section class="section section--paper order-section" id="booking">
	<div class="container order-section__grid">
		<div class="order-steps" data-reveal>
			<p class="eyebrow"><?php esc_html_e( 'Как мы работаем', 'studiokiss' ); ?></p>
			<h2 class="section__title"><?php esc_html_e( 'От идеи до готовых кадров — четыре шага', 'studiokiss' ); ?></h2>
			<ol class="steps">
				<li class="steps__item">
					<span class="steps__num">01</span>
					<div>
						<h3 class="steps__title"><?php esc_html_e( 'Заявка', 'studiokiss' ); ?></h3>
						<p><?php esc_html_e( 'Заполните форму: укажите мероприятие, контакты и предполагаемую дату. Это займёт меньше минуты.', 'studiokiss' ); ?></p>
					</div>
				</li>
				<li class="steps__item">
					<span class="steps__num">02</span>
					<div>
						<h3 class="steps__title"><?php esc_html_e( 'Звонок и обсуждение', 'studiokiss' ); ?></h3>
						<p><?php esc_html_e( 'Менеджер перезвонит в течение 15 минут, ответит на вопросы и поможет выбрать услугу, студию и время.', 'studiokiss' ); ?></p>
					</div>
				</li>
				<li class="steps__item">
					<span class="steps__num">03</span>
					<div>
						<h3 class="steps__title"><?php esc_html_e( 'Подготовка', 'studiokiss' ); ?></h3>
						<p><?php esc_html_e( 'Закрепляем дату, при необходимости подбираем образы, декор и тайминг. Вы приезжаете на готовую площадку.', 'studiokiss' ); ?></p>
					</div>
				</li>
				<li class="steps__item">
					<span class="steps__num">04</span>
					<div>
						<h3 class="steps__title"><?php esc_html_e( 'Съёмка и фотографии', 'studiokiss' ); ?></h3>
						<p><?php esc_html_e( 'Наслаждаетесь процессом, а через 5–10 рабочих дней получаете обработанные кадры в онлайн-галерее.', 'studiokiss' ); ?></p>
					</div>
				</li>
			</ol>

			<div class="order-contacts">
				<?php if ( $sk_phone ) : ?>
					<a href="<?php echo esc_url( studiokiss_phone_href( $sk_phone ) ); ?>"><strong><?php echo esc_html( $sk_phone ); ?></strong></a>
				<?php endif; ?>
				<?php if ( $sk_email ) : ?>
					<a href="mailto:<?php echo esc_attr( $sk_email ); ?>"><?php echo esc_html( $sk_email ); ?></a>
				<?php endif; ?>
				<?php if ( $sk_hours ) : ?>
					<span><?php echo esc_html( $sk_hours ); ?></span>
				<?php endif; ?>
			</div>
		</div>

		<div class="booking-card booking-card--light" data-reveal>
			<div class="booking-card__head">
				<h2 class="booking-card__title"><?php esc_html_e( 'Оставить заявку', 'studiokiss' ); ?></h2>
				<p class="booking-card__hint"><?php esc_html_e( 'Поля со звёздочкой обязательны', 'studiokiss' ); ?></p>
			</div>
			<?php get_template_part( 'template-parts/booking-form' ); ?>
		</div>
	</div>
</section>

<?php
get_footer();
