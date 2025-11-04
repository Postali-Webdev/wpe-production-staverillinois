<?php
/**
 * Single template
 *
 * @package Postali Child
 * @author Postali LLC
 */
$phone = get_field('illinois_main_phone', 'options');
$email = get_field('global_email', 'options');
get_header();?>

<section id="attorney-banner" style="background-image:url('<?php the_field('banner_background'); ?>'">
	<div id="attorney-banner_container">
		<div id="attorney-banner_left">
			<div class="site-name"><?php echo get_bloginfo( 'name' ); ?></div>
			<h1><?php the_field('h1'); ?></h1>
			<div id="attorney-banner_content">
				<?php the_field('banner_content'); ?>
			</div>
		</div>
		<div id="attorney-banner_right">
			<div id="attorney-banner_quote">



				<?php 
				
				if( !get_field('add_banner_award' ) ) :
					the_field('banner_quote'); ?>

				<?php else : $bio_award = get_field('attorney_banner_award');  $bio_award_img = $bio_award['award_image']; ?>
					<div class="award-wrapper">
						<img src="<?php echo $bio_award_img['url']; ?>" alt="<?php echo $bio_award_img['alt']; ?>">
						<p><?php echo $bio_award['award_copy']; ?></p>
					</div>
				
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<?php get_template_part('block', 'red-contact');?>

<section id="attorney-profile">

	<div id="content" class="container">
			
			<div id="attorney-profile_left">
				<div id="attorney-profile_bio">
					<?php the_field('bio'); ?>
				</div>
			</div>
				
			<div id="attorney-profile_right">
				<?php if( get_field('notable_settlements') ): ?>
					<h3>Notable Settlements</h3>
					<?php the_field('notable_settlements'); ?>
				<?php endif; ?>
				<?php if( get_field('bar_admissions') ): ?>
					<h3>Bar Admissions</h3>
					<?php the_field('bar_admissions'); ?>
				<?php endif; ?>
				<?php if( get_field('education') ): ?>
					<h3>Education</h3>
					<?php the_field('education'); ?>
				<?php endif; ?>
			</div>
	</div>

</section>


<?php if( have_rows('awards') ): ?>

	<section id="awards">

		<div id="awards-description" class="container">
			<?php the_field('awards_intro'); ?>
		</div>
		
		<div id="awards-repeater" class="awards-container">

			<?php while ( have_rows('awards') ) : the_row(); ?>   

				<div class="award-box">
					<?php $image = get_sub_field('award_badge'); if( !empty($image) ): ?>
							<img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>" />
					<?php endif; ?>
					<h5><?php the_sub_field('award_title'); ?></h5>
					<p><?php the_sub_field('award_description'); ?></p>
					
				</div>

			<?php endwhile; ?>

		</div>
		
	</section>

<?php endif; ?>



<section id="attorney-accordion-title">
	<div class="container">
		<p class="more-about-attorney">More about <?php the_field('h1'); ?></p>
	</div>
</section>
	
<section id="attorney-accordions">
	<div class="container">
		
			<?php if( have_rows('accordions') ): ?>

				<div class="accordions">

					<?php while( have_rows('accordions') ): the_row(); 

						// vars
						$title = get_sub_field('title');
						$content = get_sub_field('content');

						?>

							<div class="accordions_title"><h3><?php echo $title; ?></h3><span></span></div>
							<div class="accordions_content">
								<?php echo $content; ?>
							</div>

					<?php endwhile; ?>
				</div>
				
			<?php endif; ?>

	</div>
</section>

<?php get_footer(); ?>