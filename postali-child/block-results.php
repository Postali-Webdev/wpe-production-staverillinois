<?php
/**
 * Case Results Banner Styles
 * @package Postali Parent
 * @author Postali LLC
 */
?>
<div id="case-results-block">
    <div class="container" id="case-results-block_content">
        <div id="case-results-block_left">
            <?php the_field('case_results_left', 'options'); ?>
        </div>
        <div id="case-results-block_right">
            <?php the_field('case_results_right', 'options'); ?>
        </div>
    </div>
</div>