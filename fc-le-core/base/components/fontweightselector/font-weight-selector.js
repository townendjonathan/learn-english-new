import { __ } from '@wordpress/i18n';
import {
	PanelBody,
	CustomSelectControl,
} from '@wordpress/components';


export default function FontWeightSet({ fontWeight, setFontWeight, }) {

	const fontWeights = [
		{
			name: 'Light',
			slug: 'light',
		},
		{
			name: 'Regular',
			slug: 'regular',
		},
		{
			name: 'Medium',
			slug: 'medium',
		},
		{
			name: 'Semi-bold',
			slug: 'semi-bold',
		},
		{
			name: 'Bold',
			slug: 'bold',
		},
		{
			name: 'Black',
			slug: 'black',
		}
	];

	return (
		<PanelBody>
			<CustomSelectControl
				__nextUnconstrainedWidth='true'
				className="full-width"
				label={__('Select font weight:')}
				value={fontWeights.find((option) => option.slug === fontWeight)}
				onChange={setFontWeight}
				options={fontWeights}
			/>
		</PanelBody>
	);
}