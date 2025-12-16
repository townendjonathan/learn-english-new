import { __ } from '@wordpress/i18n';
import {
	useBlockProps,
	InspectorControls,
	withColors,
} from '@wordpress/block-editor';
import classnames from 'classnames';
import {
	PanelBody,
	PanelRow,
	ButtonGroup,
	Button,
	RangeControl,
} from '@wordpress/components';

import './editor.scss';
import {
	VideoSettings, SafeFileUpload, SingleImageOptions
} from '../../../base/fc-components.js';

import { play_button } from '../../../base/images.js';
import { InnerBlocks } from '@wordpress/block-editor';

export default function Edit(props) {
	const { attributes, setAttributes } = props;
	const {
		videoTitle,
		videoCode,
		videoSource,
		localVideoCode,
		localVideoID,
		hideControls,
		imageURL,
		imageID,
		videoWidth,
		ytShort,
		withText,
		randomID,
		preview
	} = attributes;
	if (preview) {
		return <img src={require("./video_preview.jpg")} alt="Preview" />;
	}

	let videoSrc = '';
	if (videoCode) {
		if (videoSource === 'youtube') {
			videoSrc = 'https://www.youtube.com/embed/' + videoCode;
		} else {
			videoSrc = 'https://player.vimeo.com/video/' + videoCode;
		}
	}

	const hasLocalVideo = !!localVideoCode;
	const isYouTube = videoSource === 'youtube' && !!videoCode;
	const isVimeo = videoSource === 'vimeo' && !!videoCode;

	// YouTube thumbnail
	const youtubeThumb = isYouTube
		? `https://img.youtube.com/vi/${videoCode}/hqdefault.jpg`
		: null;

	// Vimeo thumbnail (uses simple oEmbed fetch inside the editor)
	const [vimeoThumb, setVimeoThumb] = wp.element.useState(null);

	if(!randomID || randomID === '') {
		const newID = Math.random().toString(36).substring(2, 9);
		setAttributes({ randomID: newID });
	}

	const setVideoCode = (newCode) => {
		setAttributes({
			localVideoCode: newCode.url,
			localVideoID: newCode.id,
		});
	};

	const TEMPLATE = [
		['core/heading', { level: 3, placeholder: 'Add your video title here', textAlign: 'center', fontSize: 'small-title', style: { typography: { fontWeight: '600' } } }]
	];

	return (
		<>
			<InspectorControls>
				<SingleImageOptions
					{...props}
					imageURL={imageURL}
					imageID={imageID}
					mobileImage={false}
				/>
				<PanelBody title={__('Hide controls', 'fc-le-core')} initialOpen={true}>
					<PanelRow>
						<ButtonGroup>
							<Button
								isPrimary={!hideControls}
								isSecondary={hideControls}
								onClick={() => setAttributes({ hideControls: false })}
							>
								{__('Show Controls', 'fc-le-core')}
							</Button>
							<Button
								isPrimary={hideControls}
								isSecondary={!hideControls}
								onClick={() => setAttributes({ hideControls: true })}
							>
								{__('Hide Controls', 'fc-le-core')}
							</Button>
						</ButtonGroup>
					</PanelRow>
				</PanelBody>
				<PanelBody title={__('Video Width', 'fc-le-core')} initialOpen={true}>
					<PanelRow>
						<RangeControl
							label={__('Video Width (%)', 'fc-le-core')}
							value={videoWidth || 100}
							onChange={(value) => setAttributes({ videoWidth: value })}
							min={10}
							max={100}
							step={1}
						/>
					</PanelRow>
				</PanelBody>
				<PanelBody title={__('Local video', 'fc-le-core')} initialOpen={true}>
					<PanelRow>
						<SafeFileUpload
							fileTypes={[
								'video/mp4',
								'video/quicktime',
								'video/mov',
								'video/x-ms-wmv',
								'video/x-msvideo',
								'video/x-flv',
								'video/webm',
								'video/3gpp',
								'video/3gpp2',
								'video/ogg',
								'video/avi',
								'video/mpeg',
							]}
							url={localVideoCode}
							id={localVideoID}
							setAttributes={setVideoCode}
						/>
					</PanelRow>
				</PanelBody>
				<PanelBody title={__('Add text box below', 'fc-le-core')} initialOpen={false}>
					<PanelRow>
						<ButtonGroup>
							<Button
								isPrimary={withText === false}
								isSecondary={withText !== false}
								onClick={() => setAttributes({ withText: false })}
							>
								{__('No text', 'fc-le-core')}
							</Button>
							<Button
								isPrimary={withText === true}
								isSecondary={withText !== true}
								onClick={() => setAttributes({ withText: true })}
							>
								{__('With text', 'fc-le-core')}
							</Button>
						</ButtonGroup>
					</PanelRow>
				</PanelBody>
				<VideoSettings {...props} />
			</InspectorControls>

			{/* BLOCK EDITABLE CONTAINER*/}
			<div
				{...useBlockProps()}
				style={{ width: videoWidth ? `${videoWidth}%` : '100%' }}
			>
				<div className={`video-container ${ytShort && 'youtube-short'}`}>
					{!videoCode && !localVideoCode && (
						<p>
							Click here and use the settings in the block control to
							add a video
						</p>
					)}
					{localVideoCode &&
						<video controls>
							<source src={localVideoCode} type="video/mp4" />
						</video>
					}
					{/* YouTube placeholder */}
					{!hasLocalVideo && isYouTube && (
						<div className="video-placeholder video-placeholder--youtube">
							{youtubeThumb && (
								<div className="video-placeholder__thumb">
									<img
										src={youtubeThumb}
										alt={videoTitle || 'YouTube video preview'}
									/>
									
								</div>
							)}
						</div>
					)}
					{/* Vimeo placeholder */}
					{!hasLocalVideo && isVimeo && (
						<div className="video-placeholder video-placeholder--vimeo">
							<div className="video-placeholder__thumb">
								{vimeoThumb ? (
									<img
										src={vimeoThumb}
										alt={videoTitle || 'Vimeo video preview'}
									/>
								) : (
									<div className="video-placeholder__loading">
										Loading Vimeo preview…
									</div>
								)}

								
							</div>
						</div>
					)}
				</div>
				{withText && (
					<div className='video-text'>
						<InnerBlocks allowedBlocks={['core/heading', 'core/paragraph']} template={TEMPLATE} />
					</div>
				)}
			</div>
		</>
	);
}
