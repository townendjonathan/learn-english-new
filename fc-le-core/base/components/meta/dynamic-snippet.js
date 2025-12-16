// eslint-disable-next-line import/no-extraneous-dependencies
import React from 'react';

import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';
import { Card, CardBody, TextControl, SelectControl, TextareaControl } from '@wordpress/components';

export default function MetaDynamicSnippet() {

	const postType = useSelect(
		(select) => select('core/editor').getCurrentPostType(),
		[]
	);
	const [meta, setMeta] = useEntityProp('postType', postType, 'meta');
	
	const meta_snippet_reference = meta.themeMeta_DynSnip_Reference;
	
	return (
		<div>
			<Card>
				<CardBody>
					<h3 className="meta-title">Content Snippet</h3>
					<div className="meta-halfs min-padding-bottom">
						<div>
							<span className="meta-label">Snippet Reference</span>
							<TextControl
								className="full-width"
								value={meta_snippet_reference}
								placeholder=""
								onChange={(newValue) => { setMeta({ ...meta, themeMeta_DynSnip_Reference: newValue });}}
							/>
                            <p className='meta-hint'>You <strong>MUST</strong> provide a snippet reference in order for this snippet to work correctly. It will connect to any snippet output blocks with the same reference.</p>
						</div>
						<div>
							<span className="meta-label">Important Information</span>
							<p className='meta-hint'>Snippet output will match by reference and then by any matching settings and categorisations. You should only use categorisations as they apply to the target output record (e.g. News Categories will not work on Course pages).</p>
						</div>
					</div>
				</CardBody>
			</Card>
		</div>
	);
}


