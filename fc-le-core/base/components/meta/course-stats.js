// eslint-disable-next-line import/no-extraneous-dependencies
import React from 'react';
import { useState } from 'react';
import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';
import { Card, CardBody, TextControl, SelectControl, TextareaControl, ButtonGroup, Button } from '@wordpress/components';
import { SingleImageUpload } from '../../fc-components';

export default function MetaCourseStats() {

	const postType = useSelect(
		(select) => select('core/editor').getCurrentPostType(),
		[]
	);
	const [meta, setMeta] = useEntityProp('postType', postType, 'meta');

	const meta_stats_show = meta.themeMeta_Course_Stats_Show;

    const [statItems, setStatItems] = useState(() => {
        try {
            return meta.themeMeta_Course_Stats
            ? JSON.parse(meta.themeMeta_Course_Stats)
            : Array.from({ length: 3 }, () => ({
                title: '',
                subTitle: '',
                detail: '',
                }));
        } catch (e) {
            console.warn('Failed to parse saved stats, initializing empty:', e);
            return Array.from({ length: 3 }, () => ({
                title: '',
                subTitle: '',
                detail: '',
            }));
        }
    });

    const handleChange = (index, field, value) => {
        const updated = [...statItems];
        updated[index][field] = value;
        setStatItems(updated);

        setMeta({ ...meta, themeMeta_Course_Stats: JSON.stringify(updated) });
    };
    
    //const savedStats = JSON.parse(meta.themeMeta_Course_Stats);

    return (
        <div>
            <Card>
                <CardBody>
                    <h3 className="meta-title">Course Stat Settings</h3>
                    <div className="meta-full min-padding-bottom">
                        <div>
                            <span className="meta-label">Show Stats?</span>
                            <ButtonGroup>
                                <Button
                                    variant={meta_stats_show === 'show' ? 'primary' : 'secondary'}
                                    onClick={() => setMeta({ ...meta, themeMeta_Course_Stats_Show: 'show' })}
                                >
                                    Show
                                </Button>
                                <Button
                                    variant={meta_stats_show === 'hide' ? 'primary' : 'secondary'}
                                    onClick={() => setMeta({ ...meta, themeMeta_Course_Stats_Show: 'hide' })}
                                >
                                    Hide
                                </Button>
                            </ButtonGroup>
                        </div>
                    </div>
                    {/* Loop from 1 to 3 */}
                    <div className="meta-thirds min-padding-bottom">
                        {[1, 2, 3].map((i) => (
                            <div key={i} className="course-stat-item">
                                <h3 className="min-padding-bottom">Stat {i}</h3>
                                <div className="min-padding-bottom">
                                    <span className="meta-label">Title</span>
                                    <TextControl
                                        className={`full-width course-stat-${i}-title`}
                                        value={statItems[i-1].title}
                                        placeholder=""
                                        onChange={(newValue) => handleChange(i-1, 'title', newValue)}
                                    />
                                </div>
                                <div className="min-padding-bottom">
                                    <span className="meta-label">Sub Title</span>
                                    <TextControl
                                        className={`full-width course-stat-${i}-subtitle`}
                                        value={statItems[i-1].subTitle}
                                        placeholder=""
                                        onChange={(newValue) => handleChange(i-1, 'subTitle', newValue)}
                                    />
                                </div>
                                <div className="min-padding-bottom">
                                    <span className="meta-label">Detail</span>
                                    <TextareaControl
                                        className={`full-width course-stat-${i}-detail`}
                                        value={statItems[i-1].detail}
                                        placeholder=""
                                        onChange={(newValue) => handleChange(i-1, 'detail', newValue)}
                                    />
                                </div>
                            </div>
                        ))}
                    </div>
                </CardBody>
            </Card>
        </div>
    );
}


