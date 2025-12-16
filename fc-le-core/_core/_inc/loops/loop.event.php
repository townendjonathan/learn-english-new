<?php if(isset($posts) && $posts) { ?>
<ul class="archive-grid three-column-archive-grid">
    <?php 
        foreach($posts as $post) { 
            $thumbnail_id = get_post_thumbnail_id($post->ID);            
            $event_badge = get_post_meta($post->ID, 'themeMeta_Event_ListBadge', true);
            $event_overlay = get_post_meta($post->ID, 'themeMeta_Event_Overlay_Color', true);
            $event_date = strtotime(get_post_meta($post->ID, 'themeMeta_Event_Date', true));
            $event_day = date('j', $event_date);
            $event_month = date('M', $event_date);
            $event_year = date('Y', $event_date);
            $event_suffix = date('S', $event_date);
            $link_behaviour = get_post_meta($post->ID, 'themeMeta_Event_Behaviour', true);
            $event_link = false; $link_target = false;
            if($link_behaviour == 'content') { $event_link = get_permalink($post->ID); }
            elseif($link_behaviour == 'link') { $event_link = get_post_meta($post->ID, 'themeMeta_Event_DirectLink', true); $link_target = '_blank'; }
    ?>
    <li>
        <div class='event-block <?php echo $event_overlay; ?>-overlay'>
            <div class='event-block-inner' <?php if($thumbnail_id) { ?>style="background-image:url('<?php echo wp_get_attachment_url($thumbnail_id); ?>)"<?php } ?>>
                <?php if(isset($event_badge) && $event_badge) { ?>
                    <div class="event-tag">
                        <span><?php echo $event_badge; ?></span>           
                    </div>
                <?php } ?>
                <span class="event-block-inner__title"><?php echo $post->post_title; ?></span>
                <?php if($event_link) { ?><span class='link-label'>More</span><?php } ?>
                <div class='event-block-inner__date'>
                    <?php if($event_date) { ?>
                        <span class='event-block-inner__date-day'><?php echo $event_day; ?><?php echo $event_suffix; ?></span>
                        <span class='event-block-inner__date-month'><?php echo $event_month; ?></span>
                        <span class='event-block-inner__date-year'><?php echo $event_year; ?></span>
                    <?php } ?>
                </div>
                <?php if($event_link) { ?>
                <a href="<?php echo $event_link; ?>" class="full-link" title="<?php echo $post->post_title; ?>" <?php if($link_target) { ?>target="_blank"<?php } ?>><?php echo $post->post_title ; ?></a>
                <?php } ?>
            </div>
        </div>
    </li>
    <?php } ?>
</ul>
<ul class="archive-pagination">
    <li>
        <?php if(!$previous_page_link) { ?><span class="disabled">Previous</span><?php } else { ?>
        <a href="<?php echo $previous_page_link; ?>" title="Previous page">Previous</a>
        <?php } ?>
    </li>
    <li>
        <?php if(!$next_page_link) { ?><span class="disabled">Next</span><?php } else { ?>
        <a href="<?php echo $next_page_link; ?>" title="Next page">Next</a>
        <?php } ?>
    </li>
</ul>
<?php } elseif(!isset($has_featured)) { ?>
    <h3 class="has-small-title-font-size">Nothing to see at the moment</h3>
    <p>There are no events for your search. You can reset the filter <a href="<?php echo $base_url; ?>" title="Reset filters">here</a> to see all events.</p>
<?php } ?>