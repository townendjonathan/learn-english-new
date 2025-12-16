import { __ } from '@wordpress/i18n';
import {
	ToolbarButton,
} from '@wordpress/components';
import {
	MediaReplaceFlow,
	MediaPlaceholder,
} from '@wordpress/block-editor';
import {
	isBlobURL,
	revokeBlobURL
} from '@wordpress/blob';
import { useEffect, useState } from '@wordpress/element';

import './style.scss';

export default function SingleFileUpload({ url, id, setMeta, setAttributes, setUploadFile, setUploadFileId }) {


	const [blobURL, setBlobURL] = useState();

	const onSelectImg = (file) => {
		if(!file || !file.url) {
			if(typeof setAttributes === 'function') {
				setAttributes({
					url: undefined,
					id: undefined,
				});
			}
			if(typeof setUploadFile === 'function') { setUploadFile(undefined); }
			if(typeof setUploadFileId === 'function') { setUploadFileId(undefined); }

			if(typeof setMeta === 'function') { setMeta({id: null, url: null}); }
			return;
		}

		if(typeof setAttributes === 'function') {
			setAttributes({
				url: file.url,
				id: file.id,
			});
		}
		
		if(typeof setUploadFile === 'function') { setUploadFile(file.url); }
		if(typeof setUploadFileId === 'function') { setUploadFileId(file.id); }

		if(typeof setMeta === 'function') { setMeta(file); }
		
	};
	const onSelectURL = (newURL) => {
		if(typeof setAttributes === 'function') {
			setAttributes({
				url: newURL,
				id: undefined,
			});
		}
		if(typeof setUploadFile === 'function') { setUploadFile(newURL); }
		if(typeof setUploadFileId === 'function') { setUploadFileId(undefined); }

		if(typeof setMeta === 'function') { setMeta({id: null, url: newURL}); }
	};
	const onUploadError = (message) => {
		//noticeOperations.removeAllNotices();
		//noticeOperations.createErrorNotice(message);
		//console.log(message);
	};
	const removeImage = () => {
		if(typeof setAttributes === 'function') {
			setAttributes({
				url: undefined,
				alt: '',
				id: undefined,
			});
		}
		if(typeof setUploadFile === 'function') { setUploadFile(undefined); }
		if(typeof setUploadFileId === 'function') { setUploadFileId(undefined); }

		if(typeof setMeta === 'function') { setMeta({id: null, url: null}); }
	};

	useEffect(() => {
		if (!id && isBlobURL(url)) {
			if(typeof setAttributes === 'function') {
				setAttributes({
					url: undefined,
					alt: ''
				});
			}
			if(typeof setUploadFile === 'function') { setUploadFile(undefined); }
			if(typeof setUploadFileId === 'function') { setUploadFileId(undefined); }

			if(typeof setMeta === 'function') { setMeta({id: null, url: null}); }
		}
	}, []);

	useEffect(() => {
		if (isBlobURL(url)) {
			setBlobURL(url);
		} else {
			revokeBlobURL(blobURL);
			setBlobURL();
		}
	}, [url]);

	const allowedTypes = [
		'application/msword', 
		'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
		'image/gif',
		'image/jpeg',
		'application/pdf',
		'image/png',
		'application/vnd.ms-powerpoint',
		'application/rtf',
		'image/tiff',
		'text/csv',
		'text/plain',
		'application/vnd.ms-excel',
		'application/octet-stream',
		'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
	];
	const accept = allowedTypes.join(', ');

	return (
		<>
			{!url &&
			<>
				<MediaPlaceholder
					accept={accept}
					allowedTypes={allowedTypes}
					icon="admin-users"
					onSelect={onSelectImg}
					onSelectURL={onSelectURL}
					onError={onUploadError}
					style={{ marginBottom: '10px' }}
					disableMediaButtons={url}
				/>
			</>
			}

			{url &&
				<div>
					<div className="success-message">
						<span>Document Active</span>
						<p><strong>ID:</strong> {id}</p>
						<p><strong>URL:</strong> <a href={url} title="" target="_blank" rel="noreferrer">{url}</a></p>
					</div>

					<div className='remove-replace-btns'>
						<MediaReplaceFlow
							accept={accept}
							allowedTypes={allowedTypes}
							name={__('Replace File')}
							onSelect={onSelectImg}
							onSelectURL={onSelectURL}
							onError={onUploadError}
						/>
						<ToolbarButton onClick={removeImage}>{__('Remove File')}</ToolbarButton>
					</div>
				</div>
			}
		</>
	);
}