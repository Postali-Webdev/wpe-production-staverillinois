<?php
/**
 * Template Name: Blog
 * 
 * @package Postali Child
 * @author Postali LLC
 */
// ACF Variables
$phone = get_field('illinois_main_phone', 'options');
$email = get_field('global_email', 'options');

get_header(); ?>

<section id="page-banner">
	<div class="banner" id="blog-banner">
		<div class="container">
			<div class="site-name"><?php echo get_bloginfo( 'name' ); ?></div>
			<h1>Legal Blog</h1>
			<p class="banner_text">Contact Us Today for a Free Consultation</p>
		</div>
	</div>
</section>

<?php get_template_part('block', 'red-contact');?>

<section id="blog-top">
	<div class="container">
		<?php the_field('blog_description' , 'options'); ?>
	</div>
</section>

<section id="blog-feed">
	<div id="content" class="container">
	
		<div class="main-content">
		
			<?php while( have_posts() ) : the_post(); ?>
				
				<article class="single-blog-article">
					
					<div class="blog-feed-article-content">
						<p class="post-date"><?php echo get_the_date(); ?></p>
						<div class="grey-box">
							<a href="<?php the_permalink();?>" title="View the blog post"><h2><?php the_title(); ?></h2></a>
						</div>
						
						<div>
							<p class="post-categories">Posted in:&nbsp;<span><?php the_category( ', ' ); ?></span></p>
						</div>
						<div class="blog-feed-article-excerpt"><?php the_excerpt(); ?></div>
						<a href="<?php the_permalink();?>" class="btn btn-blog" title="Read More about this blog post">Read Blog</a>
					</div>

				</article>
				
			<?php endwhile; wp_reset_postdata(); ?>

			<?php the_posts_pagination(); ?>

		</div>

		<div class="sidebar">
		
			<?php get_sidebar(); ?>
		
		</div>

	</div>
</section>

<?php get_footer(); ?>
