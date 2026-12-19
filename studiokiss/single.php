<?php
/**
 * Single blog post template.
 *
 * @package StudioKiss
 */

get_header();

while ( have_posts() ) :
	the_post();
	studiokiss_page_hero(
		array(
			'eyebrow' => get_the_date(),
			'title'   => get_the_title(),
		)
	);
	?>
	<article <?php post_class( 'section section--paper' ); ?>>
		<div class="container container--narrow">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="entry-media"><?php the_post_thumbnail( 'sk-wide', array( 'class' => 'entry-media__img' ) ); ?></div>
			<?php endif; ?>
			<div class="entry-content">
				<?php the_content(); ?>
				<?php wp_link_pages(); ?>
			</div>
			<footer class="entry-footer">
				<?php the_tags( '<p class="entry-tags">', ', ', '</p>' ); ?>
			</footer>
			<?php if ( comments_open() || get_comments_number() ) : ?>
				<?php comments_template(); ?>
			<?php endif; ?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
