<?php
    
    // Paged
    $paged = isset($set_page) && $set_page ? intval($set_page) : (get_query_var('paged') ? get_query_var('paged') : 1);

    $uri_filter = get_query_var('course_filter', false);
    $uri_filter_value = get_query_var('course_filter_value', false);
    if($uri_filter && $uri_filter_value) {
        if($uri_filter == 'keyword')
        {
            $active_keyword = sanitize_text_field($uri_filter_value);
        }
        else
        {
            if(!isset($active_filters) || !is_array($active_filters)) {
                $active_filters = array();
            }
            $active_filters[sanitize_key($uri_filter)][] = sanitize_text_field($uri_filter_value);
        }
    }
    if(isset($_GET['search']) && $_GET['search']) {
        $active_keyword = sanitize_text_field($_GET['search']);
    }
    if(isset($_GET['level']) && $_GET['level']) {
        if(!isset($active_filters) || !is_array($active_filters)) {
            $active_filters = array();
        }
        $active_filters['level'][] = sanitize_key($_GET['level']);
    }
    if(isset($_GET['study']) && $_GET['study']) {
        if(!isset($active_filters) || !is_array($active_filters)) {
            $active_filters = array();
        }
        $active_filters['study'][] = sanitize_key($_GET['study']);
    }
    if(isset($_GET['department']) && $_GET['department']) {
        if(!isset($active_filters) || !is_array($active_filters)) {
            $active_filters = array();
        }
        $active_filters['department'][] = sanitize_key($_GET['department']);
    }
    
    $course_args = array(
        'post_type' => 'course',
        'post_status' => 'publish',
        'posts_per_page' => 10,
        'paged' => $paged,
        'orderby' => 'post_title',
        'order' => 'ASC',
        'update_post_term_cache' => true
    );

    // Exclude Post IDs
    if(isset($exclude_ids) && is_array($exclude_ids) && $exclude_ids) {
        $exclude_ids = array_map('intval', $exclude_ids);
        $course_args['post__not_in'] = $exclude_ids;
    }

    // Keyword Filter
    if(isset($active_keyword) && $active_keyword) {
        $course_args['s'] = sanitize_text_field($active_keyword);
    }

    // Active Filters
    if(isset($active_filters) && is_array($active_filters) && $active_filters)
    {
        if(isset($active_filters['level']) && is_array($active_filters['level']) && $active_filters['level'])
        {
            $course_args['tax_query'][] = array(
                'taxonomy' => 'learning_level',
                'field' => 'slug',
                'terms' => array_map('sanitize_key', $active_filters['level']),
                'operator' => 'IN',
            );
        }

        if(isset($active_filters['study']) && is_array($active_filters['study']) && $active_filters['study'])
        {
            $course_args['tax_query'][] = array(
                'taxonomy' => 'study_mode',
                'field' => 'slug',
                'terms' => array_map('sanitize_key', $active_filters['study']),
                'operator' => 'IN',
            );
        }

        if(isset($active_filters['department']) && is_array($active_filters['department']) && $active_filters['department'])
        {
            $course_args['tax_query'][] = array(
                'taxonomy' => 'department',
                'field' => 'slug',
                'terms' => array_map('sanitize_key', $active_filters['department']),
                'operator' => 'IN',
            );
        }
    }
    
    $course_query = new WP_Query($course_args);
    if(function_exists('relevanssi_do_query')) {
        relevanssi_do_query($course_query);
    }
    
    if($course_query->have_posts()) {
        foreach($course_query->posts as $post){
            // Start Date
            $post->course_starts_string = isset($post->themeMeta_Course_Start) && $post->themeMeta_Course_Start ? date('F Y', strtotime($post->themeMeta_Course_Start)) : false;

            // Departments
            $post->departments = get_the_terms($post->ID, 'department');
            $post->departments_string = $post->departments && !is_wp_error($post->departments) ? implode(', ', wp_list_pluck($post->departments, 'name')) : false;
        }
        $courses = $course_query->posts;
        wp_reset_postdata();
    }
    
    $found_courses = $course_query->found_posts;