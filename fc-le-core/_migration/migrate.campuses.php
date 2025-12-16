<?php

    $taxonomies = ['course_subject'];

    $old_campuses = $live_db->get_results("
        SELECT  *
        FROM    {$live_db->prefix}posts p
        WHERE   p.post_type = 'campus'
        AND     p.post_status IN ('publish', 'private', 'draft')
    ", ARRAY_A);

    if($old_campuses)
    {
        foreach($old_campuses as $old_campus)
        {
            // Check if this campus was already imported
            $existing = get_posts([
                'post_type'  => 'campus',
                'meta_key'   => 'themeMigration_oldID',
                'meta_value' => $old_campus['ID'],
                'fields'     => 'ids',
                'numberposts'=> 1,
            ]);

            if(!empty($existing))
            {
                echo 'Campus already imported: ' . $existing[0] . ' for old ID ' . $old_campus['ID'] . '<br/>';
                continue;
            }

            // Prepare new post data
            $new_campus_data = [
                'post_title'   => wp_strip_all_tags($old_campus['post_title']),
                'post_content' => '',
                'post_status'  => $old_campus['post_status'],
                'post_type'    => 'campus',
            ];

            // Insert the new module post
            $new_campus_id = wp_insert_post($new_campus_data);
            echo 'Campus Imported: ' . $new_campus_id . ' for old ID ' . $old_campus['ID'] . '<br/>';

            if(!is_wp_error($new_campus_id))
            {
                update_post_meta($new_campus_id, 'themeMigration_oldID', $old_campus['ID']);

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
                    ", $old_campus['ID'], $taxonomy));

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
                        wp_set_post_terms($new_campus_id, $new_term_ids, $taxonomy);
                        echo "Assigned taxonomy '{$taxonomy}' to campus ID {$new_campus_id}<br>";
                    }
                }
            }
        }
    }