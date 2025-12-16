import {
	useBlockProps,
	InspectorControls,
	InnerBlocks,
	withColors,
} from '@wordpress/block-editor';
import {
	PanelBody,
	PanelRow,
	ButtonGroup,
	Button,
	RangeControl
} from '@wordpress/components';
import classnames from 'classnames';
import {
	SelectColours,
	BulletColour,
} from '../../base/fc-components';
import { useSelect } from '@wordpress/data';
import { useContext } from '@wordpress/block-editor';

import './editor.scss';

const InnerBlocksAllowed = [
	'core/paragraph',
	'core/list',
	'core/heading',
	'core/table',
	'fc-block/fc-background-image',
	'fc-block/fc-video',
	'contact-form-7/contact-form-selector',
	'core/html',
	'core/spacer',
	'core/separator',
	'core/button',
	'core/pullquote',
	'core/quote',
	'core/embed',
	'fc-block/fc-button',
	'fc-block/fc-video'
];

function Edit(props) {
	const { attributes, setAttributes, backgroundColor, textColor, clientId } = props;
	const {
		loadTemplate,
		bulletColor,
		setBlockWidth,
		blockWidth,
		emptyTemplate,
		isSlider
	} = attributes;

	const colourClasses = classnames('pg-sec', {
		[backgroundColor.class]: backgroundColor.class,
		[textColor.class]: textColor.class,
		['has-'+bulletColor+'-bullet-color']: bulletColor, 
	});

	// Detect parent block
	const parentName = useSelect(
		(select) => {
			const parentId = select('core/block-editor').getBlockParents(clientId)[0];
			if (!parentId) return null;
			const parentBlock = select('core/block-editor').getBlock(parentId);
			return parentBlock ? parentBlock.name : null;
		},
		[clientId]
	);

	// Set template type based on parent block
	let templateType = 'default';
	if (parentName === 'fc-block/fc-columns') {
		templateType = 'empty';
		if (emptyTemplate !== true) setAttributes({ emptyTemplate: true });
	}

		const block_template = [
			[
				'core/heading',
				{
					level: 2,
					placeholder: 'Small Header...',
					fontSize: 'min-title',
					textColor: 'gold',
					style: { typography: { fontWeight: '700' } },
					fontFamily: 'title-font'
				},
			],
			[
				'core/heading',
				{
					level: 3,
					fontSize: 'mid-title',
					placeholder: 'Large Header...',
					fontFamily: 'title-font',
					style: { typography: { fontWeight: '600' } }
				},
			],
			['core/paragraph'],
		];

		const theEmptyTemplate = [
			[
				'core/paragraph',{
					placeholder: 'Start writing your content here or use the plus below to add in blocks',
				}
			],
		];

		const sliderTemplate = [
			['fc-block/fc-background-image', {
				placeholder: 'Add your image here', imageSetWidth: 50, borderRadius: 50, imageSpacing: 25, imageURL: 'https://placehold.co/400'
			}],
			['core/heading', {
				placeholder: 'Add your text here', textColor: 'white', level: 3, textAlign: 'center', fontSize: 'standard-text', style: { typography: { fontWeight: '600' } }
			}],
			['core/paragraph', {
				placeholder: 'Add your text here', textColor: 'white', align: 'center', fontSize: 'standard-text'
			}],
			['fc-block/fc-button', {
				buttonStyle: 'solid', buttonText: 'Learn more', buttonURL: '#', columnAlignment: 'center', textColor: 'white', backgroundColor: 'dark-blue'
			}]
		];

		let chosenTemplate = block_template;
		if (templateType === 'empty') {
			chosenTemplate = theEmptyTemplate;
		}


	return (
		<>
			<InspectorControls>

				
				<PanelBody className="fullSide" title="Column width (right column will autosize)">
					<ButtonGroup>
						<Button
							isSecondary
							isPrimary={setBlockWidth === true}
							onClick={() =>
								setAttributes({
									setBlockWidth: true,
								})
							}
						>
							Set Width
						</Button>
						<Button
							isSecondary
							isPrimary={setBlockWidth === false}
							onClick={() =>
								setAttributes({
									setBlockWidth: false,
								})
							}
						>
							Auto Width
						</Button>
					</ButtonGroup>
					{setBlockWidth && (
						<>
							<RangeControl
								label="Column width (%)"
								value={blockWidth}
								onChange={(value) => setAttributes({ blockWidth: value })}
								min={20}
								max={100}
								step={1}
							/>
							<label>You may need to adjust the other column widths in the same row if you need one side bigger than the other</label>
						</>
					)}
				</PanelBody>
				
			</InspectorControls>
			<InspectorControls group="styles">
				<BulletColour {...props} />
			</InspectorControls>

			<div
				{...useBlockProps({
					className: `${colourClasses} ${setBlockWidth ? `has-set-width width-${blockWidth}` : 'no-set-width'} `,
				})}
			>
				<InnerBlocks
					allowedBlocks={InnerBlocksAllowed}
					template={chosenTemplate}
					renderAppender={InnerBlocks.ButtonBlockAppender}
				/>
			</div>
		</>
	);
}

export default withColors({
	backgroundColor: 'background-color',
	textColor: 'color',
	bulletColor: 'background-color'
})(Edit);
