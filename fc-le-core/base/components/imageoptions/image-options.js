import React from 'react';
import {
    PanelBody,
    PanelRow,
    Button,
} from '@wordpress/components';

import {
    MediaUpload,
    MediaUploadCheck,
} from '@wordpress/block-editor';

export default class ImageOptions extends React.Component {
    render() {
        // Accept images and setImages directly
        const { images = [], setImages } = this.props;

        const imageIds = images.map(img => img.id);

        return (
            <>
                <PanelBody title="Images" >
                    <PanelRow>
                        <MediaUpload
                            onSelect={(media) => {
                                const imagesArr = [];
                                media.map(function (image) {
                                    imagesArr.push({ id: image.id, url: image.url, alt: image.alt, caption: image.caption, width: '200', height: '200' });
                                    return null;
                                });
                                setImages(imagesArr);
                            }}
                            allowedTypes="image"
                            multiple={true}
                            gallery={true}
                            value={imageIds}
                            render={({ open }) => (
                                <Button className='button button-large' onClick={open}>
                                    {!imageIds.length ? 'Set Image(s)' : 'Update Image(s)'}
                                </Button>
                            )}
                        />
                    </PanelRow>
                    {!!imageIds.length &&
                        <PanelRow>
                            <MediaUploadCheck>
                                <Button onClick={() => setImages([])} isLink isDestructive>
                                    Remove Image(s)
                                </Button>
                            </MediaUploadCheck>
                        </PanelRow>
                    }
                    {!!images.length &&
                        <PanelRow className='flexbox flex-wrap'>
                            {images.map(function (image, index) {
                                return <div key={index} className='width-third'><img src={image.url} className='after' alt="" /></div>;
                            })}
                        </PanelRow>
                    }
                </PanelBody>
            </>
        );
    }
}