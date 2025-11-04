<?php
/**
 * Banner Styles
 * @package Postali Parent
 * @author Postali LLC
 */
// WP_Query arguments
$topics = get_field('testimonials_topic');
$args = array (
	'post_type'              => array( 'testimonials' ),
	'post_status'            => array( 'publish' ),
	'posts_per_page'         => -1,
	'order'                  => 'ASC',
	'orderby'                => 'rand',
	'tax_query' => array(
		array(
		  'taxonomy' => 'testimonial_topic',
		  'terms' => $topics,
		),
	  ),
);
$avg_rating = 0; 
$testi_topic = new WP_Query( $args );
?>
<div class="google-schema_block">
    <img src="/wp-content/uploads/2019/04/google-reviews-graphic.png" alt="130+ Google 5 Star Reviews" class="google-schema_count" />

    <div class="google-schema_slick">
        <?php while( $testi_topic->have_posts() ) :?>
            
        <?php $testi_topic->the_post(); 
            $star_num = get_field('star_numeric');
            $avg_rating += $star_num;
        ?>
            <div class="google-schema_single" itemtype="http://schema.org/Review" itemscope="" itemprop="review">
                
                <p class="google-schema_date"><?php the_field('date_of_review'); ?>
                
                <div class="google-schema_excerpt"><?php the_excerpt(); ?></div>
                
                
                <div class="google-schema_meta">

                    <div class="google-schema_review-rating" itemtype="http://schema.org/Rating" itemscope="" itemprop="reviewRating">

                        <?php if( get_field('star_numeric') == '1' ): ?>
                            <img src="/wp-content/uploads/2019/04/1-star-icon.png" alt="1 Star Review" class="google-schema_stars" />
                            <span itemprop="ratingValue">1</span>
                        <?php elseif( get_field('star_numeric') == '2'): ?>
                            <img src="/wp-content/uploads/2019/04/2-star-icon.png" alt="2 Stars Review" class="google-schema_star" />
                            <span itemprop="ratingValue">2</span>
                        <?php elseif( get_field('star_numeric') == '3'): ?>
                            <img src="/wp-content/uploads/2019/04/3-star-icon.png" alt="3 Stars Review" class="google-schema_stars" />
                            <span itemprop="ratingValue">3</span>
                        <?php elseif( get_field('star_numeric') == '4'): ?>
                            <img src="/wp-content/uploads/2019/04/4-star-icon.png" alt="4 Stars Review" class="google-schema_stars" />
                            <span itemprop="ratingValue">4</span>
                        <?php elseif( get_field('star_numeric') == '5'): ?>
                            <img src="/wp-content/uploads/2019/04/5-star-icon.png" alt="5 Stars Review" class="google-schema_stars" />
                            <span itemprop="ratingValue">5</span>
                        <?php endif; ?>

                    </div>

                    <p class="google-schema_name" itemtype="http://schema.org/Person" itemprop="author" itemscope=""><span itemprop="name"><?php the_field('name'); ?></span></p>
                </div>
                
                <div itemprop="itemReviewed" itemtype="https://schema.org/Organization" itemscope="">
                    <meta itemprop="name" content="Staver Accident Injury Lawyers, P.C.">
                </div>

                <a href="<?php the_permalink(); ?>" title="Read Full Testimonial Review" class="google-schema_link">Read More</a>

            </div>
        <?php endwhile; wp_reset_postdata(); ?>

    </div>

    <div itemprop="aggregateRating" itemscope itemtype="https://schema.org/AggregateRating">
        <span class="google-schema_average">Average <span itemprop="ratingValue"><?php echo $avg_rating / $testi_topic->found_posts; ?></span> out of <span  itemprop="bestRating">5</span> rating based on <span itemprop="ratingCount"><?php echo $testi_topic->found_posts ?></span> Reviews</span>
        <div itemprop="itemReviewed" itemtype="https://schema.org/Organization" itemscope="">
            <meta itemprop="name" content="Staver Accident Injury Lawyers, P.C.">
        </div>
    </div>
    
</div>
<div class="slick-controls">
    <div class="slick-prev"></div>
    <div class="slick-next"></div>
</div>