// eslint-disable-next-line import/no-extraneous-dependencies
import React from 'react';

import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';
import { Card, CardBody, TextControl, SelectControl, TextareaControl } from '@wordpress/components';
import { SingleImageUpload } from '../../fc-components';

export default function MetaGeneral() {

	const postType = useSelect(
		(select) => select('core/editor').getCurrentPostType(),
		[]
	);
	const [meta, setMeta] = useEntityProp('postType', postType, 'meta');
	
	const meta_migration_oldID = meta.themeMeta_Migration_OldID;
	const meta_migration_oldLink = meta.themeMeta_Migration_OldLink;
	const meta_is_subject = meta.themeMeta_General_IsSubject;
	const meta_listing_image_url = meta.themeMeta_General_ListingImageURL;
	const meta_listing_image_id = meta.themeMeta_General_ListingImageID;
	
	return (
		<div>
			<Card>
				<CardBody>
					<h3 className="meta-title">General Settings</h3>
					<div className="meta-halfs min-padding-bottom">
						<div>
							<span className="meta-label">Old Website Associated ID</span>
							<TextControl
								className="full-width"
								value={meta_migration_oldID}
								placeholder=""
								onChange={(newValue) => { setMeta({ ...meta, themeMeta_Migration_OldID: newValue });}}
							/>
							<p className='meta-hint'>The unique record ID from the old website. This is typically automated through migration so no need to edit this field.</p>
						</div>
						<div>
							<span className="meta-label">Old Website Associated URL</span>
							<TextControl
								className="full-width"
								value={meta_migration_oldLink}
								placeholder=""
								onChange={(newValue) => { setMeta({ ...meta, themeMeta_Migration_OldLink: newValue });}}
							/>
							<p className='meta-hint'>If this content was previously on the old website, please provide the URL of the old page.</p>
						</div>
						<div>
							<span className="meta-label">Is Subject Page</span>
							<SelectControl
								className="full-width"
								value={meta_is_subject}
								options={[
									{ label: 'No', value: false },
									{ label: 'Yes', value: true },
								]}
								onChange={(newValue) => { setMeta({ ...meta, themeMeta_General_IsSubject: newValue });}}
							/>
							<p className='meta-hint'>Set whether this page is a Subject page. Subject pages have specific styling and functionality.</p>
						</div>
						{meta_is_subject == true &&
						<div>
							<span className="meta-label">Set Subject image</span>
							<SingleImageUpload
								className="margin-bottom image-upload"
								title='Subject listing image'
								setMeta={(value) => setMeta({ 
									...meta, 
									themeMeta_General_ListingImageID: String(value.id), 
									themeMeta_General_ListingImageURL: value.url 
								})}
								url={meta_listing_image_url}
								id={meta_listing_image_id}
							/>
						</div>
						}
					</div>
				</CardBody>
			</Card>
		</div>
	);
}


