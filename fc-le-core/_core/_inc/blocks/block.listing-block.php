<?php
    $image_id = get_post_meta($list->ID, 'themeMeta_General_ListingImageID', true);
    $image_url = $image_id ? wp_get_attachment_image_url($image_id, 'theme-750') : IMAGES_FOLDER.'/general/placeholder-landscape.jpg';
    $image_alt = get_post_meta($list->ID, '_wp_attachment_image_alt', true);

    $snippet = get_post_meta($list->ID, 'themeMeta_All_Excerpt', true);

    $link = get_permalink($list->ID);
?>
<div class="listing-block <?php echo isset($splitListing) && $splitListing ? 'listing-block--split' : ''; ?>">
    <div class="listing-block__image" style="background-image: url('<?php echo esc_url($image_url); ?>');" role="img" aria-label="<?php echo esc_attr($image_alt); ?>">

    </div>
    <div class="listing-block__content">
        <h3 class="listing-block__title"><?php echo esc_html(get_the_title($list->ID)); ?></h3>
        <?php if(!isset($standard_listing) && $snippet) { ?>
        <div class="listing-block__excerpt">
            <p><?php echo esc_html(trim(Helpers::getWords(strip_tags($snippet), isset($splitListing) ? 15 : 25))); ?>&hellip;</p>
        </div>
        <?php } ?>
        <?php if($archive_type == 'post' || $archive_type == 'news') { ?>
            <span class="listing-block__date"><i class="fa-regular fa-calendar"></i><?php echo date('jS F, Y', strtotime($list->post_date)); ?></span>
        <?php } ?>
        <?php if($archive_type == 'event') { ?>
            <span class="listing-block__date"><i class="fa-regular fa-calendar"></i>3rd December, 2025</span>
            <span class="listing-block__time"><i class="fa-regular fa-clock"></i>10:00 AM</span>
            <span class="listing-block__price"><i class="fa-solid fa-coins"></i>$19.99</span>
        <?php } ?>
        <a href="<?php echo esc_url($link); ?>" class="full-link" title="Read article: <?php echo esc_attr(get_the_title($list->ID)); ?>">Read More</a>
    </div>
</div>
<?php unset($splitListing, $standard_listing); ?>