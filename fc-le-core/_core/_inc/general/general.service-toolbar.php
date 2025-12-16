<?php
    global $woocom_active;
?>
<div class="service-toolbar">
    <div class="service-toolbar__menu">
        <ul>
            <li class="keep-on-mobile">
                <span>Pages in</span>
                    <span class="popup-link with-overlay" href="#" title="This section">This section <img src="<?php echo IMAGES_FOLDER; ?>/shapes/orange_plus.svg" alt="">
                        <div class="popup-box wide-box">
                            <div class="popup-box__content">
                                <div class="popup-box__content__left">
                                    <span class="popup-box__title">Pages within <?php echo $toolbar_service->post_title; ?></span>
                                    <ul>
                                        <?php foreach($toolbar_menu as $link_obj) { ?>
                                            <li><a href="<?php echo get_permalink($link_obj->ID); ?>" title="<?php echo $link_obj->post_title; ?>"><?php echo $link_obj->post_title; ?></a></li>
                                        <?php } ?>
                                    </ul>
                                </div>
                                <div class="popup-box__content__right">
                                    <?php if(isset($toolbar_sub_menu) && $toolbar_sub_menu) { ?>
                                    <ul>
                                        <?php foreach($toolbar_sub_menu as $nav) { ?>
                                        <li><a href="<?php echo $nav->url; ?>" title="<?php echo $nav->title; ?>" <?php if(isset($nav->target) && $nav->target) { ?>target="<?php echo $nav->target; ?>"<?php } ?>><?php echo $nav->title; ?></a></li>
                                        <?php } ?>
                                    </ul>
                                    <?php } ?>
                                    <?php if($contact_phone || $contact_email) { ?>
                                    <div class="popup-box__content__right__contact">
                                        <span class="popup-box__content__right__contact__title">Need to speak with us?</span>
                                        <?php if($contact_phone) { ?><span>call <a href="tel:<?php echo $contact_phone; ?>" title="call <?php echo $contact_phone; ?>"><?php echo $contact_phone; ?></a></span><?php } ?>
                                        <?php if($contact_email) { ?><span>email <a href="mailto:<?php echo $contact_email; ?>" title="email <?php echo $contact_email; ?>"><?php echo $contact_email; ?></a></span><?php } ?>
                                    </div>
                                    <?php } ?>
                                </div>
                            </div>
                            <img class="box-arrow" src="<?php echo IMAGES_FOLDER; ?>/shapes/box_arrow_no_border.svg" alt="" />
                        </div>
                    </span>
            </li>
            <?php if(isset($vetqas_toolbar) && $vetqas_toolbar) { ?>
                <?php if(isset($product_listing_link) && $product_listing_link) { ?>
                <li>
                    <span>Browse & manual orders</span>
                    <a href="<?php echo $product_listing_link; ?>" title="View our PT Schemes">View our PT Schemes <img src="<?php echo IMAGES_FOLDER; ?>/shapes/lt_orange.svg" alt="View VETQAS Proficiency Testing Schemes" /></a>
                </li>
                <?php } ?>
                <?php if(isset($online_order_link) && $online_order_link) { ?>
                <li>
                    <span>Online approved?</span>
                    <a href="<?php echo $online_order_link?>" title="Log in to order" target="_blank">Log in to order <img src="<?php echo IMAGES_FOLDER; ?>/shapes/external_link_orange.svg" alt="Log in to order" /></a>
                </li>
                <?php } ?>
                <?php if(isset($register_link) && $register_link) { ?>
                <li>
                    <span>New to Vetqas®?</span>
                    <a href="<?php echo $register_link; ?>" title="Register as a new customer" target="_blank">Register here <img class="tick-image" src="<?php echo IMAGES_FOLDER; ?>/shapes/orange_tick.svg" alt="Register as a new customer" /></a>
                </li>
                <?php } ?>
            <?php } ?>
        </ul>
    </div>
    <?php if(isset($woocom_active) && $woocom_active && isset($show_toolbar_basket) && $show_toolbar_basket) { ?>
        <a href="<?php echo esc_url(wc_get_cart_url()); ?>" title="View your enquiry basket" class="service_toolbar__quick-basket">
            <span class="basket-text"><img class="basket-img" src="<?php echo IMAGES_FOLDER; ?>/shapes/orange_basket.svg" alt=""/>Basket</span>
            <span class="basket-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
        </a>
    <?php } ?>
</div>
<div class="toolbar-overlay">
    
</div>