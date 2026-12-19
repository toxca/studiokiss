<?php
/**
 * Single service template.
 *
 * @package StudioKiss
 */

get_header();

while ( have_posts() ) :
	the_post();
	$sk_id       = get_the_ID();
	$sk_price    = studiokiss_meta( $sk_id, 'price' );
	$sk_duration = studiokiss_meta( $sk_id, 'duration' );
	$sk_includes = studiokiss_meta( $sk_id, 'includes' );
	$sk_lines    = array_filter( array_map( 'trim', explode( "\n", (string) $sk_includes ) ) );
	$sk_terms    = get_the_terms( $sk_id, 'sk_service_cat' );
	$sk_term_ids = ( $sk_terms && ! is_wp_error( $sk_terms ) ) ? wp_list_pluck( $sk_terms, 'term_id' ) : array();
	$sk_order    = add_query_arg( 'event', get_the_title(), studiokiss_page_url( 'order' ) );
	$sk_services = studiokiss_page_url( 'services' );
	?>
	<article <?php post_class( 'single-service' ); ?>>
		<div class="container single-service__top">
			<?php studiokiss_breadcrumbs(); ?>
		</div>

		<div class="container single-service__grid">
			<div class="single-service__media" data-reveal>
				<?php studiokiss_card_image( $sk_id, 'service-portrait.jpg', 'single-service__img', 'large' ); ?>
				<?php if ( $sk_duration ) : ?>
					<span class="badge badge--light single-service__duration"><?php echo esc_html( $sk_duration ); ?></span>
				<?php endif; ?>
			</div>

			<div class="single-service__content" data-reveal>
				<?php if ( $sk_terms && ! is_wp_error( $sk_terms ) ) : ?>
					<p class="eyebrow"><?php echo esc_html( $sk_terms[0]->name ); ?></p>
				<?php endif; ?>
				<h1 class="single-service__title"><?php the_title(); ?></h1>
				<?php if ( $sk_price ) : ?>
					<p class="single-service__price"><?php echo esc_html( $sk_price ); ?></p>
				<?php endif; ?>

				<?php if ( has_excerpt() ) : ?>
					<p class="single-service__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>

				<div class="entry-content single-service__text">
					<?php the_content(); ?>
				</div>

				<?php if ( $sk_lines ) : ?>
					<div class="includes-box">
						<h2 class="includes-box__title"><?php esc_html_e( 'Что входит в услугу', 'studiokiss' ); ?></h2>
						<ul class="check-list check-list--dark">
							<?php foreach ( $sk_lines as $sk_line ) : ?>
								<li><span class="check-list__icon" aria-hidden="true"><?php echo studiokiss_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><?php echo esc_html( $sk_line ); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>

				<div class="single-service__actions">
					<a class="btn btn--primary btn--lg" href="<?php echo esc_url( $sk_order ); ?>">
						<?php esc_html_e( 'Заказать услугу', 'studiokiss' ); ?>
						<?php echo studiokiss_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
					<a class="btn btn--outline-dark btn--lg" href="<?php echo esc_url( $sk_services ); ?>"><?php esc_html_e( 'Все услуги', 'studiokiss' ); ?></a>
				</div>
			</div>
		</div>

		<?php
		$sk_related = new WP_Query(
			array(
				'post_type'      => 'sk_service',
				'post_status'    => 'publish',
				'posts_per_page' => 3,
				'post__not_in'   => array( $sk_id ),
				'orderby'        => array(
					'menu_order' => 'ASC',
					'date'       => 'DESC',
				),
				'tax_query'      => $sk_term_ids ? array(
					array(
						'taxonomy' => 'sk_service_cat',
						'field'    => 'term_id',
						'terms'    => $sk_term_ids,
					),
				) : array(), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			)
		);
		if ( ! $sk_related->have_posts() ) {
			wp_reset_postdata();
			$sk_related = new WP_Query(
				array(
					'post_type'      => 'sk_service',
					'post_status'    => 'publish',
					'posts_per_page' => 3,
					'post__not_in'   => array( $sk_id ),
					'orderby'        => 'rand',
				)
			);
		}
		if ( $sk_related->have_posts() ) :
			?>
			<section class="section section--cream related-services" aria-labelledby="related-services-title">
				<div class="container">
					<div class="section__head section__head--split">
						<div>
							<p class="eyebrow"><?php esc_html_e( 'Смотрите также', 'studiokiss' ); ?></p>
							<h2 class="section__title" id="related-services-title"><?php esc_html_e( 'Другие услуги студии', 'studiokiss' ); ?></h2>
						</div>
						<a class="link-more link-more--big" href="<?php echo esc_url( $sk_services ); ?>">
							<span><?php esc_html_e( 'Все услуги', 'studiokiss' ); ?></span>
							<?php echo studiokiss_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</div>
					<div class="services-grid">
						<?php
						while ( $sk_related->have_posts() ) :
							$sk_related->the_post();
							get_template_part( 'template-parts/service-card', null, array( 'post_id' => get_the_ID() ) );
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
