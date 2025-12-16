<?php

    $meta_connections = array(
        'summary' => 'themeMeta_Accommodation_Excerpt',
        'price' => 'themeMeta_Accommodation_Price',
        'campus' => 'themeMeta_Accommodation_Campus',
        'title' => 'themeMeta_Accommodation_Name',
        'facilities_list' => 'themeMeta_Accommodation_Facilities',
        '_thumbnail_id' => '_thumbnail_id'
    );

    $image_keys = array(
        '_thumbnail_id' => array('id' => 'themeMeta_General_ListingImageID', 'url' => 'themeMeta_General_ListingImageURL')
    );
    $attachment_cache = [];

    $old_accommodation = $live_db->get_results("
        SELECT	*
        FROM	{$live_db->prefix}posts p
        WHERE	p.post_type = 'accomodation'
        AND		p.post_status IN ('publish', 'draft', 'private')
    ", ARRAY_A);

    if($old_accommodation)
    {
        $old_accommodation_ids = wp_list_pluck($old_accommodation, 'ID');
        
        $get = get_posts(array(
            'post_type' => 'accommodation',
            'post_status' => array('publish', 'draft', 'private'),
            'posts_per_page' => -1,
            'meta_key' => 'themeMigration_oldID',
            'meta_value' => $old_accommodation_ids,
            'meta_compare' => 'IN'
        ));

        $migration_ids = array();
        foreach ($get as $new_accommodation) {
            $old_id = get_post_meta($new_accommodation->ID, 'themeMigration_oldID', true);
            if ($old_id) {
                $migration_ids[$old_id] = $new_accommodation->ID;
            }
        }
        
        foreach($old_accommodation as $old_accommodation_item)
        {
            if(isset($migration_ids[$old_accommodation_item['ID']])) 
            {
                echo 'Accommodation migration found: ' . $migration_ids[$old_accommodation_item['ID']] . ' for old ID ' . $old_accommodation_item['ID'] . '<br/>';
                $new_accommodation_id = $migration_ids[$old_accommodation_item['ID']];

                // -----------------------------
                // Grab all old post meta for this course
                // -----------------------------
                $old_meta_rows = $live_db->get_results($live_db->prepare("
                    SELECT meta_key, meta_value
                    FROM {$live_db->prefix}postmeta
                    WHERE post_id = %d
                ", $old_accommodation_item['ID']), ARRAY_A);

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
                        update_post_meta($new_accommodation_id, $new_key, $value);

                        echo "Migrated meta '{$old_key}' → '{$new_key}' for accommodation ID {$new_accommodation_id}<br>";
                    }
                }

                // Image migration (single featured image)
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
                                $new_attachment_url = wp_get_attachment_url($new_attachment_id);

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
                        update_post_meta($new_accommodation_id, $new_keys['id'], $new_attachment_id);
                        update_post_meta($new_accommodation_id, $new_keys['url'], $new_attachment_url);

                        echo "Mapped image '{$old_key}' for accommodation ID {$new_accommodation_id} → attachment ID {$new_attachment_id}<br>";
                    }
                }

                // Images array migration
                if (!empty($old_meta['images']) && is_array($old_meta['images'])) {
                    $new_images = [];
                    foreach ($old_meta['images'] as $old_image_id) {
                        // Check cache first
                        if (isset($attachment_cache[$old_image_id])) {
                            $new_attachment_id  = $attachment_cache[$old_image_id]['id'];
                            $new_attachment_url = $attachment_cache[$old_image_id]['url'];
                        } else {
                            $new_attachment = get_posts([
                                'post_type'      => 'attachment',
                                'posts_per_page' => 1,
                                'meta_key'       => '_old_attachment_id',
                                'meta_value'     => $old_image_id,
                                'fields'         => 'ids',
                            ]);
                            if (!empty($new_attachment)) {
                                $new_attachment_id  = $new_attachment[0];
                                $new_attachment_url = wp_get_attachment_url($new_attachment_id);
                                $attachment_cache[$old_image_id] = [
                                    'id'  => $new_attachment_id,
                                    'url' => $new_attachment_url,
                                ];
                            } else {
                                // Could not find attachment
                                continue;
                            }
                        }
                        $new_images[] = [
                            'id'  => $new_attachment_id,
                            'url' => $new_attachment_url,
                        ];
                    }
                    update_post_meta($new_accommodation_id, 'themeMeta_Accommodation_Images', $new_images);
                    echo "Mapped images array for accommodation ID {$new_accommodation_id}<br>";
                }

                // Highlights Migration
                if (!empty($old_meta['highlights']) && is_numeric($old_meta['highlights'])) {
                    $highlights_count = intval($old_meta['highlights']);
                    $highlights_array = [];
                    for ($i = 0; $i < $highlights_count; $i++) {
                        $key = "highlights_{$i}_highlights_tick";
                        if (isset($old_meta[$key])) {
                            $highlights_array[] = $old_meta[$key];
                        }
                    }
                    update_post_meta($new_accommodation_id, 'themeMeta_Accommodation_Features', $highlights_array);
                    echo "Mapped highlights array for accommodation ID {$new_accommodation_id}<br>";
                }
                
            }
        }
    }