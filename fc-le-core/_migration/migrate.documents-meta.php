<?php

    $meta_connections = array(
        'title' => 'themeMeta_Document_DisplayTitle'
    );

    $image_keys = array(
        'document' => array('id' => 'themeMeta_Document_DocumentID', 'url' => 'themeMeta_Document_DocumentURL')
    );
    $attachment_cache = [];

    $old_documents = $live_db->get_results("
        SELECT	*
        FROM	{$live_db->prefix}posts p
        WHERE	p.post_type = 'document'
        AND		p.post_status IN ('publish', 'draft', 'private')
    ", ARRAY_A);

    if($old_documents)
    {
        $old_document_ids = wp_list_pluck($old_documents, 'ID');
        
        $get = get_posts(array(
            'post_type' => 'document',
            'post_status' => array('publish', 'draft', 'private'),
            'posts_per_page' => -1,
            'meta_key' => 'themeMigration_oldID',
            'meta_value' => $old_document_ids,
            'meta_compare' => 'IN'
        ));

        $migration_ids = array();
        foreach ($get as $new_document) {
            $old_id = get_post_meta($new_document->ID, 'themeMigration_oldID', true);
            if ($old_id) {
                $migration_ids[$old_id] = $new_document->ID;
            }
        }
        
        foreach($old_documents as $old_document_item)
        {
            if(isset($migration_ids[$old_document_item['ID']])) 
            {
                echo 'Document migration found: ' . $migration_ids[$old_document_item['ID']] . ' for old ID ' . $old_document_item['ID'] . '<br/>';
                $new_document_id = $migration_ids[$old_document_item['ID']];

                // -----------------------------
                // Grab all old post meta for this course
                // -----------------------------
                $old_meta_rows = $live_db->get_results($live_db->prepare("
                    SELECT meta_key, meta_value
                    FROM {$live_db->prefix}postmeta
                    WHERE post_id = %d
                ", $old_document_item['ID']), ARRAY_A);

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
                        update_post_meta($new_document_id, $new_key, $value);

                        echo "Migrated meta '{$old_key}' → '{$new_key}' for document ID {$new_document_id}<br>";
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
                        update_post_meta($new_document_id, $new_keys['id'], $new_attachment_id);
                        update_post_meta($new_document_id, $new_keys['url'], $new_attachment_url);

                        echo "Mapped document '{$old_key}' for document ID {$new_document_id} → attachment ID {$new_attachment_id}<br>";
                    }
                }
                
            }
        }
    }