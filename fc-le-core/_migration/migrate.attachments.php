<?php

    // Stage One - Re-create WPMF Folder Structure
    $stage_one_proceed = true;
    if($stage_one_proceed)
    {
        $old_folder_map = []; // old folder ID => new term ID

        function wpmf_create_folder_recursive($folder, &$folder_map) {
            $parent_term_id = 0;

            if ($folder['parent_id'] && isset($folder_map[$folder['parent_id']])) {
                $parent_term_id = $folder_map[$folder['parent_id']];
            }

            $term = term_exists($folder['name'], 'wpmf-category', $parent_term_id);
            if (!$term) {
                $term = wp_insert_term($folder['name'], 'wpmf-category', [
                    'parent' => $parent_term_id
                ]);
            }

            $new_term_id = is_array($term) ? $term['term_id'] : $term;
            $folder_map[$folder['id']] = $new_term_id;

            return $new_term_id;
        }

        $old_folders = $live_db->get_results("
            SELECT t.term_id AS id, t.name, tt.parent
            FROM {$live_db->prefix}terms t
            JOIN {$live_db->prefix}term_taxonomy tt ON t.term_id = tt.term_id
            WHERE tt.taxonomy = 'wpmf-category'
            ORDER BY tt.parent ASC
        ", ARRAY_A);

        $old_folder_map = [];

        foreach ($old_folders as $folder) {
            wpmf_create_folder_recursive([
                'id' => $folder['id'],
                'name' => $folder['name'],
                'parent_id' => $folder['parent'] // use actual parent ID
            ], $old_folder_map);
        }
    }
    
    // Stage Two - Migrate Attachments and Assign to Folders
    $stage_two_proceed = true;
    if($stage_two_proceed)
    {
        // $old_attachments = $live_db->get_results("
        //     SELECT * FROM wp_posts WHERE post_type='attachment' LIMIT 5
        // ");

        $old_uploads_path = $_SERVER['DOCUMENT_ROOT'].'/../live-uploads/';
        if(is_dir($old_uploads_path))
        {
            $batch_size = 50;
            require_once(ABSPATH . 'wp-admin/includes/image.php');
            require_once(ABSPATH . 'wp-admin/includes/file.php');
            require_once(ABSPATH . 'wp-admin/includes/media.php');

            $total_attachments = $live_db->get_var("SELECT COUNT(*) FROM {$live_db->prefix}posts WHERE post_type='attachment'");
            $offset = 0;

            while ($offset < $total_attachments) {
                $old_attachments = $live_db->get_results($live_db->prepare("
                    SELECT ID, post_title, post_content, post_excerpt, guid, post_date
                    FROM {$live_db->prefix}posts
                    WHERE post_type='attachment'
                    ORDER BY ID ASC
                    LIMIT %d OFFSET %d
                ", $batch_size, $offset), ARRAY_A);
                
                foreach ($old_attachments as $old_attachment) {
                
                    
                    // Skip if already imported
                    $existing = $wpdb->get_var($wpdb->prepare(
                        "SELECT post_id FROM {$wpdb->prefix}postmeta WHERE meta_key='_old_attachment_id' AND meta_value=%d",
                        $old_attachment['ID']
                    ));
                    
                    
                    if ($existing !== null) continue;
                    
                    // Original file path
                    $old_file_path = $old_uploads_path . str_replace('https://www.chi.ac.uk/app/uploads/', '', $old_attachment['guid']);
                    
                    if (!file_exists($old_file_path)) continue;
                    
                    $filetype = wp_check_filetype(basename($old_file_path), null);

                    // Determine original YYYY/MM folder
                    $date = !empty($old_attachment['post_date']) ? $old_attachment['post_date'] : current_time('mysql');
                    $time = strtotime($date);
                    $year  = date('Y', $time);
                    $month = date('m', $time);

                    $wp_upload_dir = wp_upload_dir($date);
                    $target_dir = $wp_upload_dir['basedir'] . "/$year/$month"; 
                    if (!file_exists($target_dir)) wp_mkdir_p($target_dir);

                    $filename = basename($old_file_path);
                    $new_file_path = $target_dir . '/' . $filename; 
                    copy($old_file_path, $new_file_path);

                    // Insert attachment
                    $attachment = [
                        'post_mime_type' => $filetype['type'],
                        'post_title'     => $old_attachment['post_title'],
                        'post_content'   => $old_attachment['post_content'],
                        'post_excerpt'   => $old_attachment['post_excerpt'],
                        'post_status'    => 'inherit',
                        'post_date'      => $date,
                        'post_date_gmt'  => get_gmt_from_date($date)
                    ];
                    
                    $attach_id = wp_insert_attachment($attachment, $new_file_path);
                    if (is_wp_error($attach_id)) continue;
                    
                    // Generate sizes
                    $attach_data = wp_generate_attachment_metadata($attach_id, $new_file_path);
                    wp_update_attachment_metadata($attach_id, $attach_data);

                    // --- ADD WPMF METADATA ---
                    $file_path = get_attached_file($attach_id);
                    if(file_exists($file_path)) {
                        $file_size = filesize($file_path);
                        $filetype = wp_check_filetype($file_path);

                        update_post_meta($attach_id, 'wpmf_size', $file_size);
                        update_post_meta($attach_id, 'wpmf_filetype', $filetype['type']);
                        update_post_meta($attach_id, 'wpmf_order', 0);
                    }

                    // Mark as imported
                    update_post_meta($attach_id, '_old_attachment_id', $old_attachment['ID']);

                    // Assign WPMF folders
                    $old_folder_ids = $live_db->get_col($live_db->prepare(
                        "
                        SELECT tt.term_id
                        FROM {$live_db->prefix}term_relationships tr
                        JOIN {$live_db->prefix}term_taxonomy tt ON tr.term_taxonomy_id = tt.term_taxonomy_id
                        WHERE tr.object_id = %d
                        AND tt.taxonomy = 'wpmf-category'
                        ",
                        $old_attachment['ID']
                    ));
                    
                    $new_term_ids = [];
                    foreach ($old_folder_ids as $old_folder_id) {
                        if (isset($old_folder_map[$old_folder_id])) {
                            $new_term_ids[] = intval($old_folder_map[$old_folder_id]);
                        }
                    }

                    if (!empty($new_term_ids)) {
                        wp_set_object_terms($attach_id, $new_term_ids, 'wpmf-category', true);
                    }
                }
                
                $offset += $batch_size;
                // Optional: sleep or flush to avoid memory issues
                gc_collect_cycles();
            }
        }
    }