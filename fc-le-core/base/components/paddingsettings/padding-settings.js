import React from 'react';
import { __ } from '@wordpress/i18n';
import {
	PanelBody,
	PanelRow,
	ButtonGroup,
	Button,
	SelectControl,
} from '@wordpress/components';
import { paddingAmms } from '../../settingsValues';


export default class PaddingSettings extends React.Component {

	render() {

		const { attributes, setAttributes, leftRightSettings } = this.props;
		const { paddingAmmountTop, paddingAmmountBottom, paddingAmmountLeft, paddingAmmountRight } = attributes;


		const onValueChangeTop = (value) => {
			setAttributes({
				paddingAmmountTop: value
			});
		};
		const onValueChangeBottom = (value) => {
			setAttributes({
				paddingAmmountBottom: value
			});
		};
		const onValueChangeLeft = (value) => {
			setAttributes({
				paddingAmmountLeft: value
			});
		};
		const onValueChangeRight = (value) => {
			setAttributes({
				paddingAmmountRight: value
			});
		};


		return (

			<PanelBody title={__('Spacing settings', 'text-box')} initialOpen={false}>
				<PanelRow className='full-width no-flex'>
					<span style={{ paddingBottom: '10px', display: 'block' }}>Padding Ammount Top</span>
					<ButtonGroup>
						{paddingAmms && paddingAmms.map((paddingAmm, index) => {
							return (
								<Button key={index}
									isSecondary
									isPrimary={paddingAmmountTop === paddingAmm.value}
									onClick={() => { setAttributes({ paddingAmmountTop: paddingAmm.value }); }}
								>
									{paddingAmm.label}
								</Button>
							);
						})}
					</ButtonGroup>
				</PanelRow>
				<PanelRow className='full-width no-flex'>
					<span style={{ paddingBottom: '10px', paddingTop: '10px', display: 'block' }}>Padding Ammount Bottom</span>
					<ButtonGroup>
						{paddingAmms && paddingAmms.map((paddingAmm, index) => {
							return (
								<Button key={index}
									isSecondary
									isPrimary={paddingAmmountBottom === paddingAmm.value}
									onClick={() => { setAttributes({ paddingAmmountBottom: paddingAmm.value }); }}
								>
									{paddingAmm.label}
								</Button>
							);
						})}
					</ButtonGroup>
				</PanelRow>
				{leftRightSettings &&
					<>
					<PanelRow className='full-width no-flex'>
						<span>Padding Ammount Left</span>
						<ButtonGroup>
							{paddingAmms && paddingAmms.map((paddingAmm, index) => {
								return (
									<Button key={index}
										isSecondary
										isPrimary={paddingAmmountLeft === paddingAmm.value}
										onClick={() => { setAttributes({ paddingAmmountLeft: paddingAmm.value }); }}
									>
										{paddingAmm.label}
									</Button>
								);
							})}
						</ButtonGroup>
					</PanelRow>
					<PanelRow className='full-width no-flex'>
						<span>Padding Ammount Right</span>
						<ButtonGroup>
							{paddingAmms && paddingAmms.map((paddingAmm, index) => {
								return (
									<Button key={index}
										isSecondary
										isPrimary={paddingAmmountRight === paddingAmm.value}
										onClick={() => { setAttributes({ paddingAmmountRight: paddingAmm.value }); }}
									>
										{paddingAmm.label}
									</Button>
								);
							})}
						</ButtonGroup>
					</PanelRow>
					</>
				}
			</PanelBody>
		);
	}
}