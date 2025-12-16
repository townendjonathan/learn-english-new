// eslint-disable-next-line import/no-extraneous-dependencies
import React, { useState } from 'react';
import 'react-datepicker/dist/react-datepicker.css';
import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';
import { Card, CardBody, TextareaControl, TextControl, Button, CheckboxControl, RadioControl, SelectControl } from '@wordpress/components';
import { ImageOptions, SingleImageUpload } from '../../fc-components';

const FACILITIES_OPTIONS = {
    "en-suite": "Ensuite",
    "catering-package": "Catering package",
    "disabled-access": "Adapted rooms",
    "self-catered-option": "Self catered option",
    "campus-bus-service": "Campus bus service",
    "shared-facilities": "Shared facilities"
};

// Replace with your actual features
const FEATURES_OPTIONS = [
    "Feature 1",
    "Feature 2",
    "Feature 3"
];

export default function MetaAccomodation() {
    const postType = useSelect(
        (select) => select('core/editor').getCurrentPostType(),
        []
    );
    const [meta, setMeta] = useEntityProp('postType', postType, 'meta');

    // Meta field shortcuts
    const name = meta.themeMeta_Accommodation_Name || '';
    const images = meta.themeMeta_Accommodation_Images || [];
    const excerpt = meta.themeMeta_Accommodation_Excerpt || '';
    const price = meta.themeMeta_Accommodation_Price || '';
    const video = meta.themeMeta_Accommodation_Video || '';
    const googleMaps = meta.themeMeta_Accommodation_GoogleMaps || '';
    const facilities = meta.themeMeta_Accommodation_Facilities || [];
    const features = meta.themeMeta_Accommodation_Features || [];

    const meta_general_listingImageURL = meta.themeMeta_General_ListingImageURL;
	const meta_general_listingImageID = meta.themeMeta_General_ListingImageID;	

    const meta_accom_campusID = meta.themeMeta_Accommodation_Campus;

    // Image upload handler (expects SingleImageUpload to return {id, url})
    const handleImageUpload = (value) => {
        setMeta({
            ...meta,
            themeMeta_Accommodation_Images: value.url
        });
    };

    // Handler for multiple images
    const handleImagesChange = (newImages) => {
        setMeta({
            ...meta,
            themeMeta_Accommodation_Images: newImages
        });
    };

    // Checkbox handler for facilities
    const handleFacilitiesChange = (option, checked) => {
        const newFacilities = checked
            ? [...facilities, option]
            : facilities.filter((item) => item !== option);
        setMeta({ ...meta, themeMeta_Accommodation_Facilities: newFacilities });
    };

    // Checkbox handler for features
    const handleFeaturesChange = (option, checked) => {
        const newFeatures = checked
            ? [...features, option]
            : features.filter((item) => item !== option);
        setMeta({ ...meta, themeMeta_Accommodation_Features: newFeatures });
    };

    const [featureInput, setFeatureInput] = useState('');

    // Add feature handler
    const handleAddFeature = () => {
        const trimmed = featureInput.trim();
        if (trimmed && !features.includes(trimmed)) {
            setMeta({ ...meta, themeMeta_Accommodation_Features: [...features, trimmed] });
            setFeatureInput('');
        }
    };

    // Remove feature handler
    const handleRemoveFeature = (feature) => {
        setMeta({ ...meta, themeMeta_Accommodation_Features: features.filter(f => f !== feature) });
    };

    const postObjs = useSelect((select) => {
        return select('core').getEntityRecords('postType', 'campus', {
            per_page: -1,
            orderby: 'title',
            order: 'asc',
            _embed: true
        });
    });
    const objsList = postObjs ? postObjs.map((post) => {
        return {
            label: post.title.rendered,
            value: post.id
        };
    }) : [];
    const defaultOption = {
        label: 'Please choose a primary campus',
        value: ''
    };
    const fullCampusList = objsList ? objsList.concat(defaultOption) : [defaultOption];

    return (
        <div>
            <Card>
                <CardBody>
                    <h3 className="meta-title">Accommodation</h3>
                    <div className="meta-thirds half-padding-bottom">
                        <div>
                            <span className="meta-label">Accommodation Name</span>
                            <TextControl
                                value={name}
                                onChange={(newValue) => setMeta({ ...meta, themeMeta_Accommodation_Name: newValue })}
                            />
                        </div>
                        <div>
                            <span className="meta-label">Campus</span>
                            <div className="full-width">
                                <SelectControl
                                    __nextUnconstrainedWidth='true'
                                    options={fullCampusList}
                                    onChange={(newValue) => { setMeta({ ...meta, themeMeta_Accommodation_Campus: newValue }); }}
                                    value={meta_accom_campusID}
                                />
                            </div>
                            <p className="meta-hint">New campus records can be created from the <strong>Campuses</strong> option in the main CMS menu.</p>
                        </div>
                        <div>
                            <span className="meta-label">Accommodation Price</span>
                            <TextControl
                                value={price}
                                placeholder="e.g., £219.45 per week"
                                onChange={(newValue) => setMeta({ ...meta, themeMeta_Accommodation_Price: newValue })}
                            />
                        </div>
                        
                    </div>
                    <div className="meta-halfs half-padding-bottom">
                        <div className="meta-image-control">
                            <span className="meta-label">Listing Image</span>
                            <SingleImageUpload
                                className="margin-bottom image-upload"
                                title='Listing image'
                                setMeta={(value) => setMeta({ ...meta, themeMeta_General_ListingImageID: String(value.id), themeMeta_General_ListingImageURL: value.url })}
                                url={meta_general_listingImageURL} id={meta_general_listingImageID}
                            />
                            <p className="meta-hint">This image will be used as the listing image for this coure record. Please use an appropriately sized and optimised image only.</p>
                        </div>
                        <div>
                            <span className="meta-label">Accommodation Summary</span>
                            <TextareaControl
                                value={excerpt}
                                placeholder="Short summary for this accommodation..."
                                onChange={(newValue) => setMeta({ ...meta, themeMeta_Accommodation_Excerpt: newValue })}
                            />
                        </div>
                    </div>
                    <div className="meta-full half-padding-bottom">
                        <div className="meta-image-control">
                            <span className="meta-label">Accommodation Images</span>
                            <ImageOptions
                                className="margin-bottom image-upload"
                                title="Accommodation Images"
                                images={Array.isArray(images) ? images : []}
                                setImages={handleImagesChange}
                            />
                            <p className="meta-hint">Upload one or more images for this accommodation.</p>
                        </div>
                        
                        
                    </div>
                    <div className="meta-halfs half-padding-bottom">
                        <div>
                            <span className="meta-label">Accommodation Facilities</span>
                            {Object.entries(FACILITIES_OPTIONS).map(([key, label]) => (
                                <CheckboxControl
                                    key={key}
                                    label={label}
                                    checked={facilities.includes(key)}
                                    onChange={(checked) => handleFacilitiesChange(key, checked)}
                                />
                            ))}
                        </div>
                        <div>
                            <span className="meta-label">Accommodation Features</span>
                            <div style={{ display: 'flex', gap: '8px', marginBottom: '8px' }}>
                                <TextControl
                                    value={featureInput}
                                    className="full-width"
                                    placeholder="Add a feature and press Enter"
                                    onChange={setFeatureInput}
                                    onKeyDown={e => {
                                        if (e.key === 'Enter') {
                                            e.preventDefault();
                                            handleAddFeature();
                                        }
                                    }}
                                />
                                <Button
                                    isPrimary
                                    onClick={handleAddFeature}
                                    disabled={!featureInput.trim()}
                                >
                                    Add
                                </Button>
                            </div>
                            <div>
                                {features && features.map((feature, idx) => (
                                    <div key={idx} className="meta-active-record" style={{ display: 'flex', alignItems: 'center', marginBottom: '4px' }}>
                                        {feature}
                                        <Button isSmall onClick={() => handleRemoveFeature(feature)}>remove</Button>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                    { /*}
                    <div className="meta-halfs">
                        <TextControl
                            label="Accommodation Video (URL or Embed Code Youtube)"
                            value={video}
                            onChange={(newValue) => setMeta({ ...meta, themeMeta_Accommodation_Video: newValue })}
                        />
                        <TextControl
                            label="Google Maps Location"
                            value={googleMaps}
                            onChange={(newValue) => setMeta({ ...meta, themeMeta_Accommodation_GoogleMaps: newValue })}
                        />
                    </div>
                    */ }
                </CardBody>
            </Card>
        </div>
    );
}


