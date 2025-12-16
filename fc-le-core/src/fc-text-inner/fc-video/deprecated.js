import { useBlockProps } from '@wordpress/block-editor';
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
		const { videoCode, videoSource } = attributes;

		let videoSrc = '';
		if (videoCode) {
			if (videoSource === 'youtube') {
				videoSrc = 'https://www.youtube.com/embed/' + videoCode;
			} else {
				videoSrc = 'https://player.vimeo.com/video/' + videoCode;
			}
		}

		return (
			<div {...useBlockProps.save()}>
				<iframe
					className="fc-text-block-video show-video"
					src={videoSrc}
					frameBorder="0"
					allow="autoplay; fullscreen; picture-in-picture"
					allowfullscreen
					loading="lazy"
					title="this is a video"
				></iframe>
			</div>
		);
	},
};

export default [v1];
