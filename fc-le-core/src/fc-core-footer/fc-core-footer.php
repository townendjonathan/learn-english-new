<?php 
    function fc_render_core_footer($attributes, $content = NULL)
    {

        $footer_main_image_id = isset($attributes['imageID']) && $attributes['imageID'] ? $attributes['imageID'] : false;

        $first_copy_year = 2007;
        $this_copy_year = date('Y');

        $org_name = get_theme_mod('themeOpt_CI_OrgName', 'University of Chichester');
        $org_logo_url = get_theme_mod('themeOpt_SI_Logo', IMAGES_FOLDER.'/logos/footer-site-logo.svg'); 
        
        $org_address = get_theme_mod('themeOpt_CI_Address');
        $map_link = get_theme_mod('themeOpt_CI_MapLink');

        $org_phone = get_theme_mod('themeOpt_CI_Telephone');
        $org_email = get_theme_mod('themeOpt_CI_Email');
        
        $org_visits_phone = get_theme_mod('themeOpt_CI_VisitsTelephone');
        $org_visits_email = get_theme_mod('themeOpt_CI_VisitsEmail');
        
        $org_tours_phone = get_theme_mod('themeOpt_CI_ToursTelephone');
        $org_tours_email = get_theme_mod('themeOpt_CI_ToursEmail');

        $org_open_day_phone = get_theme_mod('themeOpt_CI_OpenDayTelephone');
        $org_open_day_email = get_theme_mod('themeOpt_CI_OpenDayEmail');
        
        

        $footer_menu = wp_get_nav_menu_items('Footer Menu');
        if($footer_menu) 
        {
            $footer_menu = Helpers::buildMenuTree($footer_menu);
        }

        $legal_menu = wp_get_nav_menu_items('Legal Menu');
        if($legal_menu) 
        {
            $legal_menu = Helpers::buildMenuTree($legal_menu);
        }

        ob_start(); 
        
        include('fc-core-footer-html.php');

        $output = ob_get_contents();
        ob_end_clean();
			
        return $output;
    }
    register_block_type_from_metadata(__DIR__.'/../../build/'.basename(__DIR__) , array(
        'render_callback' => 'fc_render_core_footer'
    ));
  
