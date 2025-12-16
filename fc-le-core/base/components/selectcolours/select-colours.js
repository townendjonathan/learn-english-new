import React from 'react';
import { __ } from '@wordpress/i18n';
import {
	PanelColorSettings,
	ContrastChecker
} from '@wordpress/block-editor';
import { textColours, backgroundColours } from '../../settingsValues';

export default class SelectColours extends React.Component {


	render() {

		const { textColorOnly, backgroundColorOnly, setBackgroundColor, setTextColor, textColor, backgroundColor } = this.props;

		return (
			<>
				{!textColorOnly && !backgroundColorOnly &&
					<PanelColorSettings
						title={__('Text Colour & Background Colour Settings')}
						colorSettings={[
							{
								value: backgroundColor?.color,
								onChange: setBackgroundColor,
								label: __('Background Color'),
								colors: backgroundColours
							},
							{
								value: textColor?.color,
								onChange: setTextColor,
								label: __('Text Color'),
								colors: textColours
							},
						]}>
						<ContrastChecker
							isLargeText="false"
							textColor={textColor?.color}
							backgroundColor={backgroundColor?.color}
						/>
					</PanelColorSettings>
				}
				{textColorOnly &&
					<PanelColorSettings
						title={__('Text Colour Settings')}
						colorSettings={[
							{
								value: textColor?.color,
								onChange: setTextColor,
								label: __('Text Color'),
								colors: textColours
							}
						]}
					>
					</PanelColorSettings>
				}
				{backgroundColorOnly &&
					<PanelColorSettings
						title={__('Background Colour Settings')}
						colorSettings={[
							{
								value: backgroundColor.color,
								onChange: setBackgroundColor,
								label: __('Background Color'),
								colors: backgroundColours
							}
						]}
					/>
				}
			</>
		);
	}
}