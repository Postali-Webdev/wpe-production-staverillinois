<?php
/**
 * Google Reviews Element
 * @package Postali Parent
 * @author Postali LLC
 */
?>
<div class="container">
    <div id="google-block">
        <div id="google-block_left">
            <?php the_field('google_reviews_left', 'options'); ?>
        </div>
        <div id="google-block_right">
            <?php the_field('google_reviews_right', 'options'); ?>
        </div>
    </div>
</div>