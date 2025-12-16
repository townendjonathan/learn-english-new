import { useBlockProps } from '@wordpress/block-editor';
import { cleanSlug } from '../../../base/fc-global';
import blockData from './block.json';

const v1 = {
	supports: {
		html: false,
		color: {
			text: false,
			background: false,
			gradients: false,
		},
	},
	attributes: {
		...blockData.attributes,
	},
	save: ({ attributes }) => {
		const {
			imageURL,
			imageAlt,
			imageHeight,
			imageWidth,
			imageHeightSet,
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
			imageSetWidth,
			imageSide,
			bottomSpacing,
			imageLabel,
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

		return (
			<div
				id={block_reference_id}
				data-block-reference={block_reference}
				{...useBlockProps.save()}
			>

				{foregroundImage === true && (
					<>
						<img
							className={`fg-img ${mobile_image_set !== null ? 'desktop-image' : ''} width-${imageSetWidth} ${imageSide}-image ${bottomSpacing}`}
							src={image_set}
							alt={imageAlt}
							width={imageWidth}
							height={imageHeight}
						/>
						<img
							className="fg-img mobile-image"
							src={mobile_image_set}
							alt={mobileImageAlt}
							width={mobileImageWidth}
							height={mobileImageHeight}
						/>
						{buttonLink && newTab ?
							<a href={buttonLink} className="full-link" title={linkLabel} target="_blank" rel="noreferrer noopener">{linkLabel}</a>
							:
							<>
								{buttonLink &&
									<a href={buttonLink} className="full-link" title={linkLabel}>{linkLabel}</a>
								}
							</>
						}
					</>
				)}
				{foregroundImage === false && (
					<div className={`bg-img ${imageHeightSet}-image width-${imageSetWidth} ${imageSide}-image ${bottomSpacing}`} style={divStyle(image_set)}>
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
							<a href={buttonLink} className="full-link" title={linkLabel} target="_blank" rel="noreferrer noopener">{linkLabel}</a>
							:
							<>
								{buttonLink &&
									<a href={buttonLink} className="full-link" title={linkLabel}>{linkLabel}</a>
								}
							</>
						}

					</div>
				)}
			</div>
		);
	},
};

export default [v1];
