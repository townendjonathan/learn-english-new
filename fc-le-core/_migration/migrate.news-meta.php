<?php

    $meta_connections = array(
        //'is_featured_post' => 'themeMeta_peopleFirstName',
        //'_thumbnail_id' => '_thumbnail_id'
    );

    $image_keys = array(
        '_thumbnail_id' => array('id' => 'themeMeta_General_ListingImageID', 'url' => 'themeMeta_General_ListingImageURL')
    );
    $attachment_cache = [];

    $old_news = $live_db->get_results("
        SELECT	*
        FROM	{$live_db->prefix}posts p
        WHERE	p.post_type = 'news'
        AND		p.post_status IN ('publish', 'draft', 'private')
        
    ", ARRAY_A);

    if($old_news)
    {
        $old_news_ids = wp_list_pluck($old_news, 'ID');
        
        $get = get_posts(array(
            'post_type' => 'news',
            'post_status' => array('publish', 'draft', 'private'),
            'posts_per_page' => -1,
            'meta_key' => 'themeMigration_oldID',
            'meta_value' => $old_news_ids,
            'meta_compare' => 'IN'
        ));

        $migration_ids = array();
        foreach ($get as $new_post) {
            $old_id = get_post_meta($new_post->ID, 'themeMigration_oldID', true);
            if ($old_id) {
                $migration_ids[$old_id] = $new_post->ID;
            }
        }
        
        foreach($old_news as $old_post)
        {
            if(isset($migration_ids[$old_post['ID']])) 
            {
                echo 'News migration found: ' . $migration_ids[$old_post['ID']] . ' for old ID ' . $old_post['ID'] . '<br/>';
                $new_post_id = $migration_ids[$old_post['ID']];
                // -----------------------------
                // Grab all old post meta for this course
                // -----------------------------
                $old_meta_rows = $live_db->get_results($live_db->prepare("
                    SELECT meta_key, meta_value
                    FROM {$live_db->prefix}postmeta
                    WHERE post_id = %d
                ", $old_post['ID']), ARRAY_A);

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
                        update_post_meta($new_post_id, $new_key, $value);

                        echo "Migrated meta '{$old_key}' → '{$new_key}' for course ID {$new_post_id}<br>";
                    }
                }

                // Featured
                if(isset($old_meta['is_featured_post']) && $old_meta['is_featured_post'] == 1)
                {
                    update_post_meta($new_post_id, 'themeMeta_General_IsFeatured', 'featured');
                    echo "Marked course ID {$new_post_id} as featured.<br>";
                }

                // SNippet
                $snippet = false;
                if(isset($old_meta['post_excerpt']) && $old_meta['post_excerpt'])
                {
                    $snippet = $old_meta['post_excerpt'];
                }
                else
                { 
                    $snippet = Helpers::extract_first_line_from_wysiwyg($old_post['post_content']);
                }
                if($snippet)
                {
                    update_post_meta($new_post_id, 'themeMeta_All_Excerpt', $snippet);
                    echo "Migrated snippet for course ID {$new_post_id}.<br>";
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
                        update_post_meta($new_post_id, $new_keys['id'], $new_attachment_id);
                        update_post_meta($new_post_id, $new_keys['url'], $new_attachment_url);

                        echo "Mapped image '{$old_key}' for Post ID {$new_post_id} → attachment ID {$new_attachment_id}<br>";
                    }
                }

                
                
            }
        }
    }