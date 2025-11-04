<?php
/**
 * Single template
 *
 * @package Postali Child
 * @author Postali LLC
 */
get_header();?>

<section id="testimonial-single">

	<div id="content" class="container">
		
		<div class="main-content">
			<a href="/case-results/" title="Back to all testimonials" class="red-text">< All Testimonails</a>
			<?php if ( have_posts() ) : ?>
				<?php while ( have_posts() ) : the_post(); ?>  
        
					<?php the_content(); ?>

				<?php endwhile; ?>
			<?php endif; ?> 
				
		</div>

		<div class="sidebar">
			
			<?php get_sidebar(); ?>
		
		</div>

	</div>

</section>
	

<?php get_footer(); ?>