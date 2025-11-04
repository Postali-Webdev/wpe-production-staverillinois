<?php
/**
 * Sitemap
 * Template Name: Sitemap
 * @package Postali Child
 * @author Postali LLC
 */
get_header(); ?>
<section id="page-banner">
	<?php get_template_part('block', 'banner');?>
</section>

<section id="sitemap" class="interior">
	<?php if (have_posts()) : 
		while (have_posts()) : the_post(); ?>
            <div class="container column-50-50">
                <div class="column1">
					<h2>Pages</h2> 
					<ul>
						<?php wp_list_pages("title_li=" ); ?>
					</ul> 
				</div>
				<div class="column2">
					<h2>Blog Posts</h2> 
					<ul>
						<?php wp_get_archives('type=postbypost'); ?>
					</ul>
				</div>
			</div>
		<?php endwhile; ?>
	<?php endif; ?>
</section>
<?php get_footer(); ?>			