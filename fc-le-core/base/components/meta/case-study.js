// eslint-disable-next-line import/no-extraneous-dependencies
import React from 'react';
import 'react-datepicker/dist/react-datepicker.css';
import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';
import { Card, CardBody, TextareaControl } from '@wordpress/components';
import { SingleImageUpload } from '../../fc-components';

export default function MetaCaseStudy() {

    const postType = useSelect(
        (select) => select('core/editor').getCurrentPostType(),
        []
    );
    const [meta, setMeta] = useEntityProp('postType', postType, 'meta');
    
    const meta_general_listingImageURL = meta.themeMeta_General_ListingImageURL;
    const meta_general_listingImageID = meta.themeMeta_General_ListingImageID;	
    const meta_general_mainlistingimage = meta.themeMeta_General_MainListingImage;
    const meta_general_mainlistingimageID = meta.themeMeta_General_MainListingImageID;
    
    return (
        <div>
            <Card>
                <CardBody>
                    <h3 className="meta-title">Case Study</h3>
                    <div className="meta-thirds half-padding-bottom">
                        <div className="meta-image-control">
                            <span className="meta-label">Client logo</span>
                            <SingleImageUpload
                                className="margin-bottom image-upload"
                                title='Listing image'
                                setMeta={(value) => setMeta({ ...meta, themeMeta_General_ListingImageID: String(value.id), themeMeta_General_ListingImageURL: value.url })}
                                url={meta_general_listingImageURL} id={meta_general_listingImageURL}
                            />
                            <p className="meta-hint">Client logo upload</p>
                        </div>
                        <div className='meta-textarea'>
                            <span className="meta-label">Listing image</span>
                            <SingleImageUpload
                                className="margin-bottom image-upload"
                                title='Main listing image'
                                setMeta={(value) => setMeta({ ...meta, themeMeta_General_MainListingImageID: String(value.id), themeMeta_General_MainListingImage: value.url })}
                                url={meta_general_mainlistingimage} id={meta_general_mainlistingimageID}
                            />
                            <p className="meta-hint">Image displayed in archive</p>
                        </div>
                    </div>
                </CardBody>
            </Card>
        </div>
    );
}


