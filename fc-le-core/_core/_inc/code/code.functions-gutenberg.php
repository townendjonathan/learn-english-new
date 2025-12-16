<?php
    global $archive_posts_on_page;
    
    if(isset($gutenbergRaw) && $gutenbergRaw)
    {	        
        $blocks = parse_blocks($gutenbergRaw);
        if($blocks)
        { //Helpers::prePrint($blocks, true);
            foreach($blocks as $block)
            {
                // Process Archive Block and Settings
				if($block['blockName'] == 'fc-block/fc-archive')
				{
					$archive_posts_on_page = 0;
					if(isset($block['innerBlocks']) && $block['innerBlocks'])
					{
						foreach($block['innerBlocks'] as $inner_block)
						{
							if($inner_block['blockName'] == 'fc-block/fc-archive-grid')
							{
								$grid_count = isset($inner_block['attrs']['grid_count']) ? $inner_block['attrs']['grid_count'] : 3;
								if($grid_count == 'all') { $grid_count = 99999; }
								$archive_posts_on_page = $archive_posts_on_page + $grid_count;
							}
						}
					}
				}

                // Process Menus
            }
        }
    }