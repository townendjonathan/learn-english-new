import {
	InnerBlocks,
	useBlockProps,
	getColorClassName,
} from '@wordpress/block-editor';
import { cleanSlug } from '../../base/fc-global';
import classnames from 'classnames';
import blockData from './block.json';
import { Splide, SplideSlide } from '@splidejs/react-splide'; // Ensure @splidejs/react-splide is installed and properly typed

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
	save: ({ attributes }) => {
		const {
			block_reference,
			columns,
			backgroundColor,
			textColor,
			blockSpacing,
			paddingAmmountTop,
			paddingAmmountBottom,
			paddingAmmountRight,
			paddingAmmountLeft,
			alignmentOption,
		} = attributes;


		const backgroundColorClass = getColorClassName(
			'background-color',
			backgroundColor
		);
		const textColorClass = getColorClassName('color', textColor);

		const classes = classnames('pg-sec', {
			[backgroundColorClass]: backgroundColorClass,
			[textColorClass]: textColorClass,
			[blockSpacing]: blockSpacing,
		});

		const pgSecClasses = classnames('pg-sec-inner', {
			[`${paddingAmmountTop}-padding-top`]: paddingAmmountTop !== 'default',
			[`${paddingAmmountBottom}-padding-bottom`]:
				!paddingAmmountBottom !== 'default',
			[`${paddingAmmountLeft}-padding-left`]:
				!paddingAmmountLeft !== 'default',
			[`${paddingAmmountRight}-padding-right`]:
				!paddingAmmountRight !== 'default',
		});

		const block_reference_id = block_reference
			? cleanSlug(block_reference)
			: false;

		return (
			<div
				id={block_reference_id}
				data-block-reference={block_reference}
				{...useBlockProps.save({
					className: classes,
				})}
			>
				<div className={pgSecClasses}>
					<div className={`has-${columns}-columns align-columns-${alignmentOption}`}>
						<InnerBlocks.Content />
					</div>
				</div>
			</div>
		);
	},
};

const v2 = {
	...v1,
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
	save: ({ attributes }) => {
		const {
			block_reference,
			columns,
			backgroundColor,
			textColor,
			blockSpacing,
			paddingAmmountTop,
			paddingAmmountBottom,
			paddingAmmountRight,
			paddingAmmountLeft,
			imageURL,
			alignmentOption,
			justifyDirection,
			isSlider,
			columnSpacing,
			maxWidth,
			rowReverse
		} = attributes;

		const splideOptions = {
			perPage: 3,
			perMove: 1,
			rewind: true,
			autoplay: true,
			loop: true,
			interval: 5000,
			arrows: true,
			pagination: false,
			keyboard: false,
			drag: true,
			cover: true,
			label: "Full width image slider",
			//Spacing between slides
			gap: '1.8rem',
			labelledby: "splide-label",
			breakpoints: {
				600: {
					perPage: 1,
				},
				850: {
					perPage: 2,
				},
			},
		};


		const backgroundColorClass = getColorClassName(
			'background-color',
			backgroundColor
		);
		const textColorClass = getColorClassName('color', textColor);

		const classes = classnames('pg-sec', {
			[backgroundColorClass]: backgroundColorClass,
			[textColorClass]: textColorClass,
			[blockSpacing]: blockSpacing,
		});

		const pgSecClasses = classnames('pg-sec-inner', {
			[`${paddingAmmountTop}-padding-top`]: paddingAmmountTop !== 'default',
			[`${paddingAmmountBottom}-padding-bottom`]:
				!paddingAmmountBottom !== 'default',
			[`${paddingAmmountLeft}-padding-left`]:
				!paddingAmmountLeft !== 'default',
			[`${paddingAmmountRight}-padding-right`]:
				!paddingAmmountRight !== 'default',
			[`align-columns-${alignmentOption}`]: alignmentOption,
			[`justify-columns-${justifyDirection}`]: justifyDirection,
		});

		const block_reference_id = block_reference
			? cleanSlug(block_reference)
			: false;

		return (
			<div
				id={block_reference_id}
				data-block-reference={block_reference}
				{...useBlockProps.save({
					className: classes,
				})}
				style={{
					'--fc-columns-gap': `${columnSpacing || 20}px`,
					...(imageURL ? { backgroundImage: `url(${imageURL})` } : {})
				}}
			>
				{isSlider != true ?
					<div className={pgSecClasses} style={maxWidth ? { maxWidth: `${maxWidth}px` } : {}}>
						<div
							className={`has-${columns}-columns ${rowReverse ? 'row-reverse' : ''} columns-spacing-${columnSpacing || 20} `}
							style={{ '--fc-columns-gap': `${columnSpacing || 20}px` }}
						>
							<InnerBlocks.Content />
						</div>
					</div>
					:
					<div className={pgSecClasses} style={maxWidth ? { maxWidth: `${maxWidth}px` } : {}}>
						<Splide
							aria-label="Image slider"
							data-splide={JSON.stringify(splideOptions)}
							hasTrack={false}
						>
							<div class="splide__arrows">
								<button class="splide__arrow splide__arrow--prev">
									<i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
								</button>
								<button class="splide__a rrow splide__arrow--next">
									<i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
								</button>
							</div>
							<div className="splide__track">
								<div className="splide__list">
									<InnerBlocks.Content />
								</div>
							</div>
						</Splide>
					</div>
				}
			</div>
		);
	},
};

export default [v1, v2];
