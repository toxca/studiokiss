<?php
/**
 * Site header.
 *
 * @package StudioKiss
 */

$sk_phone  = studiokiss_opt( 'sk_phone' );
$sk_email  = studiokiss_opt( 'sk_email' );
$sk_phone2 = studiokiss_opt( 'sk_phone2' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Перейти к содержимому', 'studiokiss' ); ?></a>

<header class="site-header" id="site-header">
	<div class="container site-header__inner">
		<?php studiokiss_brand(); ?>

		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="<?php esc_attr_e( 'Открыть меню', 'studiokiss' ); ?>">
			<span class="nav-toggle__box" aria-hidden="true"><span></span><span></span><span></span></span>
		</button>

		<nav class="primary-nav" id="primary-nav" aria-label="<?php esc_attr_e( 'Главное меню', 'studiokiss' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'fallback_cb'    => 'studiokiss_menu_fallback',
					'depth'          => 1,
				)
			);
			?>
			<div class="primary-nav__mobile-contacts">
				<?php if ( $sk_phone ) : ?>
					<a class="primary-nav__phone" href="<?php echo esc_url( studiokiss_phone_href( $sk_phone ) ); ?>"><?php echo esc_html( $sk_phone ); ?></a>
				<?php endif; ?>
				<?php if ( $sk_email ) : ?>
					<a href="mailto:<?php echo esc_attr( $sk_email ); ?>"><?php echo esc_html( $sk_email ); ?></a>
				<?php endif; ?>
				<?php studiokiss_social_links( 'socials--light' ); ?>
			</div>
		</nav>

		<div class="header-contacts">
			<div class="header-contacts__text">
				<?php if ( $sk_phone ) : ?>
					<a class="header-contacts__phone" href="<?php echo esc_url( studiokiss_phone_href( $sk_phone ) ); ?>"><?php echo esc_html( $sk_phone ); ?></a>
				<?php endif; ?>
				<?php if ( $sk_email ) : ?>
					<a class="header-contacts__email" href="mailto:<?php echo esc_attr( $sk_email ); ?>"><?php echo esc_html( $sk_email ); ?></a>
				<?php endif; ?>
			</div>
			<?php studiokiss_social_links( 'socials--header' ); ?>
		</div>
	</div>
</header>

<div class="nav-backdrop" hidden></div>

<main id="content" class="site-main">
