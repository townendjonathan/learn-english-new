import { __ } from '@wordpress/i18n';
import {
	useBlockProps,
	InspectorControls,
} from '@wordpress/block-editor';
import {
	PanelBody,
	PanelRow,
	TextControl
} from '@wordpress/components';

import './editor.scss';

export default function Edit(props) {
	const { attributes, setAttributes } = props;
	const {
		menu_choice
	} = attributes;


	return (
		<>
			<InspectorControls>
				<PanelBody
					title={__('Choose Menu', 'text-box')}
				>
					<PanelRow>
						<TextControl
							class="full-width"
							onChange={(value) =>
								setAttributes({
									menu_choice: value,
								})
							}
							placeholder="e.g. Main Menu"
							value={menu_choice}
							label="Navigation Menu Name"
						/>
					</PanelRow>
				</PanelBody>
			</InspectorControls>

			{/* BLOCK EDITABLE CONTAINER*/}
			<div
				{...useBlockProps({
					
				})}
			>
				<h3>Choose the correct menu to display from the side panel.</h3>
				{menu_choice && (
					<p>Currently displaying <strong>{menu_choice}</strong>.</p>
				)}
				
				
			</div>
		</>
	);
}
