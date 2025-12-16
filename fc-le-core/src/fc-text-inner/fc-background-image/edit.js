/* eslint-disable react-hooks/rules-of-hooks */
import { useSelect } from '@wordpress/data';
import { __ } from '@wordpress/i18n';
import { 
	useBlockProps, 
	InspectorControls, 
	BlockControls,
	BlockAlignmentToolbar
} from '@wordpress/block-editor';
import {
	PanelBody,
	PanelRow,
	ButtonGroup,
	Button,
	RangeControl,
	TextControl,
	ToggleControl
} from '@wordpress/components';
import './editor.scss';
import {
	BlockReference,
	SingleImageOptions,
	ButtonOptions,
	BackgroundImageSetter,
} from '../../../base/fc-components';


export default function Edit(props) {
const { attributes, setAttributes } = props;
const {
	linkLabel,
	buttonLink,
	imageURL,
	imageAlt,
	imageID,
	imageWidth,
	imageHeight,
	imageHeightSet,
	mobileImageURL,
	mobileImageID,
	mobilemageAlt,
	boxShadow,
	foregroundImage,
	imageSetWidth,
	imageSide,
	preview,
	bottomSpacing,
	imageLabel,
	imageSpacing,
	setMaxHeight,
	maxImageHeight,
	imageSrcSet,
	borderRadius
} = attributes;

if (preview) {
  return <img src="https://placehold.co/600x400" alt="Preview" />;
}
// Box shadow presets
const boxShadowOptions = [
  { label: 'None', value: '' },
  { label: 'Small', value: '0 2px 8px rgba(0,0,0,0.12)' },
  { label: 'Medium', value: '0 4px 16px rgba(0,0,0,0.16)' },
	{ label: 'Large', value: '10px 10px 30px -4px hsla(0,0%,63%,.51)' }
];

	const fcPreviewImgLink = require('./default_image.jpg');
	if (preview) {
		return <img src={fcPreviewImgLink} alt="" />;
	}


	let image_set = '';
	if (imageURL) { console.log(imageURL);
		image_set = imageURL;
	} else {
		image_set = require('./default_image.jpg');
	}

	const onChangeImageWidth = (newWidth) => {
		setAttributes({ imageSetWidth: newWidth });
	};

	const media_object = useSelect((select) => {
		//console wp.data.select('core').getEntityRecords('postType','post') to see options!!! try it twice first time returns null
		return select('core').getEntityRecord('postType', 'attachment', imageID);
		// console.log(wp.data.select('core').getEntityRecords('taxonomy', 'testimonial_groups'))
	});
	if(media_object) {
		setAttributes({ imageAlt: media_object.alt_text });
	}

	const mobile_media_object = useSelect((select) => {
		//console wp.data.select('core').getEntityRecords('postType','post') to see options!!! try it twice first time returns null
		return select('core').getEntityRecord('postType', 'attachment', mobileImageID);
		// console.log(wp.data.select('core').getEntityRecords('taxonomy', 'testimonial_groups'))
	});
	if(mobile_media_object) {
		setAttributes({ mobilemageAlt: mobile_media_object.alt_text });
	}

	return (
		<>
			<InspectorControls>
				<SingleImageOptions
					{...props}
					imageURL={imageURL}
					imageID={imageID}
					mobileImageURL={mobileImageURL}
					mobileImageID={mobileImageID}
					imageSrcSet={imageSrcSet}
				/>
		<PanelBody title="Box Shadow" initialOpen={false}>
		  <ButtonGroup>
			{boxShadowOptions.map((opt) => (
			  <Button
				key={opt.value}
				isPrimary={boxShadow === opt.value}
				isSecondary={boxShadow !== opt.value}
				onClick={() => setAttributes({ boxShadow: opt.value })}
			  >
				{opt.label}
			  </Button>
			))}
		  </ButtonGroup>
		</PanelBody>
				<PanelBody title="Foreground / Background Image" initialOpen={false}>
					<PanelRow>
						<ButtonGroup>
							<Button
								isSecondary
								isPrimary={foregroundImage === true}
								onClick={() =>
									setAttributes({ foregroundImage: true })
								}
							>
								Foreground
							</Button>
							<Button
								isSecondary
								isPrimary={foregroundImage === false}
								onClick={() =>
									setAttributes({ foregroundImage: false })
								}
							>
								Background
							</Button>
						</ButtonGroup>
					</PanelRow>
				</PanelBody>
				<PanelBody title="Border Radius" initialOpen={false}>
					<RangeControl
						label={__('Border Radius (%)')}
						min={0}
						max={50}
						value={borderRadius || 0}
						onChange={(value) => setAttributes({ borderRadius: value })}
					/>
				</PanelBody>
				<PanelBody title="Max Image Height" initialOpen={false}>
					<PanelRow className='full-width-range'>
						<ButtonGroup>
							<Button
								isSecondary
								isPrimary={setMaxHeight === false}
								onClick={() => setAttributes({ setMaxHeight: false })}
							>
								{__('No', 'fc-le-core')}
							</Button>
							<Button
								isSecondary
								isPrimary={setMaxHeight === true}
								onClick={() => setAttributes({ setMaxHeight: true })}
							>
								{__('Yes', 'fc-le-core')}
							</Button>
						</ButtonGroup>
					</PanelRow>
					{setMaxHeight == true &&
					<PanelRow className='full-width-range'>
						<RangeControl
							label={__('Image height (px)')}
							min={50}
							max={1000}
							onChange={(value) => setAttributes({ maxImageHeight: value })}
							value={maxImageHeight || 300}
						/>
					</PanelRow>
					}
				</PanelBody>
				<PanelBody title="Image Width" initialOpen={false}>
					<span>Image width</span>
					<RangeControl
						label={__('Image width (%)')}
						min={5}
						max={100}
						onChange={onChangeImageWidth}
						value={imageSetWidth}
					/>
				</PanelBody>
				{foregroundImage === false && (
					<>
						<PanelBody title="Image Height" initialOpen={false}>
							<PanelRow>
								<ButtonGroup>
									<Button
										isSecondary
										isPrimary={imageHeightSet === 'super-short'}
										onClick={() =>
											setAttributes({
												imageHeightSet: 'super-short',
											})
										}
									>
										Mini
									</Button>
									<Button
										isSecondary
										isPrimary={imageHeightSet === 'short'}
										onClick={() =>
											setAttributes({
												imageHeightSet: 'short',
											})
										}
									>
										Short
									</Button>
									<Button
										isSecondary
										isPrimary={imageHeightSet === 'regular'}
										onClick={() =>
											setAttributes({
												imageHeightSet: 'regular',
											})
										}
									>
										Normal
									</Button>
									<Button
										isSecondary
										isPrimary={imageHeightSet === 'tall'}
										onClick={() =>
											setAttributes({
												imageHeightSet: 'tall',
											})
										}
									>
										Tall
									</Button>
									<Button
										isSecondary
										isPrimary={imageHeightSet === 'hundred-percent'}
										onClick={() =>
											setAttributes({
												imageHeightSet: 'hundred-percent',
											})
										}
									>
										100%
									</Button>
								</ButtonGroup>
							</PanelRow>
						</PanelBody>
					</>
				)}
				{foregroundImage === true && (
					<PanelBody title="Image Bottom Spacing">
						<RangeControl
							label={__('Bottom Spacing (px)')}
							min={0}
							max={100}
							value={imageSpacing || 0}
							onChange={(value) => setAttributes({ imageSpacing: value })}
						/>
					</PanelBody>
				)}
				<PanelBody title="Image Label" initialOpen={false}>
					<TextControl
							label="Image Label"
							value={imageLabel}
							onChange={(nextLabel) => {
								setAttributes({ imageLabel: nextLabel });
						}}
					/>
				</PanelBody>
				<ButtonOptions {...props} />
				<BlockReference {...props} />
			</InspectorControls>
			<BlockControls>
				{imageSetWidth < 100 && (
					<BlockAlignmentToolbar
						value={attributes.imageSide}
						onChange={(nextAlign) => {
							setAttributes({ imageSide: nextAlign });
						}}
					/>
				)}
			</BlockControls>
					
			<div {...useBlockProps({
				className: `width-${imageSetWidth} ${foregroundImage === true ? 'foreground-image' : 'background-image'} ${imageSpacing === 'with-spacing' ? 'with-spacing' : ''}`,
			})}>
				<>
					{foregroundImage === true && (
						<div className="foreground-surround">
							<img
								className={`fg-img ${imageSide}-image ${bottomSpacing}`}
								src={image_set}
								alt={imageAlt}
								width={imageWidth}
								height={imageHeight}
								style={{
									maxHeight: setMaxHeight ? `${maxImageHeight}px` : 'none',
									width: setMaxHeight ? `auto` : '100%',
									margin: setMaxHeight ? `0 auto` : 'auto',
									borderRadius: borderRadius ? `${borderRadius}%` : '0%',
									marginBottom: imageSpacing ? `${imageSpacing}px` : '0px',
									boxShadow: boxShadow || 'none',
								}}
							/>
							{imageLabel &&
								<div className={`desciptive-text`}>
									<span>{imageLabel}</span>
								</div>
							}
						</div>
					)}
					{foregroundImage === false && (
						<div className={`bg-img ${imageHeightSet}-image width-${imageSetWidth} ${imageSide}-image  ${bottomSpacing}`}
							style={{
								...BackgroundImageSetter(image_set),
								maxHeight: setMaxHeight ? `${maxImageHeight}px` : 'none',
								maxWidth: '100%',
								borderRadius: borderRadius ? `${borderRadius}%` : '0%',
								marginBottom: imageSpacing ? `${imageSpacing}px` : '0px',
								boxShadow: boxShadow || 'none',
							}}>
							{imageLabel &&
								<div className={`desciptive-text`}>
									<span>{imageLabel}</span>
								</div>
							}
						</div>
					)}
				</>
			</div>
		</>
	);
}
