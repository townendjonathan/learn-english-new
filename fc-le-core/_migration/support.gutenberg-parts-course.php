<?php

    define('GUTENBERG_PARTS', array(
        
        'course-container' => '<!-- wp:fc-block/fc-meta /-->

<!-- wp:fc-block/fc-course-content -->
[COURSE_CONTENT]
<!-- /wp:fc-block/fc-course-content -->',

        'course-content-section' => '<!-- wp:fc-block/fc-columns {"paddingAmmountTop":"no","paddingAmmountBottom":"half","paddingAmmountLeft":"no","paddingAmmountRight":"no","block_reference":"[BLOCK_REF]"} -->
<div id="[BLOCK_REF_SLUG]" data-block-reference="[BLOCK_REF]" class="wp-block-fc-block-fc-columns pg-sec" style="--fc-columns-gap:40px"><div class="pg-sec-inner no-padding-top half-padding-bottom no-padding-left no-padding-right align-columns-top justify-columns-center" style="max-width:1330px"><div class="has-1-columns  columns-spacing-40 " style="--fc-columns-gap:40px"><!-- wp:fc-block/fc-text-inner {"emptyTemplate":true} -->
<div class="wp-block-fc-block-fc-text-inner pg-sec fifty-flex-cols-col no-set-width splide__slide has-black-bullet-color">[SECTION_LABEL][SECTION_TITLE][COLUMN_CONTENT]</div>
<!-- /wp:fc-block/fc-text-inner --></div></div></div>
<!-- /wp:fc-block/fc-columns -->',

        'course-content-section-colorbg' => '<!-- wp:fc-block/fc-columns {"paddingAmmountTop":"no","paddingAmmountBottom":"half","paddingAmmountLeft":"no","paddingAmmountRight":"no","block_reference":"[BLOCK_REF]"} -->
<div id="[BLOCK_REF_SLUG]" data-block-reference="[BLOCK_REF]" class="wp-block-fc-block-fc-columns pg-sec" style="--fc-columns-gap:40px"><div class="pg-sec-inner no-padding-top half-padding-bottom no-padding-left no-padding-right align-columns-top justify-columns-center" style="max-width:1330px"><div class="has-1-columns  columns-spacing-40 " style="--fc-columns-gap:40px"><!-- wp:fc-block/fc-text-inner {"emptyTemplate":true,"backgroundColor":"[BG_CLASS]"} -->
<div class="wp-block-fc-block-fc-text-inner pg-sec fifty-flex-cols-col no-set-width splide__slide has-black-bullet-color has-[BG_CLASS]-background-color has-background">[SECTION_LABEL][SECTION_TITLE][COLUMN_CONTENT]</div>
<!-- /wp:fc-block/fc-text-inner --></div></div></div>
<!-- /wp:fc-block/fc-columns -->',

        'course-content-section-colorbg-colortext' => '<!-- wp:fc-block/fc-columns {"paddingAmmountTop":"no","paddingAmmountBottom":"half","paddingAmmountLeft":"no","paddingAmmountRight":"no","block_reference":"[BLOCK_REF]"} -->
<div id="[BLOCK_REF_SLUG]" data-block-reference="[BLOCK_REF]" class="wp-block-fc-block-fc-columns pg-sec" style="--fc-columns-gap:40px"><div class="pg-sec-inner no-padding-top half-padding-bottom no-padding-left no-padding-right align-columns-top justify-columns-center" style="max-width:1330px"><div class="has-1-columns  columns-spacing-40 " style="--fc-columns-gap:40px"><!-- wp:fc-block/fc-text-inner {"emptyTemplate":true,"style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"backgroundColor":"[BG_CLASS]","textColor":"white"} -->
<div class="wp-block-fc-block-fc-text-inner pg-sec fifty-flex-cols-col no-set-width splide__slide has-black-bullet-color has-white-color has-[BG_CLASS]-background-color has-text-color has-background has-link-color">[SECTION_LABEL][SECTION_TITLE][COLUMN_CONTENT]</div>
<!-- /wp:fc-block/fc-text-inner --></div></div></div>
<!-- /wp:fc-block/fc-columns -->',

        'heading' => '<!-- wp:heading {"level":[H_TAG],"fontSize":"[H_FONT]"} -->
<h[H_TAG] class="wp-block-heading has-[H_FONT]-font-size">[HEADING]</h[H_TAG]>
<!-- /wp:heading -->',

        'read-more' => '<!-- wp:fc-block/fc-read-more -->
<div class="wp-block-fc-block-fc-read-more read-more-container"><div class="hidden-content">[HIDDEN_CONTENT]</div><a class="read-more-link" href="#" aria-expanded="false" title="View / hide more information">Read more</a></div>
<!-- /wp:fc-block/fc-read-more -->',

        'list' => '<!-- wp:list {"fontSize":"[LIST_FONT]","enableTickList":[LIST_TICK]} -->
<ul class="wp-block-list has-[LIST_FONT]-font-size list--ticks">[LIST_ITEMS]</ul>
<!-- /wp:list -->',

        'video-carousel' => '<!-- wp:fc-block/fc-media-slider {"paddingAmmountTop":"half"} -->
[VIDEO_SLIDES]
<!-- /wp:fc-block/fc-media-slider -->',

        'video-carousel-slide' => '<!-- wp:fc-block/fc-video-slide {"imageURL":"[IMAGE_URL]","imageID":[IMAGE_ID],"videoCode":"[VIDEO_CODE]"} -->
<!-- wp:heading {"level":3,"fontSize":"standard-text","customPaddingBottom":10,"enableCustomPaddingBottom":true} -->
<h3 class="wp-block-heading has-standard-text-font-size" style="padding-bottom:10px !important">[VIDEO_TITLE]</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"placeholder":"Add your text...","className":"is-style-no-space-bottom","fontSize":"extra-small-text"} -->
<p class="is-style-no-space-bottom has-extra-small-text-font-size">[VIDEO_TEXT]</p>
<!-- /wp:paragraph -->
<!-- /wp:fc-block/fc-video-slide -->',

        'content-video-short' => '<!-- wp:fc-block/fc-columns {"columns":2,"paddingAmmountTop":"half","paddingAmmountLeft":"no","paddingAmmountRight":"no"} -->
<div class="wp-block-fc-block-fc-columns pg-sec" style="--fc-columns-gap:40px"><div class="pg-sec-inner half-padding-top no-padding-bottom no-padding-left no-padding-right align-columns-top justify-columns-center" style="max-width:1330px"><div class="has-2-columns  columns-spacing-40 " style="--fc-columns-gap:40px"><!-- wp:fc-block/fc-text-inner {"setBlockWidth":true,"blockWidth":70,"emptyTemplate":true} -->
<div class="wp-block-fc-block-fc-text-inner pg-sec fifty-flex-cols-col has-set-width width-70 splide__slide has-black-bullet-color">[CONTENT]</div>
<!-- /wp:fc-block/fc-text-inner -->

<!-- wp:fc-block/fc-text-inner {"setBlockWidth":true,"blockWidth":30} -->
<div class="wp-block-fc-block-fc-text-inner pg-sec fifty-flex-cols-col has-set-width width-30 splide__slide has-black-bullet-color"><!-- wp:fc-block/fc-video {"videoCode":"[VIDEO_CODE]","videoSource":"youtube","imageURL":"[IMAGE_URL]","imageID":[IMAGE_ID],"ytShort":true,"randomID":"[VIDEO_RANDOM_ID]"} -->
<div class="wp-block-fc-block-fc-video" style="width:100%"><div class="video-container youtube-short" data-video-type="youtube"><div class="video-image" style="background-image:url([IMAGE_URL]);background-size:cover;background-position:center;background-repeat:no-repeat"></div><button class="play-pause play-button"><span><i class="fa-regular fa-circle-play" aria-hidden="true"></i></span></button><div class="video-div" data-video-type="youtube" data-video="[VIDEO_CODE]" title="Example title" id="[VIDEO_RANDOM_ID][VIDEO_CODE]-video-play"></div></div></div>
<!-- /wp:fc-block/fc-video --></div>
<!-- /wp:fc-block/fc-text-inner --></div></div></div>
<!-- /wp:fc-block/fc-columns -->',

        'content-columns' => '<!-- wp:fc-block/fc-columns {"columns":2,"paddingAmmountTop":"half","paddingAmmountLeft":"no","paddingAmmountRight":"no"} -->
<div class="wp-block-fc-block-fc-columns pg-sec" style="--fc-columns-gap:40px"><div class="pg-sec-inner half-padding-top no-padding-bottom no-padding-left no-padding-right align-columns-top justify-columns-center" style="max-width:1330px"><div class="has-2-columns  columns-spacing-40 " style="--fc-columns-gap:40px"><!-- wp:fc-block/fc-text-inner {"emptyTemplate":true} -->
<div class="wp-block-fc-block-fc-text-inner pg-sec fifty-flex-cols-col no-set-width splide__slide has-black-bullet-color">[COLUMN_LEFT]</div>
<!-- /wp:fc-block/fc-text-inner -->

<!-- wp:fc-block/fc-text-inner {"emptyTemplate":true} -->
<div class="wp-block-fc-block-fc-text-inner pg-sec fifty-flex-cols-col no-set-width splide__slide has-black-bullet-color">[COLUMN_RIGHT]</div>
<!-- /wp:fc-block/fc-text-inner --></div></div></div>
<!-- /wp:fc-block/fc-columns -->',

        'testimonial-custom' => '<!-- wp:fc-block/fc-testimonial-slider {"customTestimonial":true,"paddingAmmountTop":"half"} -->
[TESTIMONIAL_SLIDES]
<!-- /wp:fc-block/fc-testimonial-slider -->',

        'alert' => '<!-- wp:fc-block/fc-alert-box {"alertTitle":""} -->
<div class="wp-block-fc-block-fc-alert-box">[ALERT_CONTENT]</div>
<!-- /wp:fc-block/fc-alert-box -->',

        'image_repeater' => '<!-- wp:fc-block/fc-columns {"columns":[COLUMNS],"justifyDirection":"left","paddingAmmountTop":"half","paddingAmmountLeft":"no","paddingAmmountRight":"no"} -->
<div class="wp-block-fc-block-fc-columns pg-sec" style="--fc-columns-gap:40px"><div class="pg-sec-inner half-padding-top no-padding-bottom no-padding-left no-padding-right align-columns-top justify-columns-left" style="max-width:1330px"><div class="has-[COLUMNS]-columns  columns-spacing-40 " style="--fc-columns-gap:40px">[COLUMNS_CONTENT]</div></div></div>
<!-- /wp:fc-block/fc-columns -->',

        'stats_repeater' => '<!-- wp:fc-block/fc-text-grid -->
<div class="wp-block-fc-block-fc-text-grid"><div class="text-grid-content">[STATS]</div></div>
<!-- /wp:fc-block/fc-text-grid -->',

        'image_foreground' => '<!-- wp:fc-block/fc-background-image {"imageURL":"[IMAGE_URL]","imageID":[IMAGE_ID],"imageAlt":"[IMAGE_ALT]","imageHeight":[IMAGE_HEIGHT]} -->
<div class="wp-block-fc-block-fc-background-image width-100 foreground-image"><div class="foreground-surround"><img class="fg-img  undefined-image" src="[IMAGE_URL]" alt="[IMAGE_ALT]" width="[IMAGE_WIDTH]" height="[IMAGE_HEIGHT]" srcset="[IMAGE_SRCSET]" style="max-height:none;width:100%;margin:auto;border-radius:0%;margin-bottom:0px;box-shadow:none"/></div></div>
<!-- /wp:fc-block/fc-background-image -->',

        'page_tiles' => '<!-- wp:fc-block/fc-columns {"columns":2,"justifyDirection":"left","paddingAmmountTop":"no","paddingAmmountBottom":"half","paddingAmmountLeft":"no","paddingAmmountRight":"no"} -->
<div class="wp-block-fc-block-fc-columns pg-sec" style="--fc-columns-gap:40px"><div class="pg-sec-inner no-padding-top half-padding-bottom no-padding-left no-padding-right align-columns-top justify-columns-left" style="max-width:1330px"><div class="has-2-columns  columns-spacing-40 " style="--fc-columns-gap:40px">[TILES]</div></div></div>
<!-- /wp:fc-block/fc-columns -->',

        'accordion' => '<!-- wp:fc-block/fc-accordion-dropdowns -->
<div class="wp-block-fc-block-fc-accordion-dropdowns">[DROPDOWNS]</div>
<!-- /wp:fc-block/fc-accordion-dropdowns -->',

        'semesters' => '<!-- wp:fc-block/fc-course-semesters -->
<div class="wp-block-fc-block-fc-course-semesters">[SEMESTERS]</div>
<!-- /wp:fc-block/fc-course-semesters -->',

        'content_slide' => '<!-- wp:fc-block/fc-content-slider -->
[SLIDES]
<!-- /wp:fc-block/fc-content-slider -->',

    ));

    function setCourseContainer($course_content)
    {
        $part = GUTENBERG_PARTS['course-container'];
        $part = str_replace('[COURSE_CONTENT]', $course_content, $part);

        return $part;
    }

    function setCourseContentSection($block_ref, $section_label, $section_title, $column_content, $section_colour)
    {
        $element_label = '<!-- wp:paragraph {"placeholder":"Overview","className":"is-style-default","style":{"typography":{"fontWeight":"600","fontStyle":"normal"}},"textColor":"gold","fontSize":"quote-text"} -->
<p class="is-style-default has-gold-color has-text-color has-quote-text-font-size" style="font-style:normal;font-weight:600">[SECTION_LABEL]</p>
<!-- /wp:paragraph -->';

        $element_label_white = '<!-- wp:paragraph {"placeholder":"Overview","className":"is-style-default","style":{"typography":{"fontWeight":"600","fontStyle":"normal"}},"fontSize":"quote-text"} -->
<p class="is-style-default has-quote-text-font-size" style="font-style:normal;font-weight:600">[SECTION_LABEL]</p>
<!-- /wp:paragraph -->';

        $element_heading = '<!-- wp:heading -->
<h2 class="wp-block-heading">[SECTION_TITLE]</h2>
<!-- /wp:heading -->';
        
        $part = GUTENBERG_PARTS['course-content-section'];
        if($section_colour && ($section_colour == 'dark-blue' || $section_colour == 'very-dark-grey')) { $part = GUTENBERG_PARTS['course-content-section-colorbg-colortext']; $white_label = true; }
        elseif($section_colour) { $part = GUTENBERG_PARTS['course-content-section-colorbg']; }
        $part = str_replace('[BG_CLASS]', sanitize_key($section_colour), $part);
        
        if($section_label) { $part = str_replace('[SECTION_LABEL]', str_replace('[SECTION_LABEL]', esc_html($section_label), (isset($white_label) ? $element_label_white : $element_label))."\n", $part); }
        else { $part = str_replace('[SECTION_LABEL]', '', $part); }

        if($section_title) { $part = str_replace('[SECTION_TITLE]', str_replace('[SECTION_TITLE]', esc_html($section_title), $element_heading)."\n", $part); }
        else { $part = str_replace('[SECTION_TITLE]', '', $part); }

        $part = str_replace('[BLOCK_REF]', sanitize_text_field($block_ref), $part);
        $part = str_replace('[BLOCK_REF_SLUG]', Helpers::cleanSlug($block_ref), $part);
        $part = str_replace('[COLUMN_CONTENT]', $column_content, $part);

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

    function setVideoCarousel($slides = array())
    {
        if(empty($slides))
        {
            return '';
        }

        $slide_parts = array();
        foreach($slides as $slide)
        {
            $slide_parts[] = str_replace(
                array('[IMAGE_URL]', '[IMAGE_ID]', '[VIDEO_CODE]', '[VIDEO_TITLE]', '[VIDEO_TEXT]'),
                array(esc_url($slide['image_url']), intval($slide['image_id']), esc_html($slide['video_code']), esc_html($slide['video_title']), esc_html($slide['video_text'])),
                GUTENBERG_PARTS['video-carousel-slide']
            );
        }
        $all_slides = implode("\n", $slide_parts);

        $part = GUTENBERG_PARTS['video-carousel'];
        $part = str_replace('[VIDEO_SLIDES]', $all_slides, $part);

        return $part;
    }

    function setContentVideoShort($content, $video_code, $image_url, $image_id)
    {
        $part = GUTENBERG_PARTS['content-video-short'];

        if(!$image_id)
        { 
            $part = str_replace('<div class="video-image" style="background-image:url([IMAGE_URL]);background-size:cover;background-position:center;background-repeat:no-repeat"></div>', null, $part);
        }
        
        $part = str_replace('[CONTENT]', $content, $part);
        $part = str_replace('[VIDEO_CODE]', esc_html(Helpers::getYoutubeCode($video_code)), $part);
        $part = str_replace('[IMAGE_URL]', esc_url($image_url), $part);
        $part = str_replace('[IMAGE_ID]', intval($image_id), $part);
        
        $part = str_replace('[VIDEO_RANDOM_ID]', sanitize_key(Helpers::generateToken(false, 8)), $part);
        
        return $part;
    }

    function setCustomTestimonials($testimonials)
    {
        $testimonial_gutenberg = '<!-- wp:fc-block/fc-testimonial-slide {"testimonialCourse":"[TESTIMONIAL_CREDIT]","testimonialName":"[TESTIMONIAL_TITLE]"} -->
<div class="testimonial-slide splide__slide " class="wp-block-fc-block-fc-testimonial-slide"><div class="testimonial-content"><div class="testimonial-content__inner"><p class="testimonial-name"><img src="http://university-of-chichester.local/wp-content/themes/fc-le-core/assets/theme/images/shapes/testimonial_quote.svg" alt=""/><span>[TESTIMONIAL_TITLE]</span></p><p class="testimonial-course">[TESTIMONIAL_CREDIT]</p><!-- wp:paragraph {"placeholder":"Add testimonial text here..."} -->
<p>[TESTIMONIAL_TEXT]</p>
<!-- /wp:paragraph --></div></div></div>
<!-- /wp:fc-block/fc-testimonial-slide -->';

        $testimonial_image_gutenberg = '<!-- wp:fc-block/fc-testimonial-slide {"imageURL":"[IMAGE_URL]","imageID":[IMAGE_ID],"imageAlt":"[IMAGE_ALT]","imageWidth":[IMAGE_WIDTH],"imageHeight":[IMAGE_HEIGHT],"testimonialCourse":"[TESTIMONIAL_CREDIT]","testimonialName":"[TESTIMONIAL_TITLE]"} -->
<div class="testimonial-slide splide__slide " class="wp-block-fc-block-fc-testimonial-slide"><div class="testimonial-content"><img src="[IMAGE_URL]" alt="[IMAGE_ALT]" class="testimonial-image"/><div class="testimonial-content__inner"><p class="testimonial-name"><img src="http://university-of-chichester.local/wp-content/themes/fc-le-core/assets/theme/images/shapes/testimonial_quote.svg" alt=""/><span>[TESTIMONIAL_TITLE]</span></p><p class="testimonial-course">[TESTIMONIAL_CREDIT]</p><!-- wp:paragraph {"placeholder":"Add testimonial text here..."} -->
<p>[TESTIMONIAL_TEXT]</p>
<!-- /wp:paragraph --></div></div></div>
<!-- /wp:fc-block/fc-testimonial-slide -->';

        $testimonial_slides = array();
        foreach($testimonials as $testimonial)
        {
            if(isset($testimonial['image_url']) && $testimonial['image_url'])
            {
                $testimonial_slides[] = str_replace(
                    array('[IMAGE_URL]', '[IMAGE_ID]', '[IMAGE_ALT]', '[IMAGE_WIDTH]', '[IMAGE_HEIGHT]', '[TESTIMONIAL_CREDIT]', '[TESTIMONIAL_TITLE]', '[TESTIMONIAL_TEXT]'),
                    array(esc_url($testimonial['image_url']), intval($testimonial['image_id']), esc_html($testimonial['image_alt']), intval($testimonial['image_width']), intval($testimonial['image_height']), esc_html($testimonial['credit']), esc_html($testimonial['title']), esc_html($testimonial['text'])),
                    $testimonial_image_gutenberg
                );
                continue;
            }
            else
            {
                $testimonial_slides[] = str_replace(
                    array('[TESTIMONIAL_CREDIT]', '[TESTIMONIAL_TITLE]', '[TESTIMONIAL_TEXT]'),
                    array(esc_html($testimonial['credit']), esc_html($testimonial['title']), esc_html($testimonial['text'])),
                    $testimonial_gutenberg
                );
            }
        }
        $all_slides = implode("\n", $testimonial_slides);

        $part = GUTENBERG_PARTS['testimonial-custom'];
        $part = str_replace('[TESTIMONIAL_SLIDES]', $all_slides, $part);

        return $part;
    }

    function setImageRepeater($column_count, $columns)
    {
        $column_gutenberg = '<!-- wp:fc-block/fc-text-inner {"emptyTemplate":true} -->
<div class="wp-block-fc-block-fc-text-inner pg-sec fifty-flex-cols-col no-set-width splide__slide has-black-bullet-color"><!-- wp:fc-block/fc-background-image {"imageURL":"[IMAGE_URL]","imageID":[IMAGE_ID],"imageAlt":"[IMAGE_ALT]","imageHeight":[IMAGE_HEIGHT]} -->
<div class="wp-block-fc-block-fc-background-image width-100 foreground-image"><div class="foreground-surround"><img class="fg-img  undefined-image" src="[IMAGE_URL]" alt="[IMAGE_ALT]" height="[IMAGE_HEIGHT]" style="max-height:none;width:100%;margin:auto;border-radius:0%;margin-bottom:0px;box-shadow:none"/></div></div>
<!-- /wp:fc-block/fc-background-image --></div>
<!-- /wp:fc-block/fc-text-inner -->';

        $all_columns = array();
        foreach($columns as $column)
        {
            $all_columns[] = str_replace(
                array('[IMAGE_URL]', '[IMAGE_ID]', '[IMAGE_ALT]', '[IMAGE_HEIGHT]'),
                array(esc_url($column['image_url']), intval($column['image_id']), esc_html($column['image_alt']), intval($column['image_height'])),
                $column_gutenberg
            );
        }
        $all_columns = implode("\n", $all_columns);

        $part = GUTENBERG_PARTS['image_repeater'];
        $part = str_replace('[COLUMNS_CONTENT]', $all_columns, $part);
        $part = str_replace('[COLUMNS]', intval($column_count), $part);
        
        return $part;
    }

    function setStatsRepeater($stats)
    {
        $stat_gutenberg = '<!-- wp:fc-block/fc-text-grid-inner -->
<div class="wp-block-fc-block-fc-text-grid-inner text-grid-content__inner">[STAT_CONTENT]</div>
<!-- /wp:fc-block/fc-text-grid-inner -->';

        $stat_part_title = '<!-- wp:paragraph {"placeholder":"UK Fees","className":"is-style-no-space-bottom","style":{"typography":{"fontWeight":"600","fontStyle":"normal"}},"fontSize":"standard-text"} -->
<p class="is-style-no-space-bottom has-standard-text-font-size" style="font-style:normal;font-weight:600">[TITLE]</p>
<!-- /wp:paragraph -->';
        $stat_part_detail = '<!-- wp:paragraph {"placeholder":"£9,999","style":{"typography":{"fontWeight":"600","fontStyle":"normal"}},"fontSize":"small-title"} -->
<p class="has-small-title-font-size" style="font-style:normal;font-weight:600">[DETAIL]</p>
<!-- /wp:paragraph -->';
        $stat_part_other = '<!-- wp:paragraph {"placeholder":"Some more text here","fontSize":"small-text"} -->
<p class="has-small-text-font-size">[OTHER]</p>
<!-- /wp:paragraph -->';

        $all_stats = array();
        foreach($stats as $stat)
        {
            $stat_content = '';

            if(isset($stat['title']) && $stat['title'])
            {
                $stat_content .= str_replace(
                    '[TITLE]',
                    esc_html($stat['title']),
                    $stat_part_title
                );
            }

            if(isset($stat['detail']) && $stat['detail'])
            {
                $stat_content .= str_replace(
                    '[DETAIL]',
                    esc_html($stat['detail']),
                    $stat_part_detail
                );
            }

            if(isset($stat['other']) && $stat['other'])
            {
                $stat_content .= str_replace(
                    '[OTHER]',
                    esc_html($stat['other']),
                    $stat_part_other
                );
            }

            $all_stats[] = str_replace(
                '[STAT_CONTENT]',
                $stat_content,
                $stat_gutenberg
            );
        }
        $all_stats = implode("\n", $all_stats);

        $part = GUTENBERG_PARTS['stats_repeater'];
        $part = str_replace('[STATS]', $all_stats, $part);
        
        return $part;

    }

    function setImageForeground($image_url, $image_id, $image_alt, $image_width, $image_height, $image_srcset)
    {
        $part = GUTENBERG_PARTS['image_foreground'];
        $part = str_replace('[IMAGE_URL]', esc_url($image_url), $part);
        $part = str_replace('[IMAGE_ID]', intval($image_id), $part);
        $part = str_replace('[IMAGE_ALT]', esc_html($image_alt), $part);
        $part = str_replace('[IMAGE_WIDTH]', intval($image_width), $part);
        $part = str_replace('[IMAGE_HEIGHT]', intval($image_height), $part);
        $part = str_replace('[IMAGE_SRCSET]', esc_attr($image_srcset), $part);

        return $part;
    }

    function setPageTiles($tiles)
    {
        $tile_gutenberg = '<!-- wp:fc-block/fc-text-inner {"emptyTemplate":true} -->
<div class="wp-block-fc-block-fc-text-inner pg-sec fifty-flex-cols-col no-set-width splide__slide has-black-bullet-color"><!-- wp:fc-block/fc-tile-link {"buttonLink":"[LINK_URL]","linkLabel":"[LINK_TITLE]","newTab":[NEW_TAB]} -->
<div class="wp-block-fc-block-fc-tile-link award-link splide__slide" style="background-image:url(undefined);background-size:cover;background-position:center;background-repeat:no-repeat;position:relative" role="img"><div class="tile-link-inner"><!-- wp:fc-block/fc-background-image {"imageSpacing":25,"foregroundImage":false,"imageURL":"[IMAGE_URL]","imageID":"[IMAGE_ID]","imageAlt":"[IMAGE_ALT]","imageHeight":"[IMAGE_HEIGHT]"} -->
<div class="wp-block-fc-block-fc-background-image width-100 background-image"><div class="bg-img regular-image width-100 undefined-image" style="background-image:url([IMAGE_URL]);max-height:none;border-radius:0%;margin-bottom:25px;box-shadow:none"></div></div>
<!-- /wp:fc-block/fc-background-image -->

<!-- wp:heading {"placeholder":"Gifted Athlete Support Programme","style":{"typography":{"fontWeight":"700","fontStyle":"normal"}}} -->
<h2 class="wp-block-heading" style="font-style:normal;font-weight:700">[TILE_TITLE]</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"placeholder":"Add Content..."} -->
<p>[TILE_CONTENT]</p>
<!-- /wp:paragraph --></div><a class="full-link" href="[LINK_URL]" target="[LINK_TARGET]" title="[LINK_TITLE]"></a></div>
<!-- /wp:fc-block/fc-tile-link --></div>
<!-- /wp:fc-block/fc-text-inner -->';

        $all_tiles = array();
        foreach($tiles as $tile)
        {
            $link_target = $tile['new_tab'] ? '_blank' : '_self';

            $all_tiles[] = str_replace(
                array('[LINK_URL]', '[LINK_TITLE]', '[NEW_TAB]', '[IMAGE_URL]', '[IMAGE_ID]', '[IMAGE_ALT]', '[IMAGE_HEIGHT]', '[TILE_TITLE]', '[TILE_CONTENT]', '[LINK_TARGET]'),
                array(esc_url($tile['link_url']), esc_html($tile['tile_title']), $tile['new_tab'] ? 'true' : 'false', esc_url($tile['image_url']), intval($tile['image_id']), esc_html($tile['image_alt']), intval($tile['image_height']), esc_html($tile['tile_title']), esc_html($tile['tile_content']), esc_html($link_target)),
                $tile_gutenberg
            );
        }
        $all_tiles = implode("\n", $all_tiles);

        $part = GUTENBERG_PARTS['page_tiles'];
        $part = str_replace('[TILES]', $all_tiles, $part);
        
        return $part;
    }

    function setAccordion($dropdowns)
    {
        $dropdown_gutenberg = '<!-- wp:fc-block/fc-accordion-dropdown {"dropdownTitle":"[DROP_TITLE]"} -->
<div class="wp-block-fc-block-fc-accordion-dropdown"><a class="course-dropdown__title" href="#" aria-expanded="false"><span>[DROP_TITLE]</span><i class="fa fa-angle-down" aria-hidden="true"></i></a><div class="course-dropdown__content">[DROP_CONTENT]</div></div>
<!-- /wp:fc-block/fc-accordion-dropdown -->';

        $all_dropdowns = array();
        foreach($dropdowns as $dropdown)
        {
            $all_dropdowns[] = str_replace(
                array('[DROP_TITLE]', '[DROP_CONTENT]'),
                array(esc_html($dropdown['title']), $dropdown['content']),
                $dropdown_gutenberg
            );
        }
        $all_dropdowns = implode("\n", $all_dropdowns);

        $part = GUTENBERG_PARTS['accordion'];
        $part = str_replace('[DROPDOWNS]', $all_dropdowns, $part);
        
        return $part;
    }

    function setSemesters($semesters)
    {
        $semester_part = '<!-- wp:fc-block/fc-course-semester {"courseSemesterTitle":"[SEMESTER_TITLE]"} -->
<div class="wp-block-fc-block-fc-course-semester"><div class="course-semester__container">[MODULES]</div></div>
<!-- /wp:fc-block/fc-course-semester -->';   

        $module_part = '<!-- wp:fc-block/fc-course-semester-inner-auto {"moduleID":"[MODULE_ID]"} /-->';

        $all_semesters = array();
        foreach($semesters as $semester)
        {
            $all_modules = array();
            foreach($semester['modules'] as $module_id)
            {
                $all_modules[] = str_replace(
                    '[MODULE_ID]',
                    esc_html($module_id),
                    $module_part
                );
            }
            $all_modules = implode("\n", $all_modules);
            $all_semesters[] = str_replace(
                array('[SEMESTER_TITLE]', '[MODULES]'),
                array($semester['title'], $all_modules),
                $semester_part
            );
        }
        $all_semesters = implode("\n", $all_semesters);
        $semesters = str_replace('[SEMESTERS]', $all_semesters, GUTENBERG_PARTS['semesters']);

        return $semesters;
    }

    function setContentSlides($slides)
    {
        $slide_basic_part = '<!-- wp:fc-block/fc-content-slide -->
<div class="wp-block-fc-block-fc-content-slide content-slide splide__slide"><div class="content-content"><div class="content-content__inner"><!-- wp:heading {"level":4,"fontSize":"min-title"} -->
<h4 class="wp-block-heading has-min-title-font-size">[HEADING]</h4>
<!-- /wp:heading -->

[CONTENT]</div></div></div>
<!-- /wp:fc-block/fc-content-slide -->';

        $slide_image_part = '<!-- wp:fc-block/fc-content-slide {"imageURL":"[IMAGE_URL]","imageID":[IMAGE_ID],"imageAlt":"[IMAGE_ALT]","imageWidth":[IMAGE_WIDTH],"imageHeight":[IMAGE_HEIGHT]} -->
<div class="wp-block-fc-block-fc-content-slide content-slide splide__slide"><div class="content-content"><div class="video-slide"><div class="video-slide__image" style="background-image:url(\'[IMAGE_URL]\')" role="img" aria-label="[IMAGE_ALT]"></div></div><div class="content-content__inner"><!-- wp:heading {"level":4,"fontSize":"min-title"} -->
<h4 class="wp-block-heading has-min-title-font-size">[HEADING]</h4>
<!-- /wp:heading -->

[CONTENT]</div></div></div>
<!-- /wp:fc-block/fc-content-slide -->';

        $slide_video_part = '<!-- wp:fc-block/fc-content-slide {"imageURL":"[IMAGE_URL]","imageID":[IMAGE_ID],"imageAlt":"[IMAGE_ALT]","imageWidth":[IMAGE_WIDTH],"imageHeight":[IMAGE_HEIGHT],"videoCode":"[VIDEO_CODE]"} -->
<div class="wp-block-fc-block-fc-content-slide content-slide splide__slide"><div class="content-content"><div class="video-slide"><div class="video-slide__image" style="background-image:url(\'[IMAGE_URL]\')" role="img" aria-label="[IMAGE_ALT]"><span class="pause-video-button"><i class="fas fa-play" aria-hidden="true"></i></span></div><a class="video-slide__link full-link" href="#" data-video-code="[VIDEO_CODE]" data-video-source="youtube" target="_blank" rel="noopener" aria-label="Watch Video"></a></div><div class="content-content__inner"><!-- wp:heading {"level":4,"fontSize":"min-title"} -->
<h4 class="wp-block-heading has-min-title-font-size">[HEADING]</h4>
<!-- /wp:heading -->

[CONTENT]</div></div></div>
<!-- /wp:fc-block/fc-content-slide -->';

        $all_slides = array();
        foreach($slides as $slide)
        {
            if(isset($slide['video_code']) && $slide['video_code'])
            {
                $all_slides[] = str_replace(
                    array('[IMAGE_URL]', '[IMAGE_ID]', '[IMAGE_ALT]', '[IMAGE_WIDTH]', '[IMAGE_HEIGHT]', '[VIDEO_CODE]', '[HEADING]', '[CONTENT]'),
                    array(esc_url($slide['image_url']), intval($slide['image_id']), esc_html($slide['image_alt']), intval($slide['image_width']), intval($slide['image_height']), esc_html(Helpers::getYoutubeCode($slide['video_code'])), esc_html($slide['title']), $slide['content']),
                    $slide_video_part
                );
            }
            elseif(isset($slide['image_url']) && $slide['image_url'])
            {
                $all_slides[] = str_replace(
                    array('[IMAGE_URL]', '[IMAGE_ID]', '[IMAGE_ALT]', '[IMAGE_WIDTH]', '[IMAGE_HEIGHT]', '[HEADING]', '[CONTENT]'),
                    array(esc_url($slide['image_url']), intval($slide['image_id']), esc_html($slide['image_alt']), intval($slide['image_width']), intval($slide['image_height']), esc_html($slide['title']), $slide['content']),
                    $slide_image_part
                );
            }
            else
            {
                $all_slides[] = str_replace(
                    array('[HEADING]', '[CONTENT]'),
                    array(esc_html($slide['title']), $slide['content']),
                    $slide_basic_part
                );
            }
        }
        $all_slides = implode("\n", $all_slides);

        $part = GUTENBERG_PARTS['content_slide'];
        $part = str_replace('[SLIDES]', $all_slides, $part);
        
        return $part;
    }