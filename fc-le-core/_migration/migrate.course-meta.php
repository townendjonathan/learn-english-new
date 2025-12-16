<?php

    $meta_connections = array(
        'custom_hero_banner_title' => 'themeMeta_Course_Banner_OverrideTitle',
        'positioning' => 'themeMeta_Course_Banner_PositioningTitle',
        'summary' => 'themeMeta_All_Excerpt',
        'course_banner_text' => 'themeMeta_Course_Banner_OtherText',
        'course_length' => 'themeMeta_Course_Length',
        'ucas_code' => 'themeMeta_Course_UCASCode',
        'institution' => 'themeMeta_Course_InstitutionCode',
        'kis_course_id' => 'themeMeta_Course_KISID',
        'kis_mode' => 'themeMeta_Course_KISMode',
        'apply_now_button_text' => 'themeMeta_Course_ButtonText',
        'apply_now_button_link' => 'themeMeta_Course_ButtonURL',
        'button_text' => 'themeMeta_Course_Banner_ButtonText',
        'button_link' => 'themeMeta_Course_Banner_ButtonURL',
        '_thumbnail_id' => '_thumbnail_id'
    );

    $image_keys = array(
        'banner_image' => array('id' => 'themeMeta_Course_Banner_ImageID', 'url' => 'themeMeta_Course_Banner_ImageURL'),
        '_thumbnail_id' => array('id' => 'themeMeta_General_ListingImageID', 'url' => 'themeMeta_General_ListingImageURL')
    );
    $attachment_cache = [];

    // Campus migration matching
    $new_campuses = get_posts([
        'post_type'      => 'campus',
        'posts_per_page' => -1,
        'post_status'    => ['publish', 'draft', 'private'],
        'meta_key'       => 'themeMigration_oldID',
    ]);
    $campus_migration_ids = [];
    foreach($new_campuses as $campus)
    {
        $old_id = get_post_meta($campus->ID, 'themeMigration_oldID', true);
        if($old_id)
        {
            $campus_migration_ids[$old_id] = $campus->ID;
        }
    }
    

    $old_courses = $live_db->get_results("
        SELECT	*
        FROM	{$live_db->prefix}posts p
        WHERE	p.post_type = 'course'
        AND		p.post_status IN ('publish', 'draft', 'private')
    ", ARRAY_A);

    if($old_courses)
    {
        $old_course_ids = wp_list_pluck($old_courses, 'ID');
        
        $get = get_posts(array(
            'post_type' => 'course',
            'post_status' => array('publish', 'draft', 'private'),
            'posts_per_page' => -1,
            'meta_key' => 'themeMigration_oldID',
            'meta_value' => $old_course_ids,
            'meta_compare' => 'IN'
        ));

        $migration_ids = array();
        foreach ($get as $new_course) {
            $old_id = get_post_meta($new_course->ID, 'themeMigration_oldID', true);
            if ($old_id) {
                $migration_ids[$old_id] = $new_course->ID;
            }
        }
        
        foreach($old_courses as $old_course)
        {
            if(isset($migration_ids[$old_course['ID']])) 
            {
                echo 'Course migration found: ' . $migration_ids[$old_course['ID']] . ' for old ID ' . $old_course['ID'] . '<br/>';
                $new_course_id = $migration_ids[$old_course['ID']];

                // -----------------------------
                // Grab all old post meta for this course
                // -----------------------------
                $old_meta_rows = $live_db->get_results($live_db->prepare("
                    SELECT meta_key, meta_value
                    FROM {$live_db->prefix}postmeta
                    WHERE post_id = %d
                ", $old_course['ID']), ARRAY_A);

                $old_meta = [];

                if ($old_meta_rows) {
                    foreach ($old_meta_rows as $meta) {
                        // skip keys starting with underscore
                        if (strpos($meta['meta_key'], '_') === 0 && $meta['meta_key'] !== '_thumbnail_id') {
                            continue;
                        }
                        // maybe_unserialize in case the value is serialized
                        $old_meta[$meta['meta_key']] = maybe_unserialize($meta['meta_value']);
                    }
                }
                Helpers::prePrint($old_meta);
                
                // Like for Like migration
                foreach($meta_connections as $old_key => $new_key) 
                {
                    if(isset($old_meta[$old_key]))
                    {
                        $value = $old_meta[$old_key];

                        // Save to new course
                        update_post_meta($new_course_id, $new_key, $value);

                        //echo "Migrated meta '{$old_key}' → '{$new_key}' for course ID {$new_course_id}<br>";
                    }
                }

                // Image migration
                foreach ($image_keys as $old_key => $new_keys)
                {
                    if (!empty($old_meta[$old_key]))
                    {
                        $old_attachment_id = $old_meta[$old_key];

                        // Check cache first
                        if (isset($attachment_cache[$old_attachment_id])) {
                            $new_attachment_id  = $attachment_cache[$old_attachment_id]['id'];
                            $new_attachment_url = $attachment_cache[$old_attachment_id]['url'];
                        } else {
                            // Query the new attachment by _old_attachment_id
                            $new_attachment = get_posts([
                                'post_type'      => 'attachment',
                                'posts_per_page' => 1,
                                'meta_key'       => '_old_attachment_id',
                                'meta_value'     => $old_attachment_id,
                                'fields'         => 'ids',
                            ]);

                            if (!empty($new_attachment)) {
                                $new_attachment_id  = $new_attachment[0];
                                $new_attachment_url = get_permalink($new_attachment_id);

                                // Store in cache for future reference
                                $attachment_cache[$old_attachment_id] = [
                                    'id'  => $new_attachment_id,
                                    'url' => $new_attachment_url,
                                ];
                            } else {
                                // Could not find attachment
                                continue;
                            }
                        }

                        // Update the new course post meta with ID and URL
                        update_post_meta($new_course_id, $new_keys['id'], $new_attachment_id);
                        update_post_meta($new_course_id, $new_keys['url'], $new_attachment_url);

                        //echo "Mapped image '{$old_key}' for course ID {$new_course_id} → attachment ID {$new_attachment_id}<br>";
                    }
                }

                // Campus ID
                if(isset($old_meta['campus']) && isset($campus_migration_ids[$old_meta['campus']]))
                {
                    update_post_meta($new_course_id, 'themeMeta_Course_CampusID', $campus_migration_ids[$old_meta['campus']]);
                }

                // Start Date 
                if (isset($old_meta['course_start_date']) && !empty($old_meta['course_start_date'])) {
                    $date = DateTime::createFromFormat('Ymd', $old_meta['course_start_date']); 
                    $start_date = $date ? $date->format('Y-m-d') : null; 
                    update_post_meta($new_course_id, 'themeMeta_Course_Start', $start_date);
                }

                // Related Courses
                

                if(isset($old_meta['related_course']) && !empty($old_meta['related_course']) && is_array($old_meta['related_course']))
                {
                    $new_ids = [];

                    foreach($old_meta['related_course'] as $old_id) {
                        if ( isset( $migration_ids[ $old_id ] ) ) {
                            $new_ids[] = $migration_ids[ $old_id ];
                        }
                    }

                    if ( ! empty( $new_ids ) ) {
                        $new_ids = implode( ',', $new_ids );
                        update_post_meta( $new_course_id, 'themeMeta_Course_RelatedCourseIDs', $new_ids );
                    }
                }

                // Stats Migration
                $show_stats = isset($old_meta['show_stats_section']) && $old_meta['show_stats_section'] ? 'show' : 'hide';
                update_post_meta($new_course_id, 'themeMeta_Course_Stats_Show', $show_stats);

                $stats_loop = array('one', 'two', 'three');
                $stats = array();
                foreach($stats_loop as $stat_key)
                {
                    $stat = array(
                        'title' => isset($old_meta['stats_title_' . $stat_key]) ? $old_meta['stats_title_' . $stat_key] : '',
                        'subTitle' => isset($old_meta['stats_sub_title_' . $stat_key]) ? $old_meta['stats_sub_title_' . $stat_key] : '',
                        'detail' => isset($old_meta['stats_text_' . $stat_key]) ? $old_meta['stats_text_' . $stat_key] : ''
                    );
                    $stats[] = $stat;
                }
                update_post_meta($new_course_id, 'themeMeta_Course_Stats', json_encode($stats));

                // Banner Type
                $banner_type_connections = array(
                    'type-one' => 'standard',
                    'type-two' => 'split',
                    'type-three' =>'plain'
                );
                $banner_type = isset($old_meta['banner_type']) && $old_meta['banner_type'] && isset($banner_type_connections[$old_meta['banner_type']]) ? $banner_type_connections[$old_meta['banner_type']] : 'standard';
                update_post_meta($new_course_id, 'themeMeta_Course_Banner_Layout', $banner_type);
                
                if(isset($old_meta['content_ticks_0_content_ticks_text']) && !empty($old_meta['content_ticks_0_content_ticks_text'])) 
                {
                    $banner_list = array();
                    $i = 0;
                    while(isset($old_meta['content_ticks_' . $i . '_content_ticks_text']) && !empty($old_meta['content_ticks_' . $i . '_content_ticks_text'])) 
                    {
                        $banner_list[] = '<li>' . $old_meta['content_ticks_' . $i . '_content_ticks_text'] . '</li>';
                        $i++;
                    }
                    if($banner_list) 
                    {
                        $banner_list_html = implode('', $banner_list);
                        update_post_meta($new_course_id, 'themeMeta_Course_Banner_OtherList', $banner_list_html);
                    }
                }
                
            }
        }
    }