<?php
/**
 * 404 template.
 *
 * @package StudioKiss
 */

get_header();
?>
<section class="section section--paper error-404">
	<div class="container container--narrow error-404__inner">
		<p class="error-404__code" aria-hidden="true">404</p>
		<p class="eyebrow"><?php esc_html_e( 'Страница не найдена', 'studiokiss' ); ?></p>
		<h1 class="page-hero__title"><?php esc_html_e( 'Кажется, этот кадр потерялся', 'studiokiss' ); ?></h1>
		<p class="page-hero__lead"><?php esc_html_e( 'Возможно, ссылка устарела или в адресе опечатка. Вернитесь на главную или посмотрите наши услуги — там точно есть что-то интересное.', 'studiokiss' ); ?></p>
		<div class="error-404__actions">
			<a class="btn btn--primary btn--lg" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'На главную', 'studiokiss' ); ?></a>
			<a class="btn btn--outline-dark btn--lg" href="<?php echo esc_url( studiokiss_page_url( 'services' ) ); ?>"><?php esc_html_e( 'Наши услуги', 'studiokiss' ); ?></a>
		</div>
		<div class="error-404__search"><?php get_search_form(); ?></div>
	</div>
</section>
<?php
get_footer();
