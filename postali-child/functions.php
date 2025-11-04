<?php
/**
 * Theme functions.
 *
 * @package Postali Child
 * @author Postali LLC
 */
	require_once dirname( __FILE__ ) . '/includes/case-results-cpt.php'; // Custom Post Type Case Results
	require_once dirname( __FILE__ ) . '/includes/testimonials-cpt.php'; // Custom Post Type Testimonials
	require_once dirname( __FILE__ ) . '/includes/attorneys-cpt.php'; // Custom Post Type Attorneys

	add_action('wp_enqueue_scripts', 'postali_parent');
	function postali_parent() {
		wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/assets/css/styles.css' ); // Enqueue parent theme styles
	
	}  

	add_action('wp_enqueue_scripts', 'postali_child');
	
	function postali_child() {

		wp_enqueue_style( 'child-styles', get_stylesheet_directory_uri() . '/style.css' );
		wp_enqueue_style( 'styles', get_stylesheet_directory_uri() . '/assets/css/styles.css');
		
		wp_register_style( 'google-fonts', 'https://fonts.googleapis.com/css?family=Noto+Serif:400,400i|Overpass:400,400i,700,700i,900,900i', array() );
		wp_enqueue_style('google-fonts');

		// Compiled .js using Grunt.js
		wp_register_script('custom-scripts', get_stylesheet_directory_uri() . '/assets/js/scripts.min.js',array('jquery'), null, true); 
		wp_enqueue_script('custom-scripts');

        //wp_register_script('webp-scripts', get_stylesheet_directory_uri() . '/assets/js/modernizr-webp.js',array('jquery'), null, true); 

		wp_register_script('home-js', get_stylesheet_directory_uri() . '/assets/js/home.min.js',array('jquery'), null, true); 

		wp_register_style( 'slick-css', get_stylesheet_directory_uri() . '/assets/css/slick-styles.css', null, null, 'all' );
        wp_register_script( 'slick-js', get_stylesheet_directory_uri() . '/assets/js/slick.min.js', array( 'jquery' ), null, true );
        wp_register_script( 'slick-custom', get_stylesheet_directory_uri() . '/assets/js/slick-custom.min.js', array( 'jquery' ), null, true );
		
		wp_register_script('smooth-scroll', get_stylesheet_directory_uri() . '/assets/js/smooth-scroll.min.js', array( 'jquery' ));
    	wp_register_script('smooth-scroll-settings', get_stylesheet_directory_uri() . '/assets/js/smooth-scroll-settings.min.js', array( 'jquery' ));

		if( is_page_template('page-parent.php') || is_page_template('page-child.php') )
		{
			wp_enqueue_style( 'slick-css');
			wp_enqueue_script( 'slick-js');
			wp_enqueue_script( 'slick-custom');
		}
		if( is_page_template('page-location.php') )
		{
			wp_enqueue_script( 'home-js');
		}
		if( is_page_template('page-contact.php') )
		{
			wp_enqueue_script( 'smooth-scroll');
			wp_enqueue_script( 'smooth-scroll-settings');
		}
		if( is_front_page() )
		{
			wp_enqueue_script( 'home-js');
            // wp_enqueue_script('webp-scripts');
		}
	}

    function test_function(){
        wp_deregister_style('wp-block-library');
    }
    add_action( 'wp_enqueue_scripts', 'test_function' );

	// Register Site Navigations
	function postali_child_register_nav_menus() {
		register_nav_menus(
			array(
				'offices-nav' => __( 'Offices Navigation', 'postali-child' ),
				'illinois-nav' => __( 'Illinois Navigation', 'postali-child' ),
				'springfield-nav' => __( 'Springfield Navigation', 'postali-child' ),
			)
		);
	}
	add_action( 'init', 'postali_child_register_nav_menus' );

	add_filter('upload_mimes', 'bt_upload_svg');
	
	function bt_upload_svg ( $existing_mimes = array() ) {
    // add your extension to the array
    $existing_mimes['svg'] = 'image/svg+xml';
    	return $existing_mimes;
	}

	
	// // Add ability to add SVG to Wordpress Media Library
	// function cc_mime_types($mimes) {
	// 	$mimes['svg'] = 'image/svg+xml';
	// 	return $mimes;
	// }
	// add_filter('upload_mimes', 'cc_mime_types');
	
	//add SVG to allowed file uploads
	function add_file_types_to_uploads($file_types){

		$new_filetypes = array();
		$new_filetypes['svg'] = 'image/svg+xml';
		$file_types = array_merge($file_types, $new_filetypes );

		return $file_types;
	}
	add_action('upload_mimes', 'add_file_types_to_uploads');


	// Widget Logic Conditionals
	function is_child($parent) {
		global $post;
		return $post->post_parent == $parent;
		}
		
		// Widget Logic Conditionals (ancestor) 
		function is_tree( $pid ) {
			global $post;
		
		if ( is_page($pid) )
			return true;
		
		$anc = get_post_ancestors( $post->ID );
			foreach ( $anc as $ancestor ) {
				if( is_page() && $ancestor == $pid ) {
				return true;
			}
		}
		return false;
	}

	// WP Backend Menu area taller
	add_action('admin_head', 'taller_menus');

	function taller_menus() {
	echo '<style>
		.posttypediv div.tabs-panel {
			max-height:500px !important;
		}
	</style>';
	}

	// Customize the logo on the wp-login.php page
	function my_login_logo() { ?>
		<style type="text/css">
			#login h1 a, .login h1 a {
			background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/assets/img/staver-logo.png);
			height:45px;
			width:204px;
			background-size: 204px 45px;
			background-repeat: no-repeat;
			padding-bottom: 30px;
			}
		</style>
	<?php }
	add_action( 'login_enqueue_scripts', 'my_login_logo' );

	// Code for themes
	add_action( 'after_switch_theme', 'flush_rewrite_rules' );

	// Code for plugins
	register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
	register_activation_hook( __FILE__, 'myplugin_flush_rewrites' );
	function myplugin_flush_rewrites() {
		// call your CPT registration function here (it should also be hooked into 'init')
		myplugin_custom_post_types_registration();
		flush_rewrite_rules();
	}

	// ACF Options Pages
	if( function_exists('acf_add_options_page') ) {

		acf_add_options_page(array(
			'page_title'    => 'Global Schema',
			'menu_title'    => 'Global Schema',
			'menu_slug'     => 'global_schema',
			'capability'    => 'edit_posts',
			'icon_url'      => 'dashicons-media-code',
			'redirect'      => false
		));

	};

    function klf_acf_input_admin_footer() { ?>
        <script type="text/javascript">
        (function($) {
        
        acf.add_filter('color_picker_args', function( args, $field ){
        
        // add the hexadecimal codes here for the colors you want to appear as swatches
        args.palettes = ['#ffffff', '#000000', '#EBEBEB', '#ED544F', '#1D1D29']
        
        // return colors
        return args;
        
        });
        
        })(jQuery);
        </script>
        
        <?php }
        
        add_action('acf/input/admin_footer', 'klf_acf_input_admin_footer');

        function retrieve_latest_gform_submissions() {
    $site_url = get_site_url();
    $search_criteria = [
        'status' => 'active'
    ];
    $form_ids = 1; //search all forms
    $sorting = [
        'key' => 'date_created',
        'direction' => 'DESC'
    ];
    $paging = [
        'offset' => 0,
        'page_size' => 5
    ];
    
    $submissions = GFAPI::get_entries($form_ids, null, $sorting, $paging);
    $start_date = date('Y-m-d H:i:s', strtotime('-5 day'));
    $end_date = date('Y-m-d H:i:s');
    $entry_in_last_5_days = false;
    
    foreach ($submissions as $submission) {
        if( $submission['date_created'] > $start_date  && $submission['date_created'] <= $end_date ) {
            $entry_in_last_5_days = true;
        } 
    }
    if( !$entry_in_last_5_days ) {
        wp_mail('webdev@postali.com', 'Submission Status', "No submissions in last 5 days on $site_url");
    }
}
add_action('check_form_entries', 'retrieve_latest_gform_submissions');

/**
 * Disable Theme/Plugin File Editors in WP Admin
 * - Hides the submenu items
 * - Blocks direct access to editor screens
 */
function postali_disable_file_editors_menu() {
    // Remove Theme File Editor from Appearance menu
    remove_submenu_page( 'themes.php', 'theme-editor.php' );
    // Optional: also remove Plugin File Editor from Plugins menu
    remove_submenu_page( 'plugins.php', 'plugin-editor.php' );
}
add_action( 'admin_menu', 'postali_disable_file_editors_menu', 999 );

// Block direct access to the editors even if someone knows the URL
function postali_block_file_editors_direct_access() {
    wp_die( __( 'File editing through the WordPress admin is disabled.' ), 403 );
}
add_action( 'load-theme-editor.php', 'postali_block_file_editors_direct_access' );
add_action( 'load-plugin-editor.php', 'postali_block_file_editors_direct_access' );

/**
 * Disable the Additional CSS panel in the Customizer.
 * Primary method: remove the custom_css component early in load.
 */
function postali_disable_customizer_additional_css_component( $components ) {
    $key = array_search( 'custom_css', $components, true );
    if ( false !== $key ) {
        unset( $components[ $key ] );
    }
    return $components;
}
add_filter( 'customize_loaded_components', 'postali_disable_customizer_additional_css_component' );

/**
 * Fallback: remove the Additional CSS section if it's present.
 */
function postali_remove_customizer_additional_css_section( $wp_customize ) {
    if ( method_exists( $wp_customize, 'remove_section' ) ) {
        $wp_customize->remove_section( 'custom_css' );
    }
}
add_action( 'customize_register', 'postali_remove_customizer_additional_css_section', 20 );

?>