<?php

    $args = array(
        'post_type' => 'dynamic_snippet',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'meta_query' => array(
            array(
                'key' => 'themeMeta_DynSnip_Reference',
                'value' => $active_snippet_references,
                'compare' => 'IN'
            )
        ),
        'orderby' => 'menu_order',
        'order' => 'ASC'
    );

    $get = get_posts($args);
    if($get)
    {
        update_postmeta_cache(wp_list_pluck($get, 'ID'));
        
        foreach($get as $key => $snip)
        {
            $snip->snippet_reference = get_post_meta($snip->ID, 'themeMeta_DynSnip_Reference', true);
        }

        $dynamic_snippets = array();
        foreach($get as $key => $snip)
        {
            if(!isset($dynamic_snippets[$snip->snippet_reference]))
            {
                $dynamic_snippets[$snip->snippet_reference] = array();
            }
            $dynamic_snippets[$snip->snippet_reference][$snip->ID] = $snip;    
        }
        unset($get);

    }