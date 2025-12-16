<?php

    define('GUTENBERG_PARTS', array(
        
        'article-container' => '<!-- wp:fc-block/fc-meta /-->

<!-- wp:fc-block/fc-columns {"backgroundColor":"dark-grey","paddingAmmountTop":"half","paddingAmmountBottom":"half"} -->
<div class="wp-block-fc-block-fc-columns pg-sec has-background" style="--fc-columns-gap:40px"><div class="bg-cover has-dark-grey-background-color"></div><div class="pg-sec-inner half-padding-top half-padding-bottom default-padding-left default-padding-right align-columns-top justify-columns-center" style="max-width:1330px"><div class="has-1-columns  columns-spacing-40 " style="--fc-columns-gap:40px"><!-- wp:fc-block/fc-text-inner {"emptyTemplate":true} -->
<div class="wp-block-fc-block-fc-text-inner pg-sec fifty-flex-cols-col no-set-width splide__slide has-black-bullet-color"><!-- wp:heading {"level":1,"fontSize":"small-title"} -->
<h1 class="wp-block-heading has-small-title-font-size">[ARTICLE_TITLE]</h1>
<!-- /wp:heading --></div>
<!-- /wp:fc-block/fc-text-inner --></div></div></div>
<!-- /wp:fc-block/fc-columns -->

<!-- wp:fc-block/fc-columns {"columns":2} -->
<div class="wp-block-fc-block-fc-columns pg-sec" style="--fc-columns-gap:40px"><div class="bg-cover "></div><div class="pg-sec-inner no-padding-bottom default-padding-left default-padding-right align-columns-top justify-columns-center" style="max-width:1330px"><div class="has-2-columns  columns-spacing-40 " style="--fc-columns-gap:40px"><!-- wp:fc-block/fc-text-inner {"setBlockWidth":true,"blockWidth":70,"emptyTemplate":true} -->
<div class="wp-block-fc-block-fc-text-inner pg-sec fifty-flex-cols-col has-set-width width-70 splide__slide has-black-bullet-color">[ARTICLE_CONTENT]</div>
<!-- /wp:fc-block/fc-text-inner -->

<!-- wp:fc-block/fc-text-inner {"setBlockWidth":true,"blockWidth":30,"emptyTemplate":true} -->
<div class="wp-block-fc-block-fc-text-inner pg-sec fifty-flex-cols-col has-set-width width-30 splide__slide has-black-bullet-color"><!-- wp:fc-block/fc-news-events-blog-aside /--></div>
<!-- /wp:fc-block/fc-text-inner --></div></div></div>
<!-- /wp:fc-block/fc-columns -->',

        'segment-divider' => '<!-- wp:spacer {"height":"var:preset|spacing|[SIZE]"} -->
<div style="height:var(--wp--preset--spacing--[SIZE])" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->',

        'heading' => '<!-- wp:heading {"level":[H_TAG],"fontSize":"[H_FONT]"} -->
<h[H_TAG] class="wp-block-heading has-[H_FONT]-font-size">[HEADING]</h[H_TAG]>
<!-- /wp:heading -->',

        'read-more' => '<!-- wp:fc-block/fc-read-more -->
<div class="wp-block-fc-block-fc-read-more read-more-container"><div class="hidden-content">[HIDDEN_CONTENT]</div><a class="read-more-link" href="#" aria-expanded="false" title="View / hide more information">Read more</a></div>
<!-- /wp:fc-block/fc-read-more -->',

        'list' => '<!-- wp:list {"fontSize":"[LIST_FONT]","enableTickList":[LIST_TICK]} -->
<ul class="wp-block-list has-[LIST_FONT]-font-size list--ticks">[LIST_ITEMS]</ul>
<!-- /wp:list -->',

    ));

    function setArticleContainer($title, $content)
    {
        $part = GUTENBERG_PARTS['article-container'];
        $part = str_replace('[ARTICLE_TITLE]', esc_html($title), $part);
        $part = str_replace('[ARTICLE_CONTENT]', $content, $part);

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

    function setSegmentDivider($size = 'small')
    {
        $part = GUTENBERG_PARTS['segment-divider'];
        $part = str_replace('[SIZE]', esc_attr($size), $part);

        return $part;
    }

    function setDepartmentStaff($department_ids)
    {
        $department_part = '<!-- wp:fc-block/fc-staff-members {"blockTitle":"Other department members","displayOption":"auto","selectedDepartment":"[DEPT_ID]"} /-->';
        $department_additoinal_part = '<!-- wp:fc-block/fc-staff-members {"displayOption":"auto","selectedDepartment":"[DEPT_ID]","paddingAmmountTop":"no"} /-->';

        $departments_all = array();
        foreach($department_ids as $dept_id)
        {
            if(!$departments_all)
            {
                $departments_all[] = str_replace('[DEPT_ID]', intval($dept_id), $department_part);
            }
            else
            {
                $departments_all[] = str_replace('[DEPT_ID]', intval($dept_id), $department_additoinal_part);
            }
        }
        return implode("\n", $departments_all);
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