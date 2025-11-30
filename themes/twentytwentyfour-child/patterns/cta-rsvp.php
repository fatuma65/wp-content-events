<?php

/**
 * Title: RSVP
 * Slug: twentytwentyfour-child/cta-rsvp
 * Categories: call-to-action, featured
 * Viewport width: 1100
 * Description: A large RSVP heading sideways, a description, and a CTA button.
 */
?>

<div class="wp-block-group alignfull rsvp-container">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|30"}}}} -->
	<div class="container-rsvp wp-block-column is-vertically-aligned-stretch" style="flex-basis:60%">
		<!-- wp:group {"style":{"dimensions":{"minHeight":"10%"},"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"left","verticalAlignment":"space-between"}} -->
		<div class="wp-block-group rsvp" style="min-height:100%">


			<!-- wp:group {"layout":{"type":"constrained","contentSize":"500px","justifyContent":"left"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph  -->
				<p class="ct-paragraph">Experience the fusion of imagination and expertise with Études Arch Summit, February 2025.</p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph  -->
				<p class="ct-paragraph">Lorem ipsum dolor sit amet consectetur adipisicing elit. Vero, sunt! Harum aspernatur accusamus animi optio. Deserunt voluptatem inventore, esse ad similique error ducimus eius quam ut. Minima omnis similique molestias.</p>
				<!-- /wp:paragraph -->

				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button -->
					<div class="wp-block-button">
						<a href="<?php echo site_url() . '/events'; ?>" class="wp-block-button__link wp-element-button">Reserve your spot</a>
					</div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->

	<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:50%">
		<!-- wp:image {"aspectRatio":"1/4","scale":"cover","sizeSlug":"large","linkDestination":"none","style":{"color":{"duotone":"var:preset|duotone|duotone-2"}},"className":"is-style-rounded"} -->
		<figure class="wp-block-image size-small is-style-rounded">
			<img src="<?php echo site_url() . '/wp-content/uploads/2025/11/pexels-lorentzworks-668137-scaled.jpg'; ?>" style="aspect-ratio:4/5;object-fit:cover; height: 500px;" />
		</figure>
		<!-- /wp:image -->
	</div>
</div>