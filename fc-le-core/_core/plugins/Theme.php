<?php
	
class Theme extends Admin {

    private $global_css_version_num = '1.0';
    private $global_js_version_num = '1.0';
    
    public function __construct()
	{
        if(function_exists('wp_get_theme') === true)
		{
			$theme = wp_get_theme();
			$theme_version = $theme->get('Version');
			if($theme_version && is_numeric($theme_version))
			{
				$this->global_css_version_num = $theme_version;
				$this->global_js_version_num = $theme_version;
			}
		}
        
        add_action('wp_enqueue_scripts', array($this, 'themeFrontCSS'));
        add_action('wp_enqueue_scripts', array($this, 'themeFrontJS'));
        
        add_action('wp_head', array($this,'themeHead'));
        add_action('wp_footer', array($this,'themeFooter'));

        /* Fully Disable Comment Functionality */
        add_action('init', array($this, 'themeDisableComments'));
        add_filter('comments_open', function(){ return false; }, 20, 2);
        add_filter('pings_open', function(){ return false; }, 20, 2);
        add_filter('comments_array', function($comments) { return array();}, 10, 2);
        add_action('admin_menu', array($this, 'themeDisableCommentsAdminMenu'));
        add_action('admin_init', array($this, 'themeDisableCommentsAdminRedirect'));
        add_action('wp_dashboard_setup', array($this, 'themeDisableCommentsDashboard'));
        add_action('init', array($this, 'themeDisableCommentsAdminBar'));


        /* Register additional theme image sizes */
        add_action('after_setup_theme', array($this, 'themeImageSizes'));
	}

    public function themeFrontCSS()
    {
        add_theme_support('wp-block-styles');
		add_editor_style('editor-style.css');

        wp_register_style('fc-theme-fonts-title-ext', 'https://fonts.googleapis.com/css2?family=Epilogue:ital,wght@0,100..900;1,100..900&display=swap', false, '1.0');
        wp_enqueue_style('fc-theme-fonts-title-ext', null);

        wp_register_style('fc-theme-fonts-ext', 'https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap', false, '1.0');
        wp_enqueue_style('fc-theme-fonts-ext', null);

        wp_register_style('fc-simplecroll-ext', 'https://cdnjs.cloudflare.com/ajax/libs/simplebar/6.2.0/simplebar.min.css', false, '1.0');
        wp_enqueue_style('fc-simplecroll-ext', null);

        wp_register_style('fc-swiper-ext', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css');
        wp_enqueue_style('fc-swiper-ext', null);

		wp_register_style('fc-theme-preload', TEMPLATE_URL.'/assets/theme/css/theme-core.min.css', null, $this->global_css_version_num);
		wp_enqueue_style('fc-theme-preload', null);

		wp_register_style('fc-theme', TEMPLATE_URL.'/assets/theme/css/theme-core.min.css', null, $this->global_css_version_num);
		wp_enqueue_style('fc-theme', null);

		add_filter('style_loader_tag',  array($this, 'style_preload_filter'), 10, 2);
        add_filter('style_loader_tag',  array($this, 'style_preconnect_filter'), 10, 2);	

        add_filter('should_load_separate_core_block_assets', '__return_true');
    }

    public function themeFrontJS()
    {

        // wp_register_script('fc-font-awesome-ext', 'https://kit.fontawesome.com/c03833f998.js', false, '1.0');
        // wp_enqueue_script('fc-font-awesome-ext', null);

        wp_register_script('fc-theme-js-swiper-ext', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', '1.0', true);
		wp_enqueue_script('fc-theme-js-swiper-ext', null);

        wp_register_script('fc-theme-scrollbar-ext', 'https://cdnjs.cloudflare.com/ajax/libs/simplebar/6.2.5/simplebar.min.js', array('jquery-core'), '1.0', true);
		wp_enqueue_script('fc-theme-scrollbar-ext', null);

		// wp_register_script('fc-theme-js-waypoint', TEMPLATE_URL.'/assets/theme/js/waypoint.min.js', array('jquery-core'), '1.0', true);
		// wp_enqueue_script('fc-theme-js-waypoint', null);

        $rest_nonce = wp_create_nonce('wp_rest');

		wp_register_script('fc-theme-js', TEMPLATE_URL.'/assets/theme/js/global.min.js', array('jquery-core'), $this->global_js_version_num, true);
		wp_enqueue_script('fc-theme-js', null);
        wp_localize_script('fc-theme-js', 'fcTheme', array(
            'restURL' => rest_url(),
            'nonce' => $rest_nonce
        ));

        wp_register_script('fc-theme-js-vimeo-ext', 'https://player.vimeo.com/api/player.js', array('jquery-core'), '1.0', true);
        wp_enqueue_script('fc-theme-js-vimeo-ext', null);

        wp_register_script('fc-theme-js-youtube', 'https://www.youtube.com/iframe_api', array('jquery-core'), '1.0', true);
        wp_enqueue_script('fc-theme-js-youtube', null);

		add_action('wp_enqueue_scripts', array($this, 'script_jquery_footer'));        
    }

    public function themeHead()
    {
        
    }

    public function themeFooter()
    {
        
    }

    public function style_preload_filter($html, $handle){
        if(strpos($handle, 'preload') !== false) {
            $html = str_replace("rel='stylesheet'", "rel='preload' as='style' ", $html);
        }
        return $html;
    }

    public function style_preconnect_filter($html, $handle){
        if(strpos($handle, 'preconnect-crossorigin') !== false) {
            $html = str_replace("rel='stylesheet'", "rel='preconnect' crossorigin", $html);
        }
        elseif(strpos($handle, 'preconnect') !== false) 
        {
            $html = str_replace("rel='stylesheet'", "rel='preconnect'", $html);
        }
        return $html;
    }

    public function script_jquery_footer() {
        wp_scripts()->add_data('jquery', 'group', 1);
        wp_scripts()->add_data('jquery-core', 'group', 1);
        wp_scripts()->add_data('jquery-migrate', 'group', 1);
    }


    // Comment Functionality Removal Functions
    function themeDisableComments() {
        // Disable support for comments and trackbacks in post types
        foreach(get_post_types() as $post_type) 
        {
            if(post_type_supports($post_type, 'comments')) 
            {
                remove_post_type_support($post_type, 'comments');
                remove_post_type_support($post_type, 'trackbacks');
            }
        }
    }

    function themeDisableCommentsAdminMenu()
    {
        remove_menu_page('edit-comments.php');
    }

    function themeDisableCommentsAdminRedirect()
    {
        global $pagenow;
        if($pagenow === 'edit-comments.php' || $pagenow === 'comment.php') 
        {
            wp_redirect(admin_url());
            exit;
        }
    }

    function themeDisableCommentsDashboard()
    {
        remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');
    }

    function themeDisableCommentsAdminBar()
    {
        if(is_admin_bar_showing())
        {
            remove_action('admin_bar_menu', 'wp_admin_bar_comments_menu', 60);
        }
    }

    function themeImageSizes()
    {
        add_image_size('theme-500', 500, 0, false);
        add_image_size('theme-750', 750, 0, false);
        add_image_size('theme-1500', 1500, 0, false);
        add_image_size('theme-2000', 2000, 0, false);
    }


}