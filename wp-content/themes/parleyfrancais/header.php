<?php
/**
 * Theme header.
 *
 * @package parleyfrancais
 */

if (! defined('ABSPATH')) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e('Skip to content', 'parleyfrancais'); ?></a>

<header class="site-header">
	<div class="container header-inner">
		<div class="brand-wrap">
			<a class="brand-link" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('Parley Francais home', 'parleyfrancais'); ?>">
				<?php if (has_custom_logo()) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<span class="brand-text">Parley Fran&ccedil;ais</span>
				<?php endif; ?>
			</a>
		</div>

		<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation">
			<span></span>
			<span></span>
			<span></span>
			<span class="screen-reader-text"><?php esc_html_e('Toggle navigation', 'parleyfrancais'); ?></span>
		</button>

		<nav id="primary-navigation" class="primary-nav" aria-label="<?php esc_attr_e('Primary menu', 'parleyfrancais'); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => 'wp_page_menu',
				)
			);
			?>
		</nav>

		<a class="btn btn-primary header-cta" href="<?php echo esc_url(parleyfrancais_page_url('booking')); ?>">
			<?php esc_html_e('Book Your Session', 'parleyfrancais'); ?>
		</a>
	</div>
</header>
