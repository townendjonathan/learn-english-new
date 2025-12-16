<?php

    $attachment_cache = [];

    $old_courses = $live_db->get_results("
        SELECT	*
        FROM	{$live_db->prefix}posts p
        WHERE	p.post_type = 'course'
        AND		p.post_status IN ('publish', 'draft', 'private')
        /*AND id = 9499*/
    ", ARRAY_A);

    $distinct_content_types = array();
    $distinc_backgrounds = array();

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

        // Get all Old People
        $get = get_posts(array(
            'post_type' => 'people',
            'post_status' => array('publish', 'draft', 'private'),
            'posts_per_page' => -1,
            'meta_key' => 'themeMigration_oldID',
        ));

        $people_migrations = array();
        foreach ($get as $new_person) {
            $old_id = get_post_meta($new_person->ID, 'themeMigration_oldID', true);
            if ($old_id) {
                $people_migrations[$old_id] = $new_person->ID;
            }
        }


        // Get all Old Modules
        $get = get_posts(array(
            'post_type' => 'course_modules',
            'post_status' => array('publish', 'draft', 'private'),
            'posts_per_page' => -1,
            'meta_key' => 'themeMigration_oldID',
        ));

        $modules_migrations = array();
        foreach ($get as $new_module) {
            $old_id = get_post_meta($new_module->ID, 'themeMigration_oldID', true);
            if ($old_id) {
                $modules_migrations[$old_id] = $new_module->ID;
            }
        }

        $colour_matches = array(
            'bg-default' => false,
            'bg-neutral-1' => 'light-blue',
            'bg-white' => false,
            'bg-neutral-3' => 'dark-grey',
            'bg-blue-dark' => 'dark-blue',
            'bg-grey-light' => 'light-grey',
            'bg-neutral-2' => 'blue-grey',
            'bg-grey-dark' => 'very-dark-grey'
        );
        

        include_once('support.gutenberg-parts-course.php');
        //Helpers::prePrint($gutenberg_parts, true);
        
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

                $course_content = array();
                $sections_count = isset($old_meta['course_page_sections']) && $old_meta['course_page_sections'] ? intval($old_meta['course_page_sections']) : 0;
                if($sections_count)
                {

                    // Loop through potential sections
                    for($sec_index=0; $sec_index < $sections_count; $sec_index++)
                    {
                        $sec_title = isset($old_meta["course_page_sections_{$sec_index}_section_title"]) ? trim($old_meta["course_page_sections_{$sec_index}_section_title"]) : false;
                        $sec_sub_title = isset($old_meta["course_page_sections_{$sec_index}_section_subtitle"]) ? $old_meta["course_page_sections_{$sec_index}_section_subtitle"] : false;
                                            
                        $section_content = array();
                        $section_elements = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields"]) && $old_meta["course_page_sections_{$sec_index}_course_layout_fields"] && is_array($old_meta["course_page_sections_{$sec_index}_course_layout_fields"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields"] : array();

                        $section_background = isset($old_meta["course_page_sections_{$sec_index}_section_bg_class"]) ? $old_meta["course_page_sections_{$sec_index}_section_bg_class"] : false;
                        if($section_background && !in_array($section_background, $distinc_backgrounds))
                        {
                            $distinc_backgrounds[] = $section_background;
                        }
                        
                        // Loop through potential content segments
                        foreach($section_elements as $ele_index => $ele_type)
                        {
                            if(!in_array($ele_type, $distinct_content_types))
                            {
                                $distinct_content_types[] = $ele_type;
                            }

                            if($ele_type == 'content')
                            {
                                $ele_content = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_content"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_content"] : false;

                                $section_content[] = Helpers::convert_to_blocks($ele_content);
                            }
                            elseif($ele_type == 'content_columns')
                            {
                                $column_count = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_content_columns"]) && $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_content_columns"] ? intval($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_content_columns"]) : 0;
                                if($column_count)
                                {
                                    $columns = array();
                                    for($col_index = 0; $col_index < $column_count; $col_index++)
                                    {
                                        $col_title = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_content_columns_{$col_index}_content_title"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_content_columns_{$col_index}_content_title"] : false;
                                        $col_content = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_content_columns_{$col_index}_content_less"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_content_columns_{$col_index}_content_less"] : false;
                                        $col_content_more = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_content_columns_{$col_index}_content_more"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_content_columns_{$col_index}_content_more"] : false;

                                        $col_build = array();
                                        if($col_title)
                                        {
                                            $col_build[] = setHeading($col_title);
                                        }
                                        if($col_content)
                                        {
                                            $col_build[] = Helpers::convert_to_blocks($col_content);
                                        }
                                        if($col_content_more)
                                        {
                                            $col_build[] = str_replace('[HIDDEN_CONTENT]', Helpers::convert_to_blocks($col_content_more), GUTENBERG_PARTS['read-more']);
                                        }

                                        if($col_build)
                                        {
                                            $columns[] = implode("\n", $col_build);
                                        }
                                    }
                                    if($columns)
                                    {
                                        // Prepare column content
                                        $column_content = GUTENBERG_PARTS['content-columns'];
                                        $column_content = str_replace('[COLUMN_LEFT]', isset($columns[0]) ? $columns[0] : '', $column_content);
                                        $column_content = str_replace('[COLUMN_RIGHT]', isset($columns[1]) ? $columns[1] : '', $column_content);

                                        $section_content[] = $column_content;
                                    }
                                }
                            }
                            elseif($ele_type == 'content_collapsible')
                            {
                                $ele_title = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_content_title"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_content_title"] : false;
                                if($ele_title)
                                {
                                    $section_content[] = setHeading($ele_title);
                                }
                                
                                $ele_content = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_content_less"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_content_less"] : false;
                                $section_content[] = Helpers::convert_to_blocks($ele_content);
                                
                                $ele_content_more = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_content_more"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_content_more"] : false;
                                if($ele_content_more)
                                {
                                    $section_content[] = str_replace('[HIDDEN_CONTENT]', Helpers::convert_to_blocks($ele_content_more), GUTENBERG_PARTS['read-more']);
                                }
                            }
                            elseif($ele_type == 'checklist')
                            {
                                $ele_title = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_checklist_title"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_checklist_title"] : false;
                                if($ele_title)
                                {
                                    $section_content[] = setHeading($ele_title);
                                }

                                $item_count = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_checklist_items"]) && $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_checklist_items"] ? intval($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_checklist_items"]) : 0;
                                if($item_count)
                                {
                                    $checklist_items = array();
                                    for($cl_index = 0; $cl_index < $item_count; $cl_index++)
                                    {
                                        $item_text = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_checklist_items_{$cl_index}_text"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_checklist_items_{$cl_index}_text"] : false;
                                        $item_url = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_checklist_items_{$cl_index}_url"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_checklist_items_{$cl_index}_url"] : false;
                                        if($item_text)
                                        {
                                            if($item_url)
                                            {
                                                $checklist_items[] = '<a href="' . esc_url($item_url) . '">' . esc_html($item_text) . '</a>';
                                            }
                                            else
                                            {
                                                $checklist_items[] = esc_html($item_text);
                                            }
                                        }
                                    }
                                    if(!empty($checklist_items))
                                    {
                                        
                                        $section_content[] = setList($checklist_items);
                                    }
                                }

                                $ele_additional_content = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_checklist_bottom_text"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_checklist_bottom_text"] : false;
                                if($ele_additional_content)
                                {
                                    $section_content[] = Helpers::convert_to_blocks($ele_additional_content);
                                }
                            }
                            elseif($ele_type == 'media_carousel_style_1')
                            {
                                $videos = array();
                                $video_count = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_media_carousel_style_1_items"]) && $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_media_carousel_style_1_items"] ? intval($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_media_carousel_style_1_items"]) : 0;
                                if($video_count)
                                {
                                    for($vc_index = 0; $vc_index < $video_count; $vc_index++)
                                    {
                                        $video_code = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_media_carousel_style_1_items_{$vc_index}_video_oembed"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_media_carousel_style_1_items_{$vc_index}_video_oembed"] : false;
                                        $video_title = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_media_carousel_style_1_items_{$vc_index}_title"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_media_carousel_style_1_items_{$vc_index}_title"] : false;
                                        $video_text = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_media_carousel_style_1_items_{$vc_index}_caption"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_media_carousel_style_1_items_{$vc_index}_caption"] : false;
                                        $old_image_id = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_media_carousel_style_1_items_{$vc_index}_image"]) ? intval($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_media_carousel_style_1_items_{$vc_index}_image"]) : 0;
                                        $image_match = $old_image_id ? get_new_attachment($old_image_id, $attachment_cache, 'theme-750') : null;
                                        $image_id = $image_match ? $image_match['id'] : false;
                                        $image_url = $image_match ? $image_match['url'] : false;

                                        if($video_code)
                                        {
                                            $videos[] = array(
                                                'video_code'  => $video_code,
                                                'video_title' => $video_title,
                                                'video_text'  => $video_text,
                                                'image_id'    => $image_id,
                                                'image_url'   => $image_url,
                                            );
                                        }
                                    }
                                    if(!empty($videos))
                                    {
                                        $section_content[] = setVideoCarousel($videos);
                                    }
                                }
                            }
                            elseif($ele_type == 'short_youtube_block')
                            {
                                $ele_title = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_short_youtube_block_title"]) && $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_short_youtube_block_title"] ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_short_youtube_block_title"] : false;
                                $ele_content = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_short_youtube_block_content"]) && $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_short_youtube_block_content"] ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_short_youtube_block_content"] : false;
                                
                                $video_code = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_short_youtube_block_video_oembed"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_short_youtube_block_video_oembed"] : false;
                                if($video_code)
                                {
                                    $old_image_id = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_short_youtube_block_image"]) ? intval($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_short_youtube_block_image"]) : 0;
                                    $image_match = $old_image_id ? get_new_attachment($old_image_id, $attachment_cache) : null;
                                    $image_id = $image_match ? $image_match['id'] : false;
                                    $image_url = $image_match ? $image_match['url'] : false;
                                    
                                    $this_content = array();
                                    if($ele_title)
                                    { 
                                        $this_content[] = setHeading($ele_title);
                                    }
                                    
                                    $this_content[] = Helpers::convert_to_blocks($ele_content);
                                    $this_content = implode("\n", $this_content);
                                    //Helpers::prePrint(setContentVideoShort($this_content, $video_code, $image_url, $image_id), true);
                                    $section_content[] = setContentVideoShort($this_content, $video_code, $image_url, $image_id);
                                }
                                else
                                {
                                    if($ele_title)
                                    {
                                        $section_content[] = setHeading($ele_title);
                                    }
                                    
                                    $section_content[] = Helpers::convert_to_blocks($ele_content);
                                }
                            }
                            elseif($ele_type == 'testimonials')
                            {
                                $testimonial_count = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_testimonials_items"]) && $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_testimonials_items"] ? intval($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_testimonials_items"]) : 0;   
                                if($testimonial_count)
                                {
                                    $testimonials = array();
                                    for($t_index = 0; $t_index < $testimonial_count; $t_index++)
                                    {
                                        $testimonial_text = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_testimonials_items_{$t_index}_quote"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_testimonials_items_{$t_index}_quote"] : false;
                                        $testimonial_credit = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_testimonials_items_{$t_index}_cite_author"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_testimonials_items_{$t_index}_cite_author"] : false;
                                        $testimonial_title = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_testimonials_items_{$t_index}_cite_description"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_testimonials_items_{$t_index}_cite_description"] : false;

                                        $old_image_id = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_testimonials_items_{$t_index}_image"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_testimonials_items_{$t_index}_image"] : false;
                                        $image_match = $old_image_id ? get_new_attachment($old_image_id, $attachment_cache, 'theme-500') : null;
                                        $image_id = $image_match ? $image_match['id'] : false;
                                        $image_url = $image_match ? $image_match['url'] : false;
                                        $image_alt = $image_id ? get_post_meta($image_id, '_wp_attachment_image_alt', true) : '';

                                        if($testimonial_text)
                                        {
                                            if($image_id) 
                                            {
                                                $testimonials[] = array(
                                                    'text' => $testimonial_text,
                                                    'credit' => $testimonial_credit,
                                                    'title' => $testimonial_title,
                                                    'image_id' => $image_id,
                                                    'image_url' => $image_url,
                                                    'image_alt' => $image_alt,
                                                    'image_width' => null,
                                                    'image_height' => null
                                                );
                                            }
                                            else
                                            {
                                                $testimonials[] = array(
                                                    'text' => $testimonial_text,
                                                    'credit' => $testimonial_credit,
                                                    'title' => $testimonial_title
                                                );
                                            }
                                        }
                                    }
                                    if(!empty($testimonials))
                                    { 
                                        $section_content[] = setCustomTestimonials($testimonials);
                                    }
                                }
                            }
                            elseif($ele_type == 'alert')
                            {
                                $ele_content = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_alert_content"]) && $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_alert_content"] ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_alert_content"] : false;
                                if($ele_content)
                                {
                                    $alert_block = GUTENBERG_PARTS['alert'];
                                    $alert_block = str_replace('[ALERT_CONTENT]', Helpers::convert_to_blocks($ele_content), $alert_block);
                                    
                                    $section_content[] = $alert_block;
                                }
                            }
                            elseif($ele_type == 'image_repeater')
                            {
                                $image_count = $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_image_repeater_images"] ? intval($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_image_repeater_images"]) : 0;
                                if($image_count)
                                {
                                    $columns = array();
                                    for($img_index = 0; $img_index < $image_count; $img_index++)
                                    {
                                        $old_image_id = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_image_repeater_images_{$img_index}_image"]) ? intval($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_image_repeater_images_{$img_index}_image"]) : 0;
                                        $image_match = $old_image_id ? get_new_attachment($old_image_id, $attachment_cache, 'theme-500') : null;
                                        $image_id = $image_match ? $image_match['id'] : false;
                                        $image_url = $image_match ? $image_match['url'] : false;
                                        $image_alt = $image_id ? get_post_meta($image_id, '_wp_attachment_image_alt', true) : '';

                                        if($image_id && $image_url)
                                        {
                                            $columns[] = array(
                                                'image_id' => $image_id,
                                                'image_url' => $image_url,
                                                'image_alt' => $image_alt,
                                                'image_height' => null,
                                                'image_width' => null
                                            );
                                        }
                                    }
                                    
                                    if(!empty($columns))
                                    {
                                        $col_count = count($columns) <= 3 ? 3 : 4;
                                        $section_content[] = setImageRepeater($col_count, $columns);
                                    }
                                }
                            }
                            elseif($ele_type == 'page_tile_link')
                            {
                                $tile_count = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_page_tile_link_items"]) ? intval($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_page_tile_link_items"]) : 0;
                                if($tile_count)
                                {
                                    $tiles = array();
                                    for($t_index = 0; $t_index < $tile_count; $t_index++)
                                    {
                                        $old_image_id = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_page_tile_link_items_{$t_index}_image"]) ? intval($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_page_tile_link_items_{$t_index}_image"]) : 0;
                                        $image_match = $old_image_id ? get_new_attachment($old_image_id, $attachment_cache, 'theme-500') : null;
                                        $image_id = $image_match ? $image_match['id'] : false;
                                        $image_url = $image_match ? $image_match['url'] : false;
                                        $image_alt = $image_id ? get_post_meta($image_id, '_wp_attachment_image_alt', true) : '';
                                        $image_height = $image_id ? wp_get_attachment_metadata($image_id)['height'] : null;

                                        $tile_title = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_page_tile_link_items_{$t_index}_title"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_page_tile_link_items_{$t_index}_title"] : false;
                                        $tile_content = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_page_tile_link_items_{$t_index}_caption"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_page_tile_link_items_{$t_index}_caption"] : false;
                                        $tile_url = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_page_tile_link_items_{$t_index}_url"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_page_tile_link_items_{$t_index}_url"] : false;
                                        $tile_link_target = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_page_tile_link_items_{$t_index}_link_target"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_page_tile_link_items_{$t_index}_link_target"] : '_self';
                                        $tile_new_tab = $tile_link_target === '_blank' ? true : false;

                                        if($tile_title && $tile_url)
                                        {
                                            $tiles[] = array(
                                                'image_id' => $image_id,
                                                'image_url' => $image_url,
                                                'image_alt' => $image_alt,
                                                'image_height' => $image_height,
                                                'tile_title'    => $tile_title,
                                                'tile_content'  => $tile_content,
                                                'link_url'      => $tile_url,
                                                'new_tab'  => $tile_new_tab
                                            );
                                        }
                                    }
                                    if($tiles)
                                    {
                                        
                                        $section_content[] = setPageTiles($tiles);
                                    }
                                }
                            }
                            elseif($ele_type == 'stats_repeater')
                            {
                                $ele_title = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_stats_repeater_title"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_stats_repeater_title"] : false;
                                if($ele_title)
                                {
                                    $section_content[] = setHeading($ele_title);
                                }

                                $stats_count = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_stats_repeater_items"]) ? intval($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_stats_repeater_items"]) : 0;
                                if($stats_count)
                                {
                                    $stats = array();
                                    for($s_index = 0; $s_index < $stats_count; $s_index++)
                                    {
                                        $stat_title = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_stats_repeater_items_{$s_index}_title_text"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_stats_repeater_items_{$s_index}_title_text"] : false;
                                        $stat_detail = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_stats_repeater_items_{$s_index}_subtitle_text"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_stats_repeater_items_{$s_index}_subtitle_text"] : false;
                                        $stat_other = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_stats_repeater_items_{$s_index}_description"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_stats_repeater_items_{$s_index}_description"] : false;

                                        if($stat_title || $stat_detail || $stat_other)
                                        {
                                            $stats[] = array(
                                                'title'  => $stat_title,
                                                'detail' => $stat_detail,
                                                'other'  => $stat_other,
                                            );
                                        }
                                    }
                                    if(!empty($stats))
                                    { 
                                        $section_content[] = setStatsRepeater($stats);
                                    }
                                }
                            }
                            elseif($ele_type == 'image')
                            {
                                $old_image_id = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_image"]) ? intval($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_image"]) : 0;
                                $image_match = $old_image_id ? get_new_attachment($old_image_id, $attachment_cache) : null;
                                $image_id = $image_match ? $image_match['id'] : false;
                                $image_url = $image_match ? $image_match['url'] : false;
                                $image_alt = $image_id ? get_post_meta($image_id, '_wp_attachment_image_alt', true) : '';
                                $image_width = $image_id ? wp_get_attachment_metadata($image_id)['width'] : null;
                                $image_height = $image_id ? wp_get_attachment_metadata($image_id)['height'] : null;
                                $image_srcset = $image_id ? wp_get_attachment_image_srcset($image_id, 'full') : '';
                                $section_content[] = setImageForeground($image_url, $image_id, $image_alt, $image_width, $image_height, $image_srcset);
                            }
                            elseif($ele_type == 'accordion')
                            {
                                $accordion_count = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_accordion_items"]) ? intval($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_accordion_items"]) : 0;
                                if($accordion_count)
                                {
                                    $accordions = array();
                                    for($a_index = 0; $a_index < $accordion_count; $a_index++)
                                    {
                                        $acc_title = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_accordion_items_{$a_index}_title"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_accordion_items_{$a_index}_title"] : false;
                                        $acc_content = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_accordion_items_{$a_index}_content"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_accordion_items_{$a_index}_content"] : false;

                                        if($acc_title && $acc_content)
                                        {
                                            $accordions[] = array(
                                                'title'   => $acc_title,
                                                'content' => Helpers::convert_to_blocks($acc_content),
                                            );
                                        }
                                    }
                                    if(!empty($accordions))
                                    { 
                                        $section_content[] = setAccordion($accordions);
                                    }
                                }
                            }
                            elseif($ele_type == 'lecturers')
                            {
                                $old_profile_ids = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_lecturers_posts"]) ? maybe_unserialize($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_lecturers_posts"]) : array();
                                if($old_profile_ids)
                                {
                                    $ele_title = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_lecturers_title"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_lecturers_title"] : false;
                                    if($ele_title)
                                    {
                                        $section_content[] = setHeading($ele_title);
                                    }
                                    
                                    $course_title = get_the_title($new_course_id);
                                    $taxonomy = 'course_team';
                                    $term = term_exists($course_title, $taxonomy);

                                    if(!$term) {
                                        $term = wp_insert_term($course_title, $taxonomy);
                                    }
                                    $term_id = is_array($term) ? $term['term_id'] : $term;

                                    $new_profile_ids = array();

                                    foreach($old_profile_ids as $old_id) {
                                        if(isset($people_migrations[$old_id])) {
                                            $new_profile_ids[] = $people_migrations[$old_id];
                                        }
                                    }

                                    $new_profile_ids = array_unique($new_profile_ids);

                                    foreach($new_profile_ids as $person_id) {
                                        wp_set_object_terms(
                                            $person_id,
                                            intval($term_id),
                                            $taxonomy,
                                            true // APPEND, do NOT overwrite existing course_teams terms
                                        );
                                    }
                                    $section_content[] = '<!-- wp:fc-block/fc-people-slider {"active_course_team":"'.$term_id.'"} /-->';
                                }
                            }
                            elseif($ele_type == 'course_semesters')
                            {
                                $semester_count = isset($old_meta["course_semesters"]) ? intval($old_meta["course_semesters"]) : 0;
                                if($semester_count)
                                {
                                    $semesters = array();
                                    for($sem_index = 0; $sem_index < $semester_count; $sem_index++)
                                    {
                                        $sem_title = isset($old_meta["course_semesters_{$sem_index}_year"]) ? $old_meta["course_semesters_{$sem_index}_year"] : false;
                                        $sem_module_ids = isset($old_meta["course_semesters_{$sem_index}_course_modules"]) ? maybe_unserialize($old_meta["course_semesters_{$sem_index}_course_modules"]) : array();
                                        
                                        if($sem_title && $sem_module_ids)
                                        { 
                                            $modules = array();
                                            foreach($sem_module_ids as $old_mod_id)
                                            {
                                                if(isset($modules_migrations[$old_mod_id]))
                                                {
                                                    $new_mod_id = $modules_migrations[$old_mod_id];
                                                    
                                                    $modules[] = $new_mod_id;
                                                }
                                            }
                                            
                                            if(!empty($modules))
                                            {
                                                $semesters[] = array(
                                                    'title'   => $sem_title,
                                                    'modules' => $modules
                                                );
                                            }
                                        }
                                    }
                                    if(!empty($semesters))
                                    { 
                                        $section_content[] = setSemesters($semesters);
                                    }
                                }
                            }
                            elseif($ele_type == 'media_carousel_style_2')
                            {
                                $slide_count = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_media_carousel_style_2_items"]) ? intval($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_media_carousel_style_2_items"]) : 0;
                                if($slide_count)
                                {
                                    $ele_title = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_media_carousel_style_2_title"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_media_carousel_style_2_title"] : false;
                                    if($ele_title)
                                    {
                                        $section_content[] = setHeading($ele_title);
                                    }

                                    $slides = array();
                                    for($slide_index = 0; $slide_index < $slide_count; $slide_index++)
                                    {
                                        $slide_title = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_media_carousel_style_2_items_{$slide_index}_title"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_media_carousel_style_2_items_{$slide_index}_title"] : false;
                                        $slide_content = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_media_carousel_style_2_items_{$slide_index}_summary"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_media_carousel_style_2_items_{$slide_index}_summary"] : false;
                                        $slide_video = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_media_carousel_style_2_items_{$slide_index}_video_oembed"]) ? $old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_media_carousel_style_2_items_{$slide_index}_video_oembed"] : false;
                                        
                                        $slide_image_id_old = isset($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_media_carousel_style_2_items_{$slide_index}_image"]) ? intval($old_meta["course_page_sections_{$sec_index}_course_layout_fields_{$ele_index}_media_carousel_style_2_items_{$slide_index}_image"]) : 0;
                                        $image_match = $slide_image_id_old ? get_new_attachment($slide_image_id_old, $attachment_cache, 'theme-750') : null;
                                        $image_id = $image_match ? $image_match['id'] : false;
                                        $image_url = $image_match ? $image_match['url'] : false;
                                        $image_alt = $image_id ? get_post_meta($image_id, '_wp_attachment_image_alt', true) : '';
                                        $image_height = $image_id ? wp_get_attachment_metadata($image_id)['height'] : null;
                                        $image_width = $image_id ? wp_get_attachment_metadata($image_id)['width'] : null;

                                        $slides[] = array(
                                            'title'       => $slide_title,
                                            'content'     => Helpers::convert_to_blocks($slide_content),
                                            'video_code'  => $slide_video,
                                            'image_id'    => $image_id,
                                            'image_url'   => $image_url,
                                            'image_alt'   => $image_alt,
                                            'image_height'=> $image_height,
                                            'image_width' => $image_width
                                        );
                                    }
                                    if(!empty($slides))
                                    { 
                                        $section_content[] = setContentSlides($slides);  
                                    }
                                }
                            }
                        }
                        
                        if($section_content)
                        { 
                            $sec_colour = $section_background && isset($colour_matches[$section_background]) ? $colour_matches[$section_background] : false;
                            
                            $course_content[] = setCourseContentSection(
                                $sec_title,
                                $sec_title,
                                $sec_sub_title,
                                implode("\n", $section_content),
                                $sec_colour
                            );
                        }   
                        
                    }

                    $course_content = setCourseContainer(implode("\n", $course_content));
                    
                    wp_update_post([
                        'ID'           => $new_course_id,
                        'post_content' => $course_content,
                    ]);
                    
                }
                
            }
        }
        
    }

    echo '<h1>Distinct Content Types Found:</h1>';
    Helpers::prePrint($distinct_content_types);

    echo '<h1>Distinct Section Backgrounds Found:</h1>';
    Helpers::prePrint($distinc_backgrounds);

    /**
     * Get the new attachment ID and URL based on the old attachment ID.
     * Caches the result for future lookups.
     *
     * @param int   $old_attachment_id The old attachment ID to look up.
     * @param array &$attachment_cache Reference to the cache array.
     *
     * @return array|null Returns ['id' => new_id, 'url' => new_url] or null if not found.
     */
    function get_new_attachment($old_attachment_id, &$attachment_cache, $image_size = null)
    {
        // Check cache first
        if (isset($attachment_cache[$old_attachment_id])) {
            return $attachment_cache[$old_attachment_id];
        }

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

            $new_attachment_url = $image_size ? wp_get_attachment_image_url($new_attachment_id, $image_size) : wp_get_attachment_url($new_attachment_id);

            // Store in cache for future reference
            $attachment_cache[$old_attachment_id] = [
                'id'  => $new_attachment_id,
                'url' => $new_attachment_url,
            ];

            return $attachment_cache[$old_attachment_id];
        }

        // Could not find attachment
        return null;
    }