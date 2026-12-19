<?php
/**
 * Site footer.
 *
 * @package StudioKiss
 */

$sk_phone      = studiokiss_opt( 'sk_phone' );
$sk_phone2     = studiokiss_opt( 'sk_phone2' );
$sk_email      = studiokiss_opt( 'sk_email' );
$sk_address    = studiokiss_opt( 'sk_address' );
$sk_hours      = studiokiss_opt( 'sk_hours' );
$sk_requisites = studiokiss_opt( 'sk_requisites' );
$sk_year       = wp_date( 'Y' );
?>
</main>

<footer class="site-footer">
	<div class="container">
		<div class="site-footer__top">
			<div class="site-footer__brand">
				<a class="site-footer__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">Studio<em>Kiss</em></a>
				<p class="site-footer__about"><?php esc_html_e( 'Фотостудия, где бережно сохраняют ваши эмоции. Свадьбы, семья, портреты, праздники и три интерьерные студии в центре Москвы.', 'studiokiss' ); ?></p>
				<?php studiokiss_social_links( 'socials--footer' ); ?>
			</div>

			<div class="site-footer__col">
				<h2 class="site-footer__title"><?php esc_html_e( 'Меню', 'studiokiss' ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'footer-menu',
						'fallback_cb'    => 'studiokiss_menu_fallback',
						'depth'          => 1,
					)
				);
				?>
			</div>

			<div class="site-footer__col">
				<h2 class="site-footer__title"><?php esc_html_e( 'Контакты', 'studiokiss' ); ?></h2>
				<ul class="site-footer__contacts">
					<?php if ( $sk_phone ) : ?>
						<li><span class="site-footer__label"><?php esc_html_e( 'Телефон', 'studiokiss' ); ?></span><a href="<?php echo esc_url( studiokiss_phone_href( $sk_phone ) ); ?>"><?php echo esc_html( $sk_phone ); ?></a></li>
					<?php endif; ?>
					<?php if ( $sk_phone2 ) : ?>
						<li><span class="site-footer__label"><?php esc_html_e( 'Второй телефон', 'studiokiss' ); ?></span><a href="<?php echo esc_url( studiokiss_phone_href( $sk_phone2 ) ); ?>"><?php echo esc_html( $sk_phone2 ); ?></a></li>
					<?php endif; ?>
					<?php if ( $sk_email ) : ?>
						<li><span class="site-footer__label"><?php esc_html_e( 'Почта', 'studiokiss' ); ?></span><a href="mailto:<?php echo esc_attr( $sk_email ); ?>"><?php echo esc_html( $sk_email ); ?></a></li>
					<?php endif; ?>
				</ul>
			</div>

			<div class="site-footer__col">
				<h2 class="site-footer__title"><?php esc_html_e( 'Студия', 'studiokiss' ); ?></h2>
				<ul class="site-footer__contacts">
					<?php if ( $sk_address ) : ?>
						<li><span class="site-footer__label"><?php esc_html_e( 'Адрес', 'studiokiss' ); ?></span><?php echo esc_html( $sk_address ); ?></li>
					<?php endif; ?>
					<?php if ( $sk_hours ) : ?>
						<li><span class="site-footer__label"><?php esc_html_e( 'Часы работы', 'studiokiss' ); ?></span><?php echo esc_html( $sk_hours ); ?></li>
					<?php endif; ?>
					<?php if ( $sk_requisites ) : ?>
						<li><span class="site-footer__label"><?php esc_html_e( 'Реквизиты', 'studiokiss' ); ?></span><?php echo esc_html( $sk_requisites ); ?></li>
					<?php endif; ?>
				</ul>
			</div>
		</div>

		<div class="site-footer__bottom">
			<p>© <?php echo esc_html( $sk_year ); ?> StudioKiss. <?php esc_html_e( 'Все права защищены.', 'studiokiss' ); ?></p>
			<p><?php esc_html_e( 'Фотостудия в Москве · сделано с любовью к деталям', 'studiokiss' ); ?></p>
		</div>
	</div>
</footer>

<button class="to-top" type="button" aria-label="<?php esc_attr_e( 'Наверх', 'studiokiss' ); ?>">
	<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5M6 11l6-6 6 6"/></svg>
</button>

<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Просмотр фотографии', 'studiokiss' ); ?>" hidden>
	<button class="lightbox__close" type="button" aria-label="<?php esc_attr_e( 'Закрыть', 'studiokiss' ); ?>"><?php echo studiokiss_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
	<button class="lightbox__nav lightbox__nav--prev" type="button" aria-label="<?php esc_attr_e( 'Предыдущая фотография', 'studiokiss' ); ?>">←</button>
	<figure class="lightbox__figure">
		<img class="lightbox__img" alt="">
		<figcaption class="lightbox__caption"></figcaption>
	</figure>
	<button class="lightbox__nav lightbox__nav--next" type="button" aria-label="<?php esc_attr_e( 'Следующая фотография', 'studiokiss' ); ?>">→</button>
</div>

<?php wp_footer(); ?>
</body>
</html>
