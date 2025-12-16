import {
	useBlockProps,
	InspectorControls,
	InnerBlocks,
	RichText
} from '@wordpress/block-editor';
import {
	PanelBody, 
	RangeControl,
	PanelRow,
	ButtonGroup,
	Button,
	ToggleControl
} from '@wordpress/components';

import { ButtonOptions, SelectColours } from '../../../base/fc-components';

import './editor.scss';

export default function Edit(props) {



	const { attributes, setAttributes } = props;
	const {
		linkText,
		fontSize,
		imageOption,
		imageSide,
		columnAlignment,
		preview
	} = attributes;

	if (preview) {
		return <img src="https://placehold.co/600x400" alt="Preview" />;
	}

	const imageOptions = [
		{ key: 'none', name: 'No Image', icon: 'no-image' },
		{ key: 'hand-pointer', name: 'Pointer', icon: '<i class="fa-solid fa-hand-pointer"></i>' },
		{ key: 'arrow-right', name: 'Arrow Right', icon: '<i class="fa-solid fa-arrow-right"></i>' },
		{ key: 'chevron-down', name: 'Chevron Down', icon: '<i class="fa-solid fa-chevron-down"></i>' },
	]

	

	return (
		<>
			{/* INSPECTOR SIDE CONTROLS */}
			<InspectorControls>
				<ButtonOptions {...props} />
				<PanelBody title="Button Font Size" initialOpen={false}>
					<RangeControl
						label="Font Size (px)"
						value={fontSize}
						onChange={(newSize) => setAttributes({ fontSize: newSize })}
						min={10}
						max={60}
					/>
				</PanelBody>
				<PanelBody title="Button Icon" initialOpen={false}>
					<PanelRow>
						<ButtonGroup>
							{imageOptions.map(option => (
								<Button
									key={option.key}
									isPrimary={imageOption === option.key}
									isSecondary={imageOption !== option.key}
									onClick={() => setAttributes({ imageOption: option.key })}
								>
									{imageOption != 'none' &&
										<span dangerouslySetInnerHTML={{ __html: option.icon }} />
									}
									{option.name}
								</Button>
							))}
						</ButtonGroup>
					</PanelRow>
				</PanelBody>
				{imageOption !== 'none' &&
				<PanelBody title="Button Icon Side" initialOpen={false}>
					<PanelRow>
						<ButtonGroup>
							<Button
								isPrimary={imageSide === 'left'}
								isSecondary={imageSide !== 'left'}
								onClick={() => setAttributes({ imageSide: 'left' })}
							>
								Left
							</Button>
							<Button
								isPrimary={imageSide === 'right'}
								isSecondary={imageSide !== 'right'}
								onClick={() => setAttributes({ imageSide: 'right' })}
							>
								Right
							</Button>
						</ButtonGroup>
					</PanelRow>
				</PanelBody>
				}
			</InspectorControls>

			{/* BLOCK EDITABLE CONTAINER*/}
			<div {...useBlockProps({
				className: 'general-button '
			})}>
				{imageOption != 'none' && imageSide === 'left' &&
					<i className={`left-image fa-solid fa-${imageOption}`} style={{ fontSize: fontSize + 'px' }}></i>
				}
				<RichText
					tagName="p"
					value={linkText}
					onChange={(newText) => { setAttributes({ linkText: newText }); }}
					placeholder="Read more"
					allowedFormats={ [ 'core/bold', 'core/italic' ] }
					style={{ fontSize: fontSize + 'px' }}
				/>
				{imageOption != 'none' && imageOption != undefined && imageSide === 'right' &&
					<i className={`right-image fa-solid fa-${imageOption}`} style={{ fontSize: fontSize + 'px' }}></i>
				}
			</div>
		</>
	);
}


