<?php
/**
 * Template Name: Галерея работ
 *
 * @package StudioKiss
 */

get_header();

studiokiss_page_hero(
	array(
		'eyebrow' => __( 'Галерея работ', 'studiokiss' ),
		'title'   => get_the_title(),
		'lead'    => __( 'Истории наших гостей: свадьбы, семейные и детские съёмки, портреты и праздники. Нажмите на фотографию, чтобы открыть её в полном размере.', 'studiokiss' ),
	)
);

$sk_gallery = studiokiss_get_gallery( -1 );
?>

<section class="section section--paper gallery-archive">
	<div class="container">
		<?php if ( $sk_gallery->have_posts() ) : ?>
			<div class="gallery-grid" data-gallery>
				<?php
				while ( $sk_gallery->have_posts() ) :
					$sk_gallery->the_post();
					$sk_thumb = studiokiss_card_image_url( get_the_ID(), 'sk-card', 'service-wedding.jpg' );
					$sk_full  = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'full' ) : $sk_thumb;
					$sk_cap   = get_the_title();
					$sk_desc  = studiokiss_excerpt( get_the_ID(), 14 );
					?>
					<button class="gallery-item" type="button"
						data-lightbox
						data-full="<?php echo esc_url( $sk_full ); ?>"
						data-caption="<?php echo esc_attr( $sk_cap ); ?>"
						aria-label="<?php echo esc_attr( sprintf( __( 'Открыть фотографию: %s', 'studiokiss' ), $sk_cap ) ); ?>">
						<img src="<?php echo esc_url( $sk_thumb ); ?>" alt="<?php echo esc_attr( $sk_cap ); ?>" loading="lazy" width="720" height="540">
						<span class="gallery-item__overlay">
							<span class="gallery-item__zoom" aria-hidden="true">+</span>
							<span class="gallery-item__title"><?php echo esc_html( $sk_cap ); ?></span>
							<?php if ( $sk_desc ) : ?>
								<span class="gallery-item__desc"><?php echo esc_html( $sk_desc ); ?></span>
							<?php endif; ?>
						</span>
					</button>
				<?php endwhile; ?>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php else : ?>
			<div class="empty-state">
				<h2 class="empty-state__title"><?php esc_html_e( 'Галерея скоро наполнится', 'studiokiss' ); ?></h2>
				<p><?php esc_html_e( 'Добавьте работы в разделе «Галерея» панели управления — они появятся здесь и в анимированном баннере на главной.', 'studiokiss' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="section cta-band">
	<div class="container cta-band__inner">
		<div>
			<p class="eyebrow eyebrow--light"><?php esc_html_e( 'Хотите так же?', 'studiokiss' ); ?></p>
			<h2 class="section__title section__title--light"><?php esc_html_e( 'Создадим вашу историю', 'studiokiss' ); ?></h2>
			<p class="cta-band__text"><?php esc_html_e( 'Выберите услугу и удобную дату — всё остальное возьмём на себя.', 'studiokiss' ); ?></p>
		</div>
		<div class="cta-band__actions">
			<a class="btn btn--primary btn--lg" href="<?php echo esc_url( studiokiss_page_url( 'order' ) ); ?>"><?php esc_html_e( 'Заказать мероприятие', 'studiokiss' ); ?></a>
			<a class="btn btn--ghost btn--lg" href="<?php echo esc_url( studiokiss_page_url( 'services' ) ); ?>"><?php esc_html_e( 'Наши услуги', 'studiokiss' ); ?></a>
		</div>
	</div>
</section>

<?php
get_footer();
