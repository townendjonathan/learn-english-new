import {
	InnerBlocks,
	useBlockProps,
	getColorClassName,
} from '@wordpress/block-editor';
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
	save: ({attributes}) => {
	
		const {
			backgroundColor,
			textColor,
			blockSpacing,
			singleSpacing,
			bulletColor,
			blockWidth,
			setBlockWidth
		} = attributes;
	
	
		const backgroundColorClass = getColorClassName(
			'background-color',
			backgroundColor
		);
		const textColorClass = getColorClassName('color', textColor);
	
		const classes = classnames(
			`pg-sec fifty-flex-cols-col main-content ${setBlockWidth ? `has-set-width width-${blockWidth}` : 'no-set-width'} splide__slide`,
			{
				// [backgroundColorClass]: backgroundColorClass,
				// [textColorClass]: textColorClass,
				[blockSpacing]: blockSpacing,
				[singleSpacing]: singleSpacing,
				['has-' + bulletColor + '-bullet-color']: bulletColor, 
			}
		);
	
	
	
		return (
			<div
				{...useBlockProps.save({
					className: classes,
				})}
			> 
				<InnerBlocks.Content />
			</div>
		);
	}
};



export default [v1];
