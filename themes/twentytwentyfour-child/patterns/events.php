<?php

/**
 * Title: Event Banner Template
 * Slug: twentytwentyfour-child/event-hero
 * Categories: banner, call-to-action, featured 
 * Viewport width: 1400
 * Description: A hero section with a title, a paragraph, a CTA button, and an image.
 */
?>
<!-- {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull">

    <!-- wp:heading {"textAlign":"center","level":1} -->
    <h1 class="has-text-align-center">Upcoming Events</h1>
    <!-- /wp:heading -->

    <div class="prowp-events-fullwidth-container">
        <!-- wp:shortcode -->
        [events_calendar]
        <!-- /wp:shortcode -->
    </div>

</div>
