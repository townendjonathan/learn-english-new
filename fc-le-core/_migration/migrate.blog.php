<?php

    $taxonomies = ['category', 'post_tag'];

    $old_blogs = $live_db->get_results("
        SELECT  *
        FROM    {$live_db->prefix}posts p
        WHERE   p.post_type = 'post'
        AND     p.post_status IN ('publish', 'private', 'draft')
    ", ARRAY_A);

    if($old_blogs)
    { 
        foreach($old_blogs as $old_blog)
        {
            // Check if this blog was already imported
            $existing = get_posts([
                'post_type'  => 'post',
                'meta_key'   => 'themeMigration_oldID',
                'meta_value' => $old_blog['ID'],
                'fields'     => 'ids',
                'numberposts'=> 1,
            ]);

            if(!empty($existing))
            {
                echo 'Blog already imported: ' . $existing[0] . ' for old ID ' . $old_blog['ID'] . '<br/>';
                continue;
            }

            // Prepare new post data
            $new_blog_data = [
                'post_title'   => wp_strip_all_tags($old_blog['post_title']),
                'post_content' => '',
                'post_status'  => $old_blog['post_status'],
                'post_type'    => 'post',
                'post_date'    => $old_blog['post_date'],
                'post_date_gmt'=> $old_blog['post_date_gmt'],
            ];

            // Insert the new module post
            $new_blog_id = wp_insert_post($new_blog_data);
            echo 'Blog Imported: ' . $new_blog_id . ' for old ID ' . $old_blog['ID'] . '<br/>';
            if(!is_wp_error($new_blog_id))
            {
                update_post_meta($new_blog_id, 'themeMigration_oldID', $old_blog['ID']);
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
                    ", $old_blog['ID'], $taxonomy));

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
                        wp_set_post_terms($new_blog_id, $new_term_ids, $taxonomy);
                        echo "Assigned taxonomy '{$taxonomy}' to blog ID {$new_blog_id}<br>";
                    }
                }
            }
        }
    }