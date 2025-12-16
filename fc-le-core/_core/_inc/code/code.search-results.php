<?php

    $search_term = get_search_query();
    $search_term = isset($active_keyword) && $active_keyword ? $active_keyword : $search_term;
    $paged = isset($set_page) && $set_page ? intval($set_page) : (get_query_var('paged') ? get_query_var('paged') : 1);

    $post_types = array(
        'post' => 'Blogs',
        'page' => 'Pages',
        'news' => 'News',
        'people' => 'People',
        'events' => 'Events',
    );
    $active_post_types = array_keys($post_types);
    if(isset($active_filters['type']) && $active_filters['type'])
    {
        $active_post_types = $active_filters['type'];
    }

    $args = array(
        'post_type' => $active_post_types,
        's' => $search_term,
        'posts_per_page' => 10,
        'paged' => $paged,
        'post_status' => 'publish',
    );

    // Exclude Post IDs
    if(isset($exclude_ids) && is_array($exclude_ids) && $exclude_ids) {
        $exclude_ids = array_map('intval', $exclude_ids);
        $args['post__not_in'] = $exclude_ids;
    }

    $query = new WP_Query($args);
    if(function_exists('relevanssi_do_query'))
    {
        relevanssi_do_query($query);
    }

    $query->posts = Helpers::attach_page_breadcrumbs($query->posts);  
    $results = $query->posts;  

    $found_results = $query->posts ? intval($query->found_posts) : 0;
    