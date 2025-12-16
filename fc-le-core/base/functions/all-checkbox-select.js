import $ from 'jquery';

export default function __checkboxSelectAll() {
	const $select_all_button = $('.select-all');
	if($select_all_button.length > 0) {
		$select_all_button.off('click');
		$select_all_button.on('click', function(e){
			e.preventDefault();
			
			const $this = $(this);
			const checkbox_target_class = $this.attr('data-target');
			if(typeof checkbox_target_class !== 'undefined' && checkbox_target_class !== '') {
				const $checkboxes = $('.'+checkbox_target_class); 
				if($checkboxes.length > 0) {
					$checkboxes.each(function(){
						$(this).target.click();
					});
				}
			}
		});
	}
}