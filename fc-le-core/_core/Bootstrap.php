<?php

class Bootstrap {
	
	const FRAMEWORK_FOLDER = '_core';

	public $registered_post_types = array();
	
	//=== Change this to the active theme folder name ===//
	const THEME_NAME = 'fc-le-core';
	const THEME_PLUGINS = '/_core/plugins/';

	private $theme_path = null;
	
	public function __construct()
	{		
		$this->theme_path = get_template_directory().'/';
		
		//=== Only required for custom database functionality ===//
		// require_once($this->theme_path . self::FRAMEWORK_FOLDER . '/oop.PDO.php');
		// require_once($this->theme_path . self::FRAMEWORK_FOLDER . '/oop.Model.php');

		$framework_json_path = $this->theme_path . self::FRAMEWORK_FOLDER . '/framework.json';
		if(file_exists($framework_json_path))
		{
			$framework_json = file_get_contents($framework_json_path);
			$framework = @json_decode($framework_json, true);
			
			if(json_last_error() === JSON_ERROR_NONE && $framework !== null)
			{
				if(isset($framework['classes']) && $framework['classes'])
				{
					foreach($framework['classes'] as $class_label => $class)
					{
						if(isset($class['plugin_file']) && $class['plugin_file'])
						{
							$plugin_file_path = $this->theme_path . self::FRAMEWORK_FOLDER .'/plugins/'.$class['plugin_file'].'.php';
							if(isset($class['class_call']) && $class['class_call'])
							{
								$$class_label = new $class_label;
							}
							else
							{
								require_once($plugin_file_path);
							}
						}
					}
				}

				if(isset($framework['post_types']) && $framework['post_types'])
				{ 
					add_action('init', function() use ($framework){

						foreach($framework['post_types'] as $pt_label => $type)
						{
							$supports_thumbnail = false;
							$labels = array(
								'name' => $type['label_plural'],
								'singular_name' => $type['label'],
								'add_new' => 'Add New '.$type['label'].' Page',
								'add_new_item' => 'Add New '.$type['label'].' Page',
								'edit_item' => 'Edit '.$type['label'].' Page',
								'new_item' => 'New '.$type['label'].' Page',
								'all_items' => 'All '.$type['label'].' Pages',
								'view_item' => 'View '.$type['label_plural'],
								'search_items' => 'Search '.$type['label_plural'],
								'not_found' =>  'No '.$type['label_plural'].' found',
								'not_found_in_trash' => 'No '.$type['label_plural'].' found in Trash', 
								'parent_item_colon' => '',
								'menu_name' => $type['label_plural']
							);

							$supports = array();
							if(isset($type['supports']) && $type['supports'])
							{
								foreach($type['supports'] as $support_label => $support_check)
								{
									$supports[] = $support_label;
									if($support_label == 'thumbnail') { $supports_thumbnail = true; }
								}
							}

							$args = array(
								'public' => $type['is_public'],
								'show_ui' => true,
								'labels' =>$labels,
								'rewrite' => array('slug'=>$type['slug'], 'with_front'=>false),
								'exclude_from_search'=>$type['exclude_from_search'],
								'has_archive' => $type['has_archive'], 
								'show_in_admin_bar' => true,
								'show_in_rest' => isset($type['show_in_rest']) ? $type['show_in_rest'] : $type['gutenberg'],
								'supports' => $supports,
								'menu_icon' => $type['dashicon'],
								'menu_position' => $type['menu_position'],
								'hierarchical' => true,
								'capability_type' => 'post',
							);
							if(isset($type['admin_sub_menu']) && $type['admin_sub_menu'])
							{
								$args['show_in_menu'] = false;
							}
							// Override capability type if set in JSON
							if(isset($type['capabilities']) && isset($type['capabilities']['type']) && $type['capabilities']['type'])
							{
								$args['capability_type'] = $type['capabilities']['type'];
							}
							if(isset($type['registered_taxonomies']) && $type['registered_taxonomies'])
							{
								$preset_taxonomies = (array) $type['registered_taxonomies'];
								$args['taxonomies'] = array_keys($preset_taxonomies);
							}
							//Helpers::prePrint($args);
							register_post_type($type['type_reference'], $args);

							$this->registered_post_types[$type['type_reference']] = $type['slug'];

							if($supports_thumbnail)
							{
								add_theme_support('post-thumbnails', array($type['type_reference']));
							}

							if(isset($type['taxonomies']) && $type['taxonomies'])
							{
								foreach($type['taxonomies'] as $tax_label => $taxonomy)
								{
									$labels = array(
										'name'              => _x($taxonomy['label_plural'], 'taxonomy general name'),
										'singular_name'     => _x($taxonomy['label'], 'taxonomy singular name'),
										'search_items'      => __('Search '.$taxonomy['label_plural']),
										'all_items'         => __('All '.$taxonomy['label_plural']),
										'parent_item'       => __('Parent '.$taxonomy['label_plural']),
										'parent_item_colon' => __('Parent '.$taxonomy['label_plural'].':'),
										'edit_item'         => __('Edit '.$taxonomy['label']),
										'update_item'       => __('Update '.$taxonomy['label']),
										'add_new_item'      => __('Add New '.$taxonomy['label']),
										'new_item_name'     => __('New '.$taxonomy['label']),
										'menu_name'         => __($taxonomy['label_plural'])
									);
									register_taxonomy($taxonomy['taxonomy'], $type['type_reference'], array('labels' => $labels, 'public'=>true, 'show_ui' => true, 'show_tagcloud' => false, 'hierarchical' => $taxonomy['hierarchical'], 'show_in_rest' => $taxonomy['gutenberg'], 'show_admin_column'=>isset($taxonomy['show_admin_column']) ? true : false));									
								}
							}

							if(isset($type['meta_fields']) && $type['meta_fields'])
							{
								foreach($type['meta_fields'] as $meta_field)
								{
									register_post_meta( $type['type_reference'], $meta_field['key'], array(
										'single' => true,
										'type' => $meta_field['type'],
										'description' => 'A theme based meta field.',
										'default' => $meta_field['default'] ?? '',
										'show_in_rest' => array(
											'schema' => array(
												'type' => $meta_field['type'],
												'description' => 'A theme based meta field.',
												'default' => $meta_field['default_schema'] ?? true,
												'items' => $meta_field['type'] === 'array'
													? (
														isset($meta_field['items_schema'])
															? $meta_field['items_schema']
															: array(
																'type' => $meta_field['items_type'] ?? 'string',
																'description' => 'An item in the array.',
															)
													)
													: null,
											),
										),
									));
								}
							}

							if(isset($type['admin_sub_menu']) && $type['admin_sub_menu'])
							{
								add_submenu_page(
									$type['admin_sub_menu'],
									$type['label_plural'],
									'<span class="dashicons '.$type['dashicon'].'"></span> '.$type['label_plural'],
									'edit_posts',
									'edit.php?post_type=' . $type['type_reference']
								);

								add_submenu_page(
									$type['admin_sub_menu'],
									'- Add '.$type['label'],
									'- Add '.$type['label'],
									'edit_posts',
									'post-new.php?post_type=' . $type['type_reference']
								);

								if(isset($type['taxonomies']) && $type['taxonomies'])
								{
									foreach($type['taxonomies'] as $tax_label => $taxonomy)
									{
										add_submenu_page(
											$type['admin_sub_menu'],
											'- '.$taxonomy['label_plural'],
											'- '.$taxonomy['label_plural'],
											'manage_categories',
											'edit-tags.php?taxonomy=' . $taxonomy['taxonomy'] . '&post_type=' . $type['type_reference']
										);
									}
								}
								if(isset($type['registered_taxonomies']) && $type['registered_taxonomies'])
								{
									foreach($type['registered_taxonomies'] as $tax_ref => $tax_name)
									{
										add_submenu_page(
											$type['admin_sub_menu'],
											'- '.$tax_name,
											'- '.$tax_name,
											'manage_categories',
											'edit-tags.php?taxonomy=' . $tax_ref . '&post_type=' . $type['type_reference']
										);
									}
								}

								add_submenu_page(
									$type['admin_sub_menu'],
									'',
									'',
									'edit_posts',
									''
								);
							}
						}
					});
				}
				
				

				if(isset($framework['afterclasses']) && $framework['afterclasses'])
				{
					foreach($framework['afterclasses'] as $class_label => $class)
					{
						if(isset($class['plugin_file']) && $class['plugin_file'])
						{
							$plugin_file_path = $this->theme_path . self::FRAMEWORK_FOLDER .'/plugins/'.$class['plugin_file'].'.php';
							if(isset($class['class_call']) && $class['class_call'])
							{
								$$class_label = new $class_label;
							}
							else
							{
								require_once($plugin_file_path);
							}
						}
					}
				}
			}
			else
			{
				die("Framework JSON Error: ".json_last_error_msg());
			}
		}
	}
}



spl_autoload_register('boot_autoloader');
function boot_autoloader($class) 
{	
	if(substr($class, 0, 5) == 'Model')
	{
		$classFile = get_template_directory() . '/' . Bootstrap::FRAMEWORK_FOLDER . '/models/' . $class . '.php';
	}
	else
	{
		$classFile = get_template_directory() . '/' . Bootstrap::FRAMEWORK_FOLDER . '/plugins/' . $class . '.php';
	}
	
	if(file_exists($classFile)) 
	{
		include $classFile;
	}

}