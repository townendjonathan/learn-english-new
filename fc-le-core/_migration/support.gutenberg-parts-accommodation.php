<?php

    define('GUTENBERG_PARTS', array(
        
        'accommodation-container' => '<!-- wp:fc-block/fc-meta /-->

<!-- wp:fc-block/fc-columns {"backgroundColor":"dark-blue","textColor":"white","paddingAmmountTop":"half"} -->
<div class="wp-block-fc-block-fc-columns pg-sec has-white-color has-background" style="--fc-columns-gap:40px"><div class="bg-cover has-dark-blue-background-color"></div><div class="pg-sec-inner half-padding-top no-padding-bottom default-padding-left default-padding-right align-columns-top justify-columns-center" style="max-width:1330px"><div class="has-1-columns  columns-spacing-40 " style="--fc-columns-gap:40px"><!-- wp:fc-block/fc-text-inner {"emptyTemplate":true} -->
<div class="wp-block-fc-block-fc-text-inner pg-sec fifty-flex-cols-col no-set-width splide__slide has-black-bullet-color"><!-- wp:heading {"level":1,"fontSize":"mid-title"} -->
<h1 class="wp-block-heading has-mid-title-font-size">[ACCOMMODATION_TITLE]</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>[ACCOMMODATION_SUB]</p>
<!-- /wp:paragraph --></div>
<!-- /wp:fc-block/fc-text-inner --></div></div></div>
<!-- /wp:fc-block/fc-columns -->

<!-- wp:fc-block/fc-accomodation-facilities {"backgroundColor":"light-blue"} -->
<!-- wp:heading {"level":3,"className":"is-style-no-space-bottom","textColor":"light-gold","fontSize":"quote-text"} -->
<h3 class="wp-block-heading is-style-no-space-bottom has-light-gold-color has-text-color has-quote-text-font-size">Top Features</h3>
<!-- /wp:heading -->
<!-- /wp:fc-block/fc-accomodation-facilities -->

<!-- wp:fc-block/fc-columns {"backgroundColor":"light-blue","columns":2,"paddingAmmountBottom":"half"} -->
<div class="wp-block-fc-block-fc-columns pg-sec has-background" style="--fc-columns-gap:40px"><div class="bg-cover has-light-blue-background-color"></div><div class="pg-sec-inner half-padding-bottom default-padding-left default-padding-right align-columns-top justify-columns-center" style="max-width:1330px"><div class="has-2-columns  columns-spacing-40 " style="--fc-columns-gap:40px"><!-- wp:fc-block/fc-text-inner {"emptyTemplate":true} -->
<div class="wp-block-fc-block-fc-text-inner pg-sec fifty-flex-cols-col no-set-width splide__slide has-black-bullet-color">[LEFT_CONTENT]</div>
<!-- /wp:fc-block/fc-text-inner -->

<!-- wp:fc-block/fc-text-inner {"emptyTemplate":true} -->
<div class="wp-block-fc-block-fc-text-inner pg-sec fifty-flex-cols-col no-set-width splide__slide has-black-bullet-color">[RIGHT_CONTENT]</div>
<!-- /wp:fc-block/fc-text-inner --></div></div></div>
<!-- /wp:fc-block/fc-columns -->

[ADDITIONAL_CONTENT]

<!-- wp:fc-block/fc-columns {"paddingAmmountTop":"half","paddingAmmountBottom":"half"} -->
<div class="wp-block-fc-block-fc-columns pg-sec" style="--fc-columns-gap:40px"><div class="bg-cover "></div><div class="pg-sec-inner half-padding-top half-padding-bottom default-padding-left default-padding-right align-columns-top justify-columns-center" style="max-width:1330px"><div class="has-1-columns  columns-spacing-40 " style="--fc-columns-gap:40px"><!-- wp:fc-block/fc-text-inner {"emptyTemplate":true} -->
<div class="wp-block-fc-block-fc-text-inner pg-sec fifty-flex-cols-col no-set-width splide__slide has-black-bullet-color"><!-- wp:fc-block/fc-alert-box {"alertTitle":"Contact Us"} -->
<div class="wp-block-fc-block-fc-alert-box"><h2 class="alert-title">Contact Us</h2><!-- wp:paragraph -->
<p>If you have any questions contact our Accommodation team on&nbsp;<strong><a href="tel:01243 812120">01243 812120</a></strong>&nbsp;or&nbsp;<strong><a href="mailto:allocations@chi.ac.uk">allocations@chi.ac.uk.</a></strong></p>
<!-- /wp:paragraph --></div>
<!-- /wp:fc-block/fc-alert-box --></div>
<!-- /wp:fc-block/fc-text-inner --></div></div></div>
<!-- /wp:fc-block/fc-columns -->',

        'additional-content' => '<!-- wp:fc-block/fc-columns {"paddingAmmountTop":"half"} -->
<div class="wp-block-fc-block-fc-columns pg-sec" style="--fc-columns-gap:40px"><div class="bg-cover "></div><div class="pg-sec-inner half-padding-top no-padding-bottom default-padding-left default-padding-right align-columns-top justify-columns-center" style="max-width:1330px"><div class="has-1-columns  columns-spacing-40 " style="--fc-columns-gap:40px"><!-- wp:fc-block/fc-text-inner {"emptyTemplate":true} -->
<div class="wp-block-fc-block-fc-text-inner pg-sec fifty-flex-cols-col no-set-width splide__slide has-black-bullet-color"><!-- wp:heading {"style":{"elements":{"link":{"color":{"text":"var:preset|color|light-gold"}}}},"textColor":"light-gold","fontSize":"large-text"} -->
<h2 class="wp-block-heading has-light-gold-color has-text-color has-link-color has-large-text-font-size">[TITLE]</h2>
<!-- /wp:heading -->

[CONTENT]</div>
<!-- /wp:fc-block/fc-text-inner --></div></div></div>
<!-- /wp:fc-block/fc-columns -->',

        'image-slider' => '<!-- wp:fc-block/fc-image-slider {"images":[[IMAGES]]} /-->',

        'segment-divider' => '<!-- wp:spacer {"height":"var:preset|spacing|[SIZE]"} -->
<div style="height:var(--wp--preset--spacing--[SIZE])" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->',

        'heading' => '<!-- wp:heading {"level":[H_TAG],"fontSize":"[H_FONT]"} -->
<h[H_TAG] class="wp-block-heading has-[H_FONT]-font-size">[HEADING]</h[H_TAG]>
<!-- /wp:heading -->',

        'list' => '<!-- wp:list {"fontSize":"[LIST_FONT]","enableTickList":[LIST_TICK]} -->
<ul class="wp-block-list has-[LIST_FONT]-font-size list--ticks">[LIST_ITEMS]</ul>
<!-- /wp:list -->',

        'button' => '<!-- wp:fc-block/fc-button -->
<div class="wp-block-fc-block-fc-button align-left"><!-- wp:fc-block/fc-button-inner {"buttonLink":"[URL]","linkText":"[TEXT]","className":"is-style-[STYLE]"} /--></div>
<!-- /wp:fc-block/fc-button -->',

        'button-center' => '<!-- wp:fc-block/fc-button {"columnAlignment":"center"} -->
<div class="wp-block-fc-block-fc-button align-center"><!-- wp:fc-block/fc-button-inner {"buttonLink":"[URL]","linkText":"[TEXT]","className":"is-style-[STYLE]"} /--></div>
<!-- /wp:fc-block/fc-button -->',

    ));

    function setAccommodationContainer($title, $sub, $left_content, $right_content, $additional_content_title = false, $additional_content = false)
    {
        $left_content = is_array($left_content) ? implode("\n", $left_content) : $left_content;
        $right_content = is_array($right_content) ? implode("\n", $right_content) : $right_content;
        
        $additional_content = is_array($additional_content) ? implode("\n", $additional_content) : $additional_content;
        if($additional_content)
        {
            $additional_content_part = GUTENBERG_PARTS['additional-content'];
            $additional_content_part = str_replace('[TITLE]', esc_html($additional_content_title ? $additional_content_title : 'Additional Information'), $additional_content_part);
            $additional_content_part = str_replace('[CONTENT]', $additional_content, $additional_content_part);
            $additional_content = $additional_content_part;
        }
        
        $part = GUTENBERG_PARTS['accommodation-container'];
        $part = str_replace(array('[ACCOMMODATION_TITLE]', '[ACCOMMODATION_SUB]', '[LEFT_CONTENT]', '[RIGHT_CONTENT]', '[ADDITIONAL_CONTENT]'), array($title, $sub, $left_content, $right_content, $additional_content), $part);

        return $part;
    }

    function setImageSlider($images)
    {
        $image_part = '{"id":[IMAGE_ID],"url":"[IMAGE_URL]","alt":"[IMAGE_ALT]","caption":"","width":"[IMAGE_WIDTH]","height":"[IMAGE_HEIGHT]"}';

        $image_parts = array();
        foreach($images as $image)
        {
            $current_part = $image_part;
            $current_part = str_replace('[IMAGE_ID]', intval($image['id']), $current_part);
            $current_part = str_replace('[IMAGE_URL]', esc_url($image['url']), $current_part);
            $current_part = str_replace('[IMAGE_ALT]', esc_attr($image['alt']), $current_part);
            $current_part = str_replace('[IMAGE_WIDTH]', intval($image['width']), $current_part);
            $current_part = str_replace('[IMAGE_HEIGHT]', intval($image['height']), $current_part);
            $image_parts[] = $current_part;
        }

        $images_json = implode(',', $image_parts);
        $part = GUTENBERG_PARTS['image-slider'];
        $part = str_replace('[IMAGES]', $images_json, $part);

        return $part;
    }

    function setHeading($heading, $level = 4, $font_size = 'min-title')
    {
        $part = GUTENBERG_PARTS['heading'];
        $part = str_replace('[H_TAG]', intval($level), $part);
        $part = str_replace('[H_FONT]', sanitize_key($font_size), $part);
        $part = str_replace('[HEADING]', esc_html($heading), $part);

        return $part;
    }

    function setButton($text, $url, $alignment = 'left', $style = 'dark-blue-border')
    {
        $part = $alignment == 'center' ? GUTENBERG_PARTS['button-center'] : GUTENBERG_PARTS['button'];
        $part = str_replace('[TEXT]', esc_html($text), $part);
        $part = str_replace('[URL]', esc_url($url), $part);
        $part = str_replace('[STYLE]', sanitize_key($style), $part);
        
        return $part;
    }

    function setSegmentDivider($size = 'small')
    {
        $part = GUTENBERG_PARTS['segment-divider'];
        $part = str_replace('[SIZE]', esc_attr($size), $part);

        return $part;
    }

    function setList($items = array(), $font_size = 'min-title', $tick_list = true)
    {
        if(empty($items))
        {
            return '';
        }

        $list_items = array();
        foreach($items as $item)
        {
            $list_items[] = "<!-- wp:list-item -->
<li>".$item."</li>
<!-- /wp:list-item -->";
        }
        $list_items = implode("\n", $list_items);

        $part = GUTENBERG_PARTS['list'];
        $part = str_replace('[LIST_FONT]', sanitize_key($font_size), $part);
        $part = str_replace('[LIST_TICK]', $tick_list ? 'true' : 'false', $part);
        $part = str_replace('[LIST_ITEMS]', $list_items, $part);

        return $part;
    }