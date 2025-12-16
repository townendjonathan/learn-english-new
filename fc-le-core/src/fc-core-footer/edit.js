import {
	useBlockProps,
	InspectorControls,
	InnerBlocks,
} from '@wordpress/block-editor';

import './editor.scss';
import { SingleImageOptions } from '../../base/fc-components';

export default function Edit(props) {

	const { attributes } = props;
	const {
		imageURL,
		imageID,
		mobileImageURL,
		mobileImageID,
		preview
	} = attributes;

	// Preview image logic
	if (preview) {
		return (
			<div {...useBlockProps()}>
				<img src="https://placehold.co/600x400" alt="Preview" />
			</div>
		);
	}

	return (
		<>
			<InspectorControls group="styles">
				<SingleImageOptions
					{...props}
					imageURL={imageURL}
					imageID={imageID}
					mobileImageURL={mobileImageURL}
					mobileImageID={mobileImageID}
				/>
			</InspectorControls>

			<div {...useBlockProps()}>
				<div className="footer-inner pg-sec-inner">
                    
				</div>
			</div>
		</>
	);
}
