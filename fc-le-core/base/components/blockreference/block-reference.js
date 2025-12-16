import React from 'react';
import {
	PanelBody,
	PanelRow,
	TextControl,
} from '@wordpress/components';


export default class BlockReference extends React.Component {
	render() {

		const { attributes, setAttributes } = this.props;
		const { block_reference } = attributes;

		return (

			<PanelBody className="full-width" title="Block Link References" initialOpen={false}>
				<PanelRow>
					<TextControl
						className="full-width"
						onChange={(value) =>
							setAttributes({ block_reference: value })
						}
						placeholder="e.g. Who We Are"
						value={block_reference}
					/>
				</PanelRow>
			</PanelBody>
		);
	}
}