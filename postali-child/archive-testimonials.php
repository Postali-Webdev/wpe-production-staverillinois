<?php
/**
 * Law Testimonials Archive
 * @package Postali Child
 * @author Postali LLC
 */
get_header(); ?>

<section id="page-banner">
	<div class="banner" id="testimonial-banner">
		<div class="container">
			<div class="site-name"><?php echo get_bloginfo( 'name' ); ?></div>
			<h1>Testimonials</h1>
			<p class="banner_text">Contact Us Today for a Free Consultation</p>
		</div>
	</div>
</section>

<?php get_template_part('block', 'red-contact');?>

<section id="testimonial-top">
	<div class="container">
		<?php the_field('testimonial_description' , 'options'); ?>
	</div>
</section>

<section id="testimonials" class="interior">

	<div id="content" class="container">
		
			<div class="main-content"  itemtype="http://schema.org/Review" itemscope="" itemprop="review">
			
				<?php while ( have_posts() ) : the_post(); ?>
					<article>

						
							<?php if( get_field('google_review') ): ?>

								<div class="rating" itemtype="http://schema.org/Rating" itemscope="" itemprop="reviewRating">	
									<img src="/wp-content/uploads/2019/04/google-reviews-logo.png" alt="Google Review" class="rating_google-logo" />
									<?php if( get_field('star_numeric') == '1' ): ?>
										<img src="/wp-content/uploads/2019/04/1-star-icon.png" alt="1 Star Review" class="google-schema_stars" />
										<span itemprop="ratingValue">1</span>
									<?php elseif( get_field('star_numeric') == '2'): ?>
										<img src="/wp-content/uploads/2019/04/2-star-icon.png" alt="2 Stars Review" class="google-schema_star" />
										<span itemprop="ratingValue">2</span>
									<?php elseif( get_field('star_numeric') == '3'): ?>
										<img src="/wp-content/uploads/2019/04/3-star-icon.png" alt="3 Stars Review" class="google-schema_stars" />
										<span itemprop="ratingValue">3</span>
									<?php elseif( get_field('star_numeric') == '4'): ?>
										<img src="/wp-content/uploads/2019/04/4-star-icon.png" alt="4 Stars Review" class="google-schema_stars" />
										<span itemprop="ratingValue">4</span>
									<?php elseif( get_field('star_numeric') == '5'): ?>
										<img src="/wp-content/uploads/2019/04/5-star-icon.png" alt="5 Stars Review" class="google-schema_stars" />
										<span itemprop="ratingValue">5</span>
									<?php endif; ?>

								</div>
									
							<?php endif; ?>
						

						<?php the_content(); ?>
						<p class="testimonial-name" itemtype="http://schema.org/Person" itemprop="author" itemscope=""><?php the_field('name'); ?></p>

					</article>

					<div itemprop="itemReviewed" itemtype="https://schema.org/Organization" itemscope="">
						<meta itemprop="name" content="Staver Accident Injury Lawyers, P.C.">
					</div>

				<?php endwhile; ?>

				<?php the_posts_pagination(); ?>

			</div>

			<div class="sidebar">
			
				<?php get_sidebar(); ?>
			
			</div>

		</div>

</section>
	
<?php get_footer(); ?>