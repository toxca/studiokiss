<?php
/**
 * Template Name: Интерьерные студии
 *
 * @package StudioKiss
 */

get_header();

studiokiss_page_hero(
	array(
		'eyebrow' => __( 'Интерьерные студии', 'studiokiss' ),
		'title'   => get_the_title(),
		'lead'    => __( 'Три съёмочных пространства в центре Москвы: светлый циклорама, винтажный лофт и атмосферный тёмный зал. Арендуйте студию отдельно или вместе с фотографом.', 'studiokiss' ),
	)
);

$sk_studios = studiokiss_get_studios( -1 );
$sk_order   = studiokiss_page_url( 'order' );
?>

<section class="section section--paper studios-archive">
	<div class="container">
		<?php if ( $sk_studios->have_posts() ) : ?>
			<div class="studios-list">
				<?php
				$sk_i = 0;
				while ( $sk_studios->have_posts() ) :
					$sk_studios->the_post();
					$sk_i++;
					$sk_id       = get_the_ID();
					$sk_price    = studiokiss_meta( $sk_id, 'price' );
					$sk_area     = studiokiss_meta( $sk_id, 'area' );
					$sk_capacity = studiokiss_meta( $sk_id, 'capacity' );
					$sk_features = studiokiss_meta( $sk_id, 'features' );
					$sk_lines    = array_filter( array_map( 'trim', explode( "\n", (string) $sk_features ) ) );
					?>
					<article class="studio-row<?php echo ( 1 === $sk_i % 2 ) ? '' : ' studio-row--reverse'; ?>" data-reveal>
						<div class="studio-row__media">
							<?php studiokiss_card_image( $sk_id, 'studio-loft.jpg', 'studio-row__img' ); ?>
							<?php if ( $sk_price ) : ?>
								<span class="studio-row__price"><?php echo esc_html( $sk_price ); ?></span>
							<?php endif; ?>
						</div>
						<div class="studio-row__body">
							<span class="studio-row__num"><?php echo esc_html( sprintf( '%02d', $sk_i ) ); ?></span>
							<h2 class="studio-row__title"><?php echo esc_html( get_the_title() ); ?></h2>
							<p class="studio-row__lead"><?php echo esc_html( studiokiss_meta( $sk_id, 'short', get_the_excerpt() ) ); ?></p>
							<div class="studio-row__specs">
								<?php if ( $sk_area ) : ?>
									<div class="spec"><span><?php esc_html_e( 'Площадь', 'studiokiss' ); ?></span><strong><?php echo esc_html( $sk_area ); ?></strong></div>
								<?php endif; ?>
								<?php if ( $sk_capacity ) : ?>
									<div class="spec"><span><?php esc_html_e( 'Вместимость', 'studiokiss' ); ?></span><strong><?php echo esc_html( $sk_capacity ); ?></strong></div>
								<?php endif; ?>
								<?php if ( $sk_price ) : ?>
									<div class="spec"><span><?php esc_html_e( 'Аренда', 'studiokiss' ); ?></span><strong><?php echo esc_html( $sk_price ); ?></strong></div>
								<?php endif; ?>
							</div>
							<?php if ( $sk_lines ) : ?>
								<ul class="check-list check-list--dark studio-row__features">
									<?php foreach ( $sk_lines as $sk_line ) : ?>
										<li><span class="check-list__icon" aria-hidden="true"><?php echo studiokiss_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><?php echo esc_html( $sk_line ); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
							<div class="studio-row__actions">
								<a class="btn btn--primary" href="<?php echo esc_url( add_query_arg( 'studio', get_post_field( 'post_name', $sk_id ), $sk_order ) ); ?>">
									<?php esc_html_e( 'Забронировать студию', 'studiokiss' ); ?>
									<?php echo studiokiss_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
								<a class="link-more" href="<?php echo esc_url( get_permalink() ); ?>">
									<span><?php esc_html_e( 'Подробнее', 'studiokiss' ); ?></span>
									<?php echo studiokiss_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							</div>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php else : ?>
			<div class="empty-state">
				<h2 class="empty-state__title"><?php esc_html_e( 'Студии скоро появятся', 'studiokiss' ); ?></h2>
				<p><?php esc_html_e( 'Добавьте интерьерные студии в разделе «Студии» панели управления.', 'studiokiss' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="section cta-band">
	<div class="container cta-band__inner">
		<div>
			<p class="eyebrow eyebrow--light"><?php esc_html_e( 'Аренда студии', 'studiokiss' ); ?></p>
			<h2 class="section__title section__title--light"><?php esc_html_e( 'Подберём пространство под вашу задачу', 'studiokiss' ); ?></h2>
			<p class="cta-band__text"><?php esc_html_e( 'Расскажите о съёмке или празднике — предложим студию, свет и декор, которые подойдут именно вам.', 'studiokiss' ); ?></p>
		</div>
		<div class="cta-band__actions">
			<a class="btn btn--primary btn--lg" href="<?php echo esc_url( $sk_order ); ?>"><?php esc_html_e( 'Забронировать', 'studiokiss' ); ?></a>
			<a class="btn btn--ghost btn--lg" href="<?php echo esc_url( studiokiss_page_url( 'contacts' ) ); ?>"><?php esc_html_e( 'Связаться', 'studiokiss' ); ?></a>
		</div>
	</div>
</section>

<?php
get_footer();
