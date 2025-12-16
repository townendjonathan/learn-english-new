<?php

    $taxonomies = ['learning_level', 'department', 'qualification', 'study_mode', 'award', 'course_subject'];

    $old_courses = $live_db->get_results("
        SELECT	*
        FROM	{$live_db->prefix}posts p
        WHERE	p.post_type = 'course'
        AND		p.post_status IN ('publish', 'draft', 'private')
    ", ARRAY_A);

    if($old_courses)
    {
        $old_course_ids = wp_list_pluck($old_courses, 'ID');
        
        $get = get_posts(array(
            'post_type' => 'course',
            'post_status' => array('publish', 'draft', 'private'),
            'posts_per_page' => -1,
            'meta_key' => 'themeMigration_oldID',
            'meta_value' => $old_course_ids,
            'meta_compare' => 'IN'
        ));

        $migration_ids = array();
        foreach ($get as $new_course) {
            $old_id = get_post_meta($new_course->ID, 'themeMigration_oldID', true);
            if ($old_id) {
                $migration_ids[$old_id] = $new_course->ID;
            }
        }
        
        foreach($old_courses as $old_course)
        {
            if(isset($migration_ids[$old_course['ID']])) 
            {
                echo 'Course already migrated: ' . $migration_ids[$old_course['ID']] . ' for old ID ' . $old_course['ID'] . '<br/>';
                $new_course_id = $migration_ids[$old_course['ID']];
                //continue;
            }
            else
            {
                // Prepare new post data
                $new_course_data = [
                    'post_title'    => wp_strip_all_tags($old_course['post_title']),
                    'post_name'     => $old_course['post_name'],
                    'post_content'  => '',
                    'post_status'   => $old_course['post_status'],
                    'post_type'     => 'course',
                    'meta_input' => array(
                        'themeMigration_oldID' => $old_course['ID']
                    )
                ];

                // Insert the new course post
                $new_course_id = wp_insert_post($new_course_data);
                
                if(!is_wp_error($new_course_id))
                {
                    echo 'Course Imported: ' . $new_course_id . ' for old ID ' . $old_course['ID'] . '<br/>';
                }
                else
                {
                    echo 'Error importing course for old ID ' . $old_course['ID'] . ': ' . $new_course_id->get_error_message() . '<br/>';
                }
            }
            
            // Associate Migrated Taxonomies / Terms
            foreach ($taxonomies as $taxonomy) {

                // Get all term IDs assigned to the old course in this taxonomy
                $old_term_ids = $live_db->get_col($live_db->prepare("
                    SELECT tt.term_id
                    FROM {$live_db->prefix}term_relationships tr
                    INNER JOIN {$live_db->prefix}term_taxonomy tt 
                        ON tr.term_taxonomy_id = tt.term_taxonomy_id
                    WHERE tr.object_id = %d
                    AND tt.taxonomy = %s
                ", $old_course['ID'], $taxonomy));
                
                if (empty($old_term_ids)) {
                    continue; // no terms to assign
                }
                
                $new_term_ids = [];
                
                foreach ($old_term_ids as $old_term_id) {
                    // Find the corresponding new term using themeMigration_oldID
                    $new_term = get_terms([
                        'taxonomy'   => $taxonomy,
                        'meta_key'   => 'themeMigration_oldID',
                        'meta_value' => $old_term_id,
                        'hide_empty' => false,
                    ]);

                    if (!empty($new_term) && !is_wp_error($new_term)) {
                        $new_term_ids[] = $new_term[0]->term_id;
                    }
                }

                if (!empty($new_term_ids)) {
                    // Assign the new terms to the new course
                    wp_set_post_terms($new_course_id, $new_term_ids, $taxonomy);
                    echo "Assigned taxonomy '{$taxonomy}' to course ID {$new_course_id}<br>";
                }
            }
        }
    }

    