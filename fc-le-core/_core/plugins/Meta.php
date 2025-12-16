<?php

class Meta extends Bootstrap {

	protected $departments = array();
	
	public function __construct()
	{ 
		// Department taxonomy settings for PAGES
		add_action('init', array($this, 'themeTax_Department_PagesReg'), 99);
		add_action('department_edit_form_fields', array($this, 'themeTax_Department_Fields'), 10, 99);
		add_action('edited_department', array($this, 'themeTax_Department_FieldsSave'), 10, 99);
		
		add_action('course_team_edit_form_fields', array($this, 'themeAdminTaxMetaFields_CourseTeam'), 10, 99);
		add_action('edited_course_team', array($this, 'themeAdminTaxMetaFieldsSave_CourseTeam'), 10, 99);

		add_action('course_subject_edit_form_fields', array($this, 'themeAdminTaxMetaFields_CourseSubject'), 10, 99);
		add_action('edited_course_subject', array($this, 'themeAdminTaxMetaFieldsSave_CourseSubject'), 10, 99);

		add_filter('manage_edit-event_columns', array($this, 'themeColumns_Event'));
		add_action('manage_event_posts_custom_column', array($this, 'themeColumnsOutput_Event'), 10, 2);
	}

	public function themeTax_Department_PagesReg()
	{
		register_taxonomy_for_object_type('department', 'page');
	}

	public function themeTax_Department_Fields($term)
	{
		$term_id = isset($term->term_id) ? $term->term_id : false;
		
		$meta_ref = 'themeTaxMeta_ImageID';
		$image_id = get_term_meta($term_id, $meta_ref, true);
?>
		<tr class="form-field term-group-wrap">
			<th colspan="2"><h3>Additional Department Settings</h3></th>
		</tr>
		<tr class="form-field term-group-wrap">
			<th scope="row"><label for="<?php echo $meta_ref; ?>_inp">Department Image</label></th>
			<td>
				<div class="fc-theme-media-wrapper">
					<input type="hidden" id="<?php echo $meta_ref; ?>_inp" name="<?php echo $meta_ref; ?>" value="<?php echo esc_attr($image_id); ?>">
					<div class="fc-theme-media-output">
						<?php if($image_id) { ?>
						<img src="<?php echo esc_url(wp_get_attachment_image_url($image_id, 'theme-750')); ?>" alt="" />
						<?php } ?>
					</div>
					<button class="button fc-theme-media-upload">Select Image</button>
					<button class="button fc-theme-media-remove">Remove Image</button>
				</div>
			</td>
		</tr>
<?php
		$meta_ref = 'themeTaxMeta_RelatedDepartmentIDs';
		$related_ids = get_term_meta($term_id, $meta_ref, true);
		$departments = get_terms(array(
			'taxonomy' => 'department',
			'hide_empty' => false,
			'exclude' => $term_id ? array($term_id) : array(),
			'orderby' => 'name',
			'order' => 'ASC',
		));
		if($departments && $related_ids)
		{
			$departments = Helpers::reKeyArray($departments, 'term_id');
			$ordered = array();
			foreach($related_ids as $selected_id)
			{
				if (isset($departments[$selected_id])) {
					$ordered[] = $departments[$selected_id];
					unset($departments[$selected_id]); // remove so we don’t duplicate later
				}
			}

			if($departments)
			{
				foreach ($departments as $term) {
					if (isset($departments[$term->term_id])) {
						$ordered[] = $term;
					}
				}
			}

			$departments = $ordered;
		}
?>
		<tr class="form-field term-group-wrap">
			<th scope="row"><label for="<?php echo $meta_ref; ?>_inp">Related Departments</label></th>
			<td>
				<ul class="fc-theme-sortable split-list">
					<?php if($departments) { foreach($departments as $dept) {
						$checked = $related_ids && is_array($related_ids) && in_array($dept->term_id, $related_ids) ? 'checked' : null;
					?>
						<li><span class="dashicons dashicons-move"></span> <label><input type="checkbox" name="<?php echo $meta_ref; ?>[<?php echo esc_attr($dept->term_id); ?>]" value="<?php echo esc_attr($dept->term_id); ?>" <?php echo $checked; ?>> <?php echo esc_html($dept->name); ?></label></li>
					<?php } } else { ?>
						<li>No other departments found.</li>
					<?php } ?>
				</ul>
				<input type="hidden" name="<?php echo $meta_ref; ?>_save" value="true">
			</td>
		</tr>
<?php
		$meta_ref = 'themeTaxMeta_LandingPageURL';
		$landing_url = get_term_meta($term_id, $meta_ref, true);

		$meta_id_ref = 'themeTaxMeta_LandingPageID';
		$landing_page_id = get_term_meta($term_id, $meta_id_ref, true);
?>
		<tr class="form-field term-group-wrap">
			<th scope="row"><label for="<?php echo $meta_ref; ?>_inp">Target Landing Page URL</label></th>
			<td>
				<input type="text" id="<?php echo $meta_ref; ?>_inp" name="<?php echo $meta_ref; ?>" value="<?php echo esc_attr($landing_url); ?>" class="fc-theme-post-autocomplete" data-post-types="page|course">
				<input type="hidden" name="<?php echo $meta_id_ref; ?>" value="<?php echo $landing_page_id; ?>">
			</td>
		</tr>
<?php
	}
	
	public function themeTax_Department_FieldsSave($term_id)
	{ 
		$meta_ref = 'themeTaxMeta_ImageID';		
		if(isset($_POST[$meta_ref])) { update_term_meta($term_id, $meta_ref, intval($_POST[$meta_ref])); } 
		else { delete_term_meta($term_id, $meta_ref); }

		$meta_ref = 'themeTaxMeta_RelatedDepartmentIDs';
		if(isset($_POST[$meta_ref.'_save']) && $_POST[$meta_ref.'_save'] == 'true') { 
			if(isset($_POST[$meta_ref]) && $_POST[$meta_ref] && is_array($_POST[$meta_ref])) {
				$related_ids = array_map('intval', $_POST[$meta_ref]);
				update_term_meta($term_id, $meta_ref, $related_ids); 
			} else {
				delete_term_meta($term_id, $meta_ref);
			}
		}

		$meta_ref = 'themeTaxMeta_LandingPageURL';
		if(isset($_POST[$meta_ref]) && $_POST[$meta_ref]) { update_term_meta($term_id, $meta_ref, esc_url_raw($_POST[$meta_ref])); } 
		else { delete_term_meta($term_id, $meta_ref); }

		$meta_ref = 'themeTaxMeta_LandingPageID';
		if(isset($_POST[$meta_ref]) && $_POST[$meta_ref]) { update_term_meta($term_id, $meta_ref, intval($_POST[$meta_ref])); } 
		else { delete_term_meta($term_id, $meta_ref); }
	}

	public function themeAdminTaxMetaFields_CourseTeam($term)
	{
		$term_id = isset($term->term_id) ? $term->term_id : false;
		
		$meta_ref = 'themeTaxMeta_RelatedPeopleIDs';
		$related_ids = get_term_meta($term_id, $meta_ref, true);
		$people = get_posts(array(
			'post_type' => 'people',
			'post_status' => 'publish',
			'posts_per_page' => -1
		));
		if($people && $related_ids)
		{
			$people = Helpers::reKeyArray($people, 'ID');
			$ordered = array();
			foreach($related_ids as $selected_id)
			{
				if (isset($people[$selected_id])) {
					$ordered[] = $people[$selected_id];
					unset($people[$selected_id]); // remove so we don’t duplicate later
				}
			}

			if($people)
			{
				foreach ($people as $person) {
					if (isset($people[$person->ID])) {
						$ordered[] = $person;
					}
				}
			}

			$people = $ordered;
		}
?>
		<tr class="form-field term-group-wrap">
			<th scope="row"><label for="<?php echo $meta_ref; ?>_inp">Associated People<br /><small>Drag/Drop to set preferred order</small></label></th>
			<td>
				<ul class="fc-theme-sortable">
					<?php if($people) { foreach($people as $person) { ?>
						<li><span class="dashicons dashicons-move"></span> <label><input type="hidden" name="<?php echo $meta_ref; ?>[<?php echo esc_attr($person->ID); ?>]" value="<?php echo esc_attr($person->ID); ?>"> <?php echo esc_html($person->post_title); ?></label></li>
					<?php } } else { ?>
						<li>No people currently associated.</li>
					<?php } ?>
				</ul>
				<input type="hidden" name="<?php echo $meta_ref; ?>_save" value="true">
			</td>
		</tr>
<?php
	}

	public function themeAdminTaxMetaFieldsSave_CourseTeam($term_id)
	{ 
		$meta_ref = 'themeTaxMeta_RelatedPeopleIDs';
		if(isset($_POST[$meta_ref.'_save']) && $_POST[$meta_ref.'_save'] == 'true') { 
			if(isset($_POST[$meta_ref]) && $_POST[$meta_ref] && is_array($_POST[$meta_ref])) {
				$related_ids = array_map('intval', $_POST[$meta_ref]);
				update_term_meta($term_id, $meta_ref, $related_ids); 
			} else {
				delete_term_meta($term_id, $meta_ref);
			}
		}
	}

	public function themeAdminTaxMetaFields_CourseSubject($term)
	{
		$term_id = isset($term->term_id) ? $term->term_id : false;
		
		$meta_ref = 'themeTaxMeta_AssociatedCampusIDs';
		$associated_ids = get_term_meta($term_id, $meta_ref, true);
		$campuses = get_posts(array(
			'post_type' => 'campus',
			'post_status' => 'publish',
			'posts_per_page' => -1,
			'orderby' => 'menu_order',
			'order' => 'ASC',
		));
?>
		<tr class="form-field term-group-wrap">
			<th scope="row"><label for="<?php echo $meta_ref; ?>_inp">Associated Campuses<br /></label></th>
			<td>
				<ul>
					<?php if($campuses) { foreach($campuses as $campus) {
						$checked = $associated_ids && is_array($associated_ids) && in_array($campus->ID, $associated_ids) ? 'checked' : null;
					?>
						<li><label><input type="checkbox" name="<?php echo $meta_ref; ?>[<?php echo esc_attr($campus->ID); ?>]" value="<?php echo esc_attr($campus->ID); ?>" <?php echo $checked; ?>> <?php echo esc_html($campus->post_title); ?></label></li>
					<?php } } else { ?>
						<li>No campuses found.</li>
					<?php } ?>
				</ul>
				<input type="hidden" name="<?php echo $meta_ref; ?>_save" value="true">
			</td>
		</tr>
<?php
	}

	public function themeAdminTaxMetaFieldsSave_CourseSubject($term_id)
	{ 
		$meta_ref = 'themeTaxMeta_AssociatedCampusIDs';
		if(isset($_POST[$meta_ref.'_save']) && $_POST[$meta_ref.'_save'] == 'true') { 
			if(isset($_POST[$meta_ref]) && $_POST[$meta_ref] && is_array($_POST[$meta_ref])) {
				$associated_ids = array_map('intval', $_POST[$meta_ref]);
				update_term_meta($term_id, $meta_ref, $associated_ids);
			} else {
				delete_term_meta($term_id, $meta_ref);
			}
		}
	}
	
	public function themeColumns_Event($columns)
	{
		
		$newCols = array(
			'event_date' => __('Event Date'),
		);
		
		$columns = array_slice($columns, 0, 2, true) + $newCols + array_slice($columns, 2, 99, true);
		
		return $columns;
	}
	
	public function themeColumnsOutput_Event($column, $post_id) 
	{
		if($column == 'event_date')
		{
			$date = get_post_meta($post_id, 'themeMeta_Event_Date', true);
			$date = $date ? date('Y-m-d', strtotime($date)) : false;
			
			$end_date = get_post_meta($post_id, 'themeMeta_Event_EndDate', true);
			$end_date = $end_date ? date('Y-m-d', strtotime($end_date)) : false;

			$date_output = array(date('d/m/Y', strtotime($date)));
			if($end_date && strtotime($end_date) > strtotime($date))
			{
				$date_output[] = date('d/m/Y', strtotime($end_date));
			}
			
			echo '<strong>'.implode(' - ', $date_output).'</strong>';
		}
		
		
	}
}