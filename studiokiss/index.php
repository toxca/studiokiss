<?php
/**
 * Main blog / fallback template.
 *
 * @package StudioKiss
 */

get_header();

$sk_blog_title = is_home() && ! is_front_page() ? get_the_title( get_option( 'page_for_posts' ) ) : __( 'Блог StudioKiss', 'studiokiss' );
studiokiss_page_hero(
	array(
		'eyebrow' => __( 'Журнал', 'studiokiss' ),
		'title'   => $sk_blog_title,
		'lead'    => __( 'Идеи для съёмок, советы по подготовке к фотосессии и новости студии.', 'studiokiss' ),
	)
);
?>
<section class="section section--paper">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="posts-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article <?php post_class( 'post-card' ); ?> data-reveal>
						<a class="post-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'sk-card', array( 'class' => 'card-img', 'loading' => 'lazy' ) ); ?>
							<?php else : ?>
								<img class="card-img" src="<?php echo esc_url( studiokiss_image_uri( 'gallery-rings.jpg' ) ); ?>" alt="" loading="lazy" width="720" height="540">
							<?php endif; ?>
						</a>
						<div class="post-card__body">
							<p class="post-card__meta"><?php echo esc_html( get_the_date() ); ?></p>
							<h2 class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<p class="post-card__text"><?php echo esc_html( studiokiss_excerpt( get_the_ID(), 22 ) ); ?></p>
							<a class="link-more" href="<?php the_permalink(); ?>">
								<span><?php esc_html_e( 'Читать далее', 'studiokiss' ); ?></span>
								<?php echo studiokiss_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 1,
					'prev_text' => __( '← Назад', 'studiokiss' ),
					'next_text' => __( 'Вперёд →', 'studiokiss' ),
				)
			);
			?>
		<?php else : ?>
			<div class="empty-state">
				<h2 class="empty-state__title"><?php esc_html_e( 'Записей пока нет', 'studiokiss' ); ?></h2>
				<p><?php esc_html_e( 'Совсем скоро здесь появятся новости и полезные материалы студии.', 'studiokiss' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
