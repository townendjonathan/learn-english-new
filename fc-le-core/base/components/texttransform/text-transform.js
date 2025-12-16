import { __ } from '@wordpress/i18n';
import {
	PanelBody,
	Button,
	ButtonGroup
} from '@wordpress/components';

export default function TextTransformSet({ textTransform, setAttributes, }) {

	return (
		<PanelBody>
			<ButtonGroup className="full-width">
				<Button
					isSecondary
					isPrimary={textTransform === '-'}
					onClick={() => setAttributes({ textTransform: '-' })}
				>
					{__('-')}
				</Button>
				<Button
					isSecondary
					isPrimary={textTransform === 'uppercase'}
					onClick={() => setAttributes({ textTransform: 'uppercase' })}
				>
					{__('AB')}
				</Button>
				<Button
					isSecondary
					isPrimary={textTransform === 'lowercase'}
					onClick={() => setAttributes({ textTransform: 'lowercase' })}
				>
					{__('ab')}
				</Button>
				<Button
					isSecondary
					isPrimary={textTransform === 'capitalize'}
					onClick={() => setAttributes({ textTransform: 'capitalize' })}
				>
					{__('Ab')}
				</Button>
			</ButtonGroup>
		</PanelBody>
	);
}
