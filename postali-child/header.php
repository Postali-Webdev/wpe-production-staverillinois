<?php
/**
 * Theme header.
 *
 * @package Postali Child
 * @author Postali LLC
**/
// ACF Variable Functions to reduce db Queries
$nfl = get_field('no_fee_link', 'options');
$ims = get_field('illinois_main_schema', 'options');
$ss = get_field('springfield_schema', 'options');
?><!DOCTYPE html>
<html class="no-js" <?php language_attributes(); ?>>
<head>

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-TT84T6R');</script>
<!-- End Google Tag Manager -->

<!-- Add JSON Schema here -->
<?php 
// Global Schema
$global_schema = get_field('global_schema', 'options');
if ( !empty($global_schema) ) :
	echo '<script type="application/ld+json">' . $global_schema . '</script>';
endif;

// Single Page Schema
$single_schema = get_field('single_schema');
if ( !empty($single_schema) ) :
	echo '<script type="application/ld+json">' . $single_schema . '</script>';
endif; ?>

<link rel="preconnect" href="https://server.ngagelive.com">
<link rel="preconnect" href="https://messenger.ngageics.com">
<link rel="preconnect" href="https://scripting.ngagelive.com">

<?php if(is_page('7')) { ?>
<?php $GLOBALS['backgroundImg'] = wp_get_attachment_image_src( get_post_thumbnail_id($post->ID), 'full' ); ?>
<link rel="preload" as="image" href="<?php echo $GLOBALS['backgroundImg'][0]; ?>.webp" fetchpriority="high">
<link rel="preload" as="image" href="/wp-content/uploads/2023/02/jared-homepage-cirlce.png.webp" fetchpriority="high">
<?php } ?>


<meta http-equiv="Content-Type" content="text/html; charset=<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php wp_title( '|', true, 'right' ); ?></title>
<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<!-- Google Tag Manager (noscript) -->
	<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TT84T6R"
	height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
	<!-- End Google Tag Manager (noscript) -->


	<header>
		<div id="header-top" class="container">
			<div id="header-top_left">
				<?php the_custom_logo(); ?>
			</div>
			
			<div id="header-top_right">
				<div id="header-top_zero">
					<a href="<?php echo $nfl; ?>" class="zero-fees">$0.00 Consultation - Available 24/7</a>
				</div>
				<div id="header-top_mobile">
					<div id="menu-icon" class="toggle-nav">
						<span class="line line-1"></span>
						<span class="line line-2"></span>
						<span class="line line-3"></span>
					</div>
				</div>
				<div id="header-top_menu">
                    <nav role="navigation">
					<?php if ( is_tree ( 127 ) ): ?> <!-- Springfield Location -->
						<?php
							$args = array(
								'container' => false,
								'theme_location' => 'springfield-nav'
							);
							wp_nav_menu( $args );
						?>						
					<?php else: ?> <!-- Illinois Location -->
						<?php
							$args = array(
								'container' => false,
								'theme_location' => 'illinois-nav'
							);
							wp_nav_menu( $args );
						?>
					<?php endif ?>
                    </nav>
					<a href="<?php echo $nfl; ?>" class="zero-fees">$0.00 Consultation - Available 24/7</a>
				</div>
			</div>
		</div>
	</header>
						
	<div id="main-content-wrapper">