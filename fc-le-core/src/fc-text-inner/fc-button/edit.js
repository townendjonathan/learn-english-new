import {
	useBlockProps,
	InspectorControls,
	InnerBlocks,
	RichText
} from '@wordpress/block-editor';
import {
	PanelBody, 
	RangeControl,
	PanelRow,
	ButtonGroup,
	Button,
	ToggleControl
} from '@wordpress/components';

import { ButtonOptions, SelectColours } from '../../../base/fc-components';

import './editor.scss';

export default function Edit(props) {

	const { attributes, setAttributes } = props;
	const {
		columnAlignment,
		preview
	} = attributes;

	if (preview) {
		return <img src="https://placehold.co/600x400" alt="Preview" />;
	}

	const ALLOWED_BLOCKS = [
		'fc-block/fc-button-inner'
	];
	const TEMPLATE = [
		['fc-block/fc-button-inner', {}, []] // The third argument is the template for the child block's InnerBlocks
	]

	return (
		<>
			{/* INSPECTOR SIDE CONTROLS */}
			<InspectorControls>
				<PanelBody
					className="fullSide"
					title="Column horizontal alignment"
				>
					<PanelRow>
						<ButtonGroup>
							<Button
								isSecondary
								isPrimary={columnAlignment === 'left'}
								onClick={() =>
									setAttributes({ columnAlignment: 'left' })
								}
							>
								Left
							</Button>
							<Button
								isSecondary
								isPrimary={columnAlignment === 'center'}
								onClick={() =>
									setAttributes({
										columnAlignment: 'center',
									})
								}
							>
								Center
							</Button>
							<Button
								isSecondary
								isPrimary={columnAlignment === 'right'}
								onClick={() =>
									setAttributes({
										columnAlignment: 'right',
									})
								}
							>
								Right
							</Button>
						</ButtonGroup>
					</PanelRow>
				</PanelBody>
			</InspectorControls>

			{/* BLOCK EDITABLE CONTAINER*/}
			<div {...useBlockProps({
				className: `${ columnAlignment? `align-${columnAlignment}` : ''}`
			})}>
				<InnerBlocks
					allowedBlocks={ALLOWED_BLOCKS}
					template={TEMPLATE}
					renderAppender={InnerBlocks.ButtonBlockAppender}
					orientation='horizontal'
				/>
			</div>
		</>
	);
}


