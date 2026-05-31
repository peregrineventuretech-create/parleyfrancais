<?php
/**
 * Main template file.
 *
 * @package parleyfrancais
 */

if (! defined('ABSPATH')) {
	exit;
}

get_header();
?>
<main id="main-content" class="site-main">
	<section class="page-hero">
		<div class="container">
			<h1><?php bloginfo('name'); ?></h1>
		</div>
	</section>
	<section class="section">
		<div class="container content-narrow">
			<?php if (have_posts()) : ?>
				<?php while (have_posts()) : the_post(); ?>
					<article <?php post_class('post-card'); ?>>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<?php the_excerpt(); ?>
					</article>
				<?php endwhile; ?>
			<?php else : ?>
				<p><?php esc_html_e('No content found yet.', 'parleyfrancais'); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
