
import { useBlockProps, InnerBlocks } from '@wordpress/block-editor';
import { BackgroundImageSetter } from '../../../base/fc-components.js';
import { black_speaker, black_speaker_muted, fullscreen_image, black_play, black_pause } from '../../../base/images.js';

function VideoImage({ imageURL }) {
	return imageURL ? (
		<div className='video-image' style={BackgroundImageSetter(imageURL)}></div>
	) : null;
}

function VideoControls({ hideControls }) {
	if (hideControls) return null;
	return (
		<div className="video-controls">
			<button className="play-pause" aria-label="Play/Pause">
				<img className="pause-icon" src={black_pause} alt="" />
				<img className="play-icon" src={black_play} alt="" />
			</button>
			<button className="mute" aria-label="Mute/Unmute">
				<img className="speaker-image" src={black_speaker} alt="" />
				<img className="muted-speaker" src={black_speaker_muted} alt="" />
			</button>
			<button className="full-screen" aria-label="Full Screen">
				<img src={fullscreen_image} alt="" />
			</button>
		</div>
	);
}

function VideoText() {
	return (
		<div className='video-text'>
			<InnerBlocks.Content />
		</div>
	);
}

function renderVideoContainer({
	type,
	videoCode,
	videoTitle,
	localVideoCode,
	imageURL,
	videoWidth,
	ytShort,
	hideControls,
	randomID,
	withText
}) {
	
	const id = randomID + videoCode + '-video-play';
	let videoContent = null;

	if (type === 'local') {
		videoContent = (
			<>
				<video>
					<source src={localVideoCode} type="video/mp4" />
				</video>
			</>
		);
	} else if (type === 'youtube') {
		videoContent = (
			<div className='video-div' data-video-type="youtube" data-video={videoCode} title={videoTitle} id={id}></div>
		);
	} else if (type === 'vimeo') {
		videoContent = (
			<div className="vimeo-video" data-video-code={videoCode} id={id} title={videoTitle}></div>
		);
	}

	return (
		<>
		<div
			className={`video-container${type === 'youtube' && ytShort ? ' youtube-short' : ''}`}
			data-video-type={type !== 'local' ? type : undefined}
		>
			<VideoImage imageURL={imageURL} />
			<button className='play-pause play-button'>
				<span>
					<i className="fa-regular fa-circle-play" aria-hidden="true"></i>
				</span>
			</button>
			{videoContent}
			<VideoControls hideControls={hideControls} />
		</div>
		{
			withText && (
				<VideoText />
			)
		}
		</>
	);
}

export default function save({ attributes }) {
	const {
		videoTitle,
		videoCode,
		videoSource,
		localVideoCode,
		hideControls,
		imageURL,
		videoWidth,
		ytShort,
		withText,
		randomID 
	} = attributes;

	// Determine which video type to render
	let videoType = null;
	if (localVideoCode) {
		videoType = 'local';
	} else if ((localVideoCode !== 'undefined' || localVideoCode === '') && videoSource === 'youtube' && videoCode) {
		videoType = 'youtube';
	} else if ((localVideoCode !== 'undefined' || localVideoCode === '') && videoSource === 'vimeo' && videoCode) {
		videoType = 'vimeo';
	}

	const widthStyle = { width: videoWidth ? `${videoWidth}%` : '100%' };

	return (
		<div {...useBlockProps.save()} style={widthStyle}>
			{videoType && renderVideoContainer({
				type: videoType,
				videoCode,
				videoTitle,
				localVideoCode,
				imageURL,
				ytShort,
				hideControls,
				withText,
				randomID
			})}
		</div>
	);
}
