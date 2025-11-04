<?php
/**
 * Law Practice Category Page 
 * Template Name: Practice Area - Parent
 * @package Postali Child
 * @author Postali LLC
 */
$phone = get_field('illinois_main_phone', 'options');
$email = get_field('global_email', 'options');
get_header(); ?>

<section id="page-banner">
	<?php get_template_part('block', 'banner');?>
</section>

<?php get_template_part('block', 'red-contact');?>

<section id="grey-top">
    <div class="container">
        <div id="grey-top_content">
            <?php the_field('grey_section_top'); ?>
        </div>
    </div>
</section>

<section id="parent-top">
	<div class="container">
		<div id="parent-top_content">
			<div id="parent-top_left">
				<?php the_field('grey_section_left'); ?>
			</div>
			<div id="parent-top_right">
				<?php get_template_part('block', 'google-schema');?>		
			</div>
		</div>
	</div>
</section>

<?php if( get_field('interior_page_navigation_selector') ): ?><!-- Hide navigation if not checked on backend -->
	<section id="interior-page-navigation">
		<h2><?php the_field('interior_page_navigation_heading'); ?></h2>
		<?php if( have_rows('interior_page_navigation') ): ?>

			<div  id="interior-page-navigation_links">

			<?php while( have_rows('interior_page_navigation') ): the_row(); 

				// vars
				$link = get_sub_field('child_page_link');
				if( $link ): 
				$link_url = $link['url'];
				$link_title = $link['title'];
				$link_target = $link['target'] ? $link['target'] : '_self';

				?>

					<a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>" title="<?php echo esc_html($link_title); ?>"><?php echo esc_html($link_title); ?></a>

				<?php endif; ?>
			<?php endwhile; ?>

			</div>

		<?php endif; ?>
	</section>
<?php endif; ?>


<section id="fp-results">
    <?php get_template_part('block', 'results');?>
</section>

<section id="parent-middle">
	<div class="small-container">
		<?php the_field('white_section'); ?>
	</div>
</section>

<section id="parent-right">
	<div class="container" id="content-right">
		<div class="sidebar">
			<span class="red-text red-flyout-left">$0.00 Consultation - Available 24/7</span>
			<h3>Contact Staver Accident Injury Lawyers, P.C.</h3>
			<p class="contact_phone"><span class="red-text">P:</span>&nbsp;<a href="tel:<?php echo $phone; ?>" title="Call Staver Accident Injury Lawyers, P.C."><?php echo $phone; ?></a></p>
			<p class="contact_email"><span class="red-text">E:</span>&nbsp;<a href="mailto:<?php echo $email; ?>" title="Email Staver Accident Injury Lawyers, P.C."><?php echo $email; ?></a></p>
			<?php echo do_shortcode( '[gravityform id="1" title="false" description="false"]' ); ?>
		</div>
		<div class="main-content">
			<?php the_field('grey_section_right'); ?>
		</div>
	</div>
</section>

<section id="awards">
    <?php get_template_part('block', 'awards');?>
</section>

<?php if( have_rows('additional_content') ): ?>
	<section id="parent-additional-content">
		<?php while( have_rows('additional_content') ): the_row(); 

			// vars
			$bg_color = get_sub_field('background_color');
			$content = get_sub_field('content');

			?>

			<?php if( $bg_color == 'white'): ?>
				<section class="parent-additional-content_white">
			<?php elseif( $bg_color == 'grey'): ?>
				<section class="parent-additional-content_grey">
			<?php endif; ?>
				<div class="container">
					<?php echo $content; ?>
				</div>

			</section>

		<?php endwhile; ?>
	</section>
<?php endif; ?>
	
<?php get_footer(); ?>