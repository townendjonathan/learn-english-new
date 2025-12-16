// eslint-disable-next-line import/no-extraneous-dependencies
import React from 'react';
import { useState } from '@wordpress/element';
import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';
import { Card, CardBody, TextControl, TextareaControl, Button } from '@wordpress/components';
import { SingleImageUpload } from '../../fc-components';

export default function MetaCampus() {
    const postType = useSelect(
        (select) => select('core/editor').getCurrentPostType(),
        []
    );
    const [meta, setMeta] = useEntityProp('postType', postType, 'meta');

    // Meta fields
    const meta_campus_directions = meta.themeMeta_Campus_Directions || '';
    const meta_campus_information = meta.themeMeta_Campus_information || '';
    const meta_campus_imageID = meta.themeMeta_Campus_ImageID || '';
    const meta_campus_imageURL = meta.themeMeta_Campus_ImageURL || '';
    const features = meta.themeMeta_Campus_Features || [];

    // Checkbox handler for features
    const handleFeaturesChange = (option, checked) => {
        const newFeatures = checked
            ? [...features, option]
            : features.filter((item) => item !== option);
        setMeta({ ...meta, themeMeta_Campus_Features: newFeatures });
    };

    const [featureInput, setFeatureInput] = useState('');

    // Add feature handler
    const handleAddFeature = () => {
        const trimmed = featureInput.trim();
        if (trimmed && !features.includes(trimmed)) {
            setMeta({ ...meta, themeMeta_Campus_Features: [...features, trimmed] });
            setFeatureInput('');
        }
    };

    // Remove feature handler
    const handleRemoveFeature = (feature) => {
        setMeta({ ...meta, themeMeta_Campus_Features: features.filter(f => f !== feature) });
    };

    return (
        <div>
            <Card>
                <CardBody>
                    <h3 className="meta-title">Campus Settings</h3>
                    <div className="meta-halfs min-padding-bottom">
                        <div className="meta-image-control">
                            <span className="meta-label">Campus Image</span>
                            <SingleImageUpload
                                className="margin-bottom image-upload"
                                title='Campus image'
                                setMeta={(value) => setMeta({ 
                                    ...meta, 
                                    themeMeta_Campus_ImageID: String(value.id), 
                                    themeMeta_Campus_ImageURL: value.url 
                                })}
                                url={meta_campus_imageURL}
                                id={meta_campus_imageID}
                            />
                            <p className="meta-hint">Upload an image representing this campus.</p>
                        </div>
                        <div>
                            <span className="meta-label">Campus Directions URL</span>
                            <TextControl
                                className="full-width"
                                value={meta_campus_directions}
                                placeholder="Enter campus directions"
                                onChange={(newValue) => { setMeta({ ...meta, themeMeta_Campus_Directions: newValue });}}
                            />
                        </div>
                    </div>
                    <div className="meta-halfs min-padding-bottom">
                        <div>
                            <span className="meta-label">Campus Information</span>
                            <TextareaControl
                                className="full-width"
                                value={meta_campus_information}
                                placeholder="Enter campus information"
                                onChange={(newValue) => { setMeta({ ...meta, themeMeta_Campus_information: newValue });}}
                            />
                        </div>
                        <div>
                            <span className="meta-label">Accommodation Features</span>
                            <div style={{ display: 'flex', gap: '8px', marginBottom: '8px' }}>
                                <TextControl
                                    value={featureInput}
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
                                {features.map((feature, idx) => (
                                    <div key={idx} style={{ display: 'flex', alignItems: 'center', marginBottom: '4px' }}>
                                        <span>{feature}</span>
                                        <Button
                                            isLink
                                            isDestructive
                                            onClick={() => handleRemoveFeature(feature)}
                                            style={{ marginLeft: '8px' }}
                                        >
                                            Remove
                                        </Button>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                </CardBody>
            </Card>
        </div>
    );
}


