// eslint-disable-next-line import/no-extraneous-dependencies
import React from 'react';
import 'react-datepicker/dist/react-datepicker.css';
import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';
import { Card, CardBody, TextareaControl, ButtonGroup, Button } from '@wordpress/components';
import { SingleImageUpload } from '../../fc-components';

export default function MetaPost() {

	const postType = useSelect(
		(select) => select('core/editor').getCurrentPostType(),
		[]
	);
	const [meta, setMeta] = useEntityProp('postType', postType, 'meta');
	
	const meta_general_listingImageURL = meta.themeMeta_General_ListingImageURL;
	const meta_general_listingImageID = meta.themeMeta_General_ListingImageID;	
	const meta_general_listingExcerpt = meta.themeMeta_All_Excerpt;

	const meta_general_isFeatured = meta.themeMeta_General_IsFeatured;
	
	return (
		<div>
			<Card>
				<CardBody>
					<h3 className="meta-title">Post / Blog</h3>
					<div className="meta-thirds half-padding-bottom">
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
							<span className="meta-label">Listing snippet</span>
							<TextareaControl
								className="full-width"
								value={meta_general_listingExcerpt}
								placeholder="Excerpt for the listing..."
								onChange={(newValue) => { setMeta({ ...meta, themeMeta_All_Excerpt: newValue });}}
							/>
							<p className="meta-hint">This excerpt will be displayed on the listing block for this news item.</p>
						</div>
						<div>
							<span className="meta-label">Is this a featured article?</span>
							<ButtonGroup>
								<Button
									variant={meta_general_isFeatured === 'standard' ? 'primary' : 'secondary'}
									onClick={() => setMeta({ ...meta, themeMeta_General_IsFeatured: 'standard' })}
								>
									Standard
								</Button>
								<Button
									variant={meta_general_isFeatured === 'featured' ? 'primary' : 'secondary'}
									onClick={() => setMeta({ ...meta, themeMeta_General_IsFeatured: 'featured' })}
								>
									Featured
								</Button>
							</ButtonGroup>
						</div>
					</div>
				</CardBody>
			</Card>
		</div>
	);
}


