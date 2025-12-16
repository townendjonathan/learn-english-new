<?php

    $taxonomies = ['document_type', 'document_year'];

    $old_documents = $live_db->get_results("
        SELECT  *
        FROM    {$live_db->prefix}posts p
        WHERE   p.post_type = 'document'
        AND     p.post_status IN ('publish', 'private', 'draft')
    ", ARRAY_A);

    if($old_documents)
    {
        // Find Prime Pattern Template
        $pattern = get_posts(array(
            'post_type'      => 'wp_block',
            'posts_per_page' => 1,
            's' => 'Migration: Meta'
        ));
        if($pattern)
        {
            $pattern_content = $pattern[0]->post_content;
        }
        
        foreach($old_documents as $old_document)
        {
            // Check if this document was already imported
            $existing = get_posts([
                'post_type'  => 'document',
                'meta_key'   => 'themeMigration_oldID',
                'meta_value' => $old_document['ID'],
                'fields'     => 'ids',
                'numberposts'=> 1,
            ]);

            if(!empty($existing))
            {
                echo 'Document already imported: ' . $existing[0] . ' for old ID ' . $old_document['ID'] . '<br/>';
                continue;
            }

            // Prepare new post data
            $new_document_data = [
                'post_title'   => wp_strip_all_tags($old_document['post_title']),
                'post_content' => isset($pattern_content) ? $pattern_content : '',
                'post_status'  => $old_document['post_status'],
                'post_type'    => 'document',
            ];

            // Insert the new module post
            $new_document_id = wp_insert_post($new_document_data);
            echo 'Document Imported: ' . $new_document_id . ' for old ID ' . $old_document['ID'] . '<br/>';

            if(!is_wp_error($new_document_id))
            {
                update_post_meta($new_document_id, 'themeMigration_oldID', $old_document['ID']);
                // Associate Migrated Taxonomies / Terms
                foreach($taxonomies as $taxonomy)
                {
                    $old_term_ids = $live_db->get_col($live_db->prepare("
                        SELECT tt.term_id
                        FROM {$live_db->prefix}term_relationships tr
                        INNER JOIN {$live_db->prefix}term_taxonomy tt 
                            ON tr.term_taxonomy_id = tt.term_taxonomy_id
                        WHERE tr.object_id = %d
                        AND tt.taxonomy = %s
                    ", $old_document['ID'], $taxonomy));

                    if(empty($old_term_ids))
                    {
                        continue;
                    }

                    $new_term_ids = [];

                    foreach($old_term_ids as $old_term_id)
                    {
                        $new_term = get_terms([
                            'taxonomy'   => $taxonomy,
                            'meta_key'   => 'themeMigration_oldID',
                            'meta_value' => $old_term_id,
                            'hide_empty' => false,
                        ]);

                        if(!empty($new_term) && !is_wp_error($new_term))
                        {
                            $new_term_ids[] = $new_term[0]->term_id;
                        }
                    }

                    if(!empty($new_term_ids))
                    {
                        wp_set_post_terms($new_document_id, $new_term_ids, $taxonomy);
                        echo "Assigned taxonomy '{$taxonomy}' to document ID {$new_document_id}<br>";
                    }
                }
            }
        }
    }