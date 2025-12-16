<?php

    $taxonomies = ['department'];

    $subject_keys = [
        'childhood-education-and-social-workcoursebridging-course',
        'business-school',
        'childhood',
        'computing',
        'creative-industries',
        'criminology',
        'dance',
        'education',
        'engineering',
        'english-and-creative-writing',
        'health',
        'history',
        'law',
        'music',
        'nursing',
        'politics-international-relations',
        'psychology-and-counselling',
        'social-work',
        'sociology',
        'sport',
        'stage-and-screen',
        'teaching'
    ];

    $subject_names_sql = "'" . implode("','", array_map('esc_sql', $subject_keys)) . "'";
    $old_subjects = $live_db->get_results("
        SELECT  *
        FROM    {$live_db->prefix}posts p
        WHERE   p.post_type = 'page'
        AND     p.post_status IN ('publish', 'private', 'draft')
        AND     p.post_name IN ($subject_names_sql)
    ", ARRAY_A);

    if($old_subjects)
    {
        foreach($old_subjects as $old_subject)
        {
            // Check if this campus was already imported
            $existing = get_posts([
                'post_type'  => 'page',
                'meta_key'   => 'themeMigration_oldID',
                'meta_value' => $old_subject['ID'],
                'fields'     => 'ids',
                'numberposts'=> 1,
            ]);

            if(!empty($existing))
            {
                echo 'Subject already imported: ' . $existing[0] . ' for old ID ' . $old_subject['ID'] . '<br/>';
                continue;
            }

            // Prepare new post data
            $new_subject_data = [
                'post_title'   => wp_strip_all_tags($old_subject['post_title']),
                'post_name'    => $old_subject['post_name'],
                'post_content' => '',
                'post_status'  => $old_subject['post_status'],
                'post_type'    => 'page',
            ];

            // Insert the new module post
            $new_subject_id = wp_insert_post($new_subject_data);
            echo 'Subject Imported: ' . $new_subject_id . ' for old ID ' . $old_subject['ID'] . '<br/>';

            if(!is_wp_error($new_subject_id))
            {
                update_post_meta($new_subject_id, 'themeMigration_oldID', $old_subject['ID']);
                update_post_meta($new_subject_id, '_wp_page_template', 'subject');
                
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
                    ", $old_subject['ID'], $taxonomy));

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
                        wp_set_post_terms($new_subject_id, $new_term_ids, $taxonomy);
                        echo "Assigned taxonomy '{$taxonomy}' to subject ID {$new_subject_id}<br>";
                    }
                }
            }
        }
    }