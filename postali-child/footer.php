<?php
/**
 * Theme footer
 *
 * @package Postali Child
 * @author Postali LLC
**/
$footerDesc = get_field('footer_description', 'options');
$disclaimer = get_field('disclaimer', 'options');
// Contact Block
$cbc = get_field('contact_block_content', 'options');
// Illinois Main
$imp = get_field('illinois_main_phone', 'options');
$ima = get_field('illinois_main_address', 'options');
$email = get_field('global_email', 'options');
// Springfield
$sp = get_field('springfield_phone', 'options');
$sa = get_field('springfield_address', 'options');
?>
<?php if ( is_page_template( 'page-contact.php' ) ) { ?><!-- Don't display this on page-contact.php -->
<?php } else { ?>
	<div class="contact-block">
		<div class="container">
			<div class="contact-block_content">
				<div class="contact-block_left">
					<?php echo $cbc; ?>
					<?php if ( is_tree ( 127 ) ): ?> <!-- Springfield Location -->
						<p class="contact-block_phone"><span>P:</span>&nbsp;<a href="tel:<?php echo $sp; ?>" title="Call Staver Accident Injury Lawyers, P.C."><?php echo $sp; ?></a></p>
						<p class="contact-block_email"><span>E:</span>&nbsp;<a href="mailto:<?php echo $email; ?>" title="Email Staver Accident Injury Lawyers, P.C."><?php echo $email; ?></a></p>
						<a href="/springfield-office/contact/" class="contact-block_contact">Or fill out our online form</a>
					<?php else: ?> <!-- Illinois Location -->
						<p class="contact-block_phone"><span>P:</span>&nbsp;<a href="tel:<?php echo $imp; ?>" title="Call Staver Accident Injury Lawyers, P.C."><?php echo $imp; ?></a></p>
						<p class="contact-block_email"><span>E:</span>&nbsp;<a href="mailto:<?php echo $email; ?>" title="Email Staver Accident Injury Lawyers, P.C."><?php echo $email; ?></a></p>
						<a href="/contact/" class="contact-block_contact">Or fill out our online form</a>
					<?php endif; ?>
					
				</div>
				<div class="contact-block_right">
					<?php echo do_shortcode( '[gravityform id="1" title="false" description="false"]' ); ?>
				</div>
			</div>
		</div>
	</div>
<?php } ?>

<footer>

	<div id="footer-main">
		<div class="container">
			<div id="footer-main_logo">
				<?php the_custom_logo(); ?>
			</div>
			<div id="footer-main_bottom">
				<div id="footer-main_left">
					<div id="footer-main_contact">
						
						<?php if ( is_tree ( 127 ) ): ?> <!-- Springfield Location -->
							<span class="footer-text_red footer-text_contact">Contact</span>
							<span class="footer-text_phone">P&nbsp;<a href="tel:<?php echo $sp; ?>" title="Call Staver Accident Injury Lawyers, P.C."><?php echo $sp; ?></a></span>
							<span class="footer-text_email">E&nbsp;<a href="mailto:<?php echo $email; ?>" title="Email Staver Accident Injury Lawyers, P.C."><?php echo $email; ?></a></span>	
							<span class="footer-text_red  footer-text_address_title">Address</span>
							<div class="footer-text_address"><?php echo $sa; ?></div>
						<?php else: ?> <!-- Illinois Location -->
							<span class="footer-text_red footer-text_contact">Contact</span>
							<span class="footer-text_phone">P&nbsp;<a href="tel:<?php echo $imp; ?>" title="Call Staver Accident Injury Lawyers, P.C."><?php echo $imp; ?></a></span>
							<span class="footer-text_email">E&nbsp;<a href="mailto:<?php echo $email; ?>" title="Email Staver Accident Injury Lawyers, P.C."><?php echo $email; ?></a></span>
						<?php endif; ?>
						
					</div>
				</div>
				<div id="footer-main_center">
					<span class="footer-text_red">About Us</span>
					<div><?php echo $footerDesc; ?></div>
				</div>
				<div id="footer-main_right">
					<div id="footer-main_navigation">
						<span class="footer-text_red">Navigation</span>
                        <nav role="navigation">
						<?php
							$args = array(
								'container'      => false,
								'theme_location' => 'footer-nav',
							);
							wp_nav_menu( $args );
						?>
                        </nav>
					</div>
					<div id="footer-main_offices">
						<span class="footer-text_red">Offices</span>
                        <nav role="navigation">
						<?php
							$args = array(
								'container'      => false,
								'theme_location' => 'offices-nav',
							);
							wp_nav_menu( $args );
						?>
                        </nav>
					</div>
				</div>
			</div>
		</div>		
	</div>

	<div id="footer-bottom">
		<div class="container">
			<div id="footer-bottom_disclaimer">
				<p><?php echo $disclaimer; ?></p> 
                <?php if(is_page(7)) { ?>
                <a href="https://www.postali.com" title="Site design and development by Postali" target="blank"><img src="https://www.postali.com/wp-content/themes/postali-site/img/postali-tag-reversed.png" alt="Postali | Results Driven Marketing" style="display:block; max-width:250px; margin:30px 0 0;"></a>
                <?php } ?>
            </div>
		</div>
	</div>
</footer>

</div> <!-- #main-content-wrapper -->

<script type="text/javascript" src="//cdn.callrail.com/companies/553455909/a89ac4486323002e32f2/12/swap.js"></script> 

<!-- nGage Live Chat -->
<script>(function(ng,a,g,e,l,i,ve){l = a.createElement(g),l.async=1,l.src=ng+e;var c=a.getElementsByTagName(g)[0];c.parentNode.insertBefore(l,c);var i=a.createElement('div');var ve='style';i.id='nGageLH',i[ve].position='fixed',i[ve].right='0px',i[ve].bottom='0px',i[ve].zIndex='5000',a.body&&a.body.appendChild(i);}('https://messenger.ngageics.com/ilnksrvr.aspx?websiteid=',document,'script','52-199-114-3-21-101-72-190'));</script>
<!-- End nGage Live Chat -->

<!-- Crazy Egg -->
<script type="text/javascript" src="//script.crazyegg.com/pages/scripts/0129/3257.js" async="async" ></script>
<!-- End Crazy Egg -->
 
<?php wp_footer(); ?>
</body>
</html>


