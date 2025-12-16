<?php

    $taxonomies = ['tribe_events_cat'];

    $tax_switches = array(
        'tribe_events_cat' => 'event_category',
    );

    $old_events = $live_db->get_results("
        SELECT  *
        FROM    {$live_db->prefix}posts p
        WHERE   p.post_type = 'tribe_events'
        AND     p.post_status IN ('publish', 'private', 'draft')
    ", ARRAY_A);

    if($old_events)
    { 
        foreach($old_events as $old_event_item)
        {
            // Check if this event was already imported
            $existing = get_posts([
                'post_type'  => 'event',
                'meta_key'   => 'themeMigration_oldID',
                'meta_value' => $old_event_item['ID'],
                'fields'     => 'ids',
                'numberposts'=> 1,
            ]);

            if(!empty($existing))
            {
                echo 'Event already imported: ' . $existing[0] . ' for old ID ' . $old_event_item['ID'] . '<br/>';
                continue;
            }

            // Prepare new post data
            $new_event_data = [
                'post_title'   => wp_strip_all_tags($old_event_item['post_title']),
                'post_name'    => $old_event_item['post_name'],
                'post_content' => '',
                'post_status'  => $old_event_item['post_status'],
                'post_type'    => 'event',
                'post_date'    => $old_event_item['post_date'],
                'post_date_gmt'=> $old_event_item['post_date_gmt'],
            ];

            // Insert the new module post
            $new_event_id = wp_insert_post($new_event_data);
            echo 'Event Imported: ' . $new_event_id . ' for old ID ' . $old_event_item['ID'] . '<br/>';
            if(!is_wp_error($new_event_id))
            {
                update_post_meta($new_event_id, 'themeMigration_oldID', $old_event_item['ID']);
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
                    ", $old_event_item['ID'], $taxonomy));

                    if(empty($old_term_ids))
                    {
                        continue;
                    }

                    $new_term_ids = [];

                    $new_taxonomy = isset($tax_switches[$taxonomy]) ? $tax_switches[$taxonomy] : $taxonomy;

                    foreach($old_term_ids as $old_term_id)
                    {
                        $new_term = get_terms([
                            'taxonomy'   => $new_taxonomy,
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
                        wp_set_post_terms($new_event_id, $new_term_ids, $new_taxonomy);
                        echo "Assigned taxonomy '{$new_taxonomy}' to event ID {$new_event_id}<br>";
                    }
                }
            }
        }
    }