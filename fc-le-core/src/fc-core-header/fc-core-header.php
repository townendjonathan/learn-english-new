<?php 
    function fc_render_core_header($attributes, $content = NULL)
    {
        global $active_record_id, $page_nav_colour, $seo_scrolling_content;

        $active_record_id = isset($active_record_id) ? $active_record_id : get_the_ID();

        //Find the themeMeta_PageNavColour meta value
        if(isset($page_nav_colour) && $page_nav_colour)
        {
            $themeMeta_PageNavColour = $page_nav_colour;
        }
        else
        {
            $themeMeta_PageNavColour = get_post_meta( $active_record_id, 'themeMeta_PageNavColour', true );
        }
        
        $menu = wp_get_nav_menu_items('Full Menu');
        if($menu)
        {
            $menu = Helpers::buildMenuTree($menu);
        }
        
        $orgEmail = get_theme_mod('themeOpt_CI_Email');
        $orgPhone = get_theme_mod('themeOpt_CI_Telephone');
        $orgAddress = get_theme_mod('themeOpt_CI_Address');

        $ofsted_image = get_theme_mod('themeOpt_SI_OfstedLogo');
        $ofsted_link = get_theme_mod('themeOpt_SI_OfstedLink');

        $learning_levels = get_terms(array(
            'taxonomy' => 'learning_level',
            'hide_empty' => true,
        ));

        ob_start(); 

        include('fc-core-header-html.php');

        $output = ob_get_contents();
        ob_end_clean();
			
        return $output;
    }
    register_block_type_from_metadata(__DIR__.'/../../build/'.basename(__DIR__) , array(
        'render_callback' => 'fc_render_core_header'
    )); 

    function fc_render_header_navigation($attributes, $content = NULL)
    {
        $menu_choice = 'Main Menu'; //isset($attributes['menu_choice']) && $attributes['menu_choice'] ? $attributes['menu_choice'] : false;
        $has_sub = false;
        if($menu_choice)
        {
            $menu = wp_get_nav_menu_items($menu_choice);
            if($menu)
            {
                $menu = Helpers::buildMenuTree($menu);
                if($menu)
                {
                    foreach($menu as $key => $item)
                    {
                        if(isset($item->children) && $item->children)
                        {
                            $menu[$key]->sub_menu = Helpers::parseSubMenu($item->children);
                            unset($menu[$key]->children);
                            if(isset($menu[$key]->sub_menu['learn-more']))
                            {
                                $menu[$key]->learn_more = $menu[$key]->sub_menu['learn-more'];
                                unset($menu[$key]->sub_menu['learn-more']);
                            }
                            $has_sub = true;
                        }
                    }
                }

                if($has_sub)
                {
                    $learn_more = wp_get_nav_menu_items('Learn More');
                }
            }
        }
        //Helpers::prePrint($menu, true);
        if(isset($menu) && $menu)
        {
            ob_start(); 

            include('fc-header-navigation/fc-header-navigation-html.php');

            $output = ob_get_contents();
            ob_end_clean();
                
            return $output;
        }
    }    
    register_block_type_from_metadata(__DIR__.'/../../build/'.basename(__DIR__).'/fc-header-navigation' , array(
        'render_callback' => 'fc_render_header_navigation'
    )); 