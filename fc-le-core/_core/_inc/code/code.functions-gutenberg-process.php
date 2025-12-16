<?php
	
	if(!isset($gutenbergRaw))
	{
		$post = isset($post) && $post ? $post : get_post($active_record_id);
		$gutenbergRaw = isset($post->post_content) && $post->post_content ? $post->post_content : false;
	}
	if(isset($gutenbergRaw) && $gutenbergRaw)
	{
		if(!isset($blocks)) { $blocks = parse_blocks($gutenbergRaw); }
		if($blocks)
		{ 
			$active_snippet_references = collect_snippet_references($blocks);
			
			foreach($blocks as $block_key => $block)
			{
				// Process Course Semesters Block and Settings
				if($block['blockName'] == 'fc-block/fc-course-content')
				{
					if(isset($block['innerBlocks']) && $block['innerBlocks'])
					{
						foreach($block['innerBlocks'] as $inner_block_key => $inner_block)
						{

							if(isset($inner_block['attrs']['block_reference']) && $inner_block['attrs']['block_reference'])
							{
								$course_content_menu[sanitize_key(Helpers::cleanSlug($inner_block['attrs']['block_reference']))] = sanitize_text_field($inner_block['attrs']['block_reference']);
							}

							if($inner_block['blockName'] == 'fc-block/fc-columns')
							{
								if(isset($inner_block['innerBlocks']) && $inner_block['innerBlocks'])
								{
									foreach($inner_block['innerBlocks'] as $column_block_key => $column_block)
									{
										if($column_block['blockName'] == 'fc-block/fc-text-inner')
										{
											if(isset($column_block['innerBlocks']) && $column_block['innerBlocks'])
											{
												foreach($column_block['innerBlocks'] as $text_inner_block_key => $text_inner_block)
												{
													// Build Up Semesters Content for Output
													if($text_inner_block['blockName'] == 'fc-block/fc-course-semesters')
													{
														$semesters = array();
														if(isset($text_inner_block['innerBlocks']) && $text_inner_block['innerBlocks'])
														{
															foreach($text_inner_block['innerBlocks'] as $semester_block_key => $semester_block)
															{
																if($semester_block['blockName'] == 'fc-block/fc-course-semester')
																{
																	$semester = array('key' => '', 'title' => '', 'modules' => array());
																	if(isset($semester_block['attrs']['courseSemesterTitle']) && $semester_block['attrs']['courseSemesterTitle'])
																	{
																		$semester['key'] = Helpers::cleanSlug($semester_block['attrs']['courseSemesterTitle']);
																		$semester['title'] = sanitize_text_field($semester_block['attrs']['courseSemesterTitle']);
																	}

																	if(isset($semester_block['innerBlocks']) && $semester_block['innerBlocks'])
																	{
																		foreach($semester_block['innerBlocks'] as $module_block_key => $module_block)
																		{
																			if($module_block['blockName'] == 'fc-block/fc-course-semester-inner')
																			{
																				$module = array('key' => '', 'title' => '', 'content' => '', 'optional' => false);
																				if(isset($module_block['attrs']['moduleTitle']) && $module_block['attrs']['moduleTitle'])
																				{
																					$module['key'] = Helpers::cleanSlug($module_block['attrs']['moduleTitle']);
																					$module['title'] = sanitize_text_field($module_block['attrs']['moduleTitle']);
																				}
																				if(isset($module_block['innerBlocks']) && $module_block['innerBlocks'])
																				{
																					$module['content'] = serialize_block($module_block);
																				}
																				if(isset($module_block['attrs']['isOptional']) && $module_block['attrs']['isOptional'])
																				{
																					$module['optional'] = true;
																				}
																				$semester['modules'][$module['key']] = $module;
																			}
																			elseif($module_block['blockName'] == 'fc-block/fc-course-semester-inner-auto')
																			{
																				if(isset($module_block['attrs']['moduleID']) && $module_block['attrs']['moduleID'])
																				{
																					$auto_module = get_post($module_block['attrs']['moduleID']);
																				
																					$module = array('key' => '', 'title' => '', 'content' => '', 'optional' => false);
																					if(isset($module_block['attrs']['moduleTitle']) && $module_block['attrs']['moduleTitle'])
																					{
																						$module['key'] = Helpers::cleanSlug($module_block['attrs']['moduleTitle']);
																						$module['title'] = sanitize_text_field($module_block['attrs']['moduleTitle']);
																					}
																					else
																					{
																						$module['key'] = Helpers::cleanSlug($auto_module->post_title);
																						$module['title'] = sanitize_text_field($auto_module->post_title);
																					}
																					$module['content'] = apply_filters('the_content', $auto_module->post_content);
																					if(isset($module_block['attrs']['isOptional']) && $module_block['attrs']['isOptional'])
																					{
																						$module['optional'] = true;
																					}
																					$semester['modules'][$module['key']] = $module;
																				}
																			}
																		}
																	}

																	$semesters[$semester['key']] = $semester;
																}
															}
														}
														$blocks[$block_key]['innerBlocks'][$inner_block_key]['innerBlocks'][$column_block_key]['innerBlocks'][$text_inner_block_key]['attrs']['semesters'] = $semesters;
													}
												}
											}
										}
									}
								}
							}
						}
					}
				}
			} 
			$post->post_content = serialize_blocks($blocks);
		}
	}

	/**
	 * Recursively collect snippet references from parsed Gutenberg blocks.
	 *
	 * - Includes fixed snippet references (from Gutenberg::$fixed_dynamic_snippets).
	 * - Includes dynamic snippet block references (fc-block/fc-dynamic-snippet with snippet_reference attr).
	 *
	 * @param array $blocks Parsed blocks from parse_blocks().
	 * @return array Unique list of snippet references found in the block tree.
	 */
	function collect_snippet_references(array $blocks) {
		$references = [];

		$walker = function($blocks) use (&$walker, &$references) {
			foreach($blocks as $block) {

				// Case 1: Fixed snippets via directory
				if(isset(Gutenberg::$fixed_dynamic_snippets[$block['blockName']])) {
					$references = array_merge(
						$references,
						Gutenberg::$fixed_dynamic_snippets[$block['blockName']]
					);
				}

				// Case 2: Dynamic snippet block with snippet_reference attribute
				if(
					$block['blockName'] === 'fc-block/fc-dynamic-snippet'
					&& !empty($block['attrs']['snippet_reference'])
				) {
					$references[] = $block['attrs']['snippet_reference'];
				}

				// Recurse inner blocks
				if(!empty($block['innerBlocks'])) {
					$walker($block['innerBlocks']);
				}
			}
		};

		$walker($blocks);

		// Deduplicate references
		return array_values(array_unique($references));
	}