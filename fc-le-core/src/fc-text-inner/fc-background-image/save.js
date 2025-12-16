import { useBlockProps } from '@wordpress/block-editor';
import { cleanSlug } from '../../../base/fc-global';

export default function save({ attributes }) {
	const {
		boxShadow,
		imageURL,
		imageID,
		imageAlt,
		imageHeight,
		imageWidth,
		imageHeightSet,
		imageSrcSet,
		mobileImageURL,
		mobileImageAlt,
		mobileImageHeight,
		mobileImageWidth,
		hideAltText,
		fontWeight,
		foregroundImage,
		newTab,
		buttonLink,
		linkLabel,
		linkDescription,
		imageSetWidth,
		imageSide,
		bottomSpacing,
		imageLabel,
		imageSpacing,
		setMaxHeight,
		maxImageHeight,
		borderRadius,
		block_reference
	} = attributes;

	const divStyle = (src) => ({
		backgroundImage: 'url(' + src + ')',
	});

	let image_set;
	if (imageURL) {
		image_set = imageURL;
	} else {
		image_set = require('./default_image.jpg');
	}

	let mobile_image_set = null;
	if (mobileImageURL) {
		mobile_image_set = mobileImageURL;
	}

	const block_reference_id = block_reference
		? cleanSlug(block_reference)
		: false;

	let link_title = linkDescription ? linkDescription : linkLabel;

	return (
		<div 
			id={block_reference_id}
			data-block-reference={block_reference}
			{...useBlockProps.save({
				className: `width-${imageSetWidth} ${foregroundImage === true ? 'foreground-image' : 'background-image'} ${imageSpacing === 'with-spacing' ? 'with-spacing' : ''}`,
			})}
		>
			
			{foregroundImage === true && (
				<div className={`foreground-surround`}>
				   <img
					   className={`fg-img ${mobile_image_set !== null ? 'desktop-image' : ''} ${imageSide}-image`}
					   src={image_set}
					   alt={imageAlt}
					   width={imageWidth}
					   height={imageHeight}
					   srcSet={imageSrcSet}
				   style={{
					   maxHeight: setMaxHeight ? `${maxImageHeight}px` : 'none',
					   width: setMaxHeight ? `auto` : '100%',
					   margin: setMaxHeight ? `0 auto` : 'auto',
					   borderRadius: borderRadius ? `${borderRadius}%` : '0%',
					   marginBottom: imageSpacing ? `${imageSpacing}px` : '0px',
					   boxShadow: boxShadow || 'none'
				   }}
				   />
					{buttonLink && newTab ?
						<a href={buttonLink} className="full-link" title={link_title} target="_blank" rel="noreferrer noopener">{linkLabel}</a>
						:
						<>
							{buttonLink &&
							<a href={buttonLink} className="full-link" title={link_title}>{linkLabel}</a>
							}
						</>
					}
				</div>
			)}
			{foregroundImage === false && (
			   <div className={`bg-img ${imageHeightSet}-image width-${imageSetWidth} ${imageSide}-image`}
				   style={{
					   ...divStyle(image_set),
					   maxHeight: setMaxHeight ? `${maxImageHeight}px` : 'none',
					   borderRadius: borderRadius ? `${borderRadius}%` : '0%',
					   marginBottom: imageSpacing ? `${imageSpacing}px` : '0px',
					   boxShadow: boxShadow || 'none'
				   }}>
					{imageAlt && hideAltText === false && (
						<div className={`desciptive-text font-${fontWeight}`}>
							<span>{imageAlt}</span>
						</div>
					)}
					{imageLabel &&
						<div className={`desciptive-text`}>
							<span>{imageLabel}</span>
						</div>
					}
					{buttonLink && newTab ?
						<a href={buttonLink} className="full-link" title={link_title} target="_blank" rel="noreferrer noopener">{linkLabel}</a>
						:
						<>
							{buttonLink &&
							<a href={buttonLink} className="full-link" title={link_title}>{linkLabel}</a>
							}
						</>
					}
					
				</div>
			)}
		</div>
	);
}
