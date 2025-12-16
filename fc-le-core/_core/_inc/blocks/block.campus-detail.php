<?php if(isset($campuses) && $campuses) { ?>
    <span class="campus-info-text">You will need to visit:</span>
    <?php 
        foreach($campuses as $campus) { 
            $image_id = isset($campus->themeMeta_Campus_ImageID) && $campus->themeMeta_Campus_ImageID ? $campus->themeMeta_Campus_ImageID : false;
            $srcset = wp_get_attachment_image_srcset( $image_id );
            $sizes = wp_get_attachment_image_sizes( $image_id );
            
            $features = isset($campus->themeMeta_Campus_Features) && $campus->themeMeta_Campus_Features ? $campus->themeMeta_Campus_Features : array();
    ?>
    <div class="campus-info">
        <div class="campus-finder__image-side">
            <?php if($image_id) { ?>
            <img src="<?php echo esc_url(wp_get_attachment_image_url($image_id, 'theme-500')); ?>" srcset="<?php echo esc_attr($srcset); ?>" sizes="<?php echo esc_attr($sizes); ?>" alt="<?php echo esc_html($campus->post_title); ?>">
            <?php } ?>
            <?php if(isset($campus->themeMeta_Campus_Directions) && $campus->themeMeta_Campus_Directions) { ?>
            <a class="general-button dark-blue-border" href="<?php echo esc_url($campus->themeMeta_Campus_Directions); ?>" title="View directions to <?php echo esc_html($campus->post_title); ?>" target="_blank">View directions</a>
            <?php } ?>
        </div>
        <div class="campus-finder__content-side">
            <h3 class="campus-finder__content-title"><?php echo esc_html($campus->post_title); ?></h3>
            <?php if(isset($campus->themeMeta_Campus_information) && $campus->themeMeta_Campus_information) { ?>
            <p><?php echo nl2br(esc_html($campus->themeMeta_Campus_information)); ?></p>
            <?php } ?>
            <?php if($features && is_array($features) && count($features) > 0) { ?>
            <h3 class="campus-finder__content-title">Facility highlights</h3>
            <ul class="wp-block-list">
                <?php foreach($features as $feature) { ?>
                <li><?php echo esc_html($feature); ?></li>
                <?php } ?>
            </ul>
            <?php } ?>
        </div>
    </div>
    <?php } ?>
<?php } else { ?>
    <p>Sorry, we don't have any campus information available for the selected subject at the moment.</p>
<?php } ?>