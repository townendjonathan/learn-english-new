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

export default function CsvUpload({ url, id, title, setAttributes, setUploadFile, setUploadFileId }) {


	const [blobURL, setBlobURL] = useState();

	const onSelectImg = (image) => {
		if (!image || !image.url) {
			setAttributes({
				url: undefined,
				id: undefined,
			});
			setUploadFile(undefined);
			setUploadFileId(undefined);
			return;
		}
		setAttributes({
			url: image.url,
			id: image.id,
		});
		setUploadFile(image.url);
		setUploadFileId(image.id);
	};
	const onSelectURL = (newURL) => {
		setAttributes({
			url: newURL,
			id: undefined,
		});
		setUploadFile(newURL);
		setUploadFileId(undefined);
	};
	const onUploadError = (message) => {
		//noticeOperations.removeAllNotices();
		//noticeOperations.createErrorNotice(message);
		//console.log(message);
	};
	const removeImage = () => {
		setAttributes({
			url: undefined,
			alt: '',
			id: undefined
		});
		setUploadFile(undefined);
		setUploadFileId(undefined);
	};

	useEffect(() => {
		if (!id && isBlobURL(url)) {
			setAttributes({
				url: undefined,
				alt: ''
			});
			setUploadFile(undefined);
			setUploadFileId(undefined);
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


	return (
		<>
			{!url &&
			<>
				<MediaPlaceholder
					accept="text/csv"
					allowedTypes={['text/csv']}
					labels={{
						title,
					}}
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
				<>
					<div className="success-message">
						<strong>{url}</strong>
						<span >Upload successful</span>
					</div>

					<div className='remove-replace-btns'>
						<MediaReplaceFlow
							accept='text/csv'
							allowedTypes={['text/csv']}
							name={__('Replace CSV File')}
							onSelect={onSelectImg}
							onSelectURL={onSelectURL}
							onError={onUploadError}
						/>
						<ToolbarButton onClick={removeImage}>{__('Remove File')}</ToolbarButton>
					</div>
				</>
			}
		</>
	);
}