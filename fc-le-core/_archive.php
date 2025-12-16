<?php
    
    $called_post_type = get_query_var('post_type', false); 
    if($called_post_type && isset($Bootstrap->registered_post_types[$called_post_type]))
    {
        $post_type_slug = $Bootstrap->registered_post_types[$called_post_type];
        
        $page = get_page_by_path($post_type_slug, OBJECT, 'page');
    }  
    
    if(!isset($page) || (isset($page) && !$page))
    {
        wp_redirect(home_url());
        exit;
    }
    
    $post = $page;
    
    // If Yoast is enabled, output Meta Title and Meta Description from page
    if(in_array('wordpress-seo/wp-seo.php', apply_filters('active_plugins', get_option('active_plugins'))))
    {
        $yoast_title = get_post_meta( $post->ID, '_yoast_wpseo_title', true );
        if ( empty( $yoast_title ) ) {
            $wpseo_titles = get_option( 'wpseo_titles', [] );
            $yoast_title  = isset( $wpseo_titles[ 'title-' . $post->post_type ] ) ? $wpseo_titles[ 'title-' . $post->post_type ] : get_the_title();
        }
        $yoast_title = wpseo_replace_vars( $yoast_title, $post );
        
        $yoast_post_description = get_post_meta( $post->ID, '_yoast_wpseo_metadesc', true );
        if ( empty( $yoast_post_description ) ) {
            $wpseo_titles           = get_option( 'wpseo_titles', [] );
            $yoast_post_description = isset( $wpseo_titles[ 'metadesc-' . $post->post_type ] ) ? $wpseo_titles[ 'metadesc-' . $post->post_type ] : '';
        }

        $yoast_description = wpseo_replace_vars( $yoast_post_description, $post );

        add_action('wp_head', function() use ($yoast_title, $yoast_description) {
            echo '<title>'.$yoast_title.'</title>'."\n";
            echo '<meta name="description" content="'.$yoast_description.'" />'."\n";
        }, 0);
    }


    include(locate_template(FRAMEWORK_INCS.'code/code.gutenberg-process.php'));
    $content = do_blocks( '
        <div class="wp-block-group">
        <!-- wp:post-content /-->
        </div>'
    );
    // $pre_content = do_blocks( '
    //     <!-- wp:fc-block/fc-breadcrumb -->
    //     <div class="wp-block-fc-block-fc-breadcrumb '.($called_post_type == 'project' || $called_post_type == 'service' ? 'has-black-background-color has-white-color' : null).'">
    //         <div class="pg-sec-inner">
    //             <!-- wp:yoast-seo/breadcrumbs /-->
    //         </div>
    //     </div>
    //     <!-- /wp:fc-block/fc-breadcrumb -->'
    // );
    // $content = $pre_content.$content;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<?php $post = $page; wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <div class="wp-site-blocks">
        <header class="wp-block-template-part site-header">
            <?php block_header_area(); ?>
        </header>
        <div class="wrapper">
            <?php echo $content; ?>
            <footer class="wp-block-template-part site-footer">
                <?php block_footer_area(); ?>
            </footer>
        </div>
    </div>
    <?php wp_footer(); ?>
</body>
</html>