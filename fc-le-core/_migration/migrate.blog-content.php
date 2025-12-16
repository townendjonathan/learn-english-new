<?php
    
    $attachment_cache = [];
    
    $old_blogs = $live_db->get_results("
        SELECT	*
        FROM	{$live_db->prefix}posts p
        WHERE	p.post_type = 'post'
        AND		p.post_status IN ('publish', 'draft', 'private')
        /*AND     ID = 12009*/
    ", ARRAY_A);

    if($old_blogs)
    {
        $old_blogs_ids = wp_list_pluck($old_blogs, 'ID');
        
        $get = get_posts(array(
            'post_type' => 'post',
            'post_status' => array('publish', 'draft', 'private'),
            'posts_per_page' => -1,
            'meta_key' => 'themeMigration_oldID',
            'meta_value' => $old_blogs_ids,
            'meta_compare' => 'IN'
        ));

        $migration_ids = array();
        foreach ($get as $new_blog) {
            $old_id = get_post_meta($new_blog->ID, 'themeMigration_oldID', true);
            if ($old_id) {
                $migration_ids[$old_id] = $new_blog->ID;
            }
        }

        
        include_once('support.gutenberg-parts-article.php');

        foreach($old_blogs as $old_blog)
        {
            if(isset($migration_ids[$old_blog['ID']])) 
            {
                echo 'Blog migration found: ' . $migration_ids[$old_blog['ID']] . ' for old ID ' . $old_blog['ID'] . '<br/>';
                $new_blog_id = $migration_ids[$old_blog['ID']];
                $new_blog = get_post($new_blog_id);

                // -----------------------------
                // Grab all old post meta for this course
                // -----------------------------
                $old_meta_rows = $live_db->get_results($live_db->prepare("
                    SELECT meta_key, meta_value
                    FROM {$live_db->prefix}postmeta
                    WHERE post_id = %d
                ", $old_blog['ID']), ARRAY_A);
                $old_meta = [];

                if ($old_meta_rows) {
                    foreach ($old_meta_rows as $meta) {
                        // skip keys starting with underscore
                        if (strpos($meta['meta_key'], '_') === 0 && $meta['meta_key'] !== '_thumbnail_id') {
                            continue;
                        }
                        // maybe_unserialize in case the value is serialized
                        $old_meta[$meta['meta_key']] = maybe_unserialize($meta['meta_value']);
                    }
                }

                Helpers::prePrint($old_meta);

                $article_content = Helpers::convert_to_blocks($old_blog['post_content']);

                $final_blog_content = setArticleContainer(
                    esc_html($new_blog->post_title),
                    $article_content
                );

                wp_update_post([
                    'ID'           => $new_blog_id,
                    'post_content' => $final_blog_content,
                ]);
                
            }
        }
        
    }

    /**
     * Get the new attachment ID and URL based on the old attachment ID.
     * Caches the result for future lookups.
     *
     * @param int   $old_attachment_id The old attachment ID to look up.
     * @param array &$attachment_cache Reference to the cache array.
     *
     * @return array|null Returns ['id' => new_id, 'url' => new_url] or null if not found.
     */
    function get_new_attachment($old_attachment_id, &$attachment_cache, $image_size = null)
    {
        // Check cache first
        if (isset($attachment_cache[$old_attachment_id])) {
            return $attachment_cache[$old_attachment_id];
        }

        // Query the new attachment by _old_attachment_id
        $new_attachment = get_posts([
            'post_type'      => 'attachment',
            'posts_per_page' => 1,
            'meta_key'       => '_old_attachment_id',
            'meta_value'     => $old_attachment_id,
            'fields'         => 'ids',
        ]);

        if (!empty($new_attachment)) {
            $new_attachment_id  = $new_attachment[0];

            $new_attachment_url = $image_size ? wp_get_attachment_image_url($new_attachment_id, $image_size) : wp_get_attachment_url($new_attachment_id);

            // Store in cache for future reference
            $attachment_cache[$old_attachment_id] = [
                'id'  => $new_attachment_id,
                'url' => $new_attachment_url,
            ];

            return $attachment_cache[$old_attachment_id];
        }

        // Could not find attachment
        return null;
    }