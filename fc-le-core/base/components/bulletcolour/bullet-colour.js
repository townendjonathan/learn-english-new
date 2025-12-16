import React from 'react';
import { __ } from '@wordpress/i18n';
import {
	PanelColorSettings,
} from '@wordpress/block-editor';
import { textColours } from '../../settingsValues';

export default class BulletColour extends React.Component {


	render() {

		const { bulletColor, setBulletColor } = this.props;

		return (
			<>
				<PanelColorSettings
					title={__('Bullet point colours')}
					colorSettings={[
						{
							value: bulletColor.color,
							onChange: setBulletColor,
							label: __('Bullet colours'),
							colors: textColours
						}
					]}>
				</PanelColorSettings>
			</>
		);
	}
}