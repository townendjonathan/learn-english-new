<div class='search-result-item' data-result-id='<?php echo esc_attr($result->ID); ?>'>
    <div class="search-result-item__breadcrumb">
        <?php echo $post_types[$result->post_type]; ?>
        <?php if (isset($result->breadcrumb) && $result->breadcrumb) { ?>
            •
            <?php echo implode(' &gt; ', wp_list_pluck($result->breadcrumb, 'title')); ?>
        <?php } ?>
    </div>
    <h3 class='search-result-item__title'><?php echo esc_html($result->post_title); ?></h3>
    <a class="full-link" href="<?php echo get_permalink($result->ID); ?>" title="<?php echo esc_attr($result->post_title); ?>"><?php echo esc_html($result->post_title); ?></a>
</div>