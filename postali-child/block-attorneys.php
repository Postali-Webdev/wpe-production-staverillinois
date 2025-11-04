<?php
/**
 * Attorneys Repeaters
 * @package Postali Parent
 * @author Postali LLC
 */
?>
<?php if( have_rows('attorneys', 'options') ): ?>
 
<div id="attorneys" class="container">

     <?php while ( have_rows('attorneys', 'options') ) : the_row(); ?>   

        
             <?php $post_object = get_sub_field('attorney'); ?>

             <?php if( $post_object ): ?>

                <?php $post = $post_object; setup_postdata( $post ); ?>
                
                <div class="attorneys-single">

                    <div class="attorneys-single_headshot" style="background-image:url('<?php the_field('headshot'); ?>')"></div>
                    
                    <p class="attorneys-single_name big-text"><?php the_field('h1'); ?></p>

                    <a href="<?php the_permalink(); ?>" class="attorneys-single_link btn">
                        <p>Meet&nbsp;<?php the_title(); ?></p>
                    </a>

                </div>

                <?php wp_reset_postdata(); ?>

             <?php endif; ?>

    <?php endwhile; ?>
    
</div>

<?php endif; ?>