<?php
/*
Plugin Name: Custom Event Calendar
Plugin URI: https://wordpress.org/plugins/custom-events-calendar/
Description: A custom Events Calendar plugin for wordpress
Version: 1.0.0
Author: Namale Fatuma
Author URI: https://github.com/fatuma65
License: GPL2
*/

/* Copyright 2025 Namale Fatuma (email : namalefatuma13@gmail.com)
 This program is free software; you can redistribute it and/or modify
 it under the terms of the GNU General Public License as published by
 the Free Software Foundation; either version 2 of the License, or
 (at your option) any later version.
 This program is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 GNU General Public License for more details.
 You should have received a copy of the GNU General Public License
 along with this program; if not, write to the Free Software
 Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA 02110-1301 USA 
 */

//  check wordpress version
function prowp_check_wordpress_version()
{
    global $wp_version;
    if (version_compare($wp_version, 6, '<')) {
        wp_die('Wordpress version must be 6 or higher');
    }
}

// enqueue jquery to be used
function include_jquery()
{
    wp_enqueue_script('jquery');
}

add_action('wp_enqueue_scripts', 'include_jquery');

function load_javascript()
{
    wp_enqueue_script('delete-event', plugin_dir_url(__FILE__) . 'js/delete-event.js', array('jquery'), '1.0', true);
    wp_localize_script('delete-event', 'delete_object', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'admin_url' => admin_url(),
        // register nonce for security purposes
        'nonce' => wp_create_nonce('event_options_group'),
    ));
}

add_action('admin_enqueue_scripts', 'load_javascript');
function prowp_enqueue_admin_script()
{
    wp_enqueue_script('admin-script', plugin_dir_url(__FILE__) . 'js/admin-script.js', array('jquery'), '1.0', true);

    wp_localize_script('admin-script', 'ajax_object', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'admin_url' => admin_url(),
        'nonce' => wp_create_nonce('event_options_group'),
    ));
}

// enqueue or add the calendar script and style
function prowp_enqueue_calendar_script()
{
    wp_enqueue_style(
        'fullcalendar-css',
        'https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css',
        [],
        '5.11.3'
    );

    wp_enqueue_script(
        'fullcalendar-js',
        'https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js',
        ['jquery'],
        '5.11.3',
        true
    );

    wp_enqueue_script(
        'calendar-script',
        plugin_dir_url(__FILE__) . 'js/calendar.js',
        ['jquery', 'fullcalendar-js'],
        '1.0',
        true
    );

    wp_localize_script('calendar-script', 'prowp_calendar_object', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('calendar_nonce')
    ));

    // Add your custom CSS
    wp_enqueue_style(
        'prowp-calendar-style',
        plugin_dir_url(__FILE__) . 'css/event.css',
        array(),
        '1.0'
    );
}

// register hooks, scripts and styles
add_action('admin_enqueue_scripts', 'prowp_enqueue_calendar_script');
add_action('wp_enqueue_scripts', 'prowp_enqueue_calendar_script');
add_action('admin_enqueue_scripts', 'prowp_enqueue_admin_script');
add_action('wp_ajax_update_event_data', 'prowp_update_event');
add_action('init', 'prowp_register_events_type');
add_action('add_meta_boxes', 'event_meta_box_init');
add_action('save_post', 'prowp_save_event_meta_box');
add_shortcode('events_calendar', 'events_shortcode');
add_action('admin_menu', 'prowp_edit_event_page');
add_action('admin_menu', 'event_admin_menu');
// add_action('admin_menu', 'prowp_delete_event');
add_action('wp_ajax_prowp_delete_event_content', 'prowp_delete_event_content');
add_action('wp_ajax_prowp_calendar_events', 'prowp_get_events_from_database');
add_action('wp_ajax_nopriv_prowp_calendar_events', 'prowp_get_events_from_database');
add_action('admin_menu', 'prowp_add_settings_menu');
add_action('admin_init', 'register_event_settings');
// add_action('admin_init', 'register_event_settings');
add_action('admin_menu', 'prowp_add_calendar_submenu');
add_shortcode('calendar_events', 'prowp_display_calendar');
add_shortcode('custom_button', 'button_shortcode');


// create a custon event post type
function prowp_register_events_type()
{
    $labels = array(
        'name' => __('Events', 'event-plugin'),
        'singular_name' => __('Event', 'event-plugin'),
        'add_new_item' => __('Add New Event', 'event-plugin'),
        'edit_item' => __('Edit Event', 'event-plugin'),
        'new_item' => __('New Event', 'event-plugin'),
        'all_items' => __('All Events', 'event-plugin'),
        'search_items' => __('Search Events', 'event-plugin'),
        'not_found' => __('No Events Found', 'event-plugin'),
        'menu_name' => __('Events', 'event-plugin'),
        'view_items' => __('View Events', 'event-plugin')
    );

    $event = array(
        'labels' => $labels,
        'public' => true,
        'rewrite' => array('slug' => 'events'),
        'supports' => array('title', 'author', 'thumbnail', 'custom_fields'),
        'capability_type' => 'post',
        'has_archive' => false,
        // 'taxonomies' => array('category', 'post_tag'),
        'exclude_from_search' => false,
        'show_in_rest' => true
    );
    register_post_type('event', $event);
}

function event_meta_box_init()
{
    // create the event meta box
    add_meta_box(
        'event-meta-box',
        'Event Information',
        'display_event_meta_box',
        'event',
        'side',
        'default',
    );
}

function display_event_meta_box($post, $box)
{
    $event_description = get_post_meta($post->ID, '_prowp_description', true) ?: '';
    $event_start_date = get_post_meta($post->ID, '_prowp_start_date', true) ?: '';
    $event_end_date = get_post_meta($post->ID, '_prowp_end_date', true) ?: '';

    // nonce for security
    wp_nonce_field(plugin_basename(__FILE__), 'prowp_save_event_meta_box');

    // custom form meta box elements
?>
    <p><label for="event_description">Event Description</label>
        <input type="text"
            name="event_description"
            id="event_description"
            value="<?php echo esc_attr($event_description); ?>">
    </p>
    <p><label for="start_date">Start Date</label>
        <input type="date"
            name="start_date"
            id="start_date"
            value="<?php echo esc_attr($event_start_date); ?>">
    </p>
    <p><label for="event_title">End Date</label>
        <input type="date"
            name="end_date"
            id="end_date"
            value="<?php echo esc_attr($event_end_date); ?>">
    </p>
    <?php
}

function prowp_save_event_meta_box($post_id)
{
    // Ensure this is not an autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Ensure the user has permission or ability to edit the post
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // validate form data andprocess form data if post is set
    if (isset($_POST['event_description']) && isset($_POST['start_date']) && isset($_POST['end_date'])) {

        wp_verify_nonce(plugin_basename(__FILE__), 'prowp_save_event_meta_box');

        $event_description = sanitize_text_field($_POST['event_description']);
        $start_date = sanitize_text_field($_POST['start_date']);
        $end_date = sanitize_text_field($_POST['end_date']);

        update_post_meta($post_id, '_prowp_description', $event_description);
        update_post_meta($post_id, '_prowp_start_date', $start_date);
        update_post_meta($post_id, '_prowp_end_date', $end_date);
    } else {
        error_log('Missing required field for event creation');
    }
}

// create shortcode functionality to be used anywhere within the code
function events_shortcode($atts)
{
    $options = get_option('event-options-group');
    $show_past_events = isset($options['show_past_events']) ? $options['show_past_events'] : 0;

    $atts = shortcode_atts([
        'limit' => 5,
        'past_events' => $show_past_events,
        'debug' => true
    ], $atts);

    // capture the output generated by the function and return it as a string.
    ob_start();

    try {
        $args = [
            'post_type' => 'event',
            'posts_per_page' => $atts['limit'],
            'post_status' => 'publish',
            'orderby' => 'meta_value',
            'order' => 'ASC',
            'meta_key' => '_prowp_start_date'
        ];
        // print_r($events);

        if (!$atts['past_events']) {
            $args['meta_query'] = [
                [
                    'key' => '_prowp_start_date',
                    'value' => date('Y: m: d H:i:s'),
                    // 'value' => current_time('mysql'),
                    'compare' => '>=',
                    'type' => 'DATETIME'
                ]
            ];
        }

        // get the events from the database
        $events = get_posts($args);

        if ($events) {
            echo '<div class="prowp-events-container">';
            // loop through the events array
            foreach ($events as $event) {
                $post_id = $event->ID;
                // allow the title to be modified before sending it to the browser or database
                $title = apply_filters('prowp_event_title', $event->post_title, $post_id);
                $link = get_the_permalink($post_id);
                error_log('Event id'. $link);
                // get the start date from the custom field stored already.
                $start_date = get_post_meta($post_id, '_prowp_start_date', true);
                $end_date = get_post_meta($post_id, '_prowp_end_date', true);
                $description = apply_filters('prowp_event_description', get_post_meta($post_id, '_prowp_description', true));
                $thumbnail = apply_filters('prowp_event_thumbnail', get_the_post_thumbnail_url($post_id), $post_id);
                // allow the whole html to be modified 
                $customize_event_structure = apply_filters('prowp_event_html', '', $post_id, $title, $description, $start_date, $end_date, $thumbnail);

                // if the customize_event_structure is empty
                if (empty($customize_event_structure)) {
                    echo '<div class="prowp-event">';

                    echo '<img class="prowp-event-image" src="' . esc_url($thumbnail) . '" alt="' . esc_attr($title) . '"/>';

                    echo '<div class="prowp-event-content">';
                    echo '<h3 class="prowp-event-title">' . $title . '</h3>';

                    echo '<div class="prowp-event-description">' . esc_html($description) . '</div>';

                    echo '<div class="prowp-event-dates">';
                    if ($start_date) {
                        echo '<div class="prowp-event-date"><strong>Start:</strong> ' . date_i18n('F j, Y g:i a', strtotime($start_date)) . '</div>';
                    }
                    if ($end_date) {
                        echo '<div class="prowp-event-date"><strong>End:</strong> ' . date_i18n('F j, Y g:i a', strtotime($end_date)) . '</div>';
                    }
                    echo '</div>';

                    
                    echo do_shortcode("[custom_button text='View Details' color='orange' url='$link']");

                    echo '</div>';
                    echo '</div>';
                } else {
                    echo $customize_event_structure;
                }
            }
            // wp_reset_postdata();
            echo '</div>';
        } else {
            echo '<div class="prowp-no-events">No events found.</div>';
        }
    } catch (Exception $error) {
        error_log('Events Shortcode Error: ' . $error->getMessage());
        echo '<div class="prowp-error">Error loading events. Please try again later.</div>';
    }

    // return the content and clear it from the buffer
    return ob_get_clean();
}

// create the button shortcode
function button_shortcode($atts)
{
    $atts = shortcode_atts([
        'text' => '',
        'url' => '#',
        'color' => '',
    ], $atts);

    $button_class = 'home_button';
    if (is_front_page()) {
        $button_class = 'home_button_layout';
    } else {
        $button_class = 'home_button';
    }
    return '<a href="' . esc_url($atts['url']) . '" class="' . esc_attr($button_class) . '" style="background-color:' . esc_attr($atts['color']) . '; padding: 10px;">' . esc_html($atts['text']) . '</a>';
}

// add an event menu page on the admin dashboard
function event_admin_menu()
{
    add_menu_page(
        'Manage Events',
        'Events Manager',
        'manage_options',
        'manage-events',
        'event_admin_pages',
        'dashicons-image-filter',
    );
}

function event_admin_page() {
    echo '<h1>Manage Events</h1>';
}
function event_admin_pages()
{
    $events = get_posts([
        'post_type' => 'event',
        'posts_per_page' => -1
    ]);

    if ($events) {
        echo '<div class="event-container">';
        foreach ($events as $event) {
            // error_log($event);
            $post_id = $event->ID;
            $start_date = get_post_meta($post_id, '_prowp_start_date', true);
            $end_date = get_post_meta($post_id, '_prowp_end_date', true);
            $description = get_post_meta($post_id, '_prowp_description', true);

            ?>
            <div class="card">
                <img class="card__image" src="<?php echo esc_url(get_the_post_thumbnail_url($event->ID)); ?>" alt="Image from <?php get_the_author(); ?>">
                <div class="card__body">
                    <h1 class="card__title"><?php echo esc_html($event->post_title) ?></h1>
                    <p class="card__content"><?php echo esc_html($description); ?></p>
                    <p class="card__start">Start: <?php echo date_i18n('F j, Y ', strtotime($start_date)); ?></p>
                    <p class="card__end">End: <?php echo date_i18n('F j, Y ', strtotime($end_date)); ?></p>
                    <div class="card__buttons">
                        <button class="card__buttons--edit"><a href="<?php echo admin_url('admin.php?page=prowp-edit-event&event_id=' . $post_id); ?>">Edit</a></button>
                        <button id="deleteEvent" class="card__buttons--delete"><a data-event-id=" <?php echo $post_id; ?>" href="#">Delete</a></button>
                        <!-- <button id="deleteEvent" class="card__buttons--delete"><a href="<php echo admin_url('admin.php?page=delete-event&event_id=' . $post_id); ?>">Delete</a></button> -->
                    </div>
                </div>
            </div>
        <?php
        }
        echo '</div>';
    } else {
        echo '<p>No events found</p>';
    }
}

function prowp_edit_event_page()
{
    add_submenu_page(
        // 'manage-events',
        null,
        'Edit Event',
        'Edit Event',
        'manage_options',
        'prowp-edit-event',
        'prowp_edit_submenu_page'
    );
}

function prowp_update_event()
{
    // check if the nonce is valid
    if (!check_ajax_referer('event_options_group', 'security', false)) {
        wp_send_json_error(['message' => 'Nonce verification failed']);
        return;
    }

    // check if the user can edit posts
    if (!current_user_can('edit_posts')) {
        wp_send_json_error(['message' => 'You are not permitted to delete this post']);
        return;
    }

    // get the event ID from the request
    $event_id = intval($_POST['event_id']);
    // check if the event ID is available
    if (!$event_id) {
        wp_send_json_error(['message' => 'Event not found']);
        return;
    }

    // get the event from the database by the ID
    $event = get_post($event_id);
    if ($event) {
        // update the event title
        wp_update_post([
            'ID' => $event_id,
            // remove any unwanted tags or characters from the event title
            'post_title' => sanitize_text_field($_POST['event_title'])
        ]);

        $meta_keys = [
            '_prowp_event_description',
            '_prowp_start_date',
            '_prowp_end_date'
        ];

        // loop through the meta keys, and update the event meta data
        foreach ($meta_keys as $meta_key) {
            if (isset($_POST[$meta_key])) {
                update_post_meta($event_id, $meta_key, sanitize_text_field($_POST[$meta_key]));
            }
        }

        // send a success response inform of json
        wp_send_json_success(['message' => 'Event updated successfully']);
        return;
    } else {
        wp_send_json_error(['message' => 'Event not found']);
        return;
    }
}
function prowp_edit_submenu_page()
{
    error_log('update event with event ID: ' . ($_GET['event_id'] ?? 'MISSING'));
    error_log('Event ID: ' . $_GET['event_id']);

    // get the event ID and turn it into a integer
    $event_id = intval($_GET['event_id']);
    $event = get_post($event_id);

    // check if the event is gotten and the post type is event
    if (!$event || $event->post_type !== 'event') {
        wp_send_json_error(['message' => 'Event not found or incorrect post type']);
        return;
    }

    $event_title = $event->post_title;
    $event_description = get_post_meta($event->ID, '_prowp_description', true) ?: '';
    $event_start_date = get_post_meta($event->ID, '_prowp_start_date', true) ?: '';
    $event_end_date = get_post_meta($event->ID, '_prowp_end_date', true) ?: '';

    if (!empty($event_description) && !empty($event_start_date) && !empty($event_end_date) && !empty($event_title)) {
        ?>
        <div class="wrap">
            <form method="POST" action="options.php" class="form">
                <h1>Edit Event Here</h1>
                <?php settings_fields('event_options_group'); ?>
                <div style="display: flex; flex-direction:column;" class="form__data">
                    <label for="event_title">Event Title</label>
                    <input type="text"
                        name="event_title"
                        id="event_title"
                        value="<?php echo esc_attr($event_title); ?>">
                </div>
                <div style="display: flex; flex-direction:column;" class="form__data">
                    <label for="event_description">Event Description</label>
                    <input type="text"
                        name="event_description"
                        id="event_description"
                        value="<?php echo esc_attr($event_description); ?>">
                    <!-- value="<php echo isset($event_options['event_description']) ? esc_attr($event_options['event_description']) : ''; ?>"> -->
                </div>
                <div style="display: flex; flex-direction:column;" class="form__data">
                    <label for="start_date">Start Date</label>
                    <input type="date"
                        name="start_date"
                        id="start_date"
                        value="<?php echo esc_attr($event_start_date); ?>">
                </div>
                <div style="display: flex; flex-direction:column;" class="form__data">
                    <label for="end_date">End Date</label>
                    <input type="date"
                        name="end_date" id="end_date"
                        value="<?php echo esc_attr($event_end_date); ?>">
                </div>
                <!-- <php echo do_shortcode('[custom_button text="Update Event" color="orange" url="" id="updateEvent"]') ?> -->
                <button type="submit" id="updateEvent" class="button button-primary">Update Event</button>
            </form>
        </div>
    <?php
    }
}

function prowp_delete_event()
{
    add_submenu_page(
        'manage-events',
        'Delete Event',
        'Delete Event',
        'manage_options',
        'delete-event',
        'delete_event_content'
    );
}

function prowp_delete_event_content()
{
    if (!check_ajax_referer('event_options_group', 'security', false)) {
        wp_send_json_error(['message' => 'Nonce verification failed']);
        wp_die();
    }
    // check if the user has the ability to delete events
    if (!current_user_can('delete_posts')) {
        wp_send_json_error(['message' => 'You are not permitted to delete this post']);
        wp_die('You are not permitted to delete this post');
    }

    // if event ID is set, turn it into an integer otherwise return 0
    $event_id  = isset($_POST['event_id']) ? intval($_POST['event_id']) : 0;
    if (!$event_id) {
        error_log('Inavlid Event ID');
    }
    $event = get_post($event_id);

    if (!$event || $event->post_type != 'event') {
        error_log('Invalid event');
        wp_send_json_error(['message' => 'Invalid event']);
    }

    // if a specific event is found, delete it from the database permanatly
    $deleted =  wp_delete_post($event_id, true);

    // if its successfully deleted, send a message.
    if ($deleted) {
        error_log('Deleted Successfully');
        wp_send_json_success(['message' => 'Event deleted successfully']);
        return;
    } else {
        wp_send_json_error(['message' => 'Error deleting event']);
        error_log('error deleting event');
    }

    wp_die();
}

function prowp_add_settings_menu()
{
    add_submenu_page(
        'manage-events',
        ' Event Settings',
        'Event Settings',
        'manage_options',
        'event-settings',
        'prowp_add_event_settings_page'
    );
}

function prowp_add_event_settings_page()
{
    ?>
    <div class="wrap">
        <!-- <h1>Event Settings Page</h1> -->
        <form action="options.php" method="post">
            <?php
            settings_fields('event_options_group');

            do_settings_sections('event-settings');

            submit_button();
            ?>
        </form>
    </div>
<?php
}

function register_event_settings()
{
    register_setting('event_options_group', 'event-options-group');

    add_settings_section(
        'prowp_event_display_section',
        null,
        'prowp_event_display_section_callback',
        'event-settings'
    );

    add_settings_field(
        'prowp_show_past_events',
        'Show Past Events',
        'prowp_show_past_events_callback',
        'event-settings',
        'prowp_event_display_section'
    );

    // add_settings_field(
    //     'prowp_date_format',
    //     'Date Format',
    //     'prowp_date_format_callback',
    //     'event-settings',
    //     'prowp_event_display_section'
    // );
}

function prowp_event_display_section_callback()
{
    echo 'Customize the display of events';
}
function prowp_show_past_events_callback()
{
    $options = get_option('event-options-group');
    $show_past_events = isset($options['show_past_events']) ? $options['show_past_events'] : 0;
    echo '<input type="checkbox" name="event-options-group[show_past_events]" value="1" ' . checked($show_past_events, 1, false) . '>';
}
// function prowp_date_format_callback()
// {
//     $options = get_option('event-options-group');
//     $date_format = isset($options['date_format']) ? $options['date_format'] : 'F, j, Y g:i a';
//     echo '<input type="text" name="event-options-group[date_format]" value="1" ' . esc_attr($date_format) . '>';
// }

function prowp_add_calendar_submenu()
{
    add_submenu_page(
        'manage-events',
        'Calendar',
        'calendar',
        'manage_options',
        'calendar',
        'prowp_display_calendar_page'
    );
}

function prowp_get_events_from_database()
{
    check_ajax_referer('calendar_nonce', 'nonce');

    header('Content-Type: application/json');

    try {
        $start = isset($_POST['start_date']) ? sanitize_text_field($_POST['start_date']) : '';
        $end = isset($_POST['end_date']) ? sanitize_text_field($_POST['end_date']) : '';

        $events = prowp_get_calendar_events($start, $end);

        wp_send_json_success($events);
    } catch (Exception $error) {
        wp_send_json_error(['message' => 'Error fetching Events', 'error' => $error->getMessage()]);
        error_log($error);
    }

    wp_die();
}

function prowp_get_calendar_events($start, $end)
{
    $args = [
        'post_type' => 'event',
        'posts_per_page' => -1,
        'meta_query' => [
            'key' => '_prowp_start_date',
            'value' => [$start, $end],
            'compare' => 'BETWEEN',
            'type' => 'DATETIME'
        ],
        'orderby' => 'meta_value',
        'order' => 'ASC'
    ];

    $query = new WP_Query($args);
    $events = [];

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $post_id = get_the_ID();
            $start_date = get_post_meta($post_id, '_prowp_start_date', true);
            $end_date = get_post_meta($post_id, '_prowp_end_date', true);
            $description = get_post_meta($post_id, '_prowp_description',  true);

            $events[] = [
                'id' => $post_id,
                'title' => get_the_title(),
                'start' => $start_date,
                'end' => $end_date,
                'description' => $description,
                'edit_link' => admin_url('admin.php?page=edit-event&event_id=' . $post_id . '&action=edit'),
                'allDay' => false,
                'add_link' => 'http://localhost/events-calendar/wp-admin/post-new.php?post_type=event'
            ];
        }
        wp_reset_postdata();
    }

    return $events;
}

function prowp_display_calendar_page()
{
?>
    <div class="wrap">
        <h1 style="text-align:center; font-size: 36px;">Manage Your Events</h1>

        <div id="prowp-calendar"></div>
    </div>
<?php
}

function prowp_display_calendar($atts)
{

    $atts = shortcode_atts([
        'initial_view' => 'dayGridMonth'
    ], $atts);

    return '<div id="prowp-calendar"></div>';
}
