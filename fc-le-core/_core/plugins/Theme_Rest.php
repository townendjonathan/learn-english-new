<?php
/*
© Copyright Feel Created Ltd 2025. All Rights Reserved. 
This code remains the property of Feel Created Ltd and is strictly not available for redistribution or use in other projects as per our terms of business, agreed upon when starting working with us. 
Any redistribution or reuse in other projects not completed by Feel Created will result in legal action being taken against all offending parties.
*/
class Theme_Rest extends Bootstrap {
	
	public function __construct()
	{ 
		// Test REST Call
		add_action('rest_api_init', function () {
            // Archive Filter Request Handler
			register_rest_route('fc-uoc/v1', 'courses-load-records', [
                'methods' => WP_REST_Server::CREATABLE,
                'callback' => array($this, 'coursesLoadRecordsRequest'),
                'permission_callback' => '__return_true',
				'args' => array(
					'exclude_ids' => array(
						'required' => false,
						'type' => 'array',
						'sanitize_callback' => function($value) {
							return array_map('intval', $value);
						},
					),
					'active_filters' => array(
						'required' => false,
						'type' => 'array',
						'sanitize_callback' => function($value) {
							return is_array($value) ? $value : array();
						},
					),
				)
            ]);

			// Archive Filter Request Handler
			register_rest_route('fc-uoc/v1', 'search-results-load-records', [
                'methods' => WP_REST_Server::CREATABLE,
                'callback' => array($this, 'searchLoadRecordsRequest'),
                'permission_callback' => '__return_true',
				'args' => array(
					'exclude_ids' => array(
						'required' => false,
						'type' => 'array',
						'sanitize_callback' => function($value) {
							return array_map('intval', $value);
						},
					),
					'active_filters' => array(
						'required' => false,
						'type' => 'array',
						'sanitize_callback' => function($value) {
							return is_array($value) ? $value : array();
						},
					),
				)
            ]);

			// Campus Finder Tool
			register_rest_route('fc-uoc/v1', 'campus-finder', [
                'methods' => WP_REST_Server::CREATABLE,
                'callback' => array($this, 'campusFinderRequest'),
                'permission_callback' => '__return_true',
				'args' => array(
					'subject_slug' => array(
						'required' => false,
						'type' => 'string',
						'sanitize_callback' => 'sanitize_key',
					),
				)
            ]);

			// Search Quick Result
			register_rest_route('fc-uoc/v1', 'search-quick-result', [
                'methods' => WP_REST_Server::CREATABLE,
                'callback' => array($this, 'searchQuickResultRequest'),
                'permission_callback' => '__return_true',
				'args' => array(
					'search_term' => array(
						'required' => true,
						'type' => 'string',
						'sanitize_callback' => 'sanitize_text_field',
					),
					'search_type' => array(
						'required' => false,
						'type' => 'string',
						'sanitize_callback' => 'sanitize_key',
					),
					'learning_level' => array(
						'required' => false,
						'type' => 'string',
						'sanitize_callback' => 'sanitize_key',
					),
				)
            ]);
        });
	}

	public function coursesLoadRecordsRequest(WP_REST_Request $request)
	{
		$exclude_ids = $request->get_param('exclude_ids');
		$active_filters_raw = $request->get_param('active_filters');
		if($active_filters_raw)
		{
			$active_filters = array();
			foreach($active_filters_raw as $key => $filter)
			{
				$filter_key = isset($filter['key']) ? $filter['key'] : false;
				$filter_value = isset($filter['value']) ? $filter['value'] : false;
				if($filter_key && $filter_value)
				{
					if($filter_key == 'keyword')
					{
						$active_keyword = sanitize_text_field($filter_value);
					}
					else
					{
						$active_filters[$filter_key][] = sanitize_key($filter_value);
					}
				}
			}
		}

		include_once(locate_template(FRAMEWORK_INCS.'code/code.archive-course.php'));

		ob_start();

		echo $found_courses.'|SEP|';

		if(isset($courses) && $courses) 
		{ 
			foreach($courses as $course) 
			{ 
				include(locate_template(FRAMEWORK_INCS.'loops/loop.course.php'));
			}
		}
		
		$output = ob_get_contents();
		ob_end_clean();

		return $output;
	}

	public function searchLoadRecordsRequest(WP_REST_Request $request)
	{
		$exclude_ids = $request->get_param('exclude_ids');
		$active_filters_raw = $request->get_param('active_filters');
		if($active_filters_raw)
		{
			$active_filters = array();
			foreach($active_filters_raw as $key => $filter)
			{
				$filter_key = isset($filter['key']) ? $filter['key'] : false;
				$filter_value = isset($filter['value']) ? $filter['value'] : false;
				if($filter_key && $filter_value)
				{
					if($filter_key == 'keyword')
					{
						$active_keyword = sanitize_text_field($filter_value);
					}
					else
					{
						$active_filters[$filter_key][] = sanitize_key($filter_value);
					}
				}
			}
		}

		include_once(locate_template(FRAMEWORK_INCS.'code/code.search-results.php'));

		ob_start();

		echo $found_results.'|SEP|';

		if(isset($results) && $results) 
		{ 
			foreach($results as $result) 
			{ 
				include(locate_template(FRAMEWORK_INCS.'loops/loop.search-result.php'));
			}
		}
		
		$output = ob_get_contents();
		ob_end_clean();

		return $output;
	}

	public function campusFinderRequest(WP_REST_Request $request)
	{
		$subject_slug = $request->get_param('subject_slug');

		if($subject_slug)
		{
			$subject = get_term_by('slug', $subject_slug, 'course_subject');
			if($subject && !is_wp_error($subject))
			{
				$campus_ids = get_term_meta($subject->term_id, 'themeTaxMeta_AssociatedCampusIDs', true);
				
				if($campus_ids)
				{
					$campuses = get_posts(array(
						'post_type' => 'campus',
						'post__in' => $campus_ids,
						'orderby' => 'post__in',
						'posts_per_page' => -1,
						'orderby' => 'menu_order',
						'order' => 'ASC',
					));
				}
			}

			ob_start();
					
			include(locate_template(FRAMEWORK_INCS.'blocks/block.campus-detail.php'));
			
			$output = ob_get_contents();
			ob_end_clean();

			return $output;
		}
	}

	public function searchQuickResultRequest(WP_REST_Request $request)
	{

		$search_term = $request->get_param('search_term');
		$search_type = $request->get_param('search_type');
		$learning_level = $request->get_param('learning_level');

		if($search_term)
		{
			$search_type = $search_type ? $search_type : 'course';
			$post_types = $search_type == 'courses' ? array('course') : array('page', 'post', 'event', 'campus', 'people', 'open_event');

			$args = array(
				's' => $search_term,
				'post_type' => $post_types,
				'posts_per_page' => 10,
				'relevanssi' => true
			);

			if($search_type == 'courses' && $learning_level && $learning_level != 'all')
			{
				$args['tax_query'] = array(
					array(
						'taxonomy' => 'learning_level',
						'field'    => 'slug',
						'terms'    => $learning_level,
					),
				);
			}
			
			$wp_query = new WP_Query($args);

			if(function_exists('relevanssi_do_query')) 
			{
				$query = relevanssi_do_query($wp_query);
				$results = $query;
			} 
			else 
			{
				$query = $wp_query;
				$results = $wp_query->posts;
			}
			
			ob_start();
			
			include(locate_template(FRAMEWORK_INCS.'elements/ele.search-quick-result.php'));
			
			$output = ob_get_contents();
			ob_end_clean();

			return $output;
		}
	}
}