<?php
/**
 * Service card.
 *
 * @package StudioKiss
 */

$post_id  = isset( $args['post_id'] ) ? (int) $args['post_id'] : get_the_ID();
$price    = studiokiss_meta( $post_id, 'price' );
$duration = studiokiss_meta( $post_id, 'duration' );
$short    = studiokiss_meta( $post_id, 'short' );
if ( '' === $short ) {
	$short = studiokiss_excerpt( $post_id, 20 );
}
$terms = get_the_terms( $post_id, 'sk_service_cat' );
$cat   = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
?>
<article class="service-card" data-reveal>
	<a class="service-card__media" href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" tabindex="-1" aria-hidden="true">
		<?php studiokiss_card_image( $post_id, 'service-portrait.jpg' ); ?>
		<?php if ( $duration ) : ?>
			<span class="badge badge--light service-card__duration"><?php echo esc_html( $duration ); ?></span>
		<?php endif; ?>
	</a>
	<div class="service-card__body">
		<div class="service-card__top">
			<?php if ( $cat ) : ?>
				<span class="service-card__cat"><?php echo esc_html( $cat ); ?></span>
			<?php endif; ?>
			<?php if ( $price ) : ?>
				<span class="service-card__price"><?php echo esc_html( $price ); ?></span>
			<?php endif; ?>
		</div>
		<h3 class="service-card__title">
			<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"><?php echo esc_html( get_the_title( $post_id ) ); ?></a>
		</h3>
		<p class="service-card__text"><?php echo esc_html( $short ); ?></p>
		<a class="link-more" href="<?php echo esc_url( get_permalink( $post_id ) ); ?>">
			<span><?php esc_html_e( 'Подробнее', 'studiokiss' ); ?></span>
			<?php echo studiokiss_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>
	</div>
</article>
