<?php

    if(!$is_archive)
    {
        if(isset($post) && $post)
        {
            if($post->post_type == 'project')
            {
                $previous_post = get_previous_post();
                $previous_page_link = $previous_post ? get_permalink($previous_post->ID) : null;
                
                $next_post = get_next_post();
                $next_page_link = $next_post ? get_permalink($next_post->ID) : null;
            }
            elseif($post->post_type == 'post')
            {
                $previous_post = get_previous_post();
                $previous_page_link = $previous_post ? get_permalink($previous_post->ID) : null;
                
                $next_post = get_next_post();
                $next_page_link = $next_post ? get_permalink($next_post->ID) : null;
            }
        }
    }