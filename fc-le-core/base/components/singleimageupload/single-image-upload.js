import { __ } from '@wordpress/i18n';
import {
	ToolbarButton,
} from '@wordpress/components';

import {
	MediaReplaceFlow,
	MediaPlaceholder,
} from '@wordpress/block-editor';

import './style.scss';

import {
	isBlobURL,
	revokeBlobURL
} from '@wordpress/blob';

import { useEffect, useState } from '@wordpress/element';

export default function SingleImageUpload({ url, id, setMeta, setAttributes, setUploadFile, setUploadFileId, className, imageTitle, imageInstructions }) {

	const [blobURL, setBlobURL] = useState();

	const onSelectImg = (file) => {
		if (!file || !file.url) {
			if (typeof setAttributes === 'function') {
				setAttributes({
					url: undefined,
					id: undefined,
				});
			}
			if (typeof setUploadFile === 'function') { setUploadFile(undefined); }
			if (typeof setUploadFileId === 'function') { setUploadFileId(undefined); }

			if (typeof setMeta === 'function') { setMeta({ id: null, url: null }); }
			return;
		}

		if (typeof setAttributes === 'function') {
			setAttributes({
				url: file.url,
				id: file.id,
			});
		}

		if (typeof setUploadFile === 'function') { setUploadFile(file.url); }
		if (typeof setUploadFileId === 'function') { setUploadFileId(file.id); }

		if (typeof setMeta === 'function') { setMeta(file); }

	};
	const onSelectURL = (newURL) => {
		if (typeof setAttributes === 'function') {
			setAttributes({
				url: newURL,
				id: undefined,
			});
		}
		if (typeof setUploadFile === 'function') { setUploadFile(newURL); }
		if (typeof setUploadFileId === 'function') { setUploadFileId(undefined); }

		if (typeof setMeta === 'function') { setMeta({ id: null, url: newURL }); }
	};
	const onUploadError = (message) => {
		//noticeOperations.removeAllNotices();
		//noticeOperations.createErrorNotice(message);
		//console.log(message);
	};
	const removeImage = () => {
		if (typeof setAttributes === 'function') {
			setAttributes({
				url: undefined,
				alt: '',
				id: undefined,
			});
		}
		if (typeof setUploadFile === 'function') { setUploadFile(undefined); }
		if (typeof setUploadFileId === 'function') { setUploadFileId(undefined); }

		if (typeof setMeta === 'function') { setMeta({ id: null, url: null }); }
	};

	useEffect(() => {
		if (!id && isBlobURL(url)) {
			if (typeof setAttributes === 'function') {
				setAttributes({
					url: undefined,
					alt: ''
				});
			}
			if (typeof setUploadFile === 'function') { setUploadFile(undefined); }
			if (typeof setUploadFileId === 'function') { setUploadFileId(undefined); }

			if (typeof setMeta === 'function') { setMeta({ id: null, url: null }); }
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
		'image/gif',
		'image/jpeg',
		'image/png',
		'image/svg',
		'image/svg+xml',
	];
	const accept = allowedTypes.join(', ');

	return (
		<div className={className}>
			{!url &&
				<MediaPlaceholder
					accept={accept}
					allowedTypes={allowedTypes}
					labels={{
						title: imageTitle,
						instructions: imageInstructions,
					}}
					icon="admin-users"
					onSelect={onSelectImg}
					onSelectURL={onSelectURL}
					onError={onUploadError}
					style={{ marginBottom: '10px' }}
					disableMediaButtons={url}
				/>
			}

			{url &&
				<>
					<img src={url} className='fc-meta-image' width="auto" height="auto" alt="" />
					<div className='remove-replace-btns'>
						<MediaReplaceFlow
							className='components-button is-primary'
							accept={accept}
							allowedTypes={allowedTypes}
							name={__('Replace File')}
							onSelect={onSelectImg}
							onSelectURL={onSelectURL}
							onError={onUploadError}
						/>
						<ToolbarButton className='components-button is-secondary' onClick={removeImage}>{__('Remove Image')}</ToolbarButton>
					</div>
				</>
			}
		</div>
	);
}