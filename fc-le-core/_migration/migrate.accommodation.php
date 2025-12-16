<?php

    $taxonomies = ['accommodation_type'];

    $old_accommodations = $live_db->get_results("
        SELECT  *
        FROM    {$live_db->prefix}posts p
        WHERE   p.post_type = 'accomodation'
        AND     p.post_status IN ('publish', 'private', 'draft')
    ", ARRAY_A);

    if($old_accommodations)
    { 
        foreach($old_accommodations as $old_accommodation)
        {
            // Check if this person was already imported
            $existing = get_posts([
                'post_type'  => 'accommodation',
                'meta_key'   => 'themeMigration_oldID',
                'meta_value' => $old_accommodation['ID'],
                'fields'     => 'ids',
                'numberposts'=> 1,
                'post_status'  => $old_accommodation['post_status'],
            ]);

            if(!empty($existing))
            {
                $new_accommodation_id = $existing[0];
                echo 'accommodation already imported: ' . $new_accommodation_id . ' for old ID ' . $old_accommodation['ID'] . '<br/>';
            }
            else
            {
                // Prepare new post data
                $new_accommodation_data = [
                    'post_title'   => wp_strip_all_tags($old_accommodation['post_title']),
                    'post_content' => '',
                    'post_status'  => $old_accommodation['post_status'],
                    'post_type'    => 'accommodation',
                ];

                // Insert the new module post
                $new_accommodation_id = wp_insert_post($new_accommodation_data);
                echo 'accommodation Imported: ' . $new_accommodation_id . ' for old ID ' . $old_accommodation['ID'] . '<br/>';

                if(!is_wp_error($new_accommodation_id))
                {
                    update_post_meta($new_accommodation_id, 'themeMigration_oldID', $old_accommodation['ID']);
                }
            }

            // Always run taxonomy assignment if we have a valid post ID
            if(!is_wp_error($new_accommodation_id))
            {
                // Associate Migrated Taxonomies / Terms
                $special_location_slugs = [
                    'chichester-on-campus',
                    'chichester-off-campus',
                    'bognor-regis-on-campus',
                    'bognor-regis-off-campus'
                ];

                foreach($taxonomies as $taxonomy)
                {
                    $old_term_ids = $live_db->get_col($live_db->prepare("
                        SELECT tt.term_id
                        FROM {$live_db->prefix}term_relationships tr
                        INNER JOIN {$live_db->prefix}term_taxonomy tt 
                            ON tr.term_taxonomy_id = tt.term_taxonomy_id
                        WHERE tr.object_id = %d
                        AND tt.taxonomy = %s
                    ", $old_accommodation['ID'], $taxonomy));

                    if(empty($old_term_ids))
                    {
                        continue;
                    }

                    $accommodation_type_term_ids = [];
                    $accommodation_location_term_ids = [];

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
                            $term_obj = $new_term[0];
                            if ($taxonomy === 'accommodation_type') {
                                if (in_array($term_obj->slug, $special_location_slugs)) {
                                    // Find the term in accommodation_location by slug
                                    $location_term = get_term_by('slug', $term_obj->slug, 'accommodation_location');
                                    if ($location_term && !is_wp_error($location_term)) {
                                        $accommodation_location_term_ids[] = $location_term->term_id;
                                    } else {
                                        echo "Could not find term '{$term_obj->slug}' in accommodation_location taxonomy<br>";
                                    }
                                } else {
                                    $accommodation_type_term_ids[] = $term_obj->term_id;
                                }
                            } else {
                                wp_set_post_terms($new_accommodation_id, [$term_obj->term_id], $taxonomy, true);
                                echo "Assigned taxonomy '{$taxonomy}' to accommodation ID {$new_accommodation_id}<br>";
                            }
                        } else {
                            echo "Could not find migrated term for old term ID {$old_term_id} in taxonomy {$taxonomy}<br>";
                        }
                    }

                    // Assign all collected terms at once
                    if (!empty($accommodation_type_term_ids)) {
                        wp_set_post_terms($new_accommodation_id, $accommodation_type_term_ids, 'accommodation_type');
                        echo "Assigned taxonomy 'accommodation_type' to accommodation ID {$new_accommodation_id}<br>";
                    }
                    if (!empty($accommodation_location_term_ids)) {
                        wp_set_post_terms($new_accommodation_id, $accommodation_location_term_ids, 'accommodation_location');
                        echo "Assigned taxonomy 'accommodation_location' to accommodation ID {$new_accommodation_id}<br>";
                    }
                }
            }
        }
    }