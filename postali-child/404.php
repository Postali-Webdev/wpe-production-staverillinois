<?php
/**
 * 404 Page Not Found.
 *
 * @package Postali Child
 * @author Postali LLC
**/
$phone = get_field('illinois_main_phone', 'options');
$email = get_field('global_email', 'options');
get_header(); ?>

<section  id="page-banner">
	<div class="banner" id="error-banner">
		<div class="container">
			<div class="site-name"><?php echo get_bloginfo( 'name' ); ?></div>
			<h1>404 - Page Does Not Exist</h1>
		</div>
	</div>
</section>

<?php get_template_part('block', 'red-contact');?>

<section id="404">
	<div class="container">

		<h1 class="post-title"><?php esc_html_e( 'Page Not Found', 'postali-child' ) ?></h1>
		<p><?php esc_html_e( 'We apologize but the page you\'re looking for could not be found.', 'postali' ); ?></p>
		<a class="link-404" href="/">Let's Get You Back on Track!</a>
		<!-- TODO: Do we need this? Leaving it commented out for now -->
		<?php get_search_form(); ?>
	
	</div>
</section><!-- #content -->

<?php get_footer();
