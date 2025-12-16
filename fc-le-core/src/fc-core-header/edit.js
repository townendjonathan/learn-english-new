import {
	useBlockProps,
	InspectorControls,
	InnerBlocks,
} from '@wordpress/block-editor';


import './editor.scss';

export default function Edit() {
	const { attributes } = props;
	const InnerBlocksAllowed = ['fc-block/fc-header-navigation'];
	const TEMPLATE_BLOCK = [['fc-block/fc-header-navigation']];
	// Add preview image logic
	if (attributes.preview) {
		return (
			<div {...useBlockProps()}>
				<img src="https://placehold.co/600x400" alt="Preview" />
			</div>
		);
	}

	return (
		<>
			<InspectorControls group="styles"></InspectorControls>

			<div {...useBlockProps()}>
				<div className="header__inner pg-sec-inner">
					<InnerBlocks
						allowedBlocks={InnerBlocksAllowed}
						template={TEMPLATE_BLOCK}
						renderAppender={false}
					/>
				</div>
			</div>
		</>
	);
}
