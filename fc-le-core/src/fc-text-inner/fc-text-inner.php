<?php
    register_block_type_from_metadata(__DIR__.'/../../build/'.basename(__DIR__) );  
    register_block_type_from_metadata(__DIR__.'/../../build/'.basename(__DIR__).'/fc-background-image' );
    register_block_type_from_metadata(__DIR__.'/../../build/'.basename(__DIR__).'/fc-stat' );
    register_block_type_from_metadata(__DIR__.'/../../build/'.basename(__DIR__).'/fc-tick-list' );
    register_block_type_from_metadata(__DIR__.'/../../build/'.basename(__DIR__).'/fc-reference' );
    register_block_type_from_metadata(__DIR__ . '/../../build/' . basename(__DIR__) . '/fc-video-images');
    register_block_type_from_metadata(__DIR__ . '/../../build/' . basename(__DIR__) . '/fc-timeline');
    register_block_type_from_metadata(__DIR__ . '/../../build/' . basename(__DIR__) . '/fc-timeline-item');
    register_block_type_from_metadata(__DIR__ . '/../../build/' . basename(__DIR__) . '/fc-document');
    register_block_type_from_metadata(__DIR__ . '/../../build/' . basename(__DIR__) . '/fc-custom-dropdown');
    register_block_type_from_metadata(__DIR__ . '/../../build/' . basename(__DIR__) . '/fc-column');
    register_block_type_from_metadata(__DIR__ . '/../../build/' . basename(__DIR__) . '/fc-award-link');
    register_block_type_from_metadata(__DIR__ . '/../../build/' . basename(__DIR__) . '/fc-statistic');
    register_block_type_from_metadata(__DIR__ . '/../../build/' . basename(__DIR__) . '/fc-image-link-column');
    register_block_type_from_metadata(__DIR__ . '/../../build/' . basename(__DIR__) . '/fc-speech-bubble');
    register_block_type_from_metadata(__DIR__ . '/../../build/' . basename(__DIR__) . '/fc-circle-key-link');
    register_block_type_from_metadata(__DIR__ . '/../../build/' . basename(__DIR__) . '/fc-button');
    register_block_type_from_metadata(__DIR__ . '/../../build/' . basename(__DIR__) . '/fc-read-more');
    register_block_type_from_metadata(__DIR__ . '/../../build/' . basename(__DIR__) . '/fc-tile-link');

    function fc_render_graduation_block($attributes, $content = null)
    {


        ob_start();

        include('fc-graduation/fc-graduation-html.php');

        $output = ob_get_contents();
        ob_end_clean();

        return $output;
        
    }
    register_block_type_from_metadata(__DIR__ . '/../../build/' . basename(__DIR__) . '/fc-graduation', array(
        'render_callback' => 'fc_render_graduation_block'
    ));

    function fc_render_campus_finder($attributes, $content = null)
    {
        
        $subjects = get_terms(array(
            'taxonomy' => 'course_subject',
            'hide_empty' => false,
            'orderby' => 'name',
            'order' => 'ASC',
        ));

        if($subjects)
        {
        
            ob_start();

            include('fc-campus-finder/fc-campus-finder-html.php');
            
            $output = ob_get_contents();
            ob_end_clean();

            return $output;
        }
    }
    register_block_type_from_metadata(__DIR__ . '/../../build/' . basename(__DIR__) . '/fc-campus-finder', array(
        'render_callback' => 'fc_render_campus_finder'
    ));

    function fc_render_image_slider($attributes, $content = null)
    {

        $images = isset($attributes['images']) && $attributes['images'] ? $attributes['images'] : array();
        $slidesToShow = isset($attributes['slidesToShow']) && is_numeric($attributes['slidesToShow']) ? intval($attributes['slidesToShow']) : 1;
        
        ob_start();
        // Make $slidesToShow available in the template
        include('fc-image-slider/fc-image-slider-html.php');
        $output = ob_get_contents();
        ob_end_clean();

        return $output;
    }
    register_block_type_from_metadata(__DIR__ . '/../../build/' . basename(__DIR__) . '/fc-image-slider', array(
        'render_callback' => 'fc_render_image_slider'
    ));

    function fc_render_open_days_column($attributes, $content = null)
    {

        $backgroundColor = isset($attributes['backgroundColor']) ? $attributes['backgroundColor'] : '';
        $textColor = isset($attributes['textColor']) ? $attributes['textColor'] : '';

        // Extract filter choices from attributes
        $open_event_type = isset($attributes['openEventTypeChoice']) && $attributes['openEventTypeChoice'] !== 'all' ? $attributes['openEventTypeChoice'] : '';
        $learning_level = isset($attributes['learningLevelsChoice']) && $attributes['learningLevelsChoice'] !== 'all' ? $attributes['learningLevelsChoice'] : '';
        $department = isset($attributes['departmentChoice']) && $attributes['departmentChoice'] !== 'all' ? $attributes['departmentChoice'] : '';

        // Build tax_query
        $tax_query = array('relation' => 'AND');
        if ($open_event_type) {
            $tax_query[] = array(
                'taxonomy' => 'open_event_type',
                'field'    => 'term_id',
                'terms'    => $open_event_type,
            );
        }
        if ($learning_level) {
            $tax_query[] = array(
                'taxonomy' => 'learning_level',
                'field'    => 'term_id',
                'terms'    => $learning_level,
            );
        }
        if ($department) {
            $tax_query[] = array(
                'taxonomy' => 'department',
                'field'    => 'term_id',
                'terms'    => $department,
            );
        }

        $args = array(
            'post_type'      => 'open_event',
            'posts_per_page' => -1,
            'orderby'        => 'date',
            'order'          => 'ASC',
            'tax_query'      => count($tax_query) > 1 ? $tax_query : '',
        );

        $open_days_query = new WP_Query($args);
        $open_days = $open_days_query->have_posts() ? $open_days_query->posts : array();

        ob_start();
        include('fc-open-days-column/fc-open-days-column-html.php');
        $output = ob_get_contents();
        ob_end_clean();

        return $output;
    }
    register_block_type_from_metadata(__DIR__ . '/../../build/' . basename(__DIR__) . '/fc-open-days-column', array(
        'render_callback' => 'fc_render_open_days_column'
    ));

    function fc_render_page_navigation($attributes,  $content = NULL)
    {
        return '<div class="wp-block-fc-block-fc-page-navigation  fc-page-navigation has-white-color">'.$content.'<div class="menu-output"></div></div>';
    }
    register_block_type_from_metadata(__DIR__.'/../../build/'.basename(__DIR__).'/fc-page-navigation' , array(
        'render_callback' => 'fc_render_page_navigation'
    ));

    function fc_render_google_map_embed($attributes,  $content = NULL)
    {
        $map_source = isset($attributes['map_source']) && $attributes['map_source'] ? $attributes['map_source'] : false;
        
        ob_start(); 

        include('fc-google-map-embed/fc-google-map-embed-html.php');

        $output = ob_get_contents();
        ob_end_clean();
            
        return $output;
    }
    register_block_type_from_metadata(__DIR__.'/../../build/'.basename(__DIR__).'/fc-google-map-embed' , array(
        'render_callback' => 'fc_render_google_map_embed'
    ));


    function fc_render_button($attributes, $content = NULL)
    {

        $text = isset($attributes['linkText']) && $attributes['linkText'] ? $attributes['linkText'] : 'Read more';
        $title = isset($attributes['linkLabel']) && $attributes['linkLabel'] ? $attributes['linkLabel'] : $text;
        $newTab = isset($attributes['newTab']) && $attributes['newTab'] ? $attributes['newTab'] : null;
        $buttonLink = isset($attributes['buttonLink']) && $attributes['buttonLink'] ? $attributes['buttonLink'] : null;
        $className = isset($attributes['className']) && $attributes['className'] ? $attributes['className'] : null;
        $fontSize = isset($attributes['fontSize']) && $attributes['fontSize'] ? $attributes['fontSize'] : null;
        $imageOption = isset($attributes['imageOption']) && $attributes['imageOption'] ? $attributes['imageOption'] : false;
        $imageSide = isset($attributes['imageSide']) && $attributes['imageSide'] ? $attributes['imageSide'] : 'right';

        $textColor = isset($attributes['textColor']) && $attributes['textColor'] ? $attributes['textColor'] : null;
        $backgroundColor = isset($attributes['backgroundColor']) && $attributes['backgroundColor'] ? $attributes['backgroundColor'] : null;

        //Alignment
        $columnAlignment = isset($attributes['columnAlignment']) && $attributes['columnAlignment'] ? $attributes['columnAlignment'] : null;

        ob_start();

        include('fc-button-inner/fc-button-inner-html.php');

        $output = ob_get_contents();
        ob_end_clean();

        return $output;

    }
    register_block_type_from_metadata(__DIR__.'/../../build/'.basename(__DIR__).'/fc-button-inner' , array(
        'render_callback' => 'fc_render_button'
    ));

    function fc_render_people_contact($attributes, $content = null)
    {
        global $active_record_id;

        if(isset($active_record_id) && $active_record_id)
        {
            $person = get_post($active_record_id);
            if($person)
            {
                $email_address = get_post_meta($person->ID, 'themeMeta_peopleEmail', true);
                $phone_number = get_post_meta($person->ID, 'themeMeta_peoplePhone', true);

                $department = get_the_terms($person->ID, 'department');
                if($department && !is_wp_error($department))
                {
                    $department = $department[0];
                    $department_landing_url = get_term_meta($department->term_id, 'themeTaxMeta_LandingPageURL', true);
                }

                $team = get_the_terms($person->ID, 'team');
                if($team && !is_wp_error($team))
                {
                    $team = $team[0];
                    $people_archive_url = get_post_type_archive_link('people');
                }

                ob_start();

                include('fc-people-contact/fc-people-contact-html.php');
                
                $output = ob_get_contents();
                ob_end_clean();

                return $output;
            }
        }
    }
    register_block_type_from_metadata(__DIR__ . '/../../build/' . basename(__DIR__) . '/fc-people-contact', array(
        'render_callback' => 'fc_render_people_contact'
    ));

    function fc_render_people_chiprint($attributes, $content = null)
    {
        global $active_record_id;

        if(isset($active_record_id) && $active_record_id)
        {
            $person = get_post($active_record_id);
            if($person)
            {
                $chiprint_url = get_post_meta($person->ID, 'themeMeta_people_chiPrintsURL', true);
                if($chiprint_url)
                {
                    $chiprint_data = file_get_contents(esc_url($chiprint_url));


                    ob_start();

                    include('fc-people-chiprint/fc-people-chiprint-html.php');
                    
                    $output = ob_get_contents();
                    ob_end_clean();

                    return $output;
                }
            }
        }
    }
    register_block_type_from_metadata(__DIR__ . '/../../build/' . basename(__DIR__) . '/fc-people-chiprint', array(
        'render_callback' => 'fc_render_people_chiprint'
    ));
