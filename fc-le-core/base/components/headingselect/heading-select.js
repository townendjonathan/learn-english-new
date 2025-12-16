import React from 'react';
import {
	PanelBody,
	PanelRow,
	SelectControl
} from '@wordpress/components';

import { hTags } from '../../settingsValues';

export default class HeadingSelect extends React.Component {

	render() {

		const { attributes, setAttributes } = this.props;
		const { headingSelect } = attributes;


		return (
			<>
				<PanelBody title="Select heading" >
					<PanelRow>
						<SelectControl
							label="Select heading"
							value={headingSelect}
							options={hTags}
							onChange={(value) => setAttributes({ headingSelect: value})}
						/>
					</PanelRow>
				</PanelBody>
			</>
		);
	};
}