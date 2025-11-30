<?php

/**
 * Title: Hero
 * Slug: twentytwentyfour-child/banner-hero
 * Categories: banner, call-to-action, featured
 * Viewport width: 1400
 * Description: A hero section with a title, a paragraph, a CTA button, and an image.
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"","wideSize":""}} -->
<div class=" home-background wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">

    <!-- wp:group {"style":{"spacing":{"blockGap":"0px"}},"layout":{"type":"constrained","contentSize":"565px"}} -->
    <div class="wp-block-group content">

        <!-- wp:heading {"textAlign":"center","fontSize":"x-large","level":1} -->
        <h1 class="wp-block-heading has-text-align-center has-x-large-font-size">
            Discover <span style="color: orange;"> Events</span> Around You
        </h1>
        <!-- /wp:heading -->

        <!-- wp:spacer {"height":"1.25rem"} -->
        <!-- <div style="height:1.25rem" aria-hidden="true" class="wp-block-spacer"></div> -->
        <!-- /wp:spacer -->

        <!-- wp:paragraph {"align":"center"} -->

        <p class="has-text-align-center" style="padding: 10px 0 10px 0;">
            Lorem ipsum dolor sit, amet consectetur adipisicing elit. Tempore a, saepe dolores quibusdam optio sunt laborum ea voluptate numquam, ad illum itaque sapiente necessitatibus. Amet commodi repellat molestiae atque aspernatur.
            <!-- <php echo esc_html_x('Namale fatuma has changed this description', 'Content of the hero section', 'twentytwentyfour-child'); ?> -->
        </p>
        <!-- /wp:paragraph -->

        <!-- wp:spacer {"height":"1.25rem"} -->
        <!-- <div style="height:0.6rem" aria-hidden="true" class="wp-block-spacer"></div> -->
        <!-- /wp:spacer -->

        <!-- <php echo do_shortcode('[custom_button url="http://localhost:8888/events-calendar/events" color="orange" text="View Events"]') ?> -->
        <a href="<?php echo site_url() . '/events'; ?>" style="background-color: orange; padding: 10px; text-decoration: none; border-radius: 8px; margin: 0 auto; display: flex; width: 150px; justify-content: center;">View Events</a>
    </div>
    <!-- /wp:group -->

    <!-- wp:spacer {"height":"var:preset|spacing|30","style":{"layout":{}}} -->
    <!-- <div style="height:var(--wp--preset--spacing--30)" aria-hidden="true" class="wp-block-spacer"> -->
</div>
<!-- /wp:spacer -->
</div>
<!-- /wp:group -->