import { InnerBlocks, useBlockProps } from '@wordpress/block-editor';
import { BackgroundImageSetter } from '../../../base/fc-components';

export default function save({ attributes }) {
	const {
		columnAlignment
	} = attributes;
	

	return (
		<div {...useBlockProps.save({
			className: `${columnAlignment ? `align-${columnAlignment}` : ''}`
		})}>
			<InnerBlocks.Content />
		</div>
	);
}