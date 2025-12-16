<?php

    $old_modules = $live_db->get_results("
        SELECT  *
        FROM    {$live_db->prefix}posts p
        WHERE   p.post_type = 'course_module'
        AND     p.post_status = 'publish'
    ", ARRAY_A);

    if($old_modules)
    {
        $pattern = get_posts(array(
            'post_type'      => 'wp_block',
            'posts_per_page' => 1,
            's'              => 'Migration: Module'
        ));

        if($pattern)
        {
            $pattern_content = $pattern[0]->post_content;
            $pattern_content = str_replace('<!-- wp:paragraph {"placeholder":"Write your content here"} -->
<p>[CONTENT REPLACE]</p>
<!-- /wp:paragraph -->', "[CONTENT REPLACE]", $pattern_content);

            foreach($old_modules as $old_module)
            {
                // Prevent duplicates
                $existing = get_posts(array(
                    'post_type'   => 'course_modules',
                    'meta_key'    => 'themeMigration_oldID',
                    'meta_value'  => $old_module['ID'],
                    'fields'      => 'ids',
                    'numberposts' => 1,
                ));

                if(!empty($existing))
                {
                    echo 'Module already imported: ' . $existing[0] . ' for old ID ' . $old_module['ID'] . '<br/>';
                    continue;
                }

                // Convert old Gutenberg content
                $gutenberg_content = $old_module['post_content']
                    ? Helpers::convert_to_blocks($old_module['post_content'])
                    : null;

                $new_content = str_replace('[CONTENT REPLACE]', $gutenberg_content, $pattern_content);

                // Prepare new post data
                $new_module_data = [
                    'post_title'   => wp_strip_all_tags($old_module['post_title']),
                    'post_content' => $new_content,
                    'post_status'  => 'publish',
                    'post_type'    => 'course_modules',
                ];

                // Insert new module
                $new_module_id = wp_insert_post($new_module_data);
                echo 'Module Imported: ' . $new_module_id . ' for old ID ' . $old_module['ID'] . '<br/>';

                if(!is_wp_error($new_module_id))
                {
                    // Migrate meta fields
                    $old_meta = $live_db->get_results("
                        SELECT  meta_key, meta_value
                        FROM    {$live_db->prefix}postmeta
                        WHERE   post_id = {$old_module['ID']}
                        AND     meta_key IN ('module_code', 'module_optional')
                    ", ARRAY_A);

                    foreach($old_meta as $meta)
                    {
                        if($meta['meta_key'] === 'module_code')
                        {
                            $meta['meta_key'] = 'themeMeta_CourseModule_ModuleCode';
                        }
                        elseif($meta['meta_key'] === 'module_optional')
                        {
                            $meta['meta_key'] = 'themeMeta_CourseModule_ModuleOptional';

                            if(intval($meta['meta_value']))
                            {
                                $meta['meta_value'] = 'optional';
                            }
                            else
                            {
                                $meta['meta_value'] = 'default';
                            }
                        }

                        update_post_meta($new_module_id, $meta['meta_key'], $meta['meta_value']);
                    }

                    update_post_meta($new_module_id, 'themeMigration_oldID', $old_module['ID']);
                }
            }
        }
    }