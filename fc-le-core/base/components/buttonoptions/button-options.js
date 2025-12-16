import React from 'react';
import { __ } from '@wordpress/i18n';
import {
	PanelBody,
	PanelRow,
	TextControl,
	ToggleControl,
} from '@wordpress/components';

import {
	URLInput,
} from '@wordpress/block-editor';

export default class ButtonOptions extends React.Component {


	render() {

		const { attributes, setAttributes } = this.props;
		const { showLinkSide, buttonLink, linkLabel, linkDescription, linkSide, newTab, noLabel } = attributes;

		return (
			<>
				<PanelBody
					title={__('Link Settings')}
					className="full-width"
					initialOpen={false}
				>
					<PanelRow>
						<URLInput
							label={__('Link URL')}
							value={buttonLink}
							onChange={(newButtonLink) => {
								setAttributes({ buttonLink: newButtonLink === undefined ? '' : newButtonLink });
							}}
							help={__('Add your link')}
						/>
					</PanelRow>
					{noLabel !== true &&
					<>
					<PanelRow>
						<TextControl
							label={__('Link title')}
							value={linkLabel}
							onChange={(newLinkLabel) => {
								setAttributes({ linkLabel: newLinkLabel === undefined ? '' : newLinkLabel });
							}}
							className="full-width"
						/>
					</PanelRow>
					
					<PanelRow>
						<TextControl
							label={__('Link description')}
							value={linkDescription}
							onChange={(newLinkDescription) => {
								setAttributes({ linkDescription: newLinkDescription === undefined ? '' : newLinkDescription });
							}}
							help={__('Required for accessibility compliance')}
							className="full-width"
						/>
					</PanelRow>
					</>
					}
					<PanelRow>
						<ToggleControl
							label="Open in new tab."
							help={
								newTab
									? 'Same tab'
									: 'New tab'
							}
							checked={newTab}
							onChange={() => {
								setAttributes({ newTab: !newTab });
							}}
						/>
					</PanelRow>
					{showLinkSide === true &&
						<PanelRow>
							<fieldset>
								<ToggleControl
									label="Link on left or right?"
									help={
										linkSide
											? 'Left'
											: 'Right'
									}
									checked={linkSide}
									onChange={() => {
										setAttributes({ linkSide: !linkSide });
									}}
								/>
							</fieldset>
						</PanelRow>
					}
				</PanelBody>
			</>
		);
	};
} 