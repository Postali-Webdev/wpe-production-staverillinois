<?php
/**
 * Law Practice Category Interior Page 
 * Template Name: Practice Area - Child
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
            <?php the_field('grey_section'); ?>
        </div>
    </div>
</section>

<section id="child-top">
	<div class="container">
		<div id="child-top-content">
			<div id="child-top_left" class="sidebar">
				<?php get_sidebar(); ?>
			</div>
			<div id="child-top_right">
				<?php the_field('right_section'); ?>
			</div>
		</div>
	</div>
</section>

<section id="child-middle">
	<div class="small-container">
		<?php the_field('top_section'); ?>
	</div>
</section>

<section id="awards">
    <?php get_template_part('block', 'awards');?>
</section>
			
<section id="child-bottom">
	<div class="small-container">
		<?php the_field('bottom_section'); ?>
	</div>
</section>
	
<?php get_footer(); ?>