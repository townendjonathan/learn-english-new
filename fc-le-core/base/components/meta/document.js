// eslint-disable-next-line import/no-extraneous-dependencies
import React from 'react';
import 'react-datepicker/dist/react-datepicker.css';
import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';
import { Card, CardBody, TextControl, ButtonGroup, Button } from '@wordpress/components';
import { SafeFileUpload } from '../../fc-components';

export default function MetaDocument() {

	const postType = useSelect(
		(select) => select('core/editor').getCurrentPostType(),
		[]
	);
	const [meta, setMeta] = useEntityProp('postType', postType, 'meta');

	const meta_document_displayTitle = meta.themeMeta_Document_DisplayTitle;
	const meta_document_documentID = meta.themeMeta_Document_DocumentID;
	const meta_document_documentURL = meta.themeMeta_Document_DocumentURL;

	return (
		<div>
			<Card>
				<CardBody>
					<h3 className="meta-title">Document</h3>
					<div className="meta-halfs half-padding-bottom">
						<div className="meta-half">
							<span className="meta-label">Display Title</span>
							<TextControl
								value={meta_document_displayTitle}
								onChange={(value) => setMeta({ ...meta, themeMeta_Document_DisplayTitle: value })}
							/>
                            <p className='meta-hint'>Only use if you need a different output title than the document record main title (top of page)</p>
						</div>
						<div className="meta-half">
							<span className="meta-label">Document File</span>
							<SafeFileUpload
								title='Upload / Choose Document' 
								setMeta={(value) => setMeta({ ...meta, themeMeta_Document_DocumentID: String(value.id), themeMeta_Document_DocumentURL: value.url})}
								url={meta_document_documentURL} id={meta_document_documentID}
							/>
						</div>

					</div>
				</CardBody>
			</Card>
		</div>
	);
}


