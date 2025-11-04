<?php
/**
 * About Template
 * Template Name: About
 *
 * @package Postali Child
 * @author Postali LLC
**/
get_header(); ?>

<section id="page-banner">
	<?php get_template_part('block', 'banner');?>
</section>

<?php get_template_part('block', 'red-contact');?>

<section id="about-top">
    <div class="container">
        <div id="about-top_content">
            <?php the_field('grey_section'); ?>
        </div>
    </div>
</section>

<section id="our-attorneys">
	<div class="container">
        <?php the_field('meet_our_attorneys'); ?>
        <p class="big-text red-text">Learn more about our attorneys</p>
        <?php get_template_part('block', 'attorneys');?>
    </div>
</section>

<section id="google-review-block">
    <?php get_template_part('block', 'reviews');?>
</section>

<section id="about-pa">
    <div class="container">
        <div id="about-pa-content">
            <div id="about-pa-content_left" class="sidebar">
                <?php the_field('our_practice_areas'); ?>
            </div>
            <div id="about-pa-content_right"><img src="<?php the_field('our_practice_areas_image'); ?>" title="Staver Car Accident Injury Lawyers"></div>
        </div>
    </div>
</section>

<section id="awards">
    <?php get_template_part('block', 'awards');?>
</section>

<section id="apart">
    <div class="container">
        <div id="apart-title">
            <h3>What Sets Us Apart</h3>
            <img src="/wp-content/uploads/2019/04/about-the-firm-staver-logo-icon.png" alt="Staver Logo">
        </div>
        <div id="apart-repeater">
            <?php if( have_rows('what_sets_us_apart') ): ?>

                <?php while( have_rows('what_sets_us_apart') ): the_row(); ?>
                
                    <div class="apart-step">
                        <?php the_sub_field('content'); ?>
                    </div>

                <?php endwhile; ?>

            <?php endif; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>