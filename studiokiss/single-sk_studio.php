<?php
/**
 * Single studio template.
 *
 * @package StudioKiss
 */

get_header();

while ( have_posts() ) :
	the_post();
	$sk_id       = get_the_ID();
	$sk_price    = studiokiss_meta( $sk_id, 'price' );
	$sk_area     = studiokiss_meta( $sk_id, 'area' );
	$sk_capacity = studiokiss_meta( $sk_id, 'capacity' );
	$sk_features = studiokiss_meta( $sk_id, 'features' );
	$sk_lines    = array_filter( array_map( 'trim', explode( "\n", (string) $sk_features ) ) );
	$sk_order    = add_query_arg( 'studio', get_post_field( 'post_name', $sk_id ), studiokiss_page_url( 'order' ) );
	$sk_studios  = studiokiss_page_url( 'studios' );
	?>
	<article <?php post_class( 'single-service single-studio' ); ?>>
		<div class="container single-service__top">
			<?php studiokiss_breadcrumbs(); ?>
		</div>

		<div class="container single-service__grid">
			<div class="single-service__media" data-reveal>
				<?php studiokiss_card_image( $sk_id, 'studio-loft.jpg', 'single-service__img', 'large' ); ?>
				<?php if ( $sk_price ) : ?>
					<span class="badge badge--light single-service__duration"><?php echo esc_html( $sk_price ); ?></span>
				<?php endif; ?>
			</div>

			<div class="single-service__content" data-reveal>
				<p class="eyebrow"><?php esc_html_e( 'Интерьерная студия', 'studiokiss' ); ?></p>
				<h1 class="single-service__title"><?php the_title(); ?></h1>
				<?php if ( $sk_price ) : ?>
					<p class="single-service__price"><?php echo esc_html( $sk_price ); ?></p>
				<?php endif; ?>

				<?php if ( has_excerpt() ) : ?>
					<p class="single-service__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>

				<div class="studio-row__specs single-studio__specs">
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

				<div class="entry-content single-service__text">
					<?php the_content(); ?>
				</div>

				<?php if ( $sk_lines ) : ?>
					<div class="includes-box">
						<h2 class="includes-box__title"><?php esc_html_e( 'Оснащение и особенности', 'studiokiss' ); ?></h2>
						<ul class="check-list check-list--dark">
							<?php foreach ( $sk_lines as $sk_line ) : ?>
								<li><span class="check-list__icon" aria-hidden="true"><?php echo studiokiss_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><?php echo esc_html( $sk_line ); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>

				<div class="single-service__actions">
					<a class="btn btn--primary btn--lg" href="<?php echo esc_url( $sk_order ); ?>">
						<?php esc_html_e( 'Забронировать студию', 'studiokiss' ); ?>
						<?php echo studiokiss_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
					<a class="btn btn--outline-dark btn--lg" href="<?php echo esc_url( $sk_studios ); ?>"><?php esc_html_e( 'Все студии', 'studiokiss' ); ?></a>
				</div>
			</div>
		</div>

		<?php
		$sk_related = new WP_Query(
			array(
				'post_type'      => 'sk_studio',
				'post_status'    => 'publish',
				'posts_per_page' => 3,
				'post__not_in'   => array( $sk_id ),
				'orderby'        => array(
					'menu_order' => 'ASC',
					'date'       => 'DESC',
				),
			)
		);
		if ( $sk_related->have_posts() ) :
			?>
			<section class="section section--cream related-services" aria-labelledby="related-studios-title">
				<div class="container">
					<div class="section__head section__head--split">
						<div>
							<p class="eyebrow"><?php esc_html_e( 'Другие пространства', 'studiokiss' ); ?></p>
							<h2 class="section__title" id="related-studios-title"><?php esc_html_e( 'Наши интерьерные студии', 'studiokiss' ); ?></h2>
						</div>
						<a class="link-more link-more--big" href="<?php echo esc_url( $sk_studios ); ?>">
							<span><?php esc_html_e( 'Все студии', 'studiokiss' ); ?></span>
							<?php echo studiokiss_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</div>
					<div class="studios-grid">
						<?php
						while ( $sk_related->have_posts() ) :
							$sk_related->the_post();
							get_template_part( 'template-parts/studio-card', null, array( 'post_id' => get_the_ID() ) );
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				</div>
			</section>
		<?php endif; ?>
	</article>
	<?php
endwhile;

get_footer();
