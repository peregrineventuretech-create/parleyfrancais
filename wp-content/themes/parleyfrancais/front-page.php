<?php
/**
 * Front page template.
 *
 * @package parleyfrancais
 */

if (! defined('ABSPATH')) {
	exit;
}

$images = parleyfrancais_default_images();
get_header();
?>

<main id="main-content" class="site-main">
	<section class="hero" style="background-image:linear-gradient(rgba(7, 24, 63, 0.78), rgba(7, 24, 63, 0.78)), url('<?php echo esc_url($images['hero']); ?>');">
		<div class="container hero-content">
			<p class="hero-kicker"><?php esc_html_e('French language PROGRAM in London.', 'parleyfrancais'); ?></p>
			<h1><?php esc_html_e('Learn French OUI got this.', 'parleyfrancais'); ?></h1>
			<p class="hero-text"><?php esc_html_e('We are French language site based in London.', 'parleyfrancais'); ?></p>
			<div class="hero-actions">
				<a class="btn btn-primary" href="<?php echo esc_url(parleyfrancais_page_url('booking')); ?>"><?php esc_html_e('Book Your Session', 'parleyfrancais'); ?></a>
				<a class="btn btn-outline" href="<?php echo esc_url(parleyfrancais_page_url('sessions')); ?>"><?php esc_html_e('Find the right session for you.', 'parleyfrancais'); ?></a>
			</div>
		</div>
	</section>

	<section class="key-points section">
		<div class="container grid-4">
			<article class="feature-card">
				<h2><?php esc_html_e('London Based', 'parleyfrancais'); ?></h2>
				<p><?php esc_html_e('In-person and online French sessions designed around London learners and busy schedules.', 'parleyfrancais'); ?></p>
			</article>
			<article class="feature-card">
				<h2><?php esc_html_e('Find the right session for you.', 'parleyfrancais'); ?></h2>
				<p><?php esc_html_e('Choose beginner or standard support with practical activities and clear progression.', 'parleyfrancais'); ?></p>
			</article>
			<article class="feature-card">
				<h2><?php esc_html_e('Experienced TRAINERS', 'parleyfrancais'); ?></h2>
				<p><?php esc_html_e('Work with trusted French language trainers focused on confidence and fluency.', 'parleyfrancais'); ?></p>
			</article>
			<article class="feature-card">
				<h2><?php esc_html_e('Small groups', 'parleyfrancais'); ?></h2>
				<p><?php esc_html_e('Limited group sizes ensure personal feedback and meaningful speaking time.', 'parleyfrancais'); ?></p>
			</article>
		</div>
	</section>

	<section class="section visual-story">
		<div class="container">
			<div class="section-heading">
				<h2><?php esc_html_e('French Learning in London', 'parleyfrancais'); ?></h2>
				<p><?php esc_html_e('Professional visuals inspired by London life, focused learners, French culture, notebooks, and collaborative session moments.', 'parleyfrancais'); ?></p>
			</div>
			<div class="image-story-grid">
				<figure>
					<img src="<?php echo esc_url($images['sessions']); ?>" alt="<?php esc_attr_e('Learner notebook and French language practice', 'parleyfrancais'); ?>" loading="lazy">
					<figcaption><?php esc_html_e('Structured language practice', 'parleyfrancais'); ?></figcaption>
				</figure>
				<figure>
					<img src="<?php echo esc_url($images['small-groups']); ?>" alt="<?php esc_attr_e('Small group French session in London', 'parleyfrancais'); ?>" loading="lazy">
					<figcaption><?php esc_html_e('Small groups and active discussion', 'parleyfrancais'); ?></figcaption>
				</figure>
				<figure>
					<img src="<?php echo esc_url($images['notebooks']); ?>" alt="<?php esc_attr_e('French notebook and study resources', 'parleyfrancais'); ?>" loading="lazy">
					<figcaption><?php esc_html_e('Notebook-led progress tracking', 'parleyfrancais'); ?></figcaption>
				</figure>
				<figure>
					<img src="<?php echo esc_url($images['culture']); ?>" alt="<?php esc_attr_e('French culture inspiration and landmarks', 'parleyfrancais'); ?>" loading="lazy">
					<figcaption><?php esc_html_e('French culture inspiration', 'parleyfrancais'); ?></figcaption>
				</figure>
			</div>
		</div>
	</section>

	<section class="section pricing-highlight">
		<div class="container">
			<div class="section-heading">
				<h2><?php esc_html_e('Session Pricing', 'parleyfrancais'); ?></h2>
				<p><?php esc_html_e('A session designed to improve your general language skills, including reading, writing, listening and speaking, as well as vocabulary and grammar.', 'parleyfrancais'); ?></p>
			</div>
			<div class="pricing-grid">
				<article class="pricing-card">
					<h3><?php esc_html_e('Beginner sessions', 'parleyfrancais'); ?></h3>
					<ul>
						<li><span><?php esc_html_e('1 hour', 'parleyfrancais'); ?></span><strong>&pound;20</strong></li>
						<li><span><?php esc_html_e('3 hours', 'parleyfrancais'); ?></span><strong>&pound;54</strong></li>
					</ul>
					<a class="btn btn-primary" href="<?php echo esc_url(parleyfrancais_page_url('booking')); ?>"><?php esc_html_e('Book Beginner Session', 'parleyfrancais'); ?></a>
				</article>
				<article class="pricing-card featured">
					<h3><?php esc_html_e('Standard sessions', 'parleyfrancais'); ?></h3>
					<ul>
						<li><span><?php esc_html_e('1 hour', 'parleyfrancais'); ?></span><strong>&pound;25</strong></li>
						<li><span><?php esc_html_e('3 hours', 'parleyfrancais'); ?></span><strong>&pound;70</strong></li>
					</ul>
					<a class="btn btn-primary" href="<?php echo esc_url(parleyfrancais_page_url('booking')); ?>"><?php esc_html_e('Book Standard Session', 'parleyfrancais'); ?></a>
				</article>
			</div>
		</div>
	</section>

	<section class="section booking-preview">
		<div class="container split-layout">
			<div class="image-wrap">
				<img src="<?php echo esc_url($images['booking-preview']); ?>" alt="<?php esc_attr_e('French learner booking a session', 'parleyfrancais'); ?>" loading="lazy">
			</div>
			<div class="content-wrap">
				<h2><?php esc_html_e('Booking Preview', 'parleyfrancais'); ?></h2>
				<p><?php esc_html_e('Select your session type, date, available slot, and duration in minutes. Add your contact details, accept the Learner Declaration, and complete payment by bank transfer.', 'parleyfrancais'); ?></p>
				<ul class="check-list">
					<li><?php esc_html_e('Live session type and duration selection', 'parleyfrancais'); ?></li>
					<li><?php esc_html_e('Learner Declaration acceptance required before payment', 'parleyfrancais'); ?></li>
					<li><?php esc_html_e('Confirmation email for learner and booking notification for admin', 'parleyfrancais'); ?></li>
				</ul>
				<a class="btn btn-primary" href="<?php echo esc_url(parleyfrancais_page_url('booking')); ?>"><?php esc_html_e('Start Booking', 'parleyfrancais'); ?></a>
			</div>
		</div>
	</section>

	<section class="section how-it-works">
		<div class="container">
			<div class="section-heading">
				<h2><?php esc_html_e('How It Works', 'parleyfrancais'); ?></h2>
			</div>
			<div class="steps-grid">
				<div class="step-card">
					<span>01</span>
					<h3><?php esc_html_e('Choose your session', 'parleyfrancais'); ?></h3>
					<p><?php esc_html_e('Pick beginner or standard support and select 1 hour or 3 hours.', 'parleyfrancais'); ?></p>
				</div>
				<div class="step-card">
					<span>02</span>
					<h3><?php esc_html_e('Select date and slot', 'parleyfrancais'); ?></h3>
					<p><?php esc_html_e('Choose a day and an available time slot that fits your routine.', 'parleyfrancais'); ?></p>
				</div>
				<div class="step-card">
					<span>03</span>
					<h3><?php esc_html_e('Confirm and pay', 'parleyfrancais'); ?></h3>
					<p><?php esc_html_e('Accept the Learner Declaration and receive clear payment instructions with your confirmation email.', 'parleyfrancais'); ?></p>
				</div>
			</div>
		</div>
	</section>

	<section class="section testimonials">
		<div class="container">
			<div class="section-heading">
				<h2><?php esc_html_e('Learner Reviews', 'parleyfrancais'); ?></h2>
			</div>
			<div class="reviews-grid">
				<blockquote>
					<p><?php esc_html_e('Excellent trainers and a friendly learning atmosphere. My confidence in speaking French grew quickly.', 'parleyfrancais'); ?></p>
					<cite><?php esc_html_e('Amina, London', 'parleyfrancais'); ?></cite>
				</blockquote>
				<blockquote>
					<p><?php esc_html_e('Small groups and clear structure made every session productive. Booking was very straightforward.', 'parleyfrancais'); ?></p>
					<cite><?php esc_html_e('Dylan, Canary Wharf', 'parleyfrancais'); ?></cite>
				</blockquote>
				<blockquote>
					<p><?php esc_html_e('Practical activities and supportive feedback from experienced TRAINERS helped me progress faster.', 'parleyfrancais'); ?></p>
					<cite><?php esc_html_e('Nadia, Hammersmith', 'parleyfrancais'); ?></cite>
				</blockquote>
			</div>
		</div>
	</section>

	<section class="section faq-section">
		<div class="container">
			<div class="section-heading">
				<h2><?php esc_html_e('Frequently Asked Questions', 'parleyfrancais'); ?></h2>
			</div>
			<div class="faq-list">
				<details>
					<summary><?php esc_html_e('Can I change my booked slot?', 'parleyfrancais'); ?></summary>
					<p><?php esc_html_e('Yes. Contact us as early as possible and we will help you move to another available slot.', 'parleyfrancais'); ?></p>
				</details>
				<details>
					<summary><?php esc_html_e('How do I pay for my session?', 'parleyfrancais'); ?></summary>
					<p><?php esc_html_e('You can book now and pay by bank transfer to our Tide account. Stripe/card can be activated in future without changing your booking workflow.', 'parleyfrancais'); ?></p>
				</details>
				<details>
					<summary><?php esc_html_e('Do you provide small group learning?', 'parleyfrancais'); ?></summary>
					<p><?php esc_html_e('Yes. We focus on small groups to ensure focused trainer attention and active participation.', 'parleyfrancais'); ?></p>
				</details>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
