<?php
/**
 * Case Results Archive
 * @package Postali Child
 * @author Postali LLC
 */
$phone = get_field('illinois_main_phone', 'options');
$email = get_field('global_email', 'options');
get_header(); ?>

<section id="page-banner">
	<div class="banner" id="results-banner">
		<div class="container">
			<div class="site-name"><?php echo get_bloginfo( 'name' ); ?></div>
			<h1>Case Results</h1>
			<p class="banner_text">Contact Us Today for a Free Consultation</p>
		</div>
	</div>
</section>

<?php get_template_part('block', 'red-contact');?>

<section id="results-top">
	<div class="container">
		<?php the_field('case_results_description' , 'options'); ?>
	</div>
</section>

<section id="results" class="interior">

	<div id="content" class="container">
		
			<div class="main-content">
			
				<?php while ( have_posts() ) : the_post(); ?>
					<article>

						<div class="result-title grey-box">
							<p><span class="blue-text"><?php the_field('settlement_amount'); ?></span>&nbsp;-&nbsp;<?php the_title(); ?></p>
						</div>
						
                        <?php the_content(); ?>
                        
						<p class="results-disclaimer"><?php the_field('case_results_disclaimer', 'options'); ?></p>

					</article>

				<?php endwhile; ?>

				<?php the_posts_pagination(); ?>

			</div>

			<div class="sidebar">
			
				<?php get_sidebar(); ?>
			
			</div>

        </div>
        
</section>
	
<?php get_footer(); ?>