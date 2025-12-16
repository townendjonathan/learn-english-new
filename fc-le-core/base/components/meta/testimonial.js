// eslint-disable-next-line import/no-extraneous-dependencies
import React from 'react';
import 'react-datepicker/dist/react-datepicker.css';
import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';
import { Card, CardBody, TextareaControl, TextControl } from '@wordpress/components';
import { SingleImageUpload } from '../../fc-components';

export default function MetaTestimonial() {

	const postType = useSelect(
		(select) => select('core/editor').getCurrentPostType(),
		[]
	);
	const [meta, setMeta] = useEntityProp('postType', postType, 'meta');
	
	const meta_general_listingImageURL = meta.themeMeta_General_ListingImageURL;
	const meta_general_listingImageID = meta.themeMeta_General_ListingImageID;
	const meta_testimonial_testimonialName = meta.themeMeta_Testimonial_Name;
	const meta_testimonial_testimonialCourse = meta.themeMeta_Testimonial_Course;
	const meta_testimonial_testimonialContent = meta.themeMeta_Testimonial_Content;

	return (
		<div>
			<Card>
				<CardBody>
					<h3 className="meta-title">Testimonial</h3>
					<div className="meta-halfs">
						<div>
							<div className="min-padding-bottom">
								<span className="meta-label">Name</span>
								<TextControl
									value={meta_testimonial_testimonialName}
									placeholder='eg. John Smith'
									onChange={(value) => setMeta({ ...meta, themeMeta_Testimonial_Name: value })}
								/>
							</div>
							<div>
								<span className="meta-label">Course</span>
								<TextControl
									placeholder='eg. BA (Hons) Graphic Design'
									value={meta_testimonial_testimonialCourse}
									onChange={(value) => setMeta({ ...meta, themeMeta_Testimonial_Course: value })}
								/>
							</div>
						</div>
						<div>
							<div className="meta-image-control">
								<span className="meta-label">Listing image</span>
								<SingleImageUpload
									className="margin-bottom image-upload"
									title='Listing image'
									setMeta={(value) => setMeta({ ...meta, themeMeta_General_ListingImageID: String(value.id), themeMeta_General_ListingImageURL: value.url })}
									url={meta_general_listingImageURL} id={meta_general_listingImageURL}
								/>
								<p className="meta-hint">This image will be used as the listing image for this news item. Please use an appropriately sized and optimised image only.</p>
							</div>
							<div>
								<span className="meta-label">Testimonial</span>
								<TextareaControl
									placeholder='Add testimonial text here'
									value={meta_testimonial_testimonialContent}
									onChange={(value) => setMeta({ ...meta, themeMeta_Testimonial_Content: value })}
								/>
							</div>
						</div>
					</div>
				</CardBody>
			</Card>
		</div>
	);
}


