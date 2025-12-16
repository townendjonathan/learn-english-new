<?php

    $taxonomies = [
        'category',
        'post_tag',
        'learning_level',
        'department',
        'qualification',
        'study_mode',
        'award',
        'course_subject',
        'accommodation_type',
        'document_year',
        'document_type',
        'news_type',
        'team',
        'tribe_events_cat'
    ];

    $tax_switches = array(
        'tribe_events_cat' => 'event_category',
    );

    $old_taxonomy_data = [];

    foreach ($taxonomies as $taxonomy) {

        // Get term IDs for this taxonomy
        $term_ids = $live_db->get_col( $live_db->prepare("
            SELECT tr.term_id
            FROM {$live_db->prefix}term_taxonomy tr
            INNER JOIN {$live_db->prefix}terms t ON t.term_id = tr.term_id
            WHERE tr.taxonomy = %s
        ", $taxonomy) );

        if (empty($term_ids)) {
            $old_taxonomy_data[$taxonomy] = [];
            continue;
        }

        // Fetch term info
        $terms = $live_db->get_results("
            SELECT t.term_id, t.name, t.slug, tt.description
            FROM {$live_db->prefix}terms t
            INNER JOIN {$live_db->prefix}term_taxonomy tt ON t.term_id = tt.term_id
            WHERE t.term_id IN (" . implode(',', array_map('intval', $term_ids)) . ")
        ", ARRAY_A);

        // Fetch meta for each term
        foreach ($terms as &$term) {
            $meta_rows = $live_db->get_results($live_db->prepare("
                SELECT meta_key, meta_value
                FROM {$live_db->prefix}termmeta
                WHERE term_id = %d
            ", $term['term_id']), ARRAY_A);

            $meta_data = [];
            foreach ($meta_rows as $meta) {
                // Skip meta keys starting with '_'
                if (strpos($meta['meta_key'], '_') === 0) {
                    continue;
                }
                $meta_data[$meta['meta_key']] = maybe_unserialize($meta['meta_value']);
            }

            $term['meta'] = $meta_data; // add meta to term array
        }

        $old_taxonomy_data[$taxonomy] = $terms;
    }

    // Example output
    //Helpers::prePrint($old_taxonomy_data, true);

    foreach ($old_taxonomy_data as $taxonomy => $terms) {

        foreach ($terms as $old_term) {

            $old_term_id = $old_term['term_id'];

            $taxonomy = isset($tax_switches[$taxonomy]) ? $tax_switches[$taxonomy] : $taxonomy;

            // Check if term has already been migrated by looking for themeMigration_oldID
            $existing_terms = get_terms([
                'taxonomy'   => $taxonomy,
                'meta_key'   => 'themeMigration_oldID',
                'meta_value' => $old_term_id,
                'hide_empty' => false,
            ]);

            if (!empty($existing_terms) && !is_wp_error($existing_terms)) {
                // Term already exists, skip
                continue;
            }

            // Check if a term with the same slug exists in the taxonomy
            $term_exists = get_term_by('slug', $old_term['slug'], $taxonomy);

            if ($term_exists && !is_wp_error($term_exists)) {
                $new_term_id = $term_exists->term_id;
            } else {
                // Create the term
                $inserted = wp_insert_term(
                    $old_term['name'],
                    $taxonomy,
                    [
                        'slug'        => $old_term['slug'],
                        'description' => $old_term['description'] ?? '',
                    ]
                );

                if (is_wp_error($inserted)) {
                    // Optional: log or echo error
                    error_log("Error creating term {$old_term['name']} in taxonomy {$taxonomy}: " . $inserted->get_error_message());
                    continue;
                }

                $new_term_id = $inserted['term_id'];
            }

            // Add migration meta to track old term ID
            update_term_meta($new_term_id, 'themeMigration_oldID', $old_term_id);

            // Add other meta from old term, with prefix
            if (!empty($old_term['meta'])) {
                foreach ($old_term['meta'] as $meta_key => $meta_value) {
                    update_term_meta($new_term_id, 'themeMigration_temp_' . $meta_key, $meta_value);
                }
            }

            echo "Migrated term '{$old_term['name']}' into '{$taxonomy}' with new term_id: {$new_term_id}<br>";
        }
    }

    // Loop through all migrated departments
    foreach ($old_taxonomy_data['department'] as $old_term)
    {
        
        $old_term_id = $old_term['term_id'];

        // Get the new department term using the migration meta
        $new_term = get_terms([
            'taxonomy'   => 'department',
            'meta_key'   => 'themeMigration_oldID',
            'meta_value' => $old_term_id,
            'hide_empty' => false,
        ]);

        if (empty($new_term) || is_wp_error($new_term)) {
            // Skip if the term isn't found
            continue;
        }

        $new_term_id = $new_term[0]->term_id;
        
        // Check if the department has a department_image meta
        if (!empty($old_term['meta']['department_image'])) {
            $old_attachment_id = $old_term['meta']['department_image'];

            // Find the new attachment in the new site using _old_attachment_id
            $new_attachment = get_posts([
                'post_type'      => 'attachment',
                'posts_per_page' => 1,
                'meta_key'       => '_old_attachment_id',
                'meta_value'     => $old_attachment_id,
                'fields'         => 'ids',
            ]);

            if (!empty($new_attachment)) {
                $new_attachment_id = $new_attachment[0];

                // Save the new attachment ID as term meta
                update_term_meta($new_term_id, 'themeTaxMeta_ImageID', $new_attachment_id);

                //echo "Mapped department '{$old_term['name']}' image to attachment ID: {$new_attachment_id}<br>";
            } else {
                //echo "No matching attachment found for old attachment ID: {$old_attachment_id}<br>";
            }
        }

        // Get the related old department IDs
        if (!empty($old_term['meta']['related_department_terms']) 
            && is_array($old_term['meta']['related_department_terms'])) {

            $related_old_ids = $old_term['meta']['related_department_terms'];
            $related_new_ids = [];
            
            // Map each old ID to the new term ID
            foreach ($related_old_ids as $related_old_id) {
                $related_term = get_terms([
                    'taxonomy'   => 'department',
                    'meta_key'   => 'themeMigration_oldID',
                    'meta_value' => intval($related_old_id),
                    'hide_empty' => false,
                ]);

                if (!empty($related_term) && !is_wp_error($related_term)) {
                    $related_new_ids[$related_old_id] = $related_term[0]->term_id;
                }
            }
            // Helpers::prePrint($related_old_ids);
            // Helpers::prePrint($related_new_ids);
            // Save the array of new term IDs to the term meta
            if (!empty($related_new_ids)) {
                update_term_meta($new_term_id, 'themeTaxMeta_RelatedDepartmentIDs', $related_new_ids);
                //echo "Saved related department IDs for term '{$old_term['name']}'<br>";
            }
        }

        // Get the related old department IDs
        if (!empty($old_term['meta']['associated_department_landing_page']))
        {
            $landing_old_id = $old_term['meta']['associated_department_landing_page'];

            // Find the new page using the migration meta
            $landing_page = get_posts([
                'post_type'      => 'page',
                'posts_per_page' => 1,
                'meta_key'       => 'themeMigration_oldID',
                'meta_value'     => intval($landing_old_id),
                'fields'         => 'ids',
            ]);

            if (!empty($landing_page)) {
                $landing_page_id = $landing_page[0];

                // Save the new page ID as term meta
                update_term_meta($new_term_id, 'themeTaxMeta_LandingPageID', $landing_page_id);
                update_term_meta($new_term_id, 'themeTaxMeta_LandingPageURL', get_permalink($landing_page_id));

                echo "Mapped department '{$old_term['name']}' landing page to page ID: {$landing_page_id}<br>";
            } else {
                echo "No matching page found for old page ID: {$landing_old_id}<br>";
                delete_post_meta($new_term_id, 'themeTaxMeta_LandingPageID');
                delete_post_meta($new_term_id, 'themeTaxMeta_LandingPageURL');
            }
        }
    }