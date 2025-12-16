import React from 'react';
import {
	ButtonGroup,
	Button,
	PanelBody,
	PanelRow,
	SelectControl,
	TextControl,
} from '@wordpress/components';

export default class VideoSettings extends React.Component {
	render() {

		const { attributes, setAttributes } = this.props;
		const { videoTitle, videoCode, videoSource, ytShort } = attributes;

		return (
			<PanelBody className="fullSide" title="Background Video Settings">
				<PanelRow>
					<TextControl
						class="full-width"
						onChange={(value) => setAttributes({ videoCode: value })}
						placeholder="e.g. ScMzIvxBSi4"
						value={videoCode}
						label="Video Embed Code"
					/>
				</PanelRow>
				<PanelRow className="full-width">
					<SelectControl
						className="fullWidth"
						options={[{ label: 'YouTube', value: 'youtube' }, { label: 'Vimeo', value: 'vimeo' }]}
						onChange={(value) => setAttributes({ videoSource: value })}
						value={videoSource}
						label="Video Embed Source"
					/>
				</PanelRow>
				<PanelRow>
					<TextControl
						class="fullLengthInput"
						onChange={(value) => setAttributes({ videoTitle: value })}
						placeholder="e.g. Video Title"
						value={videoTitle}
						label="Video Title"
					/>
				</PanelRow>
				{videoSource === 'youtube' &&
				<PanelRow>
					<ButtonGroup>
						<Button
							isPrimary={ytShort === true}
							isSecondary={ytShort !== true}
							onClick={() => setAttributes({ ytShort: true })}
						>
							YouTube Short
						</Button>
						<Button
							isPrimary={ytShort === false}
							isSecondary={ytShort !== false}
							onClick={() => setAttributes({ ytShort: false })}
						>
							Regular Video
						</Button>
					</ButtonGroup>
				</PanelRow>
				}
			</PanelBody>
		);
	}
}