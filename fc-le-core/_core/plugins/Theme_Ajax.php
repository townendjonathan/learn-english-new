<?php
	
class Theme_Ajax extends Theme {

    public function __construct()
	{
        add_action("wp_ajax_fc_theme_post_autocomplete", array($this, 'themePostAutocomplete'));
        add_action("wp_ajax_nopriv_fc_theme_post_autocomplete", array($this, 'blockedNoAuth'));

	}

    public function themePostAutocomplete()
    {
        check_ajax_referer('fc-admin-ajax-nonce', 'nonce');
        $term = isset($_POST['term']) ? sanitize_text_field($_POST['term']) : false;
        $post_types = isset($_POST['post_types']) && is_array($_POST['post_types']) ? array_map('sanitize_key', $_POST['post_types']) : array('page');

        if($term && $post_types && is_array($post_types))
        {
            $args = array(
                'post_type' => $post_types,
                's' => $term,
                'posts_per_page' => -1,
                'post_status' => 'publish',
            );

            $query = new WP_Query($args);
            $results = $_POST['post_types'];

            if($query->have_posts())
            {
                while($query->have_posts())
                {
                    $query->the_post();
                    $results[] = array(
                        'id' => get_the_ID(),
                        'label' => get_the_title(),
                        'value' => get_permalink(),
                    );
                }
            }
            wp_reset_postdata();

            wp_send_json($results);
        }
        else
        {
            wp_send_json(array());
        }
        
    }

    public function blockedNoAuth() {
        die();
    }
}