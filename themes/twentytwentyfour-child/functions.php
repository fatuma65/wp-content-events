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

function childtheme_register_patterns() {

    // Folder where your pattern files live
    $patterns_folder = get_stylesheet_directory() . '/patterns/';

    // Loop through all .php files in that folder
    foreach (glob($patterns_folder . '*.php') as $pattern_file) {

        // Get slug from the filename (ex: "banner-hero")
        $slug = basename($pattern_file, '.php');

        // --- Execute PHP inside the pattern file ---
        ob_start();
        include $pattern_file;
        $content = ob_get_clean();

        // Read the file header comment to get the "Title:"
        $file_text = file_get_contents($pattern_file);
        preg_match('/Title:\s*(.+)/', $file_text, $title_match);
        $title = $title_match[1] ?? ucfirst($slug);

        // Register the block pattern
        register_block_pattern(
            "twentytwentyfour-child/$slug",
            [
                'title'   => $title,
                'content' => $content,
            ]
        );
    }
}
add_action('init', 'childtheme_register_patterns');

add_action('init', 'childtheme_register_patterns');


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

function customize_thumbnail($thumbnail, $post_id)
{
	if (!$thumbnail) {
		return 'https://www.ninety.io/hubfs/Blog%20Assets%202023/8%20Types%20of%20Meetings/types%20of%20meetings-blog-post-header_1920x1080.jpg';
	}
	return $thumbnail;
}
add_filter('prowp_event_thumbnail', 'customize_thumbnail', 10, 2);