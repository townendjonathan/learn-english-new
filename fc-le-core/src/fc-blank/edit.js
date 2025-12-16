import {
	useBlockProps,
	InnerBlocks,
	withColors,
	BlockControls,
	AlignmentControl,
	InspectorControls,
} from '@wordpress/block-editor';
import {
	PanelBody,
	PanelRow,
	ButtonGroup,
	Button,
	RangeControl
} from '@wordpress/components';
import classnames from 'classnames';
import './editor.scss';

import {
	BlockReference,
	PaddingSettings,
	SelectColours 
} from '../../base/fc-components';

export default function Edit(props) {
	const { attributes, setAttributes, backgroundColor, textColor } = props;
	const {
		
	} = attributes;

	return (
		<div
			{...useBlockProps()}
		>
			<InspectorControls>
				
			</InspectorControls>
			<InspectorControls group="styles">
				<SelectColours {...props} />
			</InspectorControls>

			<div className="pg-sec-inner">
				
			</div>
		</div>
	);
}
