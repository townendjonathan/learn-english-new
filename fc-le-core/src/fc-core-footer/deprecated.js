import { InnerBlocks, useBlockProps } from '@wordpress/block-editor';
import classnames from 'classnames';
import blockData from './block.json';

const v1 = {
	supports: {
		html: false,
		color: {
			text: false,
			background: false,
			gradients: false,
		},
	},
	attributes: {
		...blockData.attributes,
	},
	save: () => {

		const classes = classnames('fifty-flex-cols-col main-content');

		return (
			<div
				{...useBlockProps.save({
					className: classes,
				})}
			>
				<InnerBlocks.Content />
			</div>
		);
	},
};

export default [v1];
