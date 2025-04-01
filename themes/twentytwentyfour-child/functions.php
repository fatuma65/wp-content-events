<?php

/**
 * Twenty Twenty-Four functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Twenty Twenty-Four Child
 * @since Twenty Twenty-Four 1.0
 */

function twentytwentyfour_child_enqueue_styles() {
    // Enqueue parent theme stylesheet
    wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');

    // Enqueue child theme stylesheet
    wp_enqueue_style('child-style', get_stylesheet_directory_uri() . '/style.css', ['parent-style'], wp_get_theme()->get('Version'));
}
add_action('wp_enqueue_scripts', 'twentytwentyfour_child_enqueue_styles');

if (! function_exists('esc_html_x')) {
	die('WordPress is not loaded properly!');
}

// echo do_shortcode('[custom_button url="#" color="red" text="Test Button"]');
function twentytwentyfour_child_register_patterns()
{
	// if (function_exists('unregister_block_pattern')) {
	// 	// unregister_block_pattern('twentytwentyfour/banner-hero');
	// 	// unregister_block_pattern('twentytwentyfour/footer');
	// 	// unregister_block_pattern('twentytwentyfour/');
	// }

	register_block_pattern(
		'twentytwentyfour-child/banner-hero',
		array(
			'title' => __('Hero Section', 'twentytwentyfour-child'),
			'description' => _x('A hero section with a title, a paragraph, CTA button and an image', 'Block pattern description', 'twentytwentyfour-child'),
			'content' => do_shortcode(file_get_contents(get_stylesheet_directory() . '/patterns/banner-hero.php')),
			'categories' => array('banner', 'call-to-action', 'featured')
		)
	);

	register_block_pattern(
		'twentytwentyfour-child/event-hero',
		array(
			'title' => __('Custom Event Template', 'twentytwentyfour-child'),
			'description' => _x('A section holding the child template', 'Block pattern description', 'twentytwentyfour-child'),
			'content' => file_get_contents(get_stylesheet_directory() . '/patterns/events.php'),
		)
	);
	register_block_pattern(
		'twentytwentyfour-child/footer',
		array(
			'title' => __('Custom footer', 'twentytwentyfour-child'),
			'description' => _x('Footer with colophon, 4 columns', 'Block pattern description', 'twentytwentyfour-child'),
			'content' => file_get_contents(get_stylesheet_directory() . '/patterns/footer.php'),
			'categories' => array('footer', 'featured')
		)
	);
	register_block_pattern(
		'twentytwentyfour-child/template-event-business',
		array(
			'title' => __(' Business Event Template', 'twentytwentyfour-child'),
			'description' => _x('A section holding the child template', 'Block pattern description', 'twentytwentyfour-child'),
			'content' => file_get_contents(get_stylesheet_directory() . '/patterns/template-event-business.php'),
		)
	);
	register_block_pattern(
		'twentytwentyfour-child/template-home-business',
		array(
			'title' => __(' Business Home Template', 'twentytwentyfour-child'),
			'description' => _x('Custom pattern for the home page', 'Block pattern description', 'twentytwentyfour-child'),
			'content' => file_get_contents(get_stylesheet_directory() . '/patterns/template-home-business.php'),
		)
	);
	register_block_pattern(
		'twentytwentyfour-child/page-home-business',
		array(
			'title' => __(' Page Home Template', 'twentytwentyfour-child'),
			'description' => _x('Custom pattern for the home', 'Block pattern description', 'twentytwentyfour-child'),
			'content' => file_get_contents(get_stylesheet_directory() . '/patterns/page-home-business.php'),
		)
	);
	register_block_pattern(
		'twentytwentyfour-child/template-calendar-business',
		array(
			'title' => __(' Business Calendar Template', 'twentytwentyfour-child'),
			'description' => _x('A section holding the child template', 'Block pattern description', 'twentytwentyfour-child'),
			'content' => file_get_contents(get_stylesheet_directory() . '/patterns/template-calendar-business.php'),
		)
	);
	register_block_pattern(
		'twentytwentyfour-child/calendar',
		array(
			'title' => __('Calendar Template', 'twentytwentyfour-child'),
			'description' => _x('A section holding the child template', 'Block pattern description', 'twentytwentyfour-child'),
			'content' => file_get_contents(get_stylesheet_directory() . '/patterns/calendar.php'),
		)
	);
	register_block_pattern(
		'twentytwentyfour-child/cta-rsvp',
		array(
			'title' => __('RSVP template', 'twentytwentyfour-child'),
			'description' => _x('A section holding the child template', 'Block pattern description', 'twentytwentyfour-child'),
			'content' => file_get_contents(get_stylesheet_directory() . '/patterns/cta-rsvp.php'),
		)
	);
}
add_action('init', 'twentytwentyfour_child_register_patterns');

function twentytwentyfour_child_setup()
{
	add_theme_support('block-templates');
	add_theme_support('block-patterns');
}
add_action('after_setup_theme', 'twentytwentyfour_child_setup');

function redirect_event_toevent_page()
{
	if (is_post_type_archive('event')) {
		wp_redirect(site_url('/events'));
		exit;
	}
}

add_action('template_redirect', 'redirect_event_toevent_page');

function enqueue_parent_script()
{
	wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');
}
add_action('wp_enqueue_scripts', 'enqueue_parent_script');


// function convert_to_uppercase ($title, $post_id) {
// 	return strtoupper($title);
// }
// add_filter('prowp_event_title', 'convert_to_uppercase', 10, 2);

function customize_thumbnail($thumbnail, $post_id)
{
	if (!$thumbnail) {
		return 'https://www.ninety.io/hubfs/Blog%20Assets%202023/8%20Types%20of%20Meetings/types%20of%20meetings-blog-post-header_1920x1080.jpg';
	}
	return $thumbnail;
}
add_filter('prowp_event_thumbnail', 'customize_thumbnail', 10, 2);
