<div class="quick-search-result__output">
    <?php if($results) { ?>
        <p><?php echo count($results); ?> results found. Press enter to see all the results.</p>
        <ul>
            <?php foreach($results as $post) {  ?>
                <li>
                    <a href="<?php echo get_permalink($post); ?>"><?php echo get_the_title($post); ?> &raquo;</a>
                </li>
            <?php } ?>
        </ul>
    <?php } else { ?>
        <p>No results found.</p>
    <?php } ?>
</div>