<?php

    $old_people = $live_db->get_results("
        SELECT	*
        FROM	{$live_db->prefix}posts p
        WHERE	p.post_type = 'people'
        AND		p.post_status IN ('publish', 'draft', 'private')
        /*AND     ID = 12009*/
    ", ARRAY_A);

    if($old_people)
    {
        $old_people_ids = wp_list_pluck($old_people, 'ID');
        
        $get = get_posts(array(
            'post_type' => 'people',
            'post_status' => array('publish', 'draft', 'private'),
            'posts_per_page' => -1,
            'meta_key' => 'themeMigration_oldID',
            'meta_value' => $old_people_ids,
            'meta_compare' => 'IN'
        ));

        $migration_ids = array();
        foreach ($get as $new_person) {
            $old_id = get_post_meta($new_person->ID, 'themeMigration_oldID', true);
            if ($old_id) {
                $migration_ids[$old_id] = $new_person->ID;
            }
        }

        // // Get all terms in the 'department' taxonomy, including empty ones
        // $departments = get_terms(array(
        //     'taxonomy'   => 'department',
        //     'hide_empty' => false, // include empty terms
        // ));

        // // Initialize the mapping array
        // $department_migration_map = array();

        // if (!is_wp_error($departments) && !empty($departments)) {
        //     foreach ($departments as $term) {
        //         // Get the term meta (replace 'themeMigration_oldID' with your actual meta key)
        //         $old_id = get_term_meta($term->term_id, 'themeMigration_oldID', true);

        //         if ($old_id) {
        //             // Map old ID => new term_id
        //             $department_migration_map[$old_id] = $term->term_id;
        //         }
        //     }
        // }


        include_once('support.gutenberg-parts-people.php');

        foreach($old_people as $old_person)
        {
            if(isset($migration_ids[$old_person['ID']])) 
            {
                echo 'People migration found: ' . $migration_ids[$old_person['ID']] . ' for old ID ' . $old_person['ID'] . '<br/>';
                $new_person_id = $migration_ids[$old_person['ID']];
                $new_person = get_post($new_person_id);

                // -----------------------------
                // Grab all old post meta for this course
                // -----------------------------
                $old_meta_rows = $live_db->get_results($live_db->prepare("
                    SELECT meta_key, meta_value
                    FROM {$live_db->prefix}postmeta
                    WHERE post_id = %d
                ", $old_person['ID']), ARRAY_A);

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

                $people_content = array();

                $person_first_name = isset($old_meta['first_name']) ? $old_meta['first_name'] : '';
                $person_last_name = isset($old_meta['last_name']) ? $old_meta['last_name'] : '';
                $person_role = isset($old_meta['job_title']) ? $old_meta['job_title'] : '';

                $image_id = get_post_meta($new_person_id, 'themeMeta_General_ListingImageID', true);
                $profile_image = array();
                if($image_id)
                {
                    
                    $profile_image = array(
                        'url' => wp_get_attachment_image_url($image_id, 'theme-750'),
                        'id' => $image_id,
                        'alt' => get_post_meta($image_id, '_wp_attachment_image_alt', true),
                        'height' => wp_get_attachment_metadata($image_id)['height'],
                    );
                }

                $about_content = isset($old_meta['about']) ? $old_meta['about'] : '';
                $about_content_more = isset($old_meta['about_read_more_text']) ? $old_meta['about_read_more_text'] : '';
                if($about_content)
                {
                    $people_content[] = setHeading('About', 2, 'small-title');
                    $people_content[] = Helpers::convert_to_blocks($about_content);
                    if($about_content_more)
                    {
                        $read_more_block = str_replace('[HIDDEN_CONTENT]', Helpers::convert_to_blocks($about_content_more), GUTENBERG_PARTS['read-more']);
                        $people_content[] = $read_more_block;
                    }
                    $people_content[] = setSegmentDivider('small');
                }

                $awards_count = isset($old_meta['awards']) ? intval($old_meta['awards']) : 0;
                if($awards_count)
                {
                    
                    $awards = array();
                    for($award_index = 0; $award_index < $awards_count; $award_index++)
                    {
                        $award_item = isset($old_meta['awards_' . $award_index . '_award_text']) ? $old_meta['awards_' . $award_index . '_award_text'] : '';
                        if($award_item)
                        {
                            $awards[] = $award_item;
                        }
                    }
                    if($awards)
                    { 
                        $people_content[] = setHeading('Awards', 2, 'small-title');
                        $people_content[] = setList($awards, 'standard-text');
                        $people_content[] = setSegmentDivider('small');
                    }
                    
                }

                $content_section_count = isset($old_meta['people_content']) ? intval($old_meta['people_content']) : 0;
                if($content_section_count)
                {
                    for($sec_index = 0; $sec_index < $content_section_count; $sec_index++)
                    {
                        $sec_title = isset($old_meta['people_content_' . $sec_index . '_title']) ? $old_meta['people_content_' . $sec_index . '_title'] : '';
                        $sec_content = isset($old_meta['people_content_' . $sec_index . '_content']) ? $old_meta['people_content_' . $sec_index . '_content'] : '';
                        $sec_content_more = isset($old_meta['people_content_' . $sec_index . '_read_more_content']) ? $old_meta['people_content_' . $sec_index . '_read_more_content'] : '';

                        if($sec_title)
                        {
                            $people_content[] = setHeading($sec_title, 2, 'small-title');
                        }
                        if($sec_content)
                        {
                            $people_content[] = Helpers::convert_to_blocks($sec_content);
                        }
                        if($sec_content_more)
                        {
                            $read_more_block = str_replace('[HIDDEN_CONTENT]', Helpers::convert_to_blocks($sec_content_more), GUTENBERG_PARTS['read-more']);
                            $people_content[] = $read_more_block;
                        }
                        $people_content[] = setSegmentDivider('small');
                    }
                }

                $chiPrintsURL = isset($old_meta['chiprints_url']) ? $old_meta['chiprints_url'] : false;
                if($chiPrintsURL)
                {
                    $people_content[] = setHeading('Research Output', 2, 'small-title');
                    $people_content[] = '<!-- wp:fc-block/fc-people-chiprint /-->';
                    $people_content[] = setSegmentDivider('small');
                }

                //$old_department_ids = isset($old_meta['department']) && is_array($old_meta['department']) ? array_map('intval', $old_meta['department']) : array();
                $get_terms = get_the_terms($new_person_id, 'department');
                $new_department_ids  = $get_terms ? wp_list_pluck($get_terms, 'term_id') : [];
                // foreach($old_department_ids as $old_dept_id)
                // {
                //     if(isset($department_migration_map[$old_dept_id]))
                //     {
                //         $new_department_ids[] = $department_migration_map[$old_dept_id];
                //     }
                // }
                if($new_department_ids)
                {
                    $extra_content = setDepartmentStaff($new_department_ids);
                }
               
                if($people_content || $extra_content)
                {
                    $people_content_combined = implode("\n", $people_content);
                    $final_people_content = setPeopleContainer($new_person->post_title, $person_role, $profile_image, $people_content_combined, $extra_content ?? false);

                    wp_update_post([
                        'ID'           => $new_person_id,
                        'post_content' => $final_people_content,
                    ]);
                }

                


                // $people_content = $pattern_content;
                // $people_content = str_replace('[PERSON_NAME]', esc_html($new_person->post_title), $people_content);

                // $job_role = get_post_meta($new_person_id, 'themeMeta_peopleJobTitle', true);
                // $job_role = $job_role ? $job_role : '';
                // $people_content = str_replace('[PERSON_ROLE]', esc_html($job_role), $people_content);

                // $image_atts_originial = '<!-- wp:fc-block/fc-background-image {"imageURL":"http://university-of-chichester.local/wp-content/uploads/2022/01/Image-to-follow.jpg","imageID":7797,"imageAlt":"","imageWidth":600,"imageHeight":600,"imageSrcSet":"https://university-of-chichester.local/wp-content/uploads/2022/01/Image-to-follow-150x150.jpg 150w, https://university-of-chichester.local/wp-content/uploads/2022/01/Image-to-follow-300x300.jpg 300w, https://university-of-chichester.local/wp-content/uploads/2022/01/Image-to-follow.jpg 600w","borderRadius":15} -->';
                // $image_atts = $image_atts_originial;

                // $image_tag_original = '<img class="fg-img  undefined-image" src="http://university-of-chichester.local/wp-content/uploads/2022/01/Image-to-follow.jpg" alt="" width="600" height="600" srcset="https://university-of-chichester.local/wp-content/uploads/2022/01/Image-to-follow-150x150.jpg 150w, https://university-of-chichester.local/wp-content/uploads/2022/01/Image-to-follow-300x300.jpg 300w, https://university-of-chichester.local/wp-content/uploads/2022/01/Image-to-follow.jpg 600w" style="max-height:none;width:100%;margin:auto;border-radius:15%;margin-bottom:0px;box-shadow:none"/>';
                // $image_tag = $image_tag_original;
                
                // $image_id = get_post_meta($new_person_id, 'themeMeta_General_ListingImageID', true);
                

                // if($image_id) 
                // { 
                //     $image_atts = str_replace('"imageID":7797', '"imageID":' . esc_attr($image_id), $image_atts); 
                    

                //     $image_url = get_post_meta($new_person_id, 'themeMeta_General_ListingImageURL', true);
                //     $image_url = $image_url ? $image_url : wp_get_attachment_url($image_id);
                //     $image_atts = str_replace('"imageURL":"http://university-of-chichester.local/wp-content/uploads/2022/01/Image-to-follow.jpg"', '"imageURL":"' . esc_url($image_url) . '"', $image_atts);
                //     $image_tag = str_replace('src="http://university-of-chichester.local/wp-content/uploads/2022/01/Image-to-follow.jpg"', 'src="' . esc_url(wp_get_attachment_url($image_id)) . '"', $image_tag);

                //     $metadata = wp_get_attachment_metadata($image_id);
                //     $image_atts = str_replace('"imageWidth":600', '"imageWidth":' . esc_attr($metadata['width']), $image_atts);
                //     $image_atts = str_replace('"imageHeight":600', '"imageHeight":' . esc_attr($metadata['height']), $image_atts);
                //     $image_tag = str_replace('width="600"', 'width="' . esc_attr($metadata['width']) . '"', $image_tag);
                //     $image_tag = str_replace('height="600"', 'height="' . esc_attr($metadata['height']) . '"', $image_tag);

                //     $srcset = wp_get_attachment_image_srcset($image_id);
                //     $image_atts = str_replace('"imageSrcSet":"https://university-of-chichester.local/wp-content/uploads/2022/01/Image-to-follow-150x150.jpg 150w, https://university-of-chichester.local/wp-content/uploads/2022/01/Image-to-follow-300x300.jpg 300w, https://university-of-chichester.local/wp-content/uploads/2022/01/Image-to-follow.jpg 600w"', '"imageSrcSet":"' . esc_attr($srcset) . '"', $image_atts);
                //     $image_tag = str_replace('srcset="https://university-of-chichester.local/wp-content/uploads/2022/01/Image-to-follow-150x150.jpg 150w, https://university-of-chichester.local/wp-content/uploads/2022/01/Image-to-follow-300x300.jpg 300w, https://university-of-chichester.local/wp-content/uploads/2022/01/Image-to-follow.jpg 600w"', 'srcset="' . esc_attr($srcset) . '"', $image_tag);
                    
                // }
                

                // $people_content = str_replace($image_atts_originial, $image_atts, $people_content);
                // $people_content = str_replace($image_tag_original, $image_tag, $people_content);
                
                // //echo $image_atts_originial."\n".$image_atts."\n\n\n\n".$people_content; exit;
                // //Helpers::prePrint($people_content, true);

                // wp_update_post([
                //     'ID'           => $new_person_id,
                //     'post_content' => $people_content,
                // ]);
            }
        }
        
    }