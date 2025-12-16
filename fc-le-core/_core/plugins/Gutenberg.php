<?php
	
class Gutenberg extends Admin {
	
	public $directory_blocks = array();
	public $directory_blocks_reference = array();
	
	public $base_allowed_blocks = array(
		'core/heading',
		'core/paragraph',
		'core/list',
		'core/list-item',
		'core/table', 
		'core/separator',
		'core/spacer',
		'core/template-part',
		'yoast-seo/breadcrumbs',
		'core/block',
		'core/html',
		'core/pullquote',
		'core/quote',
	);
	public $allowed_blocks = array(
	);
	
	public $disallowed_blocks = array(
		//'fc-block/fc-cptfix-general-content',
		'fc-block/fc-discover-uni-widget',
		'fc-block/fc-course-intro', // Disallow everywhere except where explicitly allowed
		'fc-block/fc-faq-content' // Disallow everywhere except where explicitly allowed
	);
	
	protected $block_dirs = array();

	protected $theme_content_post_types = array(
		'page' => array(),
		'post' => array(),
		'course' => array(
			'template' => array('fc-block/fc-meta', 'fc-block/fc-course-content'),
			//'allowed' => array('fc-block/fc-course-intro')
		),
		'news' => array(),
		'people' => array(),
		'event' => array(),
		'event_venue' => array('template'=>array('fc-block/fc-meta', 'fc-block/fc-cptfix-general-content'), 'allowed'=>array('core/paragraph', 'core/list', 'core/list-item', 'core/heading')),
		'accommodation' => array('template'=>array('fc-block/fc-meta'))
	);
	
	protected $theme_data_post_types = array(
		'faq' => array('template' => array('fc-block/fc-meta', 'fc-block/fc-faq-content'), 'allowed' => array('core/heading', 'core/paragraph', 'core/list', 'core/list-item', 'core/image', 'fc-block/fc-button', 'fc-block/fc-faq-content')),
		'campus' => array('template'=>array('fc-block/fc-meta'), 'allowed'=>array()),
		'course_modules' => array('template'=>array('fc-block/fc-meta', 'fc-block/fc-cptfix-general-content'), 'allowed'=>array('core/paragraph', 'core/list', 'core/list-item', 'core/heading')),
		'tuition_fees' => array('template'=>array('fc-block/fc-meta', 'fc-block/fc-text-grid'), 'allowed'=>array('fc-block/fc-text-grid-inner')),
		'entry_reqs' => array('template'=>array('fc-block/fc-meta', 'fc-block/fc-text-grid'), 'allowed'=>array('fc-block/fc-text-grid-inner')),
		'open_event' => array('template'=>array('fc-block/fc-meta'), 'allowed'=>array('fc-block/fc-open-days-introduction', 'fc-block/fc-open-days-content')),
		'testimonial' => array('template' => array('fc-block/fc-meta')),
		'document' => array('template'=>array('fc-block/fc-meta')),
		'dynamic_snippet' => array('template'=>array('fc-block/fc-meta'), 'allowed'=>'all'),
	);

	public static $fixed_dynamic_snippets = array(
		'fc-block/fc-course-fees' => array('dsfix-course-fees-bottom'),
		'fc-block/fc-course-entry-reqs' => array('dsfix-course-entry-reqs-bottom'),
		'fc-block/fc-courses' => array('dsfix-course-top'),
	);

	public function __construct()
	{ 

		$this->allowed_blocks = $this->base_allowed_blocks;

		$this->discover_blocks();

		add_action('init', array($this,'register_meta'));
		
		add_action('init', array($this, 'themeGutenbergRegisterBlocks'));

		add_action('init', array($this, 'themeGutenbergPostTypeTemplates'));

		add_filter('block_categories_all', array($this,'themeGutenbergCategories'), 10, 2);
		
		add_filter('allowed_block_types_all', array($this,'themeGutenbergAllowedBlockTypes'), 10, 2);

		require_once TEMPLATE_PATH . '/_core/plugins/Patterns.php';
		add_action('init', 'fc_register_block_patterns');


		
		/* List All Theme / Custom Gutenberg Blocks for Reference */
		//add_action('init', array($this, 'themeGutenberg_Tool_BlockListReference'));
		//add_action('admin_menu', array($this, 'themeGutenberg_Tool_BlockListMenu'));
	}

	public function themeGutenbergRegisterBlocks()
	{
		$build_dir = TEMPLATE_PATH . '/build';
		if (!is_dir($build_dir)) {
			return;
		}

		foreach ($this->block_dirs as $rel_dir) {
			$block_path = $build_dir . '/' . $rel_dir;
			$block_slug = basename($rel_dir);
			$block_php = TEMPLATE_PATH . '/src/' . $rel_dir . '/' . $block_slug . '.php';
			$block_json = $block_path . '/block.json';

			if (file_exists($block_php)) {
				// Let the block's PHP handle registration (keeps render callbacks intact)
				require_once $block_php;
			} elseif (file_exists($block_json)) {
				// Fallback: register directly from metadata if no PHP exists
				register_block_type_from_metadata($block_path);
			}
		}
	} 


	
	public function themeGutenbergCategories($categories, $post)
	{
		$featured_core = array('slug'=>'fc-theme-core',
						  	  'title'=>'Theme Core',
						  	  'icon'=>'edit-large');
		
		$featured_featured = array('slug'=>'fc-theme-featured',
						  	  'title'=>'Theme Featured',
						  	  'icon'=>'superhero-alt');

		$featured_settings = array('slug'=>'fc-theme-settings',
						  	  'title'=>'Theme Settings',
						  	  'icon'=>'admin-settings');

		$featured_archive = array('slug'=>'fc-theme-archive',
						  	  'title'=>'Theme Archive',
						  	  'icon'=>'archive');

		$featured_cptfix = array('slug'=>'fc-theme-cptfix',
						  	  'title'=>'Theme Custom Post Type',
						  	  'icon'=>'layout');

		$categories = array_merge(array($featured_core, $featured_featured, $featured_settings, $featured_archive, $featured_cptfix), $categories);

		return $categories;
	}
	
	public function themeGutenbergAllowedBlockTypes($allowed_blocks, $post)
	{
		$allowed_blocks = $this->allowed_blocks;
		foreach($allowed_blocks as $block_key => $block_path)
		{
			if(in_array($block_path, $this->disallowed_blocks))
			{
				unset($allowed_blocks[$block_key]);
			}
		}
		
		if(isset($post->post->post_type) && isset($this->theme_data_post_types[$post->post->post_type]))
		{
			$allowed_blocks = $this->theme_data_post_types[$post->post->post_type]['template'];
			if(isset($this->theme_data_post_types[$post->post->post_type]['allowed']))
			{
				if($this->theme_data_post_types[$post->post->post_type]['allowed'] == 'all')
				{
					$allowed_blocks = $this->allowed_blocks;
				}
				else
				{
					$allowed_blocks = array_merge($allowed_blocks, $this->theme_data_post_types[$post->post->post_type]['allowed']);
				}
			}
			
			return array_values($allowed_blocks);
		}
		elseif(isset($post->post->post_type) && isset($this->theme_content_post_types[$post->post->post_type]) && isset($this->theme_content_post_types[$post->post->post_type]['allowed']))
		{
			$allowed_blocks = $this->theme_content_post_types[$post->post->post_type]['template'];
			if(isset($this->theme_content_post_types[$post->post->post_type]['allowed']))
			{
				$allowed_blocks = array_merge($allowed_blocks, $this->theme_content_post_types[$post->post->post_type]['allowed']);
			}
			
			return array_values($allowed_blocks);
		}
		else
		{
			$allowed_blocks = array_merge($allowed_blocks, array(
				'fc-block/fc-meta',
			));
			
			return array_values($allowed_blocks);
		}
		
	}

	public function themeGutenbergPostTypeTemplates() 
	{
		$base_template = array(
			array('fc-block/fc-meta')
		);
		
		foreach($this->theme_content_post_types as $post_type => $settings)
		{
			$post_type_object = get_post_type_object($post_type); 
			if($post_type_object)
			{
				$post_type_template = $base_template;
				
				if(isset($settings['template']) && $settings['template'])
				{
					$post_type_template = array();

					foreach($settings['template'] as $block)
					{
						$post_type_template[] = array($block);
					}
				}

				$post_type_object->template = $post_type_template;
			}
		}

		foreach($this->theme_data_post_types as $post_type => $settings)
		{
			$post_type_object = get_post_type_object($post_type); 
			if($post_type_object)
			{
				$post_type_template = array();

				foreach($settings['template'] as $block)
				{
					$post_type_template[] = array($block);
				}
				
				$post_type_object->template = $post_type_template;
			}
		}
	}

	function register_meta() 
	{
		$meta_fields = array(
			'themeMeta_Migration_OldID' => array(
				'post_types' => array_keys($this->theme_content_post_types),
				'type' => 'string',
				'single' => true,
				'show_in_rest' => true,
				'default' => '',
				'description' => null
			),
			'themeMeta_Migration_OldLink' => array(
				'post_types' => array_keys($this->theme_content_post_types),
				'type' => 'string',
				'single' => true,
				'show_in_rest' => true,
				'default' => '',
				'description' => null
			),
			'themeMeta_All_Excerpt' => array(
				'post_types' =>array_keys($this->theme_content_post_types),
				'type' => 'string',
				'single' => true,
				'show_in_rest' => true,
				'default' => '',
				'description' => null
			),
			'themeMeta_General_ListingImageURL' => array(
				'post_types' => array_merge(array_keys($this->theme_content_post_types), array_keys($this->theme_data_post_types)),
				'type' => 'string',
				'single' => true,
				'show_in_rest' => true,
				'default' => '',
				'description' => null
			),
			'themeMeta_General_ListingImageID' => array(
				'post_types' => array_merge(array_keys($this->theme_content_post_types), array_keys($this->theme_data_post_types)),
				'type' => 'string',
				'single' => true,
				'show_in_rest' => true,
				'default' => '',
				'description' => null
			),
			'themeMeta_General_IsFeatured' => array(
				'post_types' => array('post', 'news'),
				'type' => 'string',
				'single' => true,
				'show_in_rest' => true,
				'default' => 'standard',
				'description' => null
			),
			'themeMeta_General_IsSubject' => array(
				'post_types' => array_keys($this->theme_content_post_types),
				'type' => 'boolean',
				'single' => true,
				'show_in_rest' => true,
				'default' => false,
				'description' => null
			)
		);

		foreach($meta_fields as $meta_key => $meta_settings)
		{
			foreach($meta_settings['post_types'] as $post_type)
			{
				register_post_meta( $post_type, $meta_key, array(
					'show_in_rest' => $meta_settings['show_in_rest'],
					'single' => $meta_settings['single'],
					'type' => $meta_settings['type'],
					'description' => $meta_settings['description'],
					'default' => $meta_settings['default'],
				));
			}
		}
	} 

	function themeGutenberg_Tool_BlockListReference()
	{
		$blocks = WP_Block_Type_Registry::get_instance()->get_all_registered();
		
		if($blocks)
		{
			foreach($blocks as $block_key => $block)
			{
				if(substr($block_key, 0, 9) == 'fc-block/')
				{
					$this->directory_blocks_reference[] = array(
						'key' => $block_key,
						'title' => isset($block->title) ? $block->title : '',
						'description' => isset($block->description) ? $block->description : '',
						'category' => isset($block->category) ? $block->category : '',
						'icon' => isset($block->icon) ? $block->icon : '',
					);
				}
			}
		}
	}
	

	function themeGutenberg_Tool_BlockListMenu()
	{
		add_management_page(
            'Theme Gutenberg Block Reference',
            'Block References',
            'manage_options',
            'theme-block-reference',
            array($this, 'themeGutenberg_Tool_BlocksListPage')
        );
	}

	function themeGutenberg_Tool_BlocksListPage()
	{
		ob_start();
            
?>		
			<h1>Theme Gutenberg Block Reference</h1>
			<p>This is a list of all custom Gutenberg blocks included in the theme.</p>
			<table class="widefat fixed" cellspacing="0" style="width:95%;">
				<thead>
					<tr>
						<th id="columnname" class="manage-column column-columnname" scope="colol">Title</th>	
						<th id="columnname" class="manage-column column-columnname" scope="colol">Block Key</th>	
						<th id="columnname" class="manage-column column-columnname" scope="colol">Description</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach($this->directory_blocks_reference as $block) { ?>
					<tr>
						<td class="column-columnname"><span class="dashicons dashicons-<?php echo esc_html($block['icon']); ?>"></span> <?php echo esc_html($block['title']); ?></td>
						<td class="column-columnname"><?php echo esc_html($block['key']); ?></td>						
						<td class="column-columnname"><?php echo esc_html($block['description']); ?></td>
					</tr>
					<?php } ?>
				</tbody>
			</table>
<?php
		$output = ob_get_contents();
		ob_end_clean();

		echo $output;
		
	}

	/**
	 * Recursively discover block.json files in build/ and capture block names/paths.
	 */
	protected function discover_blocks()
	{
		$build_dir = TEMPLATE_PATH . '/build';
		if (!is_dir($build_dir)) {
			return;
		}

		$iterator = new RecursiveIteratorIterator(
			new RecursiveDirectoryIterator($build_dir, RecursiveDirectoryIterator::SKIP_DOTS),
			RecursiveIteratorIterator::SELF_FIRST
		);

		$block_dirs = array();
		$allowed = $this->allowed_blocks;

		foreach ($iterator as $fileinfo) {
			if (!$fileinfo->isDir()) {
				continue;
			}
			$block_json = $fileinfo->getPathname() . '/block.json';
			if (!file_exists($block_json)) {
				continue;
			}

			$rel_dir = ltrim(str_replace($build_dir, '', $fileinfo->getPathname()), '/');
			$block_dirs[] = $rel_dir;

			$block_data = json_decode(file_get_contents($block_json), true);
			if (is_array($block_data) && isset($block_data['name'])) {
				$allowed[] = $block_data['name'];
			}
		}

		$this->block_dirs = array_values(array_unique($block_dirs));
		$this->allowed_blocks = array_values(array_unique($allowed));
		$this->directory_blocks = $this->block_dirs; // used for reference list
	}
}
