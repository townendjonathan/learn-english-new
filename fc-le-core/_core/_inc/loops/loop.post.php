<?php if(isset($posts) && $posts) { ?>
<ul class="archive-grid">
    <?php 
        foreach($posts as $post) { 
            $author_id = isset($post->themeMeta_All_RecordAuthor) && $post->themeMeta_All_RecordAuthor ? $post->themeMeta_All_RecordAuthor : false;
            $author = false; 
            if($author_id) { 
                $author = isset($all_authors[$author_id]) ? $all_authors[$author_id] : false; 
                $author = $author ? $author->post_title : false;
            }
            else
            {
                $author = get_the_author_meta('display_name', $post->post_author);
            }
            
            $title_limit = Helpers::getWords($post->post_title, 5);
            $title_limit = $title_limit != $post->post_title ? trim($title_limit).'...' : $title_limit;

            $excerpt = $post->themeMeta_Post_Excerpt ? $post->themeMeta_Post_Excerpt : 'Click to read the full article';
            $excerpt = Helpers::getWords($excerpt, 20);
    ?>
    <li>
        <div class="news-block">
            <span class="news-block__title has-sub-title-font-size"><?php echo $title_limit ; ?></span>
            <ul class="news-block__list">
                <li><?php echo get_the_date('d.m.y', $post->ID); ?></li>
                <?php if($author) { ?><li><?php echo $author; ?></li><?php } ?>
            </ul>
            <p class='news-excerpt'><?php echo trim($excerpt); ?>...</p>
            <span class="news-block__button" href="<?php echo get_permalink($post->ID); ?>" title="<?php echo $post->post_title; ?>">More</span>
            <a class="full-link" href="<?php echo get_permalink($post->ID); ?>" title="<?php echo $post->post_title; ?>"></a>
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
    <p>There are no articles for your search. You can reset the filter <a href="<?php echo $base_url; ?>" title="Reset filters">here</a> to see all articles.</p>
<?php } ?>