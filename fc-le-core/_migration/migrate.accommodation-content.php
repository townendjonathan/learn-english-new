<?php
    
    $attachment_cache = [];
    
    $old_accommodations = $live_db->get_results("
        SELECT	*
        FROM	{$live_db->prefix}posts p
        WHERE	p.post_type = 'accomodation'
        AND		p.post_status IN ('publish', 'draft', 'private')
        /*AND     ID = 12009*/
    ", ARRAY_A);

    if($old_accommodations)
    {
        $old_accommodations_ids = wp_list_pluck($old_accommodations, 'ID');
        
        $get = get_posts(array(
            'post_type' => 'accommodation',
            'post_status' => array('publish', 'draft', 'private'),
            'posts_per_page' => -1,
            'meta_key' => 'themeMigration_oldID',
            'meta_value' => $old_accommodations_ids,
            'meta_compare' => 'IN'
        ));

        $migration_ids = array();
        foreach ($get as $new_accommodation) {
            $old_id = get_post_meta($new_accommodation->ID, 'themeMigration_oldID', true);
            if ($old_id) {
                $migration_ids[$old_id] = $new_accommodation->ID;
            }
        }

        
        include_once('support.gutenberg-parts-accommodation.php');

        foreach($old_accommodations as $old_accommodation)
        {
            if(isset($migration_ids[$old_accommodation['ID']])) 
            {
                echo 'Accommodation migration found: ' . $migration_ids[$old_accommodation['ID']] . ' for old ID ' . $old_accommodation['ID'] . '<br/>';
                $new_accommodation_id = $migration_ids[$old_accommodation['ID']];
                $new_accommodation = get_post($new_accommodation_id);

                // -----------------------------
                // Grab all old post meta for this course
                // -----------------------------
                $old_meta_rows = $live_db->get_results($live_db->prepare("
                    SELECT meta_key, meta_value
                    FROM {$live_db->prefix}postmeta
                    WHERE post_id = %d
                ", $old_accommodation['ID']), ARRAY_A);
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

                $left_content = array();
                $left_content[] = setHeading('What to expect', 2, 'small-title');
                $left_content[] = Helpers::convert_to_blocks($old_accommodation['post_content']);

                if(isset($old_meta['button_link']) && !empty($old_meta['button_link']))
                {
                    $left_content[] = setButton(isset($old_meta['button_text']) && $old_meta['button_text'] ? $old_meta['button_text'] : 'Find out more', $old_meta['button_link'], 'left', 'dark-blue-border');
                }

                $right_content = array();
                
                $image_ids = isset($old_meta['images']) ? $old_meta['images'] : array();
                if($image_ids)
                {
                    $gallery_images = array();
                    foreach($image_ids as $old_image_id)
                    {
                        $image_match = $old_image_id ? get_new_attachment($old_image_id, $attachment_cache, 'theme-1000') : null;
                        if($image_match)
                        {
                            $gallery_images[] = array(
                                'id' => $image_match['id'],
                                'url' => $image_match['url'],
                                'alt' => get_post_meta($image_match['id'], '_wp_attachment_image_alt', true),
                                'height' => wp_get_attachment_metadata($image_match['id'])['height'],
                                'width' => wp_get_attachment_metadata($image_match['id'])['width'],
                            );
                        }
                    }
                    if($gallery_images)
                    {
                        $right_content[] = setImageSlider($gallery_images);
                    }
                }

                if(isset($old_meta['additional_information']) && !empty($old_meta['additional_information']))
                {
                    $right_content[] = setSegmentDivider('small');
                    $right_content[] = Helpers::convert_to_blocks($old_meta['additional_information']);
                }

                if(isset($old_meta['virtual_tour_button_link']) && !empty($old_meta['virtual_tour_button_link']))
                {
                    $right_content[] = setButton(isset($old_meta['virtual_tour_button_text']) && $old_meta['virtual_tour_button_text'] ? $old_meta['virtual_tour_button_text'] : 'Take a virtual tour', $old_meta['virtual_tour_button_link'], 'center', 'red');
                }

                $additional_content = false;
                if(isset($old_meta['google_map']) && !empty($old_meta['google_map']))
                {
                    $additional_content = Helpers::convert_to_blocks($old_meta['google_map']);
                }
               
                $final_accommodation_content = setAccommodationContainer($old_accommodation['post_title'], $old_meta['summary'], $left_content, $right_content, 'Accommodation Location', $additional_content);

                wp_update_post([
                    'ID'           => $new_accommodation_id,
                    'post_content' => $final_accommodation_content,
                ]);
                
            }
        }
        
    }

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