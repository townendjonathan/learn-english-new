<?php

	define('FRAMEWORK_INCS','_core/_inc/');
	
	if(!defined('TEMPLATE_URL'))
	{
		define('TEMPLATE_URL', get_bloginfo( 'template_url' ));
	}

	if(!defined('IMAGES_FOLDER'))
	{
		define('IMAGES_FOLDER', get_bloginfo( 'template_url' ).'/assets/theme/images');
	}
		
	if(!defined('TEMPLATE_PATH'))
	{	
		define('TEMPLATE_PATH', get_template_directory());
	}
		
	if(!isset($Bootstrap))
	{
		include_once(TEMPLATE_PATH.'/_core/Bootstrap.php');
		$Bootstrap = new Bootstrap();
	}
	
	//General Wordprss bits
	remove_action('wp_head', 'wp_generator');

	remove_filter('the_content', 'wpautop');
	
	add_filter('wpcf7_autop_or_not', '__return_false'); 
	
	register_nav_menus();
	
	add_theme_support('post-thumbnails',array('post', 'page'));
	
	add_theme_support('responsive-embeds');

	remove_theme_support('core-block-patterns');

	define('DB_PREFIX', $table_prefix);
	
	function set_html_content_type() { return 'text/html'; }


	if (function_exists('register_block_style')) {
		register_block_style(
			array('core/paragraph', 'core/heading'),
			array(
				'name' => 'no-space-bottom',
				'label' => __('No space to bottom', 'textdomain'),
				'is_default' => false,
			)
		);
	}

	// SVG & Lottie Upload Handlers
	function cc_mime_types($mimes) {
	  $mimes['svg'] = 'image/svg+xml';
	  $mimes['vcf'] = 'text/directory';
	  $mimes['json'] = 'application/json';
	  $mimes['lottie'] = 'application/lottie';
	  return $mimes;
	}
	add_filter('upload_mimes', 'cc_mime_types');
	
	add_filter('wp_check_filetype_and_ext', 'allowAltMime', 99, 4);
	function allowAltMime($check, $file, $filename, $mimes)
	{
		if(empty($check['ext']) && empty($check['type']))
		{
			add_filter('upload_mimes', 'mimeTwoSwitch');
			
			// Run another check, but only for our secondary mime and not on core mime types.
	        remove_filter('wp_check_filetype_and_ext', 'allowAltMime', 99, 4);
	        $check = wp_check_filetype_and_ext($file, $filename);
	        add_filter('wp_check_filetype_and_ext', 'allowAltMime', 99, 4);
	        
	        add_filter('upload_mimes', 'mimeOneSwitch');
		}
		
		return $check;
	}
	
	function mimeTwoSwitch($mimes)
	{
		$mimes['svg'] = 'image/svg';
		$mimes['json'] = 'text/plain';
		return $mimes;
	}
	function mimeOneSwitch($mimes)
	{
		$mimes['svg'] = 'image/svg+xml';
		return $mimes;
	}

	// Custom URI
	function add_query_refs($public_query_vars) {
	    $public_query_vars[] = 'course_filter';
		$public_query_vars[] = 'course_filter_value';
		
	    return $public_query_vars;
	}
	add_filter('query_vars', 'add_query_refs');

	function custom_ref_query() { 
		// Course Filter URLS
		// With pagination
		add_rewrite_rule(
			'^courses/([^/]+)/([^/]+)/page/([0-9]+)/?$',
			'index.php?post_type=course&course_filter=$matches[1]&course_filter_value=$matches[2]&paged=$matches[3]',
			'top'
		);
		// Without pagination
		add_rewrite_rule(
			'^courses/([^/]+)/([^/]+)/?$',
			'index.php?post_type=course&course_filter=$matches[1]&course_filter_value=$matches[2]',
			'top'
		);
	}
	add_action('init', 'custom_ref_query');

	// Handle Standrad Search at /search-results/
	add_action('template_redirect', function() {
		if (is_search() && !is_admin()) {
			$search_query = get_query_var('s');
			// Avoid infinite redirect if already on /search-results/
			if (strpos($_SERVER['REQUEST_URI'], '/search-results') === false) {
				wp_redirect(home_url('/search-results/?s=' . urlencode($search_query)));
				exit;
			}
		}
	});
	add_action('init', function() {
		add_rewrite_rule('^search-results/?$', 'index.php?s=', 'top');
	});
	

	
	function disable_canonical_redirect_for_front_page( $redirect ) {
	    if(is_page() && $front_page = get_option('page_on_front')) {
	        if(is_page($front_page))
	            $redirect = false;
	    }
	    return $redirect;
	}
	add_filter('redirect_canonical', 'disable_canonical_redirect_for_front_page');

	// Disabled Script
	function my_deregister_scripts(){
		wp_deregister_script('wp-embed');
	}
	add_action('wp_footer', 'my_deregister_scripts');
	
	// Disabled Emojis
	function disable_emojis() {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' ); 
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' ); 
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
		//add_filter( 'tiny_mce_plugins', 'disable_emojis_tinymce' );
		//add_filter( 'wp_resource_hints', 'disable_emojis_remove_dns_prefetch', 10, 2 );
	}
	add_action( 'init', 'disable_emojis' );
	
	// Security Headers
	if(!is_admin()) 
	{
		//header("Content-Security-Policy: default-src 'self' ws: 'unsafe-inline' data: *.gstatic.com  *.google.com *.googleapis.com *.googletagmanager.com *.google-analytics.com *.clarity.ms *.bing.com unpkg.com *.cloudflare.com *.vimeo.com *.youtube.com *.myfonts.net *.typekit.net *.drv.tw cloud.scorm.com *.hotjar.com *.hotjar.io *.jquery.com *.googleapis.com;");
		//header("Content-Security-Policy: upgrade-insecure-requests;");
		header("Access-Control-Allow-Origin: *");
		header("strict-transport-security: max-age=2592000");
		header("X-Frame-Options: SAMEORIGIN");
		header("X-Content-Type-Options: nosniff");
		header("X-Xss-Protection: 1; mode=block");
		header("Referrer-Policy: no-referrer-when-downgrade");
		header("Permissions-Policy: geolocation=(self), microphone=(), camera=(self), magnetometer=(), payment=()");
	}


	// Default Global Values
	$active_record_id = null;
	$active_snippet_references = false;
	$dynamic_snippets = false;
	$course_content_menu = array();

	function first_post_id_call()
	{
		global $Bootstrap, $post, $active_record_id, $called_post_type, $active_snippet_references, $dynamic_snippets, $course_content_menu;
		
		if(!is_admin())
		{
			// Determine if current page is an archive or single post
			$is_home = is_home();
			$is_archive = is_archive(); 
			$is_single = is_single();
			$is_search = is_search();
			
			if($is_home)
			{
				$called_post_type = 'post';
				$page_for_posts_id = get_option('page_for_posts');
				if($page_for_posts_id)
				{
					$page_for_posts = get_post($page_for_posts_id);
					$post = $page_for_posts;
					$active_record_id = $post->ID;
				}
			}
			if($is_archive)
			{
				$called_post_type = get_query_var('post_type', false); 
				if($called_post_type && isset($Bootstrap->registered_post_types[$called_post_type]))
				{ 
					// Get the slug for the registered post type
					$post_type_slug = $Bootstrap->registered_post_types[$called_post_type];
					
					// Set query post type to 'page'
					$query_post_type = 'page'; 
					
					// Attempt to get the page by path using the post type slug
					$page = get_page_by_path($post_type_slug, OBJECT, $query_post_type);
					if($page)
					{ 
						// Set global $post and $active_record_id to the found page
						$post = $page;
						$active_record_id = $post->ID;
					}
				}
			}
			elseif($is_search)
			{
				// If search, set $post to the 'search-results' page
				$post = get_page_by_path('search-results', OBJECT, 'page'); 
				$post->post_content = str_replace('[SEARCH-TERM]', get_search_query(), $post->post_content);
			}
			elseif(is_404())
			{
				// If 404, set $post to the 'page-not-found' page
				$post = get_page_by_path('page-not-found', OBJECT, 'page'); 
			}
			else
			{
				// For other cases, try to get the page name from query var
				$page_name = get_query_var('pagename', false);
				
				$post_type_slugs = array();
				
				// Get the page for posts and add its slug to the array
				$page_for_posts_id = get_option('page_for_posts');
				if($page_for_posts_id)
				{
					$page_for_posts = get_post($page_for_posts_id);
					$post_type_slugs[] = $page_for_posts->post_name;
				}

				// If the page name matches a post type slug, get that page
				if($page_name && in_array($page_name, $post_type_slugs))
				{
					$post = get_page_by_path($page_name, OBJECT, 'page'); 
				}
				// Otherwise, get the current post if not already set
				elseif(!isset($post) || (isset($post) && !$post))
				{
					$post = get_post();
				}

				// If $post is set, update $active_record_id
				if($post)
				{ 
					$active_record_id = $post->ID;
				}
			}
			
			if(!isset($gutenbergRaw))
			{
				if(isset($active_record_id) && $active_record_id)
				{
					$post = isset($post) && $post ? $post : get_post($active_record_id);
					$gutenbergRaw = isset($post->post_content) && $post->post_content ? $post->post_content : false;
				}
			}
			
			include_once(locate_template(FRAMEWORK_INCS.'code/code.functions-gutenberg-process.php'));

			if(isset($active_snippet_references) && $active_snippet_references)
			{
				include_once(locate_template(FRAMEWORK_INCS.'code/code.functions-snippets-load.php'));
			}
			
		}
	}
	add_action('wp', 'first_post_id_call');

	// Body Classes
	add_filter('body_class', function($classes){
		if(wp_is_mobile())
		{
			$classes[] = 'is-mobile';
		}
		if(post_password_required())
		{
			$classes[] = 'is-password-protected';
		}
		return $classes;
	});

	function include_ipad_in_mobile_view( $is_mobile ) {
		if (strpos($_SERVER['HTTP_USER_AGENT'], 'iPad') !== false) {
			$is_mobile = true;
		}
		return $is_mobile;
	}
		
	add_filter( 'xmlrpc_enabled', '__return_false' );
	add_filter('oembed_response_data', function ($data) {
		unset($data['author_url']);
		unset($data['author_name']);
		return $data;
	});
	
	// Enqueue FontAwesome format JS for block editor
	function mytheme_enqueue_gutenberg_icon_button() {
	    wp_enqueue_script(
	        'mytheme-fontawesome-format',
	        get_stylesheet_directory_uri() . '/assets/theme/js/admin/fontawesome-format.min.js',
	        array('wp-rich-text', 'wp-block-editor', 'wp-element', 'wp-components', 'wp-compose'),
	        filemtime(get_stylesheet_directory() . '/assets/theme/js/admin/fontawesome-format.min.js'),
	        true
	    );
	}
	add_action('enqueue_block_editor_assets', 'mytheme_enqueue_gutenberg_icon_button');

	function mytheme_enqueue_fontawesome7_local() {
		wp_enqueue_style(
			'font-awesome7-local',
			get_stylesheet_directory_uri() . '/assets/theme/fonts/fontawesome7/css/all.min.css',
			array(),
			null
		);
	}
	add_action('wp_enqueue_scripts', 'mytheme_enqueue_fontawesome7_local');
	add_action('enqueue_block_editor_assets', 'mytheme_enqueue_fontawesome7_local');

	add_action('add_meta_boxes', function() {
		remove_meta_box('postcustom', array('post', 'course', 'event', 'people'), 'normal'); // for posts
		// repeat for custom post types if needed
	});

	add_filter('wp_kses_allowed_html', function($tags, $context) {
		if ($context === 'post') {
			$tags['form'] = ['action'=>true,'method'=>true,'id'=>true,'class'=>true];
			$tags['input'] = ['type'=>true,'name'=>true,'value'=>true,'id'=>true,'class'=>true];
			$tags['button'] = ['type'=>true,'name'=>true,'value'=>true,'id'=>true,'class'=>true];
			$tags['select'] = ['name'=>true,'id'=>true,'class'=>true];
			$tags['option'] = ['value'=>true,'selected'=>true];
			$tags['textarea'] = ['name'=>true,'id'=>true,'class'=>true,'rows'=>true,'cols'=>true];
			$tags['label'] = ['for'=>true,'class'=>true];
		}
		return $tags;
	}, 10, 2);