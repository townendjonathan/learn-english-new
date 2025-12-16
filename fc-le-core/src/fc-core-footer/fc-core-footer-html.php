<?php
    

?>
<div class="wp-block-fc-block-fc-core-footer">
    <div class="pg-sec-inner">
        <div class="footer-top-row">
            <div class="footer-main-image">
                <?php
                    // Use WordPress functions to get src, srcset, and sizes
                    $img_src = $footer_main_image_id ? wp_get_attachment_image_url($footer_main_image_id, 'full') : IMAGES_FOLDER.'/general/map-footer.png';
                    $img_srcset = $footer_main_image_id ? wp_get_attachment_image_srcset($footer_main_image_id, 'full') : '';
                    $img_sizes = '(max-width: 431px) 100vw, 431px';
                ?>
                <img
                    src="<?php echo esc_url($img_src); ?>"
                    srcset="<?php echo esc_attr($img_srcset); ?>"
                    sizes="<?php echo esc_attr($img_sizes); ?>"
                    alt="<?php echo esc_attr__('Footer image', 'fc-le-core'); ?>">
            </div>
            <div class="footer-info">
                <div class="footer-info__rows">
                    <div>
                        <?php if(isset($org_address) && !empty($org_address)) { ?>
                            <h3 class="footer-info__title">Our address</h3>
                            <p class="footer-info__address">
                                <?php echo nl2br((esc_html($org_address))); ?>
                            </p>
                        <?php } ?>
                        <?php if(isset($map_link) && !empty($map_link)) { ?>
                            <a class="footer-info__address footer-info__map-link" href="<?php echo esc_url($map_link); ?>">View Map</a>
                        <?php } ?>
                    </div>
                    <div class="small-column">
                        <?php if($org_phone || $org_email) { ?>
                            <h3 class="footer-info__title">Contact us</h3>

                            <?php if($org_phone) { ?>
                            <a class="footer-info__phone" href="tel:<?php echo esc_attr($org_phone); ?>" title="General contact telephone">
                                <?php echo esc_html($org_phone); ?>
                            </a>
                            <?php } ?>
                            <?php if($org_email) { ?>
                            <a class="footer-info__email" href="mailto:<?php echo esc_attr($org_email); ?>" title="General contact email">
                                <?php echo esc_html($org_email); ?>
                            </a>
                            <?php } ?>
                        <?php } ?>
                    </div>
                    <div class="large-column">
                        <?php if($org_visits_email || $org_visits_phone) { ?>
                            <h3 class="footer-info__title">For visits</h3>
                            <?php if($org_visits_phone) { ?>
                                <a class="footer-info__phone" href="tel:<?php echo esc_attr($org_visits_phone); ?>" title="Contact telephone for visits">
                                    <?php echo esc_html($org_visits_phone); ?>
                                </a>
                            <?php } ?>
                            <?php if($org_visits_email) { ?>
                                <a class="footer-info__email" href="mailto:<?php echo esc_attr($org_visits_email); ?>" title="Contact email for visits">
                                    <?php echo esc_html($org_visits_email); ?>
                                </a>
                            <?php } ?>
                        <?php } ?>
                        <?php if($org_tours_phone || $org_tours_email) { ?>
                            <h3 class="footer-info__title small-title margin-top">Campus tours</h3>
                            <?php if($org_tours_phone) { ?>
                                <a class="footer-info__phone" href="tel:<?php echo esc_attr($org_tours_phone); ?>" title="Contact telephone for campus tours">
                                    <?php echo esc_html($org_tours_phone); ?>
                                </a>
                            <?php } ?>
                            <?php if($org_tours_email) { ?>
                            <a class="footer-info__phone" href="mailto:<?php echo esc_attr($org_tours_email); ?>" title="Contact email for campus tours">
                                <?php echo esc_html($org_tours_email); ?>
                            </a>
                            <?php } ?>
                        <?php } ?>
                        <?php if($org_open_day_email || $org_open_day_phone) { ?>
                            <h3 class="footer-info__title small-title margin-top">Open Days & Applicant Days</h3>
                            <?php if($org_open_day_phone) { ?>
                                <a class="footer-info__phone" href="tel:<?php echo esc_attr($org_open_day_phone); ?>" title="Contact telephone for open days">
                                    <?php echo esc_html($org_open_day_phone); ?>
                                </a>
                            <?php } ?>
                            <?php if($org_open_day_email) { ?>
                                <a class="footer-info__phone" href="mailto:<?php echo esc_attr($org_open_day_email); ?>" title="Contact email for open days">
                                    <?php echo esc_html($org_open_day_email); ?>
                                </a>
                            <?php } ?>
                        <?php } ?>
                    </div>
                </div>

                <?php if($footer_menu) { ?>
                <ul class="footer-menu">
                    <?php foreach($footer_menu as $item) {
                        $link_classes = isset($item->classes) ? array_filter($item->classes) : false; ?>
                        <li <?php if ($link_classes) { ?>class="<?php echo esc_attr(implode(' ', $link_classes)); ?>" <?php } ?>>
                            <a href="<?php echo esc_url($item->url); ?>" title="Go to <?php echo esc_attr($item->title); ?>"><?php echo esc_html($item->title); ?></a>
                        </li>
                    <?php } ?>
                </ul>
                <?php } ?>
                <?php if($legal_menu) { ?>
                <ul class="footer-menu legal-footer-menu">
                    <?php foreach($legal_menu as $item) {
                        $link_classes = isset($item->classes) ? array_filter($item->classes) : false; ?>
                        <li <?php if ($link_classes) { ?>class="<?php echo esc_attr(implode(' ', $link_classes)); ?>" <?php } ?>>
                            <a href="<?php echo esc_url($item->url); ?>" title="Go to <?php echo esc_attr($item->title); ?>"><?php echo esc_html($item->title); ?></a>
                        </li>
                    <?php } ?>
                </ul>
                <?php } ?>
            </div>
        </div>
        <div class="footer-bottom-row">
            <a class="footer-logo" href="<?php echo esc_url(home_url('/')); ?>" title="Go to <?php echo esc_attr($org_name); ?> home page">
                <img src="<?php echo esc_url($org_logo_url); ?>" alt="<?php echo esc_attr($org_name); ?> logo" />
            </a>
            <span class="copyright-info">
                <?php
                    $copy_range = $first_copy_year < $this_copy_year ? $first_copy_year . ' - ' . $this_copy_year : $first_copy_year;
                ?>
                &copy; <?php echo esc_html($copy_range); ?> <?php echo esc_html($org_name); ?>. Website by <a href="https://www.feelcreated.com" target="_blank" rel="noopener noreferrer">Feel Created</a>
            </span>
            <div class="footer-social-links">
                <?php include(locate_template(FRAMEWORK_INCS . 'general/general.social-links.php')); ?>
            </div>
        </div>
    </div>
</div>
