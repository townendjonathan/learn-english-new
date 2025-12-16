<?php

class Admin extends Bootstrap {
	
	const coreAssets = '/wp-content/themes/'.self::THEME_NAME.'/_core/assets/';

	private $admin_css_version_num = '1.0';
    private $admin_js_version_num = '1.0';
	
	public function __construct()
	{ 
		if(function_exists('wp_get_theme') === true)
		{
			$theme = wp_get_theme();
			$theme_version = $theme->get('Version');
			if($theme_version && is_numeric($theme_version))
			{
				$this->admin_css_version_num = $theme_version;
				$this->admin_js_version_num = $theme_version;
			}
		}
		
		/* Enqueues Admin Scripts and Styles */
		add_action('admin_enqueue_scripts',  array($this, 'themeAdminRegisterEnqueue'));
		
		/* Sets Org logo on login page */
		add_action('login_enqueue_scripts', array($this, 'themeLoginCSS'));
		add_filter('login_headerurl', array($this, 'themeLoginURL'));
		
		/* Housekeeping for admin (hiding of menus etc) */
		add_action('admin_menu',array($this, 'themeAdminClean'),999);

		// 1. Create the parent menu
		add_action('admin_menu', array($this, 'themeAdmin_RichDataMenu'));
		
		/* Includes Feel Created Support Ticket Widget */
		add_action('wp_dashboard_setup', array($this, 'themeSupportTicketWidget'));

        /* Enqueue admin CSS for block editor iframe */
        add_action('enqueue_block_editor_assets', function() {
            wp_enqueue_style('fc-theme-admin-css');
        });
	}

	function themeSupportTicketWidget()
	{
		wp_add_dashboard_widget('support_ticket_widget', 'Feel Created Support Ticket', function(){
?>
			<iframe class="clickup-embed clickup-dynamic-height" src="https://forms.clickup.com/4651366/f/4dyb6-6172/GNBF3PUJ1E8B9KC17S" onwheel="" width="100%" height="100%" style="background: transparent; border: 1px solid #ccc;"></iframe><script async src="https://app-cdn.clickup.com/assets/js/forms-embed/v1.js"></script>
<?php	
		}, null, array(), 'column3', 'high');
	}

	function themeAdminRegisterEnqueue()
	{
		// wp_enqueue_script('media-upload');
		// wp_enqueue_script('thickbox');
		// wp_enqueue_style('thickbox');
		wp_enqueue_media();

		wp_register_style('fc-theme-fonts-title-ext', 'https://fonts.googleapis.com/css2?family=Epilogue:ital,wght@0,100..900;1,100..900&display=swap', false, '1.0');
		wp_enqueue_style('fc-theme-fonts-title-ext', null);

		wp_register_style('fc-theme-fonts-ext', 'https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap', false, '1.0');
		wp_enqueue_style('fc-theme-fonts-ext', null);

		wp_register_style('fc-theme-admin-css', TEMPLATE_URL.'/assets/theme/css/admin/global.min.css', null, $this->admin_css_version_num);
		wp_enqueue_style('fc-theme-admin-css', null);

		// wp_register_script('fc-font-awesome-ext', 'https://kit.fontawesome.com/c03833f998.js', false, '1.0');
		// wp_enqueue_script('fc-font-awesome-ext', null);

		wp_register_script('fc-theme-admin-js', TEMPLATE_URL.'/assets/theme/js/admin/global.min.js', array('jquery', 'jquery-ui-core', 'jquery-ui-sortable', 'jquery-ui-autocomplete'), $this->admin_js_version_num, true); //'jquery-ui-datepicker'
		wp_localize_script('fc-theme-admin-js', 'fcTheme', array(
            'ajaxURL' => admin_url('admin-ajax.php'),
			'nonce'   => wp_create_nonce('fc-admin-ajax-nonce'),
        ));
		wp_enqueue_script('fc-theme-admin-js', null);
		
		

		wp_register_script('fc-theme-js-vimeo-ext', 'https://player.vimeo.com/api/player.js', array('jquery-core'), '1.0', true);
		wp_enqueue_script('fc-theme-js-vimeo-ext', null);
	}
	
	public function themeLoginCSS()
	{ 
		$org_logo_url = get_theme_mod('themeOpt_SI_Logo', IMAGES_FOLDER.'/logos/footer-site-logo.svg'); 
?>
		<style type="text/css">
	        body{
		        background-color: #F0F0F0 !important;
	        }	        
	        .login h1 a {
	           background-image: url(<?php echo esc_url($org_logo_url); ?>) !important;
	           width:300px !important; height:100px !important;
	           background-size: 300px !important;
	           background-position: center center !important;
	        }
	        .login a{
		        color: #000 !important;
				font-size: 1.1em;
				text-decoration: underline !important;
	        }
	    </style>
<?php
	}
	
	public function themeLoginURL()
	{
		return home_url();
	}
	
	
	
	public function themeAdminClean() 
	{
		//rename pages as required
		global $menu;
		
		$separator = array(0 => '',
						   1 => 'read',
						   2 => 'separator_new',
						   3 => '',
						   4 => 'wp-menu-separator');
		
		$menu[30] = $separator;	
		$menu[40] = $separator;
		$menu[50] = $separator;

	}

	public function themeAdmin_RichDataMenu()
	{
		add_menu_page(
			'Global: Courses',        // Page title
			'Global: Courses',        // Menu title
			'manage_options',        // Capability
			'global-courses',        // Menu slug
			'',                      // Callback (not needed if only used as parent)
			'dashicons-admin-site-alt3',    // Icon
			52                       // Position
		);

		add_menu_page(
			'Global: General',        // Page title
			'Global: General',        // Menu title
			'manage_options',        // Capability
			'global-general',        // Menu slug
			'',                      // Callback (not needed if only used as parent)
			'dashicons-admin-site',    // Icon
			53                       // Position
		);
	}


}