import {
	InnerBlocks,
	useBlockProps,
	getColorClassName,
} from '@wordpress/block-editor';


export default function save({ attributes }) {
	const {
	
	} = attributes;

	return (
		<div {...useBlockProps.save()}>
			
		</div>
	);
}
