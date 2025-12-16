import { __ } from '@wordpress/i18n';
import {
	PanelBody,
	CustomSelectControl,
} from '@wordpress/components';
import { select } from '@wordpress/data';

export default function FontSizeSelector({ fontSize, setFontSize, fontSizeTitle}) {

	const fontSizes = select('core/block-editor').getSettings().fontSizes;

	return (
		<PanelBody>
			<CustomSelectControl
				__nextUnconstrainedWidth='true'
				className="full-width"
				label={fontSizeTitle}
				value={fontSizes.find((option) => option.slug === fontSize)}
				onChange={setFontSize}
				options={fontSizes}
			/>
		</PanelBody>
	);
}
