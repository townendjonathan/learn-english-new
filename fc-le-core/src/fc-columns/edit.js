import { __ } from '@wordpress/i18n';
import {
	useBlockProps,
	InspectorControls,
	InnerBlocks,
	withColors,
} from '@wordpress/block-editor';
import { useEffect, useRef } from '@wordpress/element';
import { useSelect } from '@wordpress/data';
import {
	TextControl,
	PanelBody,
	PanelRow,
	RangeControl,
	ButtonGroup,
	Button,
	Panel,
} from '@wordpress/components';
import './editor.scss';
import classnames from 'classnames';

import {
	BlockReference,
	PaddingSettings,
	SelectColours,
	SingleImageOptions,
} from '../../base/fc-components';

function Edit(props) {
	const { attributes, setAttributes, backgroundColor, textColor, clientId } = props;
	const {
		block_reference,
		columns,
		paddingAmmountTop,
		paddingAmmountBottom,
		paddingAmmountLeft,
		paddingAmmountRight,
		alignmentOption,
		justifyDirection,
		preview,
		isSlider,
		columnSpacing,
		maxWidth,
		imageURL,
		imageID,
		rowReverse
	} = attributes;

	// If this block lives inside a text column container or course content, strip padding to avoid double spacing
	const { isNestedInTextContext, isNestedInCourseContent } = useSelect(
		(select) => {
			const editor = select('core/block-editor');
			if (!editor || !clientId) {
				return { isNestedInTextContext: false, isNestedInCourseContent: false };
			}
			const parents = editor.getBlockParents(clientId) || [];
			const isTextContext = parents.some((id) => {
				const name = editor.getBlockName(id);
				return name === 'fc-block/fc-text-columns' || name === 'fc-block/fc-text-inner';
			});
			const isCourseContent = parents.some((id) => editor.getBlockName(id) === 'fc-block/fc-course-content');

			return {
				isNestedInTextContext: isTextContext,
				isNestedInCourseContent: isCourseContent,
			};
		},
		[clientId]
	);

	// Only apply the auto-reset once so users can override afterwards
	const autoResetDoneRef = useRef(false);

	useEffect(() => {
		if ((isNestedInTextContext || isNestedInCourseContent) && !autoResetDoneRef.current) {
			const needsReset =
				paddingAmmountTop !== 'no' ||
				paddingAmmountBottom !== 'no' ||
				paddingAmmountLeft !== 'no' ||
				paddingAmmountRight !== 'no';
			if (needsReset) {
				setAttributes({
					paddingAmmountTop: 'no',
					paddingAmmountBottom: 'no',
					paddingAmmountLeft: 'no',
					paddingAmmountRight: 'no',
				});
			}
			autoResetDoneRef.current = true;
		}
	}, [
		isNestedInTextContext,
		isNestedInCourseContent,
		paddingAmmountTop,
		paddingAmmountBottom,
		paddingAmmountLeft,
		paddingAmmountRight,
		setAttributes,
	]);


	if (preview) {
		if (columns === 1) {
			return <img src={require('./columns-preview-1.jpg')} alt="" />;
		}
		if (columns === 2) {
			return <img src={require('./columns-preview-2.jpg')} alt="" />;
		}
		if (columns === 3) {
			return <img src={require('./columns-preview-3.jpg')} alt="" />;
		}
		if (columns === 4) {
			return <img src={require('./columns-preview-4.jpg')} alt="" />;
		}
	}

	const ALLOWED_BLOCKS = [
		'fc-block/fc-text-inner'
	];
	// Dynamically generate the template based on columns attribute
	const TEMPLATE = Array.from({ length: columns }, () => [
		'fc-block/fc-text-inner', { emptyTemplate: true }, []
	]);

	const colourClasses = classnames(`pg-sec `, {
		[backgroundColor.class]: backgroundColor.class,
		[textColor.class]: textColor.class,
	});

	const pgSecInnerClasses = classnames(`pg-sec-inner has-${columns}-columns ${rowReverse ? 'row-reverse' : ''} columns-spacing-${columnSpacing}`, {
		[`${paddingAmmountTop}-padding-top`]: paddingAmmountTop !== 'default',
		[`${paddingAmmountBottom}-padding-bottom`]:
			!paddingAmmountBottom !== 'default',
		[`${paddingAmmountLeft}-padding-left`]:
			!paddingAmmountLeft !== 'default',
		[`${paddingAmmountRight}-padding-right`]:
			!paddingAmmountRight !== 'default',
		[`align-columns-${alignmentOption}`]: alignmentOption,
		[`justify-columns-${justifyDirection}`]: justifyDirection,
	});

	const onChangeColumns = (newColumns) => {
		setAttributes({ columns: newColumns });
	};

	return (
		<>
			{/* BLOCK EDITABLE CONTAINER*/}
			{/* INSPECTOR SIDE CONTROLS */}
			<InspectorControls>
				<PanelBody title={__('Slider', 'fc-blocks')}>
					<PanelRow>
						<ButtonGroup>
							<Button
								isSecondary
								isPrimary={!isSlider}
								onClick={() => setAttributes({ isSlider: false })}
							>
								{__('No', 'fc-blocks')}
							</Button>
							<Button
								isSecondary
								isPrimary={isSlider}
								onClick={() => setAttributes({ isSlider: true })}
							>
								{__('Yes', 'fc-blocks')}
							</Button>
						</ButtonGroup>
					</PanelRow>
				</PanelBody>
				<PanelBody title={__('Maximum width', 'fc-blocks')}>
					<RangeControl
						label={__('Max Width (px)', 'fc-blocks')}
						value={maxWidth || 1330}
						onChange={(value) => setAttributes({ maxWidth: value })}
						min={600}
						max={2000}
						step={10}
					/>
				</PanelBody>
				<PanelBody title={__('Column Spacing', 'fc-blocks')}>
					<PanelRow>
						<RangeControl
							label={__('Column Spacing (px)', 'fc-blocks')}
							min={10}
							max={100}
							step={1}
							value={columnSpacing || 20}
							onChange={(value) => setAttributes({ columnSpacing: value })}
						/>
					</PanelRow>
				</PanelBody>
				<PanelBody className='fullSide' title={__('Row Reverse', 'fc-blocks')}>
					<PanelRow>
						<ButtonGroup>
							<Button
								isSecondary
								isPrimary={rowReverse === false}
								onClick={() => setAttributes({ rowReverse: false })}
							>
								{__('No', 'fc-blocks')}
							</Button>
							<Button
								isSecondary
								isPrimary={rowReverse === true}
								onClick={() => setAttributes({ rowReverse: true })}
							>
								{__('Yes', 'fc-blocks')}
							</Button>
						</ButtonGroup>
					</PanelRow>
				</PanelBody>
				<PanelBody className="fullSide" title="Horizontal alignment">
					<PanelRow>
						<ButtonGroup>
							<Button
								isSecondary
								isPrimary={justifyDirection === 'none'}
								onClick={() =>
									setAttributes({ justifyDirection: 'none' })
								}
							>
								None
							</Button>
							<Button
								isSecondary
								isPrimary={justifyDirection === 'left'}
								onClick={() =>
									setAttributes({ justifyDirection: 'left' })
								}
							>
								Left
							</Button>
							<Button
								isSecondary
								isPrimary={justifyDirection === 'center'}
								onClick={() =>
									setAttributes({
										justifyDirection: 'center',
									})
								}
							>
								Center
							</Button>
							<Button
								isSecondary
								isPrimary={justifyDirection === 'right'}
								onClick={() =>
									setAttributes({
										justifyDirection: 'right',
									})
								}
							>
								Right
							</Button>
						</ButtonGroup>
					</PanelRow>
				</PanelBody>
				<PanelBody className="fullSide" title="Vertical Alignment">
					<PanelRow>
						<ButtonGroup>
							<Button
								isSecondary
								isPrimary={alignmentOption === 'none'}
								onClick={() =>
									setAttributes({ alignmentOption: 'none' })
								}
							>
								None
							</Button>
							<Button
								isSecondary
								isPrimary={alignmentOption === 'top'}
								onClick={() =>
									setAttributes({ alignmentOption: 'top' })
								}
							>
								Top
							</Button>
							<Button
								isSecondary
								isPrimary={alignmentOption === 'center'}
								onClick={() =>
									setAttributes({
										alignmentOption: 'center',
									})
								}
							>
								Center
							</Button>
							<Button
								isSecondary
								isPrimary={alignmentOption === 'bottom'}
								onClick={() =>
									setAttributes({
										alignmentOption: 'bottom',
									})
								}
							>
								Bottom
							</Button>
						</ButtonGroup>
					</PanelRow>
				</PanelBody>
				<PanelBody>
					<RangeControl
						label="Columns"
						min={1}
						max={4}
						onChange={onChangeColumns}
						value={columns}
					/>
				</PanelBody>
				<SingleImageOptions
					{...props}
					imageURL={imageURL}
					imageID={imageID}
					mobileImage={false}
				/>
				<PaddingSettings 
					leftRightSettings={true}
					{...props} 
				/>
				<BlockReference {...props} />
			</InspectorControls>
			<InspectorControls group="styles">
				<SelectColours {...props} />
			</InspectorControls>
			<div
				{...useBlockProps({
					className: colourClasses,
				})}
				style={{
					'--fc-columns-gap': `${columnSpacing || 20}px`,
					...(imageURL ? { backgroundImage: `url(${imageURL})` } : {})
				}}
			>
				<div className={pgSecInnerClasses} style={maxWidth ? { maxWidth: `${maxWidth}px` } : {}}>
					
					<InnerBlocks
						allowedBlocks={ALLOWED_BLOCKS}
						template={TEMPLATE}
						renderAppender={ InnerBlocks.ButtonBlockAppender }
						orientation='horizontal'
					/>
				</div>
			</div>
		</>
	);
}

export default withColors({
	backgroundColor: 'background-color',
	textColor: 'color',
})(Edit);
