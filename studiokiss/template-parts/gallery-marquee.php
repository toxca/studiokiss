<?php
/**
 * Animated gallery marquee for the front page.
 * Expects `$args['images']` — array of [url, full, title].
 *
 * @package StudioKiss
 */

$images = isset( $args['images'] ) && ! empty( $args['images'] ) ? $args['images'] : array();
if ( ! $images ) {
	return;
}

$count    = count( $images );
$half     = (int) ceil( $count / 2 );
$row_one  = $images;
$row_two  = array_merge( array_slice( $images, $half ), array_slice( $images, 0, $half ) );
$track_a  = array_merge( $row_one, $row_one );
$track_b  = array_merge( $row_two, $row_two );
?>
<div class="hero-marquee" aria-hidden="true">
	<div class="hero-marquee__row">
		<div class="hero-marquee__track hero-marquee__track--left">
			<?php foreach ( $track_a as $sk_i => $image ) : ?>
				<figure class="hero-marquee__item">
					<img src="<?php echo esc_url( $image['url'] ); ?>" alt="" loading="<?php echo $sk_i < 4 ? 'eager' : 'lazy'; ?>" decoding="async" fetchpriority="<?php echo $sk_i < 2 ? 'high' : 'low'; ?>">
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
	<div class="hero-marquee__row">
		<div class="hero-marquee__track hero-marquee__track--right">
			<?php foreach ( $track_b as $image ) : ?>
				<figure class="hero-marquee__item">
					<img src="<?php echo esc_url( $image['url'] ); ?>" alt="" loading="lazy" decoding="async">
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</div>
