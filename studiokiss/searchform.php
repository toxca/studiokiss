<?php
/**
 * Search form.
 *
 * @package StudioKiss
 */

$sk_search_id = wp_unique_id( 'search-form-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $sk_search_id ); ?>"><?php esc_html_e( 'Поиск по сайту', 'studiokiss' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $sk_search_id ); ?>" class="search-form__field" placeholder="<?php esc_attr_e( 'Поиск по сайту…', 'studiokiss' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
	<button class="btn btn--primary search-form__submit" type="submit"><?php esc_html_e( 'Найти', 'studiokiss' ); ?></button>
</form>
