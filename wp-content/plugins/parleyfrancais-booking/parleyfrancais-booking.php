<?php
/**
 * Plugin Name: Parley Francais Booking
 * Description: Booking workflow, required pages, Learner Declaration validation, and payment instructions for Parley Francais.
 * Version: 1.0.0
 * Author: Parley Francais
 * Text Domain: parleyfrancais-booking
 */

if (! defined('ABSPATH')) {
	exit;
}

define('PARLEY_BOOKING_VERSION', '1.0.0');
define('PARLEY_BANK_ACCOUNT_NAME', 'ParleyFrancais');
define('PARLEY_BANK_NAME', 'Tide');
define('PARLEY_BANK_ACCOUNT_NUMBER', '31760527');
define('PARLEY_BANK_SORT_CODE', '04-06-05');

/**
 * Register booking post type.
 */
function parley_register_booking_post_type() {
	register_post_type(
		'pf_booking',
		array(
			'labels' => array(
				'name'               => __('Session Bookings', 'parleyfrancais-booking'),
				'singular_name'      => __('Session Booking', 'parleyfrancais-booking'),
				'menu_name'          => __('Bookings', 'parleyfrancais-booking'),
				'add_new'            => __('Add Booking', 'parleyfrancais-booking'),
				'add_new_item'       => __('Add Session Booking', 'parleyfrancais-booking'),
				'edit_item'          => __('Edit Session Booking', 'parleyfrancais-booking'),
				'new_item'           => __('New Session Booking', 'parleyfrancais-booking'),
				'view_item'          => __('View Session Booking', 'parleyfrancais-booking'),
				'search_items'       => __('Search Bookings', 'parleyfrancais-booking'),
				'not_found'          => __('No bookings found.', 'parleyfrancais-booking'),
				'not_found_in_trash' => __('No bookings found in Trash.', 'parleyfrancais-booking'),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_position'       => 27,
			'menu_icon'           => 'dashicons-calendar-alt',
			'supports'            => array('title'),
			'capability_type'     => 'post',
		)
	);
}
add_action('init', 'parley_register_booking_post_type');

/**
 * Activation hook: create required pages and default homepage settings.
 */
function parley_booking_activate() {
	parley_register_booking_post_type();
	flush_rewrite_rules();

	$required_pages = array(
		'home'                => array('title' => 'Home', 'content' => parley_page_content_home()),
		'sessions'            => array('title' => 'Sessions', 'content' => parley_page_content_sessions()),
		'about-us'            => array('title' => 'About Us', 'content' => parley_page_content_about()),
		'how-it-works'        => array('title' => 'How It Works', 'content' => parley_page_content_how_it_works()),
		'pricing'             => array('title' => 'Pricing', 'content' => parley_page_content_pricing()),
		'booking'             => array('title' => 'Booking', 'content' => parley_page_content_booking()),
		'contact'             => array('title' => 'Contact', 'content' => parley_page_content_contact()),
		'privacy-policy'      => array('title' => 'Privacy Policy', 'content' => parley_page_content_privacy()),
		'terms-conditions'    => array('title' => 'Terms & Conditions', 'content' => parley_page_content_terms()),
		'learner-declaration' => array('title' => 'Learner Declaration', 'content' => parley_page_content_declaration()),
	);

	foreach ($required_pages as $slug => $page_data) {
		$existing = get_page_by_path($slug);
		if ($existing) {
			continue;
		}

		wp_insert_post(
			array(
				'post_title'   => $page_data['title'],
				'post_name'    => $slug,
				'post_content' => $page_data['content'],
				'post_status'  => 'publish',
				'post_type'    => 'page',
			)
		);
	}

	$home_page = get_page_by_path('home');
	if ($home_page) {
		update_option('show_on_front', 'page');
		update_option('page_on_front', $home_page->ID);
	}
}
register_activation_hook(__FILE__, 'parley_booking_activate');

/**
 * Deactivation hook.
 */
function parley_booking_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'parley_booking_deactivate');

/**
 * Booking form shortcode.
 *
 * @return string
 */
function parley_render_booking_form() {
	$errors       = array();
	$form_values  = array();
	$confirmation = '';
	$today        = gmdate('Y-m-d');

	$form_values['session_type']   = '';
	$form_values['session_date']   = '';
	$form_values['time_slot']      = '';
	$form_values['duration']       = '';
	$form_values['full_name']      = '';
	$form_values['email_address']  = '';
	$form_values['phone_number']   = '';
	$form_values['payment_method'] = 'bank_transfer';

	if (isset($_GET['booking_confirmed'], $_GET['booking_id']) && (int) $_GET['booking_confirmed'] === 1) {
		$booking_id = absint($_GET['booking_id']);
		$booking    = get_post($booking_id);
		if ($booking && 'pf_booking' === $booking->post_type) {
			$confirmation  = '<div class="notice notice-success">';
			$confirmation .= '<h3>Booking received successfully</h3>';
			$confirmation .= '<p>Thank you. Your booking has been logged and a confirmation email has been sent.</p>';
			$confirmation .= '<p><strong>Payment by bank transfer</strong></p>';
			$confirmation .= '<p>Account name: ' . esc_html(PARLEY_BANK_ACCOUNT_NAME) . '<br>';
			$confirmation .= 'Bank: ' . esc_html(PARLEY_BANK_NAME) . '<br>';
			$confirmation .= 'Account number: ' . esc_html(PARLEY_BANK_ACCOUNT_NUMBER) . '<br>';
			$confirmation .= 'Sort code: ' . esc_html(PARLEY_BANK_SORT_CODE) . '</p>';
			$confirmation .= '<p>Please include your booking reference: #' . esc_html((string) $booking_id) . ' when paying.</p>';
			$confirmation .= '</div>';
		}
	}

	if (isset($_POST['parley_booking_submit'])) {
		if (! isset($_POST['parley_booking_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['parley_booking_nonce'])), 'parley_booking_submit')) {
			$errors[] = __('Security validation failed. Please refresh and try again.', 'parleyfrancais-booking');
		}

		$form_values['session_type']   = isset($_POST['session_type']) ? sanitize_text_field(wp_unslash($_POST['session_type'])) : '';
		$form_values['session_date']   = isset($_POST['session_date']) ? sanitize_text_field(wp_unslash($_POST['session_date'])) : '';
		$form_values['time_slot']      = isset($_POST['time_slot']) ? sanitize_text_field(wp_unslash($_POST['time_slot'])) : '';
		$form_values['duration']       = isset($_POST['duration']) ? sanitize_text_field(wp_unslash($_POST['duration'])) : '';
		$form_values['full_name']      = isset($_POST['full_name']) ? sanitize_text_field(wp_unslash($_POST['full_name'])) : '';
		$form_values['email_address']  = isset($_POST['email_address']) ? sanitize_email(wp_unslash($_POST['email_address'])) : '';
		$form_values['phone_number']   = isset($_POST['phone_number']) ? sanitize_text_field(wp_unslash($_POST['phone_number'])) : '';
		$form_values['payment_method'] = isset($_POST['payment_method']) ? sanitize_text_field(wp_unslash($_POST['payment_method'])) : 'bank_transfer';
		$form_values['declaration_ok'] = isset($_POST['declaration_ok']) ? 1 : 0;

		$allowed_session_types = array('beginner', 'standard');
		$allowed_durations     = array('1 hour', '3 hours');
		$allowed_slots         = parley_booking_time_slots();
		$allowed_methods       = array('bank_transfer', 'stripe_card');

		if (! in_array($form_values['session_type'], $allowed_session_types, true)) {
			$errors[] = __('Please select a valid session type.', 'parleyfrancais-booking');
		}

		if (! in_array($form_values['duration'], $allowed_durations, true)) {
			$errors[] = __('Please select a valid duration.', 'parleyfrancais-booking');
		}

		if (! in_array($form_values['time_slot'], $allowed_slots, true)) {
			$errors[] = __('Please select an available time slot.', 'parleyfrancais-booking');
		}

		if (empty($form_values['session_date']) || $form_values['session_date'] < $today) {
			$errors[] = __('Please select a valid session date.', 'parleyfrancais-booking');
		}

		if (empty($form_values['full_name']) || empty($form_values['phone_number']) || empty($form_values['email_address'])) {
			$errors[] = __('Name, email, and phone number are required.', 'parleyfrancais-booking');
		}

		if (! is_email($form_values['email_address'])) {
			$errors[] = __('Please enter a valid email address.', 'parleyfrancais-booking');
		}

		if (! in_array($form_values['payment_method'], $allowed_methods, true)) {
			$errors[] = __('Please choose a valid payment method.', 'parleyfrancais-booking');
		}

		if ('stripe_card' === $form_values['payment_method']) {
			$errors[] = __('Stripe/card checkout can be enabled later. Please use bank transfer for now.', 'parleyfrancais-booking');
		}

		if (empty($form_values['declaration_ok'])) {
			$errors[] = __('You must accept the Learner Declaration, Privacy Policy, and Terms & Conditions before proceeding.', 'parleyfrancais-booking');
		}

		$price = parley_booking_calculate_price($form_values['session_type'], $form_values['duration']);

		if (null === $price) {
			$errors[] = __('Unable to calculate session price. Please review your booking options.', 'parleyfrancais-booking');
		}

		if (empty($errors)) {
			$booking_id = wp_insert_post(
				array(
					'post_type'   => 'pf_booking',
					'post_status' => 'publish',
					'post_title'  => 'Booking - ' . $form_values['full_name'] . ' - ' . $form_values['session_date'] . ' ' . $form_values['time_slot'],
				)
			);

			if (! is_wp_error($booking_id) && $booking_id > 0) {
				$booking_data = array(
					'session_type'   => $form_values['session_type'],
					'session_date'   => $form_values['session_date'],
					'time_slot'      => $form_values['time_slot'],
					'duration'       => $form_values['duration'],
					'full_name'      => $form_values['full_name'],
					'email_address'  => $form_values['email_address'],
					'phone_number'   => $form_values['phone_number'],
					'payment_method' => $form_values['payment_method'],
					'declaration_ok' => 1,
					'price'          => $price,
				);

				foreach ($booking_data as $meta_key => $meta_value) {
					update_post_meta($booking_id, '_parley_' . $meta_key, $meta_value);
				}

				update_post_meta($booking_id, '_parley_payment_status', 'pending_bank_transfer');

				/**
				 * Hook for payment gateway integrations (e.g. Stripe/Card).
				 */
				do_action('parley_booking_after_saved', $booking_id, $booking_data);

				parley_send_booking_emails($booking_id, $booking_data);

				$redirect_url = add_query_arg(
					array(
						'booking_confirmed' => 1,
						'booking_id'        => $booking_id,
					),
					get_permalink()
				);

				wp_safe_redirect($redirect_url);
				exit;
			}

			$errors[] = __('Unable to save your booking. Please try again.', 'parleyfrancais-booking');
		}
	}

	ob_start();
	echo wp_kses_post($confirmation);
	?>
	<?php if (! empty($errors)) : ?>
		<div class="notice notice-error">
			<ul>
				<?php foreach ($errors as $error) : ?>
					<li><?php echo esc_html($error); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<form class="parley-form" method="post" action="">
		<div class="parley-form-grid">
			<div class="parley-form-field">
				<label for="session_type"><?php esc_html_e('Session Type', 'parleyfrancais-booking'); ?></label>
				<select id="session_type" name="session_type" required>
					<option value=""><?php esc_html_e('Select session type', 'parleyfrancais-booking'); ?></option>
					<option value="beginner" <?php selected($form_values['session_type'], 'beginner'); ?>><?php esc_html_e('Beginner', 'parleyfrancais-booking'); ?></option>
					<option value="standard" <?php selected($form_values['session_type'], 'standard'); ?>><?php esc_html_e('Standard', 'parleyfrancais-booking'); ?></option>
				</select>
			</div>

			<div class="parley-form-field">
				<label for="duration"><?php esc_html_e('Duration', 'parleyfrancais-booking'); ?></label>
				<select id="duration" name="duration" required>
					<option value=""><?php esc_html_e('Select duration', 'parleyfrancais-booking'); ?></option>
					<option value="1 hour" <?php selected($form_values['duration'], '1 hour'); ?>><?php esc_html_e('1 hour', 'parleyfrancais-booking'); ?></option>
					<option value="3 hours" <?php selected($form_values['duration'], '3 hours'); ?>><?php esc_html_e('3 hours', 'parleyfrancais-booking'); ?></option>
				</select>
			</div>

			<div class="parley-form-field">
				<label for="session_date"><?php esc_html_e('Session Date', 'parleyfrancais-booking'); ?></label>
				<input id="session_date" type="date" name="session_date" min="<?php echo esc_attr($today); ?>" value="<?php echo esc_attr($form_values['session_date']); ?>" required>
			</div>

			<div class="parley-form-field">
				<label for="time_slot"><?php esc_html_e('Available Time Slot', 'parleyfrancais-booking'); ?></label>
				<select id="time_slot" name="time_slot" required>
					<option value=""><?php esc_html_e('Select a slot', 'parleyfrancais-booking'); ?></option>
					<?php foreach (parley_booking_time_slots() as $slot) : ?>
						<option value="<?php echo esc_attr($slot); ?>" <?php selected($form_values['time_slot'], $slot); ?>><?php echo esc_html($slot); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="parley-form-field">
				<label for="full_name"><?php esc_html_e('Full Name', 'parleyfrancais-booking'); ?></label>
				<input id="full_name" type="text" name="full_name" value="<?php echo esc_attr($form_values['full_name']); ?>" required>
			</div>

			<div class="parley-form-field">
				<label for="email_address"><?php esc_html_e('Email', 'parleyfrancais-booking'); ?></label>
				<input id="email_address" type="email" name="email_address" value="<?php echo esc_attr($form_values['email_address']); ?>" required>
			</div>

			<div class="parley-form-field">
				<label for="phone_number"><?php esc_html_e('Phone Number', 'parleyfrancais-booking'); ?></label>
				<input id="phone_number" type="text" name="phone_number" value="<?php echo esc_attr($form_values['phone_number']); ?>" required>
			</div>

			<div class="parley-form-field">
				<label for="payment_method"><?php esc_html_e('Payment Method', 'parleyfrancais-booking'); ?></label>
				<select id="payment_method" name="payment_method" required>
					<option value="bank_transfer" <?php selected($form_values['payment_method'], 'bank_transfer'); ?>><?php esc_html_e('Bank transfer (Tide)', 'parleyfrancais-booking'); ?></option>
					<option value="stripe_card" disabled><?php esc_html_e('Stripe/Card (structure ready for activation)', 'parleyfrancais-booking'); ?></option>
				</select>
			</div>

			<div class="parley-form-field full">
				<p class="help-text"><?php esc_html_e('Bank transfer details:', 'parleyfrancais-booking'); ?> <?php echo esc_html(PARLEY_BANK_ACCOUNT_NAME . ' | ' . PARLEY_BANK_NAME . ' | ' . PARLEY_BANK_ACCOUNT_NUMBER . ' | ' . PARLEY_BANK_SORT_CODE); ?></p>
			</div>

			<div class="parley-form-field full declaration-box">
				<h3><?php esc_html_e('Learner Declaration', 'parleyfrancais-booking'); ?></h3>
				<p><strong><?php esc_html_e('Data Protection:', 'parleyfrancais-booking'); ?></strong><br>
				<?php esc_html_e('I understand that ParleyFrancais must hold all details of my sessions and the work I submit.', 'parleyfrancais-booking'); ?><br><br>
				<?php esc_html_e('I understand that ParleyFrancais are required to retain all data for at least seven years after I complete or cancel my sessions, regardless of whether or not I am still attending the sessions.', 'parleyfrancais-booking'); ?></p>
				<p><strong><?php esc_html_e('Equality and Diversity:', 'parleyfrancais-booking'); ?></strong><br>
				<?php esc_html_e('I understand that ParleyFrancais support and promote both Equality and Diversity and that a copy of their Equality and Diversity Policy Statement is available upon request.', 'parleyfrancais-booking'); ?><br><br>
				<?php esc_html_e('I understand that if I have any particular requirements relating to the completion of my sessions, it is my responsibility to declare these to my trainer, who will take all reasonable measures to make accommodations.', 'parleyfrancais-booking'); ?></p>

				<?php
				$privacy_page      = get_page_by_path('privacy-policy');
				$terms_page        = get_page_by_path('terms-conditions');
				$declaration_page  = get_page_by_path('learner-declaration');
				$privacy_url       = $privacy_page ? get_permalink($privacy_page->ID) : '#';
				$terms_url         = $terms_page ? get_permalink($terms_page->ID) : '#';
				$declaration_url   = $declaration_page ? get_permalink($declaration_page->ID) : '#';
				?>
				<div class="checkbox-row">
					<input id="declaration_ok" type="checkbox" name="declaration_ok" value="1" <?php checked(! empty($form_values['declaration_ok'])); ?> required>
					<label for="declaration_ok">
						<?php esc_html_e('I have read and accepted the Learner Declaration, Privacy Policy, and Terms & Conditions.', 'parleyfrancais-booking'); ?>
						<a href="<?php echo esc_url($declaration_url); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Read declaration', 'parleyfrancais-booking'); ?></a>,
						<a href="<?php echo esc_url($privacy_url); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Privacy Policy', 'parleyfrancais-booking'); ?></a>,
						<a href="<?php echo esc_url($terms_url); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Terms & Conditions', 'parleyfrancais-booking'); ?></a>
					</label>
				</div>
			</div>

			<div class="parley-form-field full">
				<?php wp_nonce_field('parley_booking_submit', 'parley_booking_nonce'); ?>
				<button class="btn btn-primary" type="submit" name="parley_booking_submit" value="1"><?php esc_html_e('Confirm Booking and Continue to Payment', 'parleyfrancais-booking'); ?></button>
			</div>
		</div>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode('parley_booking_form', 'parley_render_booking_form');

/**
 * Contact form shortcode.
 *
 * @return string
 */
function parley_render_contact_form() {
	$notice = '';
	$errors = array();

	if (isset($_POST['parley_contact_submit'])) {
		if (! isset($_POST['parley_contact_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['parley_contact_nonce'])), 'parley_contact_submit')) {
			$errors[] = __('Security validation failed. Please refresh and retry.', 'parleyfrancais-booking');
		}

		$full_name = isset($_POST['contact_name']) ? sanitize_text_field(wp_unslash($_POST['contact_name'])) : '';
		$email     = isset($_POST['contact_email']) ? sanitize_email(wp_unslash($_POST['contact_email'])) : '';
		$message   = isset($_POST['contact_message']) ? sanitize_textarea_field(wp_unslash($_POST['contact_message'])) : '';

		if (empty($full_name) || empty($email) || empty($message)) {
			$errors[] = __('Please complete all fields.', 'parleyfrancais-booking');
		}

		if (! is_email($email)) {
			$errors[] = __('Please provide a valid email address.', 'parleyfrancais-booking');
		}

		if (empty($errors)) {
			$admin_email = get_option('admin_email');
			$subject     = 'New contact enquiry from ' . $full_name;
			$body        = "Name: {$full_name}\nEmail: {$email}\n\nMessage:\n{$message}";
			$headers     = array('Reply-To: ' . $full_name . ' <' . $email . '>');
			wp_mail($admin_email, $subject, $body, $headers);

			$notice = '<div class="notice notice-success"><p>Thank you. Your message has been sent and we will reply shortly.</p></div>';
		}
	}

	ob_start();
	echo wp_kses_post($notice);
	if (! empty($errors)) :
		?>
		<div class="notice notice-error">
			<ul>
				<?php foreach ($errors as $error) : ?>
					<li><?php echo esc_html($error); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php
	endif;
	?>
	<form class="parley-form" method="post" action="">
		<div class="parley-form-grid">
			<div class="parley-form-field">
				<label for="contact_name"><?php esc_html_e('Full Name', 'parleyfrancais-booking'); ?></label>
				<input id="contact_name" type="text" name="contact_name" required>
			</div>
			<div class="parley-form-field">
				<label for="contact_email"><?php esc_html_e('Email', 'parleyfrancais-booking'); ?></label>
				<input id="contact_email" type="email" name="contact_email" required>
			</div>
			<div class="parley-form-field full">
				<label for="contact_message"><?php esc_html_e('Message', 'parleyfrancais-booking'); ?></label>
				<textarea id="contact_message" name="contact_message" required></textarea>
			</div>
			<div class="parley-form-field full">
				<?php wp_nonce_field('parley_contact_submit', 'parley_contact_nonce'); ?>
				<button class="btn btn-primary" type="submit" name="parley_contact_submit" value="1"><?php esc_html_e('Send Message', 'parleyfrancais-booking'); ?></button>
			</div>
		</div>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode('parley_contact_form', 'parley_render_contact_form');

/**
 * Booking page link shortcode.
 *
 * @return string
 */
function parley_booking_link_shortcode() {
	$booking_page = get_page_by_path('booking');
	$url          = $booking_page ? get_permalink($booking_page->ID) : home_url('/booking/');
	return esc_url($url);
}
add_shortcode('parley_booking_link', 'parley_booking_link_shortcode');

/**
 * Booking button shortcode.
 *
 * @return string
 */
function parley_booking_button_shortcode() {
	$url = parley_booking_link_shortcode();
	return '<a href="' . esc_url($url) . '">Book your session now</a>';
}
add_shortcode('parley_booking_button', 'parley_booking_button_shortcode');

/**
 * Session slots.
 *
 * @return string[]
 */
function parley_booking_time_slots() {
	$slots = array(
		'09:00 - 10:00',
		'11:00 - 12:00',
		'14:00 - 15:00',
		'17:00 - 18:00',
		'19:00 - 20:00',
	);

	return apply_filters('parley_booking_time_slots', $slots);
}

/**
 * Price lookup.
 *
 * @param string $session_type Session type.
 * @param string $duration Duration.
 * @return int|null
 */
function parley_booking_calculate_price($session_type, $duration) {
	$pricing = array(
		'beginner' => array(
			'1 hour'  => 20,
			'3 hours' => 54,
		),
		'standard' => array(
			'1 hour'  => 25,
			'3 hours' => 70,
		),
	);

	if (! isset($pricing[ $session_type ][ $duration ])) {
		return null;
	}

	return (int) $pricing[ $session_type ][ $duration ];
}

/**
 * Send learner/admin booking emails.
 *
 * @param int   $booking_id Booking ID.
 * @param array $booking_data Booking data.
 */
function parley_send_booking_emails($booking_id, $booking_data) {
	$admin_email = get_option('admin_email');
	$price_line  = '£' . number_format((int) $booking_data['price'], 0);

	$payment_block = "Payment method: Bank transfer (Tide)\n";
	$payment_block .= 'Account name: ' . PARLEY_BANK_ACCOUNT_NAME . "\n";
	$payment_block .= 'Bank: ' . PARLEY_BANK_NAME . "\n";
	$payment_block .= 'Account number: ' . PARLEY_BANK_ACCOUNT_NUMBER . "\n";
	$payment_block .= 'Sort code: ' . PARLEY_BANK_SORT_CODE . "\n";
	$payment_block .= 'Reference: Booking #' . $booking_id . "\n";

	$learner_subject = 'Parley Francais booking confirmation #' . $booking_id;
	$learner_body    = "Hello {$booking_data['full_name']},\n\n";
	$learner_body   .= "Thank you for booking your French session in London.\n\n";
	$learner_body   .= "Session type: {$booking_data['session_type']}\n";
	$learner_body   .= "Duration: {$booking_data['duration']}\n";
	$learner_body   .= "Date: {$booking_data['session_date']}\n";
	$learner_body   .= "Time slot: {$booking_data['time_slot']}\n";
	$learner_body   .= "Amount due: {$price_line}\n\n";
	$learner_body   .= "Please complete payment using the details below:\n{$payment_block}\n";
	$learner_body   .= "Once payment is received, your session status will be confirmed.\n\n";
	$learner_body   .= "Kind regards,\nParley Francais";

	wp_mail($booking_data['email_address'], $learner_subject, $learner_body);

	$admin_subject = 'New Parley booking #' . $booking_id;
	$admin_body    = "A new booking has been received.\n\n";
	$admin_body   .= "Name: {$booking_data['full_name']}\n";
	$admin_body   .= "Email: {$booking_data['email_address']}\n";
	$admin_body   .= "Phone: {$booking_data['phone_number']}\n";
	$admin_body   .= "Session type: {$booking_data['session_type']}\n";
	$admin_body   .= "Duration: {$booking_data['duration']}\n";
	$admin_body   .= "Date: {$booking_data['session_date']}\n";
	$admin_body   .= "Time slot: {$booking_data['time_slot']}\n";
	$admin_body   .= "Price: {$price_line}\n";
	$admin_body   .= "Payment status: pending_bank_transfer\n";
	$admin_body   .= "Booking ID: {$booking_id}\n";

	wp_mail($admin_email, $admin_subject, $admin_body);
}

/**
 * Admin columns.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function parley_booking_columns($columns) {
	$columns['session_type']   = __('Session Type', 'parleyfrancais-booking');
	$columns['session_date']   = __('Date', 'parleyfrancais-booking');
	$columns['time_slot']      = __('Time Slot', 'parleyfrancais-booking');
	$columns['duration']       = __('Duration', 'parleyfrancais-booking');
	$columns['price']          = __('Price', 'parleyfrancais-booking');
	$columns['payment_status'] = __('Payment Status', 'parleyfrancais-booking');
	return $columns;
}
add_filter('manage_pf_booking_posts_columns', 'parley_booking_columns');

/**
 * Render admin columns.
 *
 * @param string $column Column name.
 * @param int    $post_id Post ID.
 */
function parley_booking_columns_content($column, $post_id) {
	switch ($column) {
		case 'session_type':
			echo esc_html(ucfirst((string) get_post_meta($post_id, '_parley_session_type', true)));
			break;
		case 'session_date':
			echo esc_html((string) get_post_meta($post_id, '_parley_session_date', true));
			break;
		case 'time_slot':
			echo esc_html((string) get_post_meta($post_id, '_parley_time_slot', true));
			break;
		case 'duration':
			echo esc_html((string) get_post_meta($post_id, '_parley_duration', true));
			break;
		case 'price':
			echo '&pound;' . esc_html((string) get_post_meta($post_id, '_parley_price', true));
			break;
		case 'payment_status':
			echo esc_html((string) get_post_meta($post_id, '_parley_payment_status', true));
			break;
	}
}
add_action('manage_pf_booking_posts_custom_column', 'parley_booking_columns_content', 10, 2);

/**
 * Add booking meta box.
 */
function parley_booking_meta_box() {
	add_meta_box(
		'parley_booking_meta',
		__('Booking Details', 'parleyfrancais-booking'),
		'parley_booking_meta_box_render',
		'pf_booking',
		'normal',
		'high'
	);
}
add_action('add_meta_boxes', 'parley_booking_meta_box');

/**
 * Render booking details.
 *
 * @param WP_Post $post Booking post.
 */
function parley_booking_meta_box_render($post) {
	$keys = array(
		'session_type'   => 'Session Type',
		'session_date'   => 'Session Date',
		'time_slot'      => 'Time Slot',
		'duration'       => 'Duration',
		'full_name'      => 'Full Name',
		'email_address'  => 'Email',
		'phone_number'   => 'Phone',
		'price'          => 'Price',
		'payment_method' => 'Payment Method',
		'payment_status' => 'Payment Status',
	);
	echo '<table class="widefat striped"><tbody>';
	foreach ($keys as $key => $label) {
		$value = get_post_meta($post->ID, '_parley_' . $key, true);
		if ('price' === $key && '' !== $value) {
			$value = '£' . $value;
		}
		echo '<tr><th style="width:200px;">' . esc_html($label) . '</th><td>' . esc_html((string) $value) . '</td></tr>';
	}
	echo '</tbody></table>';
	echo '<p><em>Bookings are manageable from this dashboard section. Update payment status as needed for operations.</em></p>';
}

/**
 * Page content: Home.
 *
 * @return string
 */
function parley_page_content_home() {
	return '<p>Welcome to Parley Francais. This page is managed through the custom front-page template with responsive sections, pricing, booking preview, learner reviews, and FAQ content.</p>';
}

/**
 * Page content: Sessions.
 *
 * @return string
 */
function parley_page_content_sessions() {
	return '
	<h2>Find the right session for you.</h2>
	<p>Our sessions are designed to support practical, confident use of French in daily and professional settings.</p>
	<p><strong>A session designed to improve your general language skills, including reading, writing, listening and speaking, as well as vocabulary and grammar.</strong></p>
	<table>
		<thead>
			<tr>
				<th>Session Type</th>
				<th>1 hour</th>
				<th>3 hours</th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td>Beginner sessions</td>
				<td>&pound;20</td>
				<td>&pound;54</td>
			</tr>
			<tr>
				<td>Standard sessions</td>
				<td>&pound;25</td>
				<td>&pound;70</td>
			</tr>
		</tbody>
	</table>
	<h3>Why learners choose us</h3>
	<ul>
		<li>Experienced TRAINERS</li>
		<li>Small groups</li>
		<li>Flexible booking slots</li>
		<li>London-based support</li>
	</ul>
	<p>[parley_booking_button]</p>';
}

/**
 * Page content: About.
 *
 * @return string
 */
function parley_page_content_about() {
	return '
	<h2>About Parley Fran&ccedil;ais</h2>
	<p>Parley Fran&ccedil;ais is dedicated to helping learners build lasting French language confidence through structured sessions in London.</p>
	<p>We are French language site based in London.</p>
	<p>Our mission is to deliver engaging sessions with practical outcomes led by experienced TRAINERS and supported by small groups.</p>
	<h3>Our approach</h3>
	<ul>
		<li>Focused learning goals for every session</li>
		<li>Balanced reading, writing, listening, and speaking practice</li>
		<li>Progress tracking and constructive trainer feedback</li>
	</ul>';
}

/**
 * Page content: How It Works.
 *
 * @return string
 */
function parley_page_content_how_it_works() {
	return '
	<h2>How It Works</h2>
	<ol>
		<li><strong>Choose your session:</strong> Select beginner or standard support and your preferred duration.</li>
		<li><strong>Pick a date and slot:</strong> Select your date and an available time slot in the booking form.</li>
		<li><strong>Submit your booking:</strong> Add your contact details and accept the Learner Declaration.</li>
		<li><strong>Make payment:</strong> Transfer your payment to our Tide account using your booking reference.</li>
		<li><strong>Receive confirmation:</strong> You receive email confirmation and admin receives booking notification.</li>
	</ol>
	<p>The entire booking flow is editable and manageable in your WordPress dashboard.</p>';
}

/**
 * Page content: Pricing.
 *
 * @return string
 */
function parley_page_content_pricing() {
	return '
	<h2>Pricing</h2>
	<p>A session designed to improve your general language skills, including reading, writing, listening and speaking, as well as vocabulary and grammar.</p>
	<h3>Beginner sessions</h3>
	<ul>
		<li>1 hour: &pound;20</li>
		<li>3 hours: &pound;54</li>
	</ul>
	<h3>Standard sessions</h3>
	<ul>
		<li>1 hour: &pound;25</li>
		<li>3 hours: &pound;70</li>
	</ul>
	<p>All payments are received in the account below:</p>
	<ul>
		<li>Account name: ParleyFrancais</li>
		<li>Bank: Tide</li>
		<li>Account number: 31760527</li>
		<li>Sort code: 04-06-05</li>
	</ul>';
}

/**
 * Page content: Booking.
 *
 * @return string
 */
function parley_page_content_booking() {
	return '
	<h2>Book Your Session</h2>
	<p>Use the form below to select your session type, date, available slot, duration, and payment method.</p>
	<p><strong>Booking cannot proceed until the Learner Declaration, Privacy Policy, and Terms &amp; Conditions checkbox is accepted.</strong></p>
	[parley_booking_form]';
}

/**
 * Page content: Contact.
 *
 * @return string
 */
function parley_page_content_contact() {
	return '
	<h2>Contact Us</h2>
	<p>For session support or booking questions, use the contact form below.</p>
	<p>Email: hello@parleyfrancais.co.uk<br>Phone: +44 20 7000 7000<br>Location: London, United Kingdom</p>
	[parley_contact_form]';
}

/**
 * Page content: Privacy Policy.
 *
 * @return string
 */
function parley_page_content_privacy() {
	return '
	<h2>Privacy Policy</h2>
	<p>Last updated: May 2026</p>
	<p>This Privacy Policy explains how ParleyFran&ccedil;ais collects, uses, stores, and protects personal data in line with UK GDPR and the Data Protection Act 2018.</p>
	<h3>1. Data controller</h3>
	<p>ParleyFran&ccedil;ais, London, United Kingdom. Contact: hello@parleyfrancais.co.uk.</p>
	<h3>2. Data we collect</h3>
	<ul>
		<li>Identity and contact data (name, email, phone number).</li>
		<li>Booking data (session type, duration, date, time slot, trainer notes).</li>
		<li>Payment data (payment method, amount, transfer reference).</li>
		<li>Session records and submitted work where relevant.</li>
		<li>Technical data (cookies, browser and analytics data).</li>
	</ul>
	<h3>3. How we use your data</h3>
	<ul>
		<li>To manage session bookings and scheduling.</li>
		<li>To process payments and accounting records.</li>
		<li>To communicate booking confirmations and support updates.</li>
		<li>To maintain session records for quality and compliance.</li>
		<li>To improve website usability and service quality.</li>
	</ul>
	<h3>4. Legal basis</h3>
	<p>Processing is based on contract performance, legal obligation, legitimate interests, and consent where applicable.</p>
	<h3>5. Data retention</h3>
	<p>ParleyFran&ccedil;ais retains booking/session data for at least seven years after sessions are completed or cancelled, in line with compliance and record-keeping requirements.</p>
	<h3>6. Sharing data</h3>
	<p>We may share limited data with payment processors, secure website providers, and professional advisers when required. We do not sell personal data.</p>
	<h3>7. Cookies</h3>
	<p>Cookies are used for website functionality, performance analytics, and security. You can control cookies through browser settings.</p>
	<h3>8. Your rights</h3>
	<ul>
		<li>Right of access.</li>
		<li>Right to rectification.</li>
		<li>Right to erasure (where legal retention rules permit).</li>
		<li>Right to restrict processing.</li>
		<li>Right to object.</li>
		<li>Right to data portability.</li>
		<li>Right to lodge a complaint with the ICO.</li>
	</ul>
	<h3>9. Security</h3>
	<p>We use appropriate technical and organisational measures to protect personal data and booking records.</p>
	<h3>10. Contact</h3>
	<p>For privacy requests contact hello@parleyfrancais.co.uk.</p>
	<p><em>Important: This template is provided for operational setup and should be reviewed by a qualified UK legal professional before production use.</em></p>';
}

/**
 * Page content: Terms & Conditions.
 *
 * @return string
 */
function parley_page_content_terms() {
	return '
	<h2>Terms &amp; Conditions</h2>
	<p>Last updated: May 2026</p>
	<p>These Terms &amp; Conditions govern use of ParleyFran&ccedil;ais website and booking services.</p>
	<h3>1. Services</h3>
	<p>ParleyFran&ccedil;ais provides French language sessions in London and online, including beginner and standard sessions.</p>
	<h3>2. Bookings</h3>
	<ul>
		<li>Bookings are subject to slot availability.</li>
		<li>Learners must provide accurate contact details.</li>
		<li>Learner Declaration acceptance is required before payment.</li>
	</ul>
	<h3>3. Pricing and payment</h3>
	<ul>
		<li>Published fees apply at the time of booking unless updated.</li>
		<li>Current payment method is bank transfer to Tide account: ParleyFrancais, Account number 31760527, Sort code 04-06-05.</li>
		<li>Future card payment integration may be enabled.</li>
	</ul>
	<h3>4. Cancellations and refunds</h3>
	<ul>
		<li>Cancellation requests should be submitted as early as possible.</li>
		<li>Refund eligibility depends on notice period, slot usage, and administrative costs.</li>
		<li>No-show sessions may be non-refundable unless otherwise agreed.</li>
	</ul>
	<h3>5. Learner responsibilities</h3>
	<ul>
		<li>Learners should attend sessions on time and participate respectfully.</li>
		<li>Any specific support requirements should be disclosed to the trainer as early as possible.</li>
	</ul>
	<h3>6. Equality and diversity</h3>
	<p>ParleyFran&ccedil;ais supports equality and diversity and provides reasonable accommodations where possible.</p>
	<h3>7. Intellectual property</h3>
	<p>All website content and session materials remain the property of ParleyFran&ccedil;ais unless stated otherwise.</p>
	<h3>8. Limitation of liability</h3>
	<p>To the fullest extent permitted by law, ParleyFran&ccedil;ais excludes liability for indirect or consequential losses and caps total liability to the amount paid for the relevant booking, except where liability cannot legally be excluded.</p>
	<h3>9. Governing law</h3>
	<p>These Terms are governed by the laws of England and Wales. Disputes are subject to the jurisdiction of the English courts.</p>
	<h3>10. Contact</h3>
	<p>Contact hello@parleyfrancais.co.uk for terms queries.</p>
	<p><em>Important: This template is operational guidance and should be reviewed by a qualified UK legal professional before production use.</em></p>';
}

/**
 * Page content: Learner Declaration.
 *
 * @return string
 */
function parley_page_content_declaration() {
	return '
	<h2>Learner Declaration</h2>
	<h3>Data Protection</h3>
	<p>I understand that ParleyFrancais must hold all details of my sessions and the work I submit.</p>
	<p>I understand that ParleyFrancais are required to retain all data for at least seven years after I complete or cancel my sessions, regardless of whether or not I am still attending the sessions.</p>
	<h3>Equality and Diversity</h3>
	<p>I understand that ParleyFrancais support and promote both Equality and Diversity and that a copy of their Equality and Diversity Policy Statement is available upon request.</p>
	<p>I understand that if I have any particular requirements relating to the completion of my sessions, it is my responsibility to declare these to my trainer, who will take all reasonable measures to make accommodations.</p>
	<p><strong>Required acceptance statement:</strong> I have read and accepted the Learner Declaration, Privacy Policy, and Terms &amp; Conditions.</p>';
}
