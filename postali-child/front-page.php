<?php
/**
 * @package Postali Child
 * @author Postali LLC
**/

$phone = get_field('illinois_main_phone', 'options');
$email = get_field('global_email', 'options');
get_header();?>


<section id="fp-banner">
    <div id="fp-banner_left">
        <div class="fp-banner-content">
            <h1><?php the_field('h1'); ?></h1>
            <?php the_field('banner_left'); ?>
        </div>
        <section id="red-contact">
            <a href="tel:<?php echo $phone; ?>" class="red-contact_phone" title="Call Staver Accident Injury Lawyers, P.C."><?php echo $phone; ?></a>
            <a href="mailto:<?php echo $email; ?>" class="red-contact_email" title="Email Staver Accident Injury Lawyers, P.C.">Email</a>
            <a href="javascript:StartNgageChat();" class="red-contact_chat" title="Chat with Staver Accident Injury Lawyers, P.C.">Online Chat</a>
        </section>

        <section id="red-contact-mobile">
            <a href="tel:<?php echo $phone; ?>" class="red-contact_phone" title="Call Staver Accident Injury Lawyers, P.C.">Call</a>
            <a href="mailto:<?php echo $email; ?>" class="red-contact_email" title="Email Staver Accident Injury Lawyers, P.C.">Email</a>
            <a href="javascript:StartNgageChat();" class="red-contact_chat" title="Chat with Staver Accident Injury Lawyers, P.C.">Chat</a>
        </section>
    </div>
    <div id="fp-banner_right">
        <?php the_field('banner_right'); ?>
    </div>
</section>

<section id="fp-grey-section">
    <div class="container" id="fp-grey-section_content">
        <?php the_field('grey_section'); ?>
    </div>
</section>

<section id="fp-attorneys">
    <div class="container">
        <h4>Available 24/7 & <span class="red-text">$0.00</span> in Legal Fees Unless You Recover Compensation</h4>
        <p class="red-text">Meet Our Legal Team</p>
    </div>
    <?php get_template_part('block', 'attorneys');?>
    <div class="container">
        <a href="/about/" title="Learn More About the Firm" id="fp-about-link"><span>Learn More About the Firm</span></a>
    </div>
</section>

<section id="sl-awards">
    <div class="container">
    <div class="column-full super-lawyers-block">
            <?php 
            $super_lawyers_block = get_field('super_lawyers_block');
            $left_column = $super_lawyers_block['super_lawyers_left_column']; ?>
            <div class="left-col">
                <img src="<?php echo $left_column['background_image']['url']; ?>" alt="<?php echo $left_column['background_image']['alt']; ?>" class="background-img">
                <div class="left-award">
                    <div class="orange-dot"></div>
                    <div class="white-line"></div>
                    <img src="<?php echo $left_column['award_1']['url']; ?>" alt="<?php echo $left_column['award_1']['url']; ?>">
                </div>
                <div class="right-award">
                    <div class="orange-dot"></div>
                    <div class="white-line"></div>
                    <img src="<?php echo $left_column['award_2']['url']; ?>" alt="<?php echo $left_column['award_2']['url']; ?>">
                </div>
            </div>

            <?php $right_column = $super_lawyers_block['super_lawyers_right_column']; ?>
            <div class="right-col">
                <div class="top-copy">
                    <p class="title"><?php echo $right_column['title']; ?></p>
                    <?php echo $right_column['title_copy']; ?>
                </div>
                <?php echo $right_column['italic_copy']; ?>
            </div>
        </div>
    </div>
</section>

<section id="fp-benefits">
    <div class="container" id="fp-benefits_content">
        <div id="fp-benefits_left">
            <?php $image = get_field('benefits_image'); if( !empty($image) ): ?>
                <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>" />
            <?php endif; ?>
        </div>
        <div id="fp-benefits_right">
            <?php the_field('benefits'); ?>
        </div>
    </div>
</section>

<section id="fp-blue">
    <div class="container">
        <div id="fp-blue_content">
            <?php the_field('blue_section'); ?>
        </div>
    </div>
</section>

<section id="google-review-block">
    <?php get_template_part('block', 'reviews');?>
</section>

<section id="fp-tabs">
    <ul class="tab-selectors">
        <li id="fp-tabs_accidents"><a href="#tab-accidents" title="Accidents Practice Areas Tab Selector">Accidents</a></li>
        <li id="fp-tabs_injuries"><a href="#tab-injuries"  title="Injuries Practice Areas Tab Selector">Injuries</a></li>
    </ul>
    <div class="tab-content-container">
        <div class="tab-content" id="tab-accidents">
            <?php if( have_rows('accidents') ): ?>
                <div class="container">
                    <h3 class="big-text">Our Injury Lawyers Handle Cases In:</h3>
                </div>
                <div class="fp-practice-areas container">
                   
                    <?php while( have_rows('accidents') ): the_row(); 
                        // vars
                        $title = get_sub_field('title');
                        $link = get_sub_field('link');
                        ?>

                        <?php if( $link ): ?>
                            <a href="<?php echo $link; ?>" title="View More <?php echo $title; ?>">
                                <p><?php echo $title; ?></p>
                            </a>
                        <?php else: ?>
                            <div>
                                <p><?php echo $title; ?></p>
                            </div>
                        <?php endif; ?>

                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="tab-content" id="tab-injuries">
            <?php if( have_rows('injuries') ): ?>
                <div class="container">
                    <h3 class="big-text">Our Injury Lawyers Handle Cases In:</h3>
                </div>
                <div class="fp-practice-areas container">
                    <?php while( have_rows('injuries') ): the_row(); 
                        // vars
                        $title = get_sub_field('title');
                        $link = get_sub_field('link');
                        ?>

                        <?php if( $link ): ?>
                            <a href="<?php echo $link; ?>" title="View More <?php echo $title; ?>">
                                <p><?php echo $title; ?></p>
                            </a>
                        <?php else: ?>
                            <div>
                                <p><?php echo $title; ?></p>
                            </div>
                        <?php endif; ?>
                        
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section id="fp-hurt">
    <div class="container">
        <div id="fp-hurt_top">
            <?php the_field('how_were_you_hurt'); ?>
        </div>
        <div id="content-left">

            <div class="main-content">
                <?php if( have_rows('how_were_you_hurt_repeater') ): ?>
                    <div class="fp-more-practice-areas">
                        <?php while( have_rows('how_were_you_hurt_repeater') ): the_row(); 
                            // vars
                            $content = get_sub_field('content');
                            ?>

                            <div>
                                <?php echo $content; ?>
                            </div>

                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="sidebar">
                <span class="red-text red-flyout-right">$0.00 Consultation - Available 24/7</span>
                <h3>Contact Staver Accident Injury Lawyers, P.C.</h3>
                <p class="contact_phone"><span class="red-text">P:</span>&nbsp;<a href="tel:<?php echo $phone; ?>" title="Call Staver Accident Injury Lawyers, P.C."><?php echo $phone; ?></a></p>
                <p class="contact_email"><span class="red-text">E:</span>&nbsp;<a href="mailto:<?php echo $email; ?>" title="Email Staver Accident Injury Lawyers, P.C."><?php echo $email; ?></a></p>
                <?php echo do_shortcode( '[gravityform id="1" title="false" description="false"]' ); ?>
            </div>
        </div>
    </div>
</section>

<section id="fp-results">
    <?php get_template_part('block', 'results');?>
</section>

<section id="fp-compensation">
    <div class="container">
        <?php the_field('your_compensation'); ?>
    </div>
</section>

<section id="fp-claims">
    <div class="container">
        <?php the_field('claim_process'); ?>
    </div>
</section>

<section id="fp-negligence">
    <div class="container">
        <?php the_field('five_elements_of_negligence'); ?>
    </div>
</section>

<section id="awards">
    <?php get_template_part('block', 'awards');?>
    <a href="/about/" title="Visit Our About Page to view a full list of our Awards" id="fp-awards-link"><span>Visit our 'About' page to view a full list of our Awards</span></a>
</section>

<section id="fp-bottom">
    <div class="small-container">
        <?php the_field('bottom_section'); ?>
    </div>
</section>

<?php get_footer();?>