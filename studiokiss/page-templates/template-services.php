<?php
/**
 * Template Name: Наши услуги (фильтр и пагинация)
 *
 * @package StudioKiss
 */

get_header();

studiokiss_page_hero(
	array(
		'eyebrow' => __( 'Наши услуги', 'studiokiss' ),
		'title'   => get_the_title(),
		'lead'    => __( 'Свадебные и семейные съёмки, портреты, детские праздники и видеосъёмка. Выберите категорию, чтобы найти подходящий формат.', 'studiokiss' ),
	)
);

$sk_cat   = studiokiss_current_service_cat();
$sk_paged = studiokiss_current_page();
$sk_base  = get_permalink();

$sk_tax_query = array();
if ( $sk_cat ) {
	$sk_tax_query[] = array(
		'taxonomy' => 'sk_service_cat',
		'field'    => 'slug',
		'terms'    => $sk_cat,
	);
}

$sk_query = new WP_Query(
	array(
		'post_type'      => 'sk_service',
		'post_status'    => 'publish',
		'posts_per_page' => 6,
		'paged'          => $sk_paged,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
		'tax_query'      => $sk_tax_query, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
	)
);

$sk_terms = get_terms(
	array(
		'taxonomy'   => 'sk_service_cat',
		'hide_empty' => true,
	)
);
$sk_terms = ( $sk_terms && ! is_wp_error( $sk_terms ) ) ? $sk_terms : array();
$sk_all_count = wp_count_posts( 'sk_service' )->publish;
?>

<section class="section section--paper services-archive">
	<div class="container">
		<div class="services-archive__top">
			<div class="services-archive__summary">
				<?php
				printf(
					/* translators: %d: number of services */
					esc_html__( 'Услуг найдено: %d', 'studiokiss' ),
					(int) $sk_query->found_posts
				);
				?>
			</div>

			<nav class="filter" aria-label="<?php esc_attr_e( 'Фильтр услуг по категориям', 'studiokiss' ); ?>">
				<a class="filter__pill<?php echo '' === $sk_cat ? ' is-active' : ''; ?>" href="<?php echo esc_url( $sk_base ); ?>"<?php echo '' === $sk_cat ? ' aria-current="page"' : ''; ?>>
					<?php esc_html_e( 'Все услуги', 'studiokiss' ); ?>
					<span class="filter__count"><?php echo esc_html( (string) $sk_all_count ); ?></span>
				</a>
				<?php foreach ( $sk_terms as $sk_term ) : ?>
					<?php $sk_term_url = add_query_arg( 'sk_cat', $sk_term->slug, $sk_base ); ?>
					<a class="filter__pill<?php echo $sk_cat === $sk_term->slug ? ' is-active' : ''; ?>" href="<?php echo esc_url( $sk_term_url ); ?>"<?php echo $sk_cat === $sk_term->slug ? ' aria-current="page"' : ''; ?>>
						<?php echo esc_html( $sk_term->name ); ?>
						<span class="filter__count"><?php echo esc_html( (string) $sk_term->count ); ?></span>
					</a>
				<?php endforeach; ?>
			</nav>
		</div>

		<?php if ( $sk_query->have_posts() ) : ?>
			<div class="services-grid services-grid--archive">
				<?php
				while ( $sk_query->have_posts() ) :
					$sk_query->the_post();
					get_template_part( 'template-parts/service-card', null, array( 'post_id' => get_the_ID() ) );
				endwhile;
				?>
			</div>

			<?php
			studiokiss_pagination(
				$sk_paged,
				$sk_query->max_num_pages,
				$sk_cat ? array( 'sk_cat' => $sk_cat ) : array(),
				$sk_base
			);
			wp_reset_postdata();
			?>
		<?php else : ?>
			<div class="empty-state">
				<h2 class="empty-state__title"><?php esc_html_e( 'Услуг не найдено', 'studiokiss' ); ?></h2>
				<p><?php esc_html_e( 'Попробуйте выбрать другую категорию, вернуться на первую страницу или посмотреть все услуги — мы регулярно добавляем новые форматы.', 'studiokiss' ); ?></p>
				<a class="btn btn--primary" href="<?php echo esc_url( $sk_base ); ?>"><?php esc_html_e( 'Показать все услуги', 'studiokiss' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="section cta-band">
	<div class="container cta-band__inner">
		<div>
			<p class="eyebrow eyebrow--light"><?php esc_html_e( 'Нужна помощь с выбором?', 'studiokiss' ); ?></p>
			<h2 class="section__title section__title--light"><?php esc_html_e( 'Подберём услугу под ваш запрос', 'studiokiss' ); ?></h2>
			<p class="cta-band__text"><?php esc_html_e( 'Расскажите, какой повод и какое настроение вы хотите сохранить, — предложим формат, студию и удобное время.', 'studiokiss' ); ?></p>
		</div>
		<div class="cta-band__actions">
			<a class="btn btn--primary btn--lg" href="<?php echo esc_url( studiokiss_page_url( 'order' ) ); ?>"><?php esc_html_e( 'Оставить заявку', 'studiokiss' ); ?></a>
			<a class="btn btn--ghost btn--lg" href="<?php echo esc_url( studiokiss_page_url( 'contacts' ) ); ?>"><?php esc_html_e( 'Связаться', 'studiokiss' ); ?></a>
		</div>
	</div>
</section>

<?php
get_footer();
