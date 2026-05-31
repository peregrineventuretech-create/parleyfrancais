<?php
/**
 * Theme functions for Parley Francais.
 *
 * @package parleyfrancais
 */

if (! defined('ABSPATH')) {
	exit;
}

define('PARLEY_THEME_VERSION', '1.0.0');

/**
 * Theme setup.
 */
function parleyfrancais_setup() {
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 90,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array(
			'comment-list',
			'comment-form',
			'search-form',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	register_nav_menus(
		array(
			'primary' => __('Primary Menu', 'parleyfrancais'),
			'footer'  => __('Footer Menu', 'parleyfrancais'),
		)
	);
}
add_action('after_setup_theme', 'parleyfrancais_setup');

/**
 * Enqueue styles/scripts.
 */
function parleyfrancais_assets() {
	wp_enqueue_style(
		'parleyfrancais-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array(),
		PARLEY_THEME_VERSION
	);

	wp_enqueue_script(
		'parleyfrancais-site',
		get_template_directory_uri() . '/assets/js/site.js',
		array(),
		PARLEY_THEME_VERSION,
		true
	);
}
add_action('wp_enqueue_scripts', 'parleyfrancais_assets');

/**
 * Register simple customizer fields for contact and social links.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function parleyfrancais_customize_register($wp_customize) {
	$wp_customize->add_section(
		'parley_site_settings',
		array(
			'title'       => __('Parley Site Settings', 'parleyfrancais'),
			'description' => __('Contact and social details displayed in footer.', 'parleyfrancais'),
			'priority'    => 35,
		)
	);

	$fields = array(
		'parley_phone'     => array(__('Phone Number', 'parleyfrancais'), '+44 20 7000 7000'),
		'parley_email'     => array(__('Email Address', 'parleyfrancais'), 'hello@parleyfrancais.co.uk'),
		'parley_location'  => array(__('Location', 'parleyfrancais'), 'London, United Kingdom'),
		'parley_facebook'  => array(__('Facebook URL', 'parleyfrancais'), '#'),
		'parley_instagram' => array(__('Instagram URL', 'parleyfrancais'), '#'),
		'parley_linkedin'  => array(__('LinkedIn URL', 'parleyfrancais'), '#'),
	);

	$url_settings = array('parley_facebook', 'parley_instagram', 'parley_linkedin');

	foreach ($fields as $setting => $values) {
		$sanitize_callback = in_array($setting, $url_settings, true) ? 'esc_url_raw' : 'sanitize_text_field';

		$wp_customize->add_setting(
			$setting,
			array(
				'default'           => $values[1],
				'sanitize_callback' => $sanitize_callback,
			)
		);

		$wp_customize->add_control(
			$setting,
			array(
				'label'   => $values[0],
				'section' => 'parley_site_settings',
				'type'    => 'text',
			)
		);
	}
}
add_action('customize_register', 'parleyfrancais_customize_register');

/**
 * Return URL of key pages.
 *
 * @param string $slug Page slug.
 * @return string
 */
function parleyfrancais_page_url($slug) {
	$page = get_page_by_path($slug);

	if (! $page) {
		return home_url('/');
	}

	return get_permalink($page->ID);
}

/**
 * Build and assign default menus and front page if pages exist.
 */
function parleyfrancais_maybe_bootstrap_site() {
	if (get_option('parleyfrancais_bootstrap_complete')) {
		return;
	}

	$required_slugs = array(
		'home',
		'sessions',
		'about-us',
		'how-it-works',
		'pricing',
		'booking',
		'contact',
		'privacy-policy',
		'terms-conditions',
		'learner-declaration',
	);

	$all_exist = true;
	foreach ($required_slugs as $slug) {
		if (! get_page_by_path($slug)) {
			$all_exist = false;
			break;
		}
	}

	if (! $all_exist) {
		return;
	}

	$menu_name = 'Parley Primary Menu';
	$menu      = wp_get_nav_menu_object($menu_name);
	$menu_id   = $menu ? $menu->term_id : wp_create_nav_menu($menu_name);

	$menu_pages = array(
		'home',
		'sessions',
		'about-us',
		'how-it-works',
		'pricing',
		'booking',
		'contact',
	);

	foreach ($menu_pages as $slug) {
		$page = get_page_by_path($slug);
		if (! $page) {
			continue;
		}

		$already_exists = wp_get_nav_menu_items($menu_id);
		$page_in_menu   = false;
		if (is_array($already_exists)) {
			foreach ($already_exists as $item) {
				if ((int) $item->object_id === (int) $page->ID) {
					$page_in_menu = true;
					break;
				}
			}
		}

		if (! $page_in_menu) {
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'  => $page->post_title,
					'menu-item-object' => 'page',
					'menu-item-object-id' => $page->ID,
					'menu-item-type'   => 'post_type',
					'menu-item-status' => 'publish',
				)
			);
		}
	}

	$locations = get_theme_mod('nav_menu_locations');
	$locations = is_array($locations) ? $locations : array();
	$locations['primary'] = $menu_id;
	$locations['footer']  = $menu_id;
	$home_page             = get_page_by_path('home');
	$booking_page          = get_page_by_path('booking');

	set_theme_mod('nav_menu_locations', $locations);

	if ($home_page) {
		update_option('show_on_front', 'page');
		update_option('page_on_front', $home_page->ID);
	}

	if ($booking_page) {
		update_option('parley_booking_page_id', $booking_page->ID);
	}

	update_option('parleyfrancais_bootstrap_complete', 1);
}
add_action('admin_init', 'parleyfrancais_maybe_bootstrap_site');

/**
 * Provide hero and section image defaults.
 *
 * @return array<string, string>
 */
function parleyfrancais_default_images() {
	return array(
		'hero'            => 'https://images.unsplash.com/photo-1471623320832-752e8bbf8413?auto=format&fit=crop&w=1800&q=80',
		'sessions'        => 'https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=1400&q=80',
		'small-groups'    => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=1400&q=80',
		'culture'         => 'https://images.unsplash.com/photo-1522093007474-d86e9bf7ba6f?auto=format&fit=crop&w=1400&q=80',
		'notebooks'       => 'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&w=1400&q=80',
		'learners'        => 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1400&q=80',
		'booking-preview' => 'https://images.unsplash.com/photo-1506784365847-bbad939e9335?auto=format&fit=crop&w=1400&q=80',
	);
}

