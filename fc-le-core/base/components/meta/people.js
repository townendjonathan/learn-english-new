// eslint-disable-next-line import/no-extraneous-dependencies
import React from 'react';
import 'react-datepicker/dist/react-datepicker.css';
import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';
import { Card, CardBody, TextareaControl, TextControl } from '@wordpress/components';
import { SingleImageUpload } from '../../fc-components';

export default function MetaPeople() {

	const postType = useSelect(
		(select) => select('core/editor').getCurrentPostType(),
		[]
	);
	const [meta, setMeta] = useEntityProp('postType', postType, 'meta');
	
	const meta_general_listingImageURL = meta.themeMeta_General_ListingImageURL;
	const meta_general_listingImageID = meta.themeMeta_General_ListingImageID;	
	const meta_general_peopleFirstName = meta.themeMeta_peopleFirstName;
	const meta_general_peopleLastName = meta.themeMeta_peopleLastName;
	const meta_general_peopleJobTitle = meta.themeMeta_peopleJobTitle;
	const meta_general_linkedin = meta.themeMeta_peopleLinkedin;
	const meta_general_email = meta.themeMeta_peopleEmail;
	const meta_general_phone = meta.themeMeta_peoplePhone;
	const meta_general_peopleSnippet = meta.themeMeta_peopleSnippet;

	const meta_people_chiPrintsURL = meta.themeMeta_people_chiPrintsURL;

	return (
		<div>
			<Card>
				<CardBody>
					<h3 className="meta-title">Team people</h3>
					<div className="meta-thirds half-padding-bottom">
						<div className="meta-image-control">
							<span className="meta-label">Listing Image</span>
							<SingleImageUpload
								className="margin-bottom image-upload"
								title='Listing image'
								setMeta={(value) => setMeta({ ...meta, themeMeta_General_ListingImageID: String(value.id), themeMeta_General_ListingImageURL: value.url })}
								url={meta_general_listingImageURL} id={meta_general_listingImageURL}
							/>
							<p className="meta-hint">Listing image for team people</p>
						</div>
						<div className="meta-half">
							<div className="min-padding-bottom">
								<span className="meta-label">First Name</span>
								<TextControl
									value={meta_general_peopleFirstName}
									onChange={(value) => setMeta({ ...meta, themeMeta_peopleFirstName: value })}
								/>
							</div>
							<div className="min-padding-bottom">
								<span className="meta-label">Last Name</span>
								<TextControl
									value={meta_general_peopleLastName}
									onChange={(value) => setMeta({ ...meta, themeMeta_peopleLastName: value })}
								/>
							</div>
							<div>
								<span className="meta-label">Job Title</span>
								<TextControl
									value={meta_general_peopleJobTitle}
									onChange={(value) => setMeta({ ...meta, themeMeta_peopleJobTitle: value })}
								/>
							</div>
						</div>
						<div className="meta-half">
							<div className="min-padding-bottom">
								<span className="meta-label">Email</span>
									<TextControl
									value={meta_general_email}
									onChange={(value) => setMeta({ ...meta, themeMeta_peopleEmail: value })}
								/>
							</div>
							<div className="min-padding-bottom">
								<span className="meta-label">Phone</span>
								<TextControl
									value={meta_general_phone}
									onChange={(value) => setMeta({ ...meta, themeMeta_peoplePhone: value })}
								/>
							</div>
							<div>
								<span className="meta-label">Snippet</span>
								<TextareaControl
									value={meta_general_peopleSnippet}
									onChange={(value) => setMeta({ ...meta, themeMeta_peopleSnippet: value })}
									rows={3}
								/>
							</div>
						</div>
					</div>
					<div className="meta-full half-padding-bottom">
						<div className="min-padding-bottom">
							<span className="meta-label">ChiPrints URL</span>
							<TextControl
								value={meta_people_chiPrintsURL}
								onChange={(value) => setMeta({ ...meta, themeMeta_people_chiPrintsURL: value })}
							/>
						</div>
					</div>
				</CardBody>
			</Card>
		</div>
	);
}


