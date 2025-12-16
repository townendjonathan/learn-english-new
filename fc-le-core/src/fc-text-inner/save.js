/* eslint-disable react/no-unknown-property */
import {
	InnerBlocks,
	useBlockProps,
	getColorClassName,
} from '@wordpress/block-editor';
import classnames from 'classnames';

export default function save({ attributes }) {
	const {
		backgroundColor,
		textColor,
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
		`pg-sec fifty-flex-cols-col ${setBlockWidth ? `has-set-width width-${blockWidth}` : 'no-set-width'} splide__slide`,
		{
			// [backgroundColorClass]: backgroundColorClass,
			// [textColorClass]: textColorClass,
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
