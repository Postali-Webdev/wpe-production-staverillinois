<?php
/**
 * Single template
 *
 * @package Postali Child
 * @author Postali LLC
 */

$blogDefault = get_field('default_blog_image', 'options');
get_header();?>

<section id="blog-single">

	<div id="content" class="container">
		
		<div class="main-content">
		
			<?php if ( have_posts() ) : ?>
				<?php while ( have_posts() ) : the_post(); ?>  
					
				<article>

					<p class="post-date"><?php echo get_the_date(); ?></p>  
					<h1><?php the_title(); ?></h1>

					<div>
						<p class="post-categories">Posted in:&nbsp;<span><?php the_category( ', ' ); ?></span></p>
					</div>

					<div class="article-single-featured-image">
						<?php if ( has_post_thumbnail() ) { ?> <!-- If featured image set, use that, if not use options page default -->
						<?php $featImg = wp_get_attachment_image_src( get_post_thumbnail_id($post->ID), 'full' );?>
							<img src="<?php echo $featImg[0]; ?>" class="featured-image"  />
						<?php } else { ?>
							<img src="<?php echo $blogDefault; ?>" class="featured-image"/>
						<?php } ?>
					</div>

					<?php the_content(); ?>

				</article>	
				
				<?php endwhile; ?>
			<?php endif; ?> 
				
		</div>

		<div class="sidebar">
		
			<?php get_sidebar(); ?>
		
		</div>

	</div>

</section>
	

<?php get_footer(); ?>