<?php
    
    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
    if(isset($set_paged) && $set_paged)
    {
        $paged = $set_paged;
    }

    // Featured Query
    $featured_args = array(
        'post_type' => 'post',
        'posts_per_page' => 3,
        'meta_key' => 'themeMeta_General_IsFeatured',
        'meta_value' => 'featured',
        'orderby' => 'date',
        'order' => 'DESC',
    );
    $featured = get_posts($featured_args);
    if($featured)
    {
        $featured_ids = array_column($featured, 'ID');
        $featured_count = count($featured_ids);
    }

    // Main query
    $main_args = array(
        'post_type' => 'post',
        'posts_per_page' => 15,
        'paged' => $paged,
        'orderby' => 'date',
        'order' => 'DESC',
        'post__not_in' => isset($featured_ids) ? $featured_ids : array(),
    );
    $main_query = new WP_Query($main_args);
    $main_posts = $main_query->posts;

    $categories = get_categories(array(
        'type' => 'post',
        'hide_empty' => true,
    ));