<?php
/**
 * Theme footer.
 *
 * @package parleyfrancais
 */

if (! defined('ABSPATH')) {
	exit;
}
?>
<footer class="site-footer">
	<div class="container footer-grid">
		<div class="footer-col">
			<h3><?php esc_html_e('Parley Francais', 'parleyfrancais'); ?></h3>
			<p><?php esc_html_e('We are French language site based in London.', 'parleyfrancais'); ?></p>
			<ul class="trust-badges">
				<li><?php esc_html_e('Secure booking', 'parleyfrancais'); ?></li>
				<li><?php esc_html_e('Flexible slots', 'parleyfrancais'); ?></li>
				<li><?php esc_html_e('Small groups', 'parleyfrancais'); ?></li>
				<li><?php esc_html_e('Experienced TRAINERS', 'parleyfrancais'); ?></li>
			</ul>
		</div>

		<div class="footer-col">
			<h3><?php esc_html_e('Quick Links', 'parleyfrancais'); ?></h3>
			<ul>
				<li><a href="<?php echo esc_url(parleyfrancais_page_url('sessions')); ?>"><?php esc_html_e('Sessions', 'parleyfrancais'); ?></a></li>
				<li><a href="<?php echo esc_url(parleyfrancais_page_url('about-us')); ?>"><?php esc_html_e('About Us', 'parleyfrancais'); ?></a></li>
				<li><a href="<?php echo esc_url(parleyfrancais_page_url('how-it-works')); ?>"><?php esc_html_e('How It Works', 'parleyfrancais'); ?></a></li>
				<li><a href="<?php echo esc_url(parleyfrancais_page_url('pricing')); ?>"><?php esc_html_e('Pricing', 'parleyfrancais'); ?></a></li>
				<li><a href="<?php echo esc_url(parleyfrancais_page_url('booking')); ?>"><?php esc_html_e('Booking', 'parleyfrancais'); ?></a></li>
				<li><a href="<?php echo esc_url(parleyfrancais_page_url('contact')); ?>"><?php esc_html_e('Contact', 'parleyfrancais'); ?></a></li>
			</ul>
		</div>

		<div class="footer-col">
			<h3><?php esc_html_e('Contact Details', 'parleyfrancais'); ?></h3>
			<p><strong><?php esc_html_e('Phone:', 'parleyfrancais'); ?></strong> <?php echo esc_html(get_theme_mod('parley_phone', '+44 20 7000 7000')); ?></p>
			<p><strong><?php esc_html_e('Email:', 'parleyfrancais'); ?></strong> <?php echo esc_html(get_theme_mod('parley_email', 'hello@parleyfrancais.co.uk')); ?></p>
			<p><strong><?php esc_html_e('Location:', 'parleyfrancais'); ?></strong> <?php echo esc_html(get_theme_mod('parley_location', 'London, United Kingdom')); ?></p>
			<div class="social-links">
				<a href="<?php echo esc_url(get_theme_mod('parley_facebook', '#')); ?>" aria-label="<?php esc_attr_e('Facebook', 'parleyfrancais'); ?>">&#9679;</a>
				<a href="<?php echo esc_url(get_theme_mod('parley_instagram', '#')); ?>" aria-label="<?php esc_attr_e('Instagram', 'parleyfrancais'); ?>">&#9679;</a>
				<a href="<?php echo esc_url(get_theme_mod('parley_linkedin', '#')); ?>" aria-label="<?php esc_attr_e('LinkedIn', 'parleyfrancais'); ?>">&#9679;</a>
			</div>
		</div>

		<div class="footer-col">
			<h3><?php esc_html_e('Policies', 'parleyfrancais'); ?></h3>
			<ul>
				<li><a href="<?php echo esc_url(parleyfrancais_page_url('privacy-policy')); ?>"><?php esc_html_e('Privacy Policy', 'parleyfrancais'); ?></a></li>
				<li><a href="<?php echo esc_url(parleyfrancais_page_url('terms-conditions')); ?>"><?php esc_html_e('Terms & Conditions', 'parleyfrancais'); ?></a></li>
				<li><a href="<?php echo esc_url(parleyfrancais_page_url('learner-declaration')); ?>"><?php esc_html_e('Learner Declaration', 'parleyfrancais'); ?></a></li>
			</ul>
		</div>
	</div>
	<div class="footer-bottom">
		<div class="container">
			<p>&copy; <?php echo esc_html(date_i18n('Y')); ?> <?php esc_html_e('Parley Francais. All rights reserved.', 'parleyfrancais'); ?></p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
