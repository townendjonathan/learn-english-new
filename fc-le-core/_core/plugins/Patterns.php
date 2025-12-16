<?php
function fc_register_block_patterns()
{

    register_block_pattern(
        'fc-le-core/course-content-text',
        array(
            'title'       => __('Course Content Text', 'fc-le-core'),
            'description' => __('Course Content text block for course content', 'fc-le-core'),
            'content'     => '  <!-- wp:fc-block/fc-course-content-text {"paddingAmmountTop":"no","paddingAmmountBottom":"no","block_reference":"this is an example"} -->
                                <!-- wp:paragraph {"placeholder":"Overview","style":{"typography":{"fontWeight":"600","fontStyle":"normal"}},"textColor":"gold","fontSize":"standard-text"} -->
                                <p class="has-gold-color has-text-color has-standard-text-font-size" style="font-style:normal;font-weight:600">Overview</p>
                                <!-- /wp:paragraph -->

                                <!-- wp:heading {"level":1,"placeholder":"Course content","style":{"typography":{"fontWeight":"600","fontStyle":"normal"}},"fontSize":"small-title"} -->
                                <h1 class="wp-block-heading has-small-title-font-size" style="font-style:normal;font-weight:600">Do you have a passion for education? Do you want to be an agent of change? Then this course is for you.</h1>
                                <!-- /wp:heading -->

                                <!-- wp:list {"enableTickList":true} -->
                                <ul class="wp-block-list list--ticks"><!-- wp:list-item -->
                                <li>this is an example</li>
                                <!-- /wp:list-item -->

                                <!-- wp:list-item -->
                                <li>this is another example</li>
                                <!-- /wp:list-item --></ul>
                                <!-- /wp:list -->

                                <!-- wp:paragraph -->
                                <p>Mussum Ipsum, cacilds vidis litro abertis. Cevadis im ampola pa arma uma pindureta.Interagi no mé, cursus quis, vehicula ac nisi.Mé faiz elementum girarzis, nisi eros vermeio.Sapien in monti palavris qui num significa nadis i pareci latim.</p>
                                <!-- /wp:paragraph -->

                                <!-- wp:list -->
                                <ul class="wp-block-list"><!-- wp:list-item -->
                                <li>this is a list item</li>
                                <!-- /wp:list-item -->

                                <!-- wp:list-item -->
                                <li>This is another list item</li>
                                <!-- /wp:list-item --></ul>
                                <!-- /wp:list -->

                                <!-- wp:heading -->
                                <h2 class="wp-block-heading">A heading</h2>
                                <!-- /wp:heading -->
                                <!-- /wp:fc-block/fc-course-content-text -->',
            'categories'  => array('Course Blocks'),
            'postTypes'   => array('course'), // 👈 only appears when editing "course"
        )
    );

    register_block_pattern(
        'fc-le-core/people-slider',
        array(
            'title'       => __('People slider', 'fc-le-core'),
            'description' => __('People slider block for course content', 'fc-le-core'),
            'content'     => '<!-- wp:fc-block/fc-people-slider /-->',
            'categories'  => array('Course Blocks'),
            'postTypes'   => array('course'),
        )
    );

    register_block_pattern(
        'fc-le-core/course-fees',
        array(
            'title'       => __('Course Fees', 'fc-le-core'),
            'description' => __('A section to display course fees and costs.', 'fc-le-core'),
            'content'     => '<!-- wp:fc-block/fc-course-fees -->
                            <!-- wp:heading {"level":3,"placeholder":"Course Costs","style":{"typography":{"fontWeight":"600","fontStyle":"normal"}},"textColor":"gold","fontSize":"standard-text"} -->
                            <h3 class="wp-block-heading has-gold-color has-text-color has-standard-text-font-size" style="font-style:normal;font-weight:600">Course Costs</h3>
                            <!-- /wp:heading -->

                            <!-- wp:heading {"level":4,"placeholder":"Course Fees 2025/26","fontSize":"standard-text"} -->
                            <h4 class="wp-block-heading has-standard-text-font-size">Course fees 2025/2026</h4>
                            <!-- /wp:heading -->

                            <!-- wp:fc-block/fc-course-fees-cpt {"fees_id":678} -->
                            <div class="wp-block-fc-block-fc-course-fees-cpt pg-sec"><div class="column-sec"><div class="has-undefined-columns align-columns-undefined justify-columns-undefined"></div></div></div>
                            <!-- /wp:fc-block/fc-course-fees-cpt -->
                            <!-- /wp:fc-block/fc-course-fees -->',
            'categories'  => array('Course Blocks'),
            'postTypes'   => array('course'),
        )
    );
    register_block_pattern(
        'fc-le-core/alert-box',
        array(
            'title'       => __('Alert Box', 'fc-le-core'),
            'description' => __('An alert box to display important information.', 'fc-le-core'),
            'content'     => '<!-- wp:fc-block/fc-alert-box {"alertTitle":"This is an alert title"} -->
                                <div class="wp-block-fc-block-fc-alert-box"><h2 class="alert-title">This is an alert title</h2><!-- wp:paragraph -->
                                <p>BA (Hons) Education applicants are required to have an enhanced Disclosure Barring Service check which needs to be paid for before the start of the course.</p>
                                <!-- /wp:paragraph -->

                                <!-- wp:paragraph -->
                                <p>We strongly suggest that all students sign up for the Disclosure and Barring Service update service for which there is a small annual charge, this makes the DBS portable both during and after the degree.</p>
                                <!-- /wp:paragraph -->

                                <!-- wp:paragraph -->
                                <p>Failure to sign up for the update service might require the student to gain a further enhanced Disclosure and Barring Service check which will incur additional costs.</p>
                                <!-- /wp:paragraph --></div>
                                <!-- /wp:fc-block/fc-alert-box -->',
            'categories'  => array('Course Blocks'),
            'postTypes'   => array('course'),
        )
    );
    register_block_pattern(
        'fc-le-core/course-semesters',
        array(
            'title'       => __('Course Semesters', 'fc-le-core'),
            'description' => __('A section to display course semesters.', 'fc-le-core'),
            'content'     => '<!-- wp:fc-block/fc-course-semesters -->
                            <div class="wp-block-fc-block-fc-course-semesters"><!-- wp:fc-block/fc-course-semester {"courseSemesterTitle":"Year one"} -->
                            <div class="wp-block-fc-block-fc-course-semester"><div class="course-semester__container"><!-- wp:fc-block/fc-course-semester-inner {"moduleTitle":"Childhood to Adulthood","className":"wp-block-fc-block-fc-course-semester-inner"} -->
                            <!-- wp:heading {"level":3,"placeholder":"Add your heading here","style":{"typography":{"fontWeight":"500","fontStyle":"normal"}},"fontSize":"h3","fontFamily":"title-font"} -->
                            <h3 class="wp-block-heading has-title-font-font-family has-h-3-font-size" style="font-style:normal;font-weight:500">This module will explore relationships between cultural identity, social policy and issues of equality and diversity.</h3>
                            <!-- /wp:heading -->

                            <!-- wp:paragraph -->
                            <p>You will examine key features of the theory and practice of social and educational inclusion from several perspectives, and explore issues central to inclusion, human rights, equal opportunities and social justice.</p>
                            <!-- /wp:paragraph -->

                            <!-- wp:paragraph -->
                            <p>You will explore patterns of inequality in selected areas of social policy and provision with reference to the British experience and some international issues.</p>
                            <!-- /wp:paragraph -->
                            <!-- /wp:fc-block/fc-course-semester-inner -->

                            <!-- wp:fc-block/fc-course-semester-inner {"moduleTitle":"Equality of Opportunity and Diversity","className":"wp-block-fc-block-fc-course-semester-inner"} -->
                            <!-- wp:heading {"level":3,"placeholder":"Add your heading here","style":{"typography":{"fontWeight":"500","fontStyle":"normal"}},"fontSize":"h3","fontFamily":"title-font"} -->
                            <h3 class="wp-block-heading has-title-font-font-family has-h-3-font-size" style="font-style:normal;font-weight:500">This module will explore relationships between cultural identity, social policy and issues of equality and diversity.</h3>
                            <!-- /wp:heading -->

                            <!-- wp:paragraph -->
                            <p>You will examine key features of the theory and practice of social and educational inclusion from several perspectives, and explore issues central to inclusion, human rights, equal opportunities and social justice.</p>
                            <!-- /wp:paragraph -->

                            <!-- wp:paragraph -->
                            <p>You will explore patterns of inequality in selected areas of social policy and provision with reference to the British experience and some international issues.</p>
                            <!-- /wp:paragraph -->
                            <!-- /wp:fc-block/fc-course-semester-inner --></div></div>
                            <!-- /wp:fc-block/fc-course-semester -->

                            <!-- wp:fc-block/fc-course-semester {"courseSemesterTitle":"Year two"} -->
                            <div class="wp-block-fc-block-fc-course-semester"><div class="course-semester__container"><!-- wp:fc-block/fc-course-semester-inner {"moduleTitle":"Course example"} -->
                            <!-- wp:paragraph {"placeholder":"Add your text here","style":{"typography":{"fontWeight":"400","fontStyle":"normal"}},"fontFamily":"body-font"} -->
                            <p class="has-body-font-font-family" style="font-style:normal;font-weight:400">Mussum Ipsum, cacilds vidis litro abertis. Cevadis im ampola pa arma uma pindureta.Interagi no mé, cursus quis, vehicula ac nisi.Mé faiz elementum girarzis, nisi eros vermeio.Sapien in monti palavris qui num significa nadis i pareci latim.</p>
                            <!-- /wp:paragraph -->
                            <!-- /wp:fc-block/fc-course-semester-inner --></div></div>
                            <!-- /wp:fc-block/fc-course-semester --></div>
                            <!-- /wp:fc-block/fc-course-semesters -->',
            'categories'  => array('Course Blocks'),
            'postTypes'   => array('course'),
        )
    );
    register_block_pattern(
        'fc-le-core/course-columns',
        array(
            'title'       => __('Course Columns', 'fc-le-core'),
            'description' => __('A section to display course columns information.', 'fc-le-core'),
            'content'     => '<!-- wp:fc-block/fc-course-columns {"leftSideWidth":60,"block_reference":"Find Out More"} -->
                                <div id="find-out-more" data-block-reference="Find Out More" class="wp-block-fc-block-fc-course-columns pg-sec trigger-ani-point"><div class="pg-sec-inner no-padding-bottom no-padding-left no-padding-right"><div class="columns-surround column-width-100"><div class="has-2-columns align-columns-top side-width-60"><!-- wp:fc-block/fc-course-content-text -->
                                <!-- wp:heading {"level":4} -->
                                <h4 class="wp-block-heading">Engage in the scientific study of experience and behaviour</h4>
                                <!-- /wp:heading -->

                                <!-- wp:paragraph -->
                                <p>Our BSc (Hons) Psychology degree course allows you to explore why we act the way we do, how we interact with other people and the emotional significance we attach to these interactions.</p>
                                <!-- /wp:paragraph -->

                                <!-- wp:heading {"level":4} -->
                                <h4 class="wp-block-heading">Explore all areas of psychology</h4>
                                <!-- /wp:heading -->

                                <!-- wp:paragraph -->
                                <p>Throughout your studies, you will explore the core principles that underlie everyday human experience, as you examine how certain behaviours can be explained using psychological constructs and methods of investigation.</p>
                                <!-- /wp:paragraph -->

                                <!-- wp:heading {"level":4} -->
                                <h4 class="wp-block-heading">Undertake your own practical research</h4>
                                <!-- /wp:heading -->

                                <!-- wp:paragraph -->
                                <p>Using our range of specialist psychology equipment and facilities, you will use your own practical research and analytical skills to explain everyday experiences and complete experiments to enhance your learning.</p>
                                <!-- /wp:paragraph -->

                                <!-- wp:paragraph -->
                                <p>You are also encouraged to select your own dissertation project and research method in your final year with a dedicated supervisor to support your individual approach, and you can also volunteer as a research assistant in the Psychology Department.</p>
                                <!-- /wp:paragraph -->

                                <!-- wp:fc-block/fc-course-image-list {"columns":2,"justifyDirection":"left"} -->
                                <div class="wp-block-fc-block-fc-course-image-list pg-sec"><div class="column-sec" style="width:100%"><div class="has-2-columns align-columns-top justify-columns-left"><!-- wp:fc-block/fc-background-image {"imageSetWidth":24,"imageURL":"http://uocplaygroudev.wpenginepowered.com/wp-content/uploads/2025/09/220px-ACCA_logo-200x200-1.png","imageID":629,"imageAlt":"","imageWidth":200,"imageHeight":200,"imageSrcSet":"https://uocplaygroudev.wpenginepowered.com/wp-content/uploads/2025/09/220px-ACCA_logo-200x200-1-150x150.png 150w, https://uocplaygroudev.wpenginepowered.com/wp-content/uploads/2025/09/220px-ACCA_logo-200x200-1.png 200w","maxImageHeight":119} -->
                                <div class="wp-block-fc-block-fc-background-image width-24 foreground-image"><div class="foreground-surround"><img class="fg-img  undefined-image" src="http://uocplaygroudev.wpenginepowered.com/wp-content/uploads/2025/09/220px-ACCA_logo-200x200-1.png" alt="" width="200" height="200" srcset="https://uocplaygroudev.wpenginepowered.com/wp-content/uploads/2025/09/220px-ACCA_logo-200x200-1-150x150.png 150w, https://uocplaygroudev.wpenginepowered.com/wp-content/uploads/2025/09/220px-ACCA_logo-200x200-1.png 200w" style="max-height:none;width:100%;margin:auto;border-radius:0%;margin-bottom:0px;box-shadow:none"/></div></div>
                                <!-- /wp:fc-block/fc-background-image -->

                                <!-- wp:fc-block/fc-background-image {"imageSetWidth":48,"imageURL":"http://uocplaygroudev.wpenginepowered.com/wp-content/uploads/2025/09/cima-logo.jpg","imageID":628,"imageAlt":"","imageWidth":262,"imageHeight":115,"imageSrcSet":"https://uocplaygroudev.wpenginepowered.com/wp-content/uploads/2025/09/cima-logo-150x115.jpg 150w, https://uocplaygroudev.wpenginepowered.com/wp-content/uploads/2025/09/cima-logo.jpg 262w","buttonLink":"#"} -->
                                <div class="wp-block-fc-block-fc-background-image width-48 foreground-image"><div class="foreground-surround"><img class="fg-img  undefined-image" src="http://uocplaygroudev.wpenginepowered.com/wp-content/uploads/2025/09/cima-logo.jpg" alt="" width="262" height="115" srcset="https://uocplaygroudev.wpenginepowered.com/wp-content/uploads/2025/09/cima-logo-150x115.jpg 150w, https://uocplaygroudev.wpenginepowered.com/wp-content/uploads/2025/09/cima-logo.jpg 262w" style="max-height:none;width:100%;margin:auto;border-radius:0%;margin-bottom:0px;box-shadow:none"/><a href="#" class="full-link" title="Read More">Read More</a></div></div>
                                <!-- /wp:fc-block/fc-background-image -->

                                <!-- wp:fc-block/fc-background-image {"imageSetWidth":16,"imageURL":"http://uocplaygroudev.wpenginepowered.com/wp-content/uploads/2025/09/ICAEW-logo-226x340-1.png","imageID":627,"imageAlt":"","imageWidth":226,"imageHeight":340,"imageSrcSet":"https://uocplaygroudev.wpenginepowered.com/wp-content/uploads/2025/09/ICAEW-logo-226x340-1-150x150.png 150w, https://uocplaygroudev.wpenginepowered.com/wp-content/uploads/2025/09/ICAEW-logo-226x340-1-199x300.png 199w, https://uocplaygroudev.wpenginepowered.com/wp-content/uploads/2025/09/ICAEW-logo-226x340-1.png 226w"} -->
                                <div class="wp-block-fc-block-fc-background-image width-16 foreground-image"><div class="foreground-surround"><img class="fg-img  undefined-image" src="http://uocplaygroudev.wpenginepowered.com/wp-content/uploads/2025/09/ICAEW-logo-226x340-1.png" alt="" width="226" height="340" srcset="https://uocplaygroudev.wpenginepowered.com/wp-content/uploads/2025/09/ICAEW-logo-226x340-1-150x150.png 150w, https://uocplaygroudev.wpenginepowered.com/wp-content/uploads/2025/09/ICAEW-logo-226x340-1-199x300.png 199w, https://uocplaygroudev.wpenginepowered.com/wp-content/uploads/2025/09/ICAEW-logo-226x340-1.png 226w" style="max-height:none;width:100%;margin:auto;border-radius:0%;margin-bottom:0px;box-shadow:none"/></div></div>
                                <!-- /wp:fc-block/fc-background-image --></div></div></div>
                                <!-- /wp:fc-block/fc-course-image-list -->
                                <!-- /wp:fc-block/fc-course-content-text -->

                                <!-- wp:fc-block/fc-course-content-text -->
                                <!-- wp:fc-block/fc-video {"videoCode":"KkbUIMwPZHI","videoSource":"youtube","ytShort":true} -->
                                <div class="wp-block-fc-block-fc-video"><div class="video-container youtube-short" data-video-type="youtube" style="width:100%"><button class="play-pause play-button"><span><i class="fa-regular fa-circle-play" aria-hidden="true"></i></span></button><div class="video-div" data-video-type="youtube" data-video="KkbUIMwPZHI" title="Example title" id="KkbUIMwPZHI-video-play"></div></div></div>
                                <!-- /wp:fc-block/fc-video -->
                                <!-- /wp:fc-block/fc-course-content-text --></div></div></div></div>
                                <!-- /wp:fc-block/fc-course-columns -->',
            'categories'  => array('Course Blocks'),
            'postTypes'   => array('course'),
        )
    );
    register_block_pattern(
        'fc-le-core/media-slider',
        array(
            'title'       => __('Media Slider', 'fc-le-core'),
            'description' => __('A section to display a media slider.', 'fc-le-core'),
            'content'     =>'<!-- wp:fc-block/fc-media-slider -->
                            <!-- wp:fc-block/fc-image-slide {"imageURL":"http://fc-le-core.local/wp-content/uploads/2025/08/18-BOC-Cloisters-1280-x-1280-54-1.jpg","imageID":84} -->
                            <!-- wp:heading {"level":3,"fontSize":"standard-text","customPaddingBottom":10,"enableCustomPaddingBottom":true} -->
                            <h3 class="wp-block-heading has-standard-text-font-size" style="padding-bottom:10px !important">This is an example</h3>
                            <!-- /wp:heading -->

                            <!-- wp:paragraph {"placeholder":"Add your text...","className":"is-style-no-space-bottom","fontSize":"extra-small-text"} -->
                            <p class="is-style-no-space-bottom has-extra-small-text-font-size">This is an exmaple</p>
                            <!-- /wp:paragraph -->
                            <!-- /wp:fc-block/fc-image-slide -->

                            <!-- wp:fc-block/fc-image-slide {"imageURL":"http://fc-le-core.local/wp-content/uploads/2025/08/pexels-kampus-production-5940705.jpg","imageID":264} -->
                            <!-- wp:heading {"level":3,"fontSize":"standard-text","customPaddingBottom":10,"enableCustomPaddingBottom":true} -->
                            <h3 class="wp-block-heading has-standard-text-font-size" style="padding-bottom:10px !important">This is an example</h3>
                            <!-- /wp:heading -->

                            <!-- wp:paragraph {"placeholder":"Add your text...","className":"is-style-no-space-bottom","fontSize":"extra-small-text"} -->
                            <p class="is-style-no-space-bottom has-extra-small-text-font-size">This is an exmaple</p>
                            <!-- /wp:paragraph -->
                            <!-- /wp:fc-block/fc-image-slide -->

                            <!-- wp:fc-block/fc-video-slide {"imageURL":"http://fc-le-core.local/wp-content/uploads/2025/08/pexels-barbara-barbosa-4636980.jpg","imageID":267,"videoCode":"ZaHKBTCwjzw"} -->
                            <!-- wp:heading {"level":3,"fontSize":"standard-text","customPaddingBottom":10,"enableCustomPaddingBottom":true} -->
                            <h3 class="wp-block-heading has-standard-text-font-size" style="padding-bottom:10px !important">A video slides</h3>
                            <!-- /wp:heading -->

                            <!-- wp:paragraph {"placeholder":"Add your text...","className":"is-style-no-space-bottom","fontSize":"extra-small-text"} -->
                            <p class="is-style-no-space-bottom has-extra-small-text-font-size">A video slide</p>
                            <!-- /wp:paragraph -->
                            <!-- /wp:fc-block/fc-video-slide -->
                            <!-- /wp:fc-block/fc-media-slider -->',
            'categories'  => array('Course Blocks'),
            'postTypes'   => array('course'),
        )
    );
}