<?php
    
    if(isset($faq_blocks) && $faq_blocks)
    {
        foreach($faq_blocks as $block)
        {
            //-- Grab FAQs for Schema Generation --//
            if($block['blockName'] && substr($block['blockName'], 0, 8) == 'fc-block')
            {
                if($block['blockName'] == 'fc-block/fc-faqs-set-surround')
                {
                    $args = array('post_type' => 'faq', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC');
                    $category = isset($block['attrs']['category']) && $block['attrs']['category'] ? $block['attrs']['category'] : null;
                    if($category) { $args['tax_query'] = array(array('taxonomy' => 'faq_groups', 'field' => 'term_id', 'terms' => $category)); }
                    
                    $faqs = get_posts($args);
                    if($faqs)
                    {
                        $faqSchema = array();
                        foreach($faqs as $faq)
                        {
                            $faqSchema[] = array(
                                "@type" => "Question",
                                "name" => $faq->post_title,
                                "acceptedAnswer" => array(
                                    "@type" => "Answer",
                                    "text" => trim(str_replace("\n", " ", strip_tags($faq->post_content)))
                                )
                            );
                        }

                        if($faqSchema)
                        {
                            $faqSchema = json_encode($faqSchema);
                            add_action('wp_head', function() use ($faqSchema){
                                echo "\n".'<script type="application/ld+json">{"@context": "https://schema.org", "@type": "FAQPage", "mainEntity": '.$faqSchema.'}</script>'."\n";
                            }, 10);
                        }
                    }
                }
            }
        }
    }

    if(isset($post) && isset($post->ID) && $post->ID && $post->post_type == 'service')
    {
        $serviceSchema = array(
            "@context" => "https://schema.org",
            "@type" => "Service",
            "name" => $post->post_title,
            "description" => isset($post->themeMeta_Schema_ServiceDescription) && $post->themeMeta_Schema_ServiceDescription ? $post->themeMeta_Schema_ServiceDescription : null,
            "provider" => array(
                "@type" => "Organization",
                "name" => get_bloginfo('name'),
                "sameAs" => get_bloginfo('url')
            )
        );

        $get_service_category = get_the_terms($post->ID, 'service_groups');
        if($get_service_category)
        {
            $serviceSchema['category'] = $get_service_category[0]->name;
        }
        if(isset($post->themeMeta_Schema_ServiceType) && $post->themeMeta_Schema_ServiceType)
        {
            $serviceSchema['serviceType'] = $post->themeMeta_Schema_ServiceType;
        }
        if((isset($post->themeMeta_Schema_ServiceOutputName) && $post->themeMeta_Schema_ServiceOutputName) && (isset($post->themeMeta_Schema_ServiceOutputDescription) && $post->themeMeta_Schema_ServiceOutputDescription))
        {
            $serviceSchema['serviceOutput'] = array(
                "@type" => "Thing",
                "name" => $post->themeMeta_Schema_ServiceOutputName,
                "description" => $post->themeMeta_Schema_ServiceOutputDescription
            );
        }

        $serviceSchema = json_encode($serviceSchema);
        add_action('wp_head', function() use ($serviceSchema){
            echo "\n".'<script type="application/ld+json">'.$serviceSchema.'</script>'."\n";
        }, 10);
    }

    unset($faqs, $faqSchema);