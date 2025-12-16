<?php
    $called_post_type = 'post';
    $post = get_post(get_option('page_for_posts'));
    if(!$post)
    {
        wp_redirect(home_url());
        exit;
    } else { $page = $post; }

    include(locate_template(FRAMEWORK_INCS.'code/code.gutenberg-process.php'));
    
    include(locate_template(FRAMEWORK_INCS.'code/code.archive-post.php'));
    
    $content = do_blocks( '
        <div class="wp-block-group">
        <!-- wp:post-content /-->
        </div>'
    );

    
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<?php wp_head(); ?>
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