<?php
/**
 * Single template
 *
 * @package Postali Child
 * @author Postali LLC
 */
$phone = get_field('illinois_main_phone', 'options');
$email = get_field('global_email', 'options');
get_header(); ?>

<section  id="page-banner">
	<div class="banner" id="error-banner">
		<div class="container">
			<div class="site-name"><?php echo get_bloginfo( 'name' ); ?></div>
		</div>
	</div>
</section>

<?php get_template_part('block', 'red-contact');?>

<section id="testimonial-single">

	<div id="content" class="container">
		
		<div class="main-content">
			<a href="/testimonials/" title="Back to all testimonials" class="red-text">< All Testimonails</a>
			<?php if ( have_posts() ) : ?>
				<?php while ( have_posts() ) : the_post(); ?>  
        
					<?php the_content(); ?>

				<?php endwhile; ?>
			<?php endif; ?> 
				
		</div>

		<div class="sidebar">
			<span class="red-text red-flyout-right">$0.00 Consultation - Available 24/7</span>
			<h3>Contact Staver Accident Injury Lawyers, P.C.</h3>
			<p class="contact_phone"><span class="red-text">P:</span>&nbsp;<a href="tel:<?php echo $phone; ?>" title="Call Staver Accident Injury Lawyers, P.C."><?php echo $phone; ?></a></p>
			<p class="contact_email"><span class="red-text">E:</span>&nbsp;<a href="mailto:<?php echo $email; ?>" title="Email Staver Accident Injury Lawyers, P.C."><?php echo $email; ?></a></p>
			<?php echo do_shortcode( '[gravityform id="1" title="false" description="false"]' ); ?>
		</div>

	</div>

</section>
	

<?php get_footer(); ?>