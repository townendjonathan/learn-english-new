<?php

    $meta_connections = array(
        'first_name' => 'themeMeta_peopleFirstName',
        'last_name' => 'themeMeta_peopleLastName',
        'job_title' => 'themeMeta_peopleJobTitle',
        'summary' => 'themeMeta_peopleSnippet',
        'email_address' => 'themeMeta_peopleEmail',
        'telephone' => 'themeMeta_peoplePhone',
        'chiprints_url' => 'themeMeta_people_chiPrintsURL',
        '_thumbnail_id' => '_thumbnail_id'
    );

    $image_keys = array(
        '_thumbnail_id' => array('id' => 'themeMeta_General_ListingImageID', 'url' => 'themeMeta_General_ListingImageURL')
    );
    $attachment_cache = [];

    $old_people = $live_db->get_results("
        SELECT	*
        FROM	{$live_db->prefix}posts p
        WHERE	p.post_type = 'people'
        AND		p.post_status IN ('publish', 'draft', 'private')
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
        
        foreach($old_people as $old_person)
        {
            if(isset($migration_ids[$old_person['ID']])) 
            {
                echo 'People migration found: ' . $migration_ids[$old_person['ID']] . ' for old ID ' . $old_person['ID'] . '<br/>';
                $new_person_id = $migration_ids[$old_person['ID']];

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
                
                //Helpers::prePrint($old_meta, true);
                
                // Like for Like migration
                foreach($meta_connections as $old_key => $new_key) 
                {
                    if(isset($old_meta[$old_key]))
                    {
                        $value = $old_meta[$old_key];

                        // Save to new course
                        update_post_meta($new_person_id, $new_key, $value);

                        echo "Migrated meta '{$old_key}' → '{$new_key}' for course ID {$new_person_id}<br>";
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
                        update_post_meta($new_person_id, $new_keys['id'], $new_attachment_id);
                        update_post_meta($new_person_id, $new_keys['url'], $new_attachment_url);

                        echo "Mapped image '{$old_key}' for course ID {$new_person_id} → attachment ID {$new_attachment_id}<br>";
                    }
                }

                
                
            }
        }
    }