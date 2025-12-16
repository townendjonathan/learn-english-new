<?php

    $taxonomies = ['news_type'];

    $old_news = $live_db->get_results("
        SELECT  *
        FROM    {$live_db->prefix}posts p
        WHERE   p.post_type = 'news'
        AND     p.post_status IN ('publish', 'private', 'draft')
    ", ARRAY_A);

    if($old_news)
    { 
        foreach($old_news as $old_news_item)
        {
            // Check if this news item was already imported
            $existing = get_posts([
                'post_type'  => 'post',
                'meta_key'   => 'themeMigration_oldID',
                'meta_value' => $old_news_item['ID'],
                'fields'     => 'ids',
                'numberposts'=> 1,
            ]);

            if(!empty($existing))
            {
                echo 'News item already imported: ' . $existing[0] . ' for old ID ' . $old_news_item['ID'] . '<br/>';
                continue;
            }

            // Prepare new post data
            $new_news_data = [
                'post_title'   => wp_strip_all_tags($old_news_item['post_title']),
                'post_name'    => $old_news_item['post_name'],
                'post_content' => '',
                'post_status'  => $old_news_item['post_status'],
                'post_type'    => 'news',
                'post_date'    => $old_news_item['post_date'],
                'post_date_gmt'=> $old_news_item['post_date_gmt'],
            ];

            // Insert the new module post
            $new_news_id = wp_insert_post($new_news_data);
            echo 'News Imported: ' . $new_news_id . ' for old ID ' . $old_news_item['ID'] . '<br/>';
            if(!is_wp_error($new_news_id))
            {
                update_post_meta($new_news_id, 'themeMigration_oldID', $old_news_item['ID']);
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
                    ", $old_news_item['ID'], $taxonomy));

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
                        wp_set_post_terms($new_news_id, $new_term_ids, $taxonomy);
                        echo "Assigned taxonomy '{$taxonomy}' to news ID {$new_news_id}<br>";
                    }
                }
            }
        }
    }