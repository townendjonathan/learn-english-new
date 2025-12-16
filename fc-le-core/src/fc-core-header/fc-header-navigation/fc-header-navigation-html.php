<ul class="main-menu wp-block-fc-header-navigation" aria-label="Primary site navigation">
    <?php 
        foreach ($menu as $item) {
            $has_sub = false;
            $link_classes = isset($item->classes) ? array_filter($item->classes) : array(); 
            if(isset($item->sub_menu) && $item->sub_menu)
            {
                $link_classes[] = 'with-child';
                $link_classes = array_filter($link_classes);
                $has_sub = true;
            }
    ?>
        <li>
            <a href="<?php echo esc_url($item->url); ?>" <?php if ($link_classes) { ?>class="<?php echo esc_attr(implode(' ', $link_classes)); ?>" <?php } ?> title="Go to <?php echo esc_attr($item->title); ?>"><?php echo esc_html($item->title); ?><?php if($has_sub) { ?><i class="fa-solid fa-chevron-down" aria-hidden="true"></i><?php } ?></a>
            <div class="dropdown-menu">
                <div class="dropdown-menu__inner">
                    <?php if(isset($item->sub_menu) && $item->sub_menu) { foreach($item->sub_menu as $sub_key => $sub_column) { ?> 
                    <div class="dropdown-menu__inner-<?php echo esc_attr($sub_key); ?>">
                        <ul class="standard-list">
                            <li><a href="<?php echo esc_url($sub_column->url); ?>" class="list-title" title="Go to <?php echo esc_attr($sub_column->title); ?>"><?php echo esc_html($sub_column->title); ?></a></li>
                            <?php if(isset($sub_column->items) && $sub_column->items) { foreach($sub_column->items as $sub_item) { ?>
                            <li><a href="<?php echo esc_url($sub_item->url); ?>" title="Go to <?php echo esc_attr($sub_item->title); ?>"><?php echo esc_html($sub_item->title); ?></a></li>
                            <?php } } ?>
                        </ul>
                    </div>
                    <?php } } ?>
                    <div class="dropdown-menu__inner-last">
                        <?php if((isset($learn_more) && $learn_more) || (isset($item->learn_more) && $item->learn_more)) { ?>
                        <span class="list-title white-text">Learn more</span>
                        <ul class="button-list">
                            <?php if(!empty($learn_more)) { foreach($learn_more as $button) { ?>
                            <li>
                                <a href="<?php echo esc_url($button->url); ?>" class="general-button" title="Go to <?php echo esc_attr($button->title); ?>"><?php echo esc_html($button->title); ?></a>
                            </li>
                            <?php } } ?>
                            <?php if(isset($item->learn_more) && $item->learn_more) { foreach($item->learn_more as $button) { ?>
                            <li>
                                <a href="<?php echo esc_url($button->url); ?>" class="general-button" title="Go to <?php echo esc_attr($button->title); ?>"><?php echo esc_html($button->title); ?></a>
                            </li>
                            <?php } } ?>
                        </ul>
                        <?php } ?>
                        <a class="close-dropdown-menu" href="#" title="Close dropdown menu">
                            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
        </li>
    <?php } ?>
</ul>
