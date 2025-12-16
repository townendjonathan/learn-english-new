<?php

    $old_accommodation = $live_db->get_results("
        SELECT	*
        FROM	{$live_db->prefix}posts p
        WHERE	p.post_type = 'accomodation'
        AND		p.post_status IN ('publish', 'draft', 'private')
    ", ARRAY_A);

    if($old_accommodation)
    {
        $old_accommodation_ids = wp_list_pluck($old_accommodation, 'ID');
        
        $get = get_posts(array(
            'post_type' => 'accommodation',
            'post_status' => array('publish', 'draft', 'private'),
            'posts_per_page' => -1,
            'meta_key' => 'themeMigration_oldID',
            'meta_value' => $old_accommodation_ids,
            'meta_compare' => 'IN'
        ));

        $migration_ids = array();
        foreach ($get as $new_accommodation) {
            $old_id = get_post_meta($new_accommodation->ID, 'themeMigration_oldID', true);
            if ($old_id) {
                $migration_ids[$old_id] = $new_accommodation->ID;
            }
        }

        // Find Prime Pattern Template
        $pattern = get_posts(array(
            'post_type'      => 'wp_block',
            'posts_per_page' => 1,
            's' => 'Migration: Accommodation'
        ));
        if($pattern)
        {
            $pattern_content = $pattern[0]->post_content;

            foreach($old_accommodation as $old_accommodation_item)
            {
                if(isset($migration_ids[$old_accommodation_item['ID']])) 
                {
                    //echo 'Accommodation migration found: ' . $migration_ids[$old_accommodation_item['ID']] . ' for old ID ' . $old_accommodation_item['ID'] . '<br/>';
                    $new_accommodation_id = $migration_ids[$old_accommodation_item['ID']];

                    $new_accommodation = get_post($new_accommodation_id);

                    $accommodation_content = $pattern_content;
                    

                    wp_update_post([
                        'ID'           => $new_accommodation_id,
                        'post_content' => $accommodation_content,
                    ]);
                }
            }
        }
    }