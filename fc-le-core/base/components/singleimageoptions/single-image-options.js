import {
	PanelBody,
	PanelRow,
	Button,
} from '@wordpress/components';

import {
	MediaUpload,
	MediaUploadCheck,
} from '@wordpress/block-editor';

export default function SingleImageOptions({ setAttributes, imageURL, imageID, imageAlt, imageSrcSet, imageWidth, imageHeight, mobileImageURL, mobileImageID, mobileImageAlt, mobileImageWidth, mobileImageHeight, mobileImage, setMedia, removeMedia, imageTitle, mobileImageTitle }) {

	const setDefaultMedia = (image) => {
		setAttributes({
			imageURL: image.url,
			imageID: image.id,
			imageAlt: image.alt,
			imageWidth: image.width,
			imageHeight: image.height,
			imageSrcSet: image.sizes
				? Object.values(image.sizes)
					.map(size => `${size.url.replace(/^http:\/\//i, 'https://')} ${size.width}w`)
					.join(', ')
				: ''
		});
	};
	const removeDefaultMedia = () => {
		setAttributes({
			imageURL: null,
			imageID: null,
			imageAlt: null,
			imageWidth: null,
			imageHeight: null
		});
	};

	return (
		<>
			<PanelBody title={imageTitle ? imageTitle : 'Image'} className="full-width">
				<PanelRow className='flexbox flex-wrap'>
					<MediaUpload
						onSelect={typeof setMedia !== 'undefined' ? setMedia : setDefaultMedia}
						allowedTypes="image"
						value={imageID}
						render={({ open }) => (
							<Button className={imageID ? 'image-button' : 'button button-large'} onClick={open}>
								{!imageID ? 'Upload Image' : <div><img src={imageURL} alt={imageAlt} /></div>}
							</Button>
						)}
					/>
				</PanelRow>
				{imageURL &&
					<PanelRow >
						<MediaUploadCheck>
							<Button onClick={typeof removeMedia !== 'undefined' ? removeMedia : removeDefaultMedia} isLink isDestructive>
								Remove Image
							</Button>
						</MediaUploadCheck>
					</PanelRow>
				}
				{/* <PanelRow>
					<TextControl
						class="full-width"
						onChange={(value) => setAttributes({ image_text: value })}
						placeholder="Image title"
						value={image_text}
						label="Image title"
					/>
				</PanelRow> */}
				{/* <PanelRow>
					<TextControl
						class="full-width"
						onChange={(value) => setAttributes({ credit_text: value })}
						placeholder="e.g. Steve Jobs"
						value={credit_text}
						label="Credit for image"
					/>
				</PanelRow> */}
			</PanelBody>
			{mobileImage !== false &&
				<PanelBody title={mobileImageTitle ? mobileImageTitle : 'Mobile image'}>
					<PanelRow className='flexbox flex-wrap'>
						<MediaUpload
							onSelect={(media) => setAttributes({ mobileImageURL: media.url, mobileImageID: media.id, mobileImageAlt: media.alt, mobileImageWidth: media.width, mobileImageHeight: media.height })}
							allowedTypes="image"
							value={mobileImageID}
							render={({ open }) => (
								<Button className={mobileImageID ? 'image-button' : 'button button-large'} onClick={open}>
									{!mobileImageID ? 'Upload Image' : <div className='fullWidth'><img src={mobileImageURL} alt={mobileImageAlt} width={mobileImageWidth} height={mobileImageHeight} /></div>}
								</Button>
							)}
						/>
					</PanelRow>
					{!!mobileImageID &&
						<PanelRow>
							<MediaUploadCheck>
								<Button onClick={() => setAttributes({ mobileImageURL: undefined, mobileImageID: undefined, mobileImageAlt: undefined, mobileImageWidth: undefined, mobileImageHeight: undefined })} isLink isDestructive>
									Remove Image
								</Button>
							</MediaUploadCheck>
						</PanelRow>
					}
				</PanelBody>
			}
		</>
	);
}
