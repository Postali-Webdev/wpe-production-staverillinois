<?php
/**
 * Awards Repeaters
 * @package Postali Parent
 * @author Postali LLC
 */
?>
<?php if( have_rows('global_awards', 'options') ): ?>
    <div id="awards-description" class="container">
        <?php the_field('award_description' , 'options'); ?>
    </div>
    
    <div id="awards-repeater" class="awards-container">

        <?php while ( have_rows('global_awards', 'options') ) : the_row(); ?>   

            <div class="award-box">
                <?php $image = get_sub_field('award_badge'); if( !empty($image) ): ?>
                        <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>" />
                <?php endif; ?>
                <h5><?php the_sub_field('award_title'); ?></h5>
                <p><?php the_sub_field('award_description'); ?></p>
                
            </div>

        <?php endwhile; ?>

    </div>

<?php endif; ?>