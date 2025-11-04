<?php
/**
 * Contact Template
 * Template Name: Contact
 *
 * @package Postali Child
 * @author Postali LLC
 */
$phone = get_field('phone');
$email = get_field('email');
$add = get_field('address');
$map = get_field('map_link');
get_header(); ?>

<section id="page-banner">
	<?php get_template_part('block', 'banner');?>
</section>

<section id="contact" class="interior">
	<div class="container">
		<div id="contact_cta">
			<h2><?php the_field('cta'); ?></h2>
		</div>
		<div class="two-columns">
			<div class="two-columns_left">
				<?php if ( have_posts() ) : ?>
					<?php while ( have_posts() ) : the_post(); ?>    
						<?php the_content(); ?>
					<?php endwhile; ?>
				<?php endif; ?> 
				<div id="contact_info">
					<div>
						<p class="red-text">Contact</p>
						<p class="contact_phone"><span class="red-text">P:</span>&nbsp;<a href="tel:<?php echo $phone; ?>" title="Call Staver Accident Injury Lawyers, P.C."><?php echo $phone; ?></a></p>
						<p class="contact_email"><span class="red-text">E:</span>&nbsp;<a href="mailto:<?php echo $email; ?>" title="Email Staver Accident Injury Lawyers, P.C."><?php echo $email; ?></a></p>

						<p class="red-text" id="contact_address">Address</p>
						<?php echo $add; ?>

						<a href="<?php echo $map; ?>" class="btn btn-black" target="_blank">View Map</a>

						<!-- <?php if( get_field('office_locations') ): ?>
							<div class="clearfix"></div>
							<a href="#office-listings" title="View More Office Locations" id="more-locations">View More Office Locations</a>
						<?php endif; ?> -->
					</div>

				</div>
			</div>
			<div class="two-columns_right">
				<?php echo do_shortcode('[gravityform id="1" title="false" description="false"]'); ?>
			</div>
		</div>

		<?php if( have_rows('office_locations') ): ?>

		<div id="office-listings">

			<?php while( have_rows('office_locations') ): the_row(); 

				// vars
				$title = get_sub_field('office_title');
				$phone = get_sub_field('phone');
				$email = get_sub_field('office_email');
				$address = get_sub_field('address');
				$map = get_sub_field('map_link');
				$page = get_sub_field('page_link');

				?>

				<div class="single-office-listing">
					<div class="single-office-listing_title">
						<h3><?php echo $title; ?></h3>
					</div>
					<div class="single-office-listing_left">
						
						<p class="red-text">Contact</p>
						<p class="contact_phone"><span class="red-text">P:</span>&nbsp;<a href="tel:<?php echo $phone; ?>" title="Call Staver Accident Injury Lawyers, P.C."><?php echo $phone; ?></a></p>
						<p class="contact_email"><span class="red-text">E:</span>&nbsp;<a href="mailto:<?php echo $email; ?>" title="Email Staver Accident Injury Lawyers, P.C."><?php echo $email; ?></a></p>
					</div>
					<div class="single-office-listing_center">
						<p class="red-text">Address</p>
						<?php echo $address; ?>
						<a href="<?php echo $map; ?>" target="_blank">View Map</a>
					</div>
					<div class="single-office-listing_right">
						<a href="<?php echo $page; ?>" class="btn">Contact Office</a>
						<p>By Appointment Only</p>
					</div>
					

				</div>

			<?php endwhile; ?>

			</div>

		<?php endif; ?>

	</div>
</section>

<?php get_footer(); ?>
