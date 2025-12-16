// eslint-disable-next-line import/no-extraneous-dependencies
import React from 'react';
import 'react-datepicker/dist/react-datepicker.css';
import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';
import { Card, CardBody, TextareaControl } from '@wordpress/components';

export default function MetaPost() {

	const postType = useSelect(
		(select) => select('core/editor').getCurrentPostType(),
		[]
	);
	const [meta, setMeta] = useEntityProp('postType', postType, 'meta');
	
	const meta_post_excerpt = meta.themeMeta_Post_Excerpt;
		
	
	return (
		<div>
			<Card>
				<CardBody>
					<h3 className="meta-title">FAQ's</h3>
					<div className="meta-halfs half-padding-bottom">
						<div>
							<TextareaControl
								label="Listing excerpt"
								value={meta_post_excerpt}
								onChange={(newValue) => { setMeta({ ...meta, themeMeta_Post_Excerpt: newValue });}}
							/>
						</div>
					</div>
				</CardBody>
			</Card>
		</div>
	);
}


