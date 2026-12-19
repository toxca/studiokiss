<?php
/**
 * Studio card. Pass `clone => true` for the duplicated marquee track.
 *
 * @package StudioKiss
 */

$post_id  = isset( $args['post_id'] ) ? (int) $args['post_id'] : get_the_ID();
$clone    = ! empty( $args['clone'] );
$price    = studiokiss_meta( $post_id, 'price' );
$area     = studiokiss_meta( $post_id, 'area' );
$capacity = studiokiss_meta( $post_id, 'capacity' );
$short    = studiokiss_meta( $post_id, 'short' );
if ( '' === $short ) {
	$short = studiokiss_excerpt( $post_id, 18 );
}
$tabindex = $clone ? ' tabindex="-1"' : '';
?>
<article class="studio-card<?php echo $clone ? ' studio-card--clone' : ''; ?>"<?php echo $clone ? ' aria-hidden="true"' : ''; ?>>
	<a class="studio-card__media" href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"<?php echo $tabindex; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<?php studiokiss_card_image( $post_id, 'studio-loft.jpg' ); ?>
		<?php if ( $price ) : ?>
			<span class="studio-card__price"><?php echo esc_html( $price ); ?></span>
		<?php endif; ?>
	</a>
	<div class="studio-card__body">
		<h3 class="studio-card__title">
			<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"<?php echo $tabindex; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( get_the_title( $post_id ) ); ?></a>
		</h3>
		<p class="studio-card__text"><?php echo esc_html( $short ); ?></p>
		<div class="studio-card__footer">
			<span class="studio-card__specs">
				<?php echo esc_html( implode( ' · ', array_filter( array( $area, $capacity ) ) ) ); ?>
			</span>
			<a class="studio-card__link" href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"<?php echo $tabindex; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php esc_html_e( 'Подробнее', 'studiokiss' ); ?>
			</a>
		</div>
	</div>
</article>
