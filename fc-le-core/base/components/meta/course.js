// eslint-disable-next-line import/no-extraneous-dependencies
import React from 'react';
import DatePicker from 'react-datepicker';
import 'react-datepicker/dist/react-datepicker.css';
import { format } from 'date-fns';
import { useState } from '@wordpress/element';
import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';
import { Card, CardBody, TextControl, SelectControl, TextareaControl, ButtonGroup, Button, ComboboxControl } from '@wordpress/components';
import { SingleImageUpload } from '../../fc-components';

export default function MetaCourse() {

	const postType = useSelect(
		(select) => select('core/editor').getCurrentPostType(),
		[]
	);
	const [meta, setMeta] = useEntityProp('postType', postType, 'meta');
	
    const meta_general_listingImageURL = meta.themeMeta_General_ListingImageURL;
	const meta_general_listingImageID = meta.themeMeta_General_ListingImageID;	
	const meta_general_listingExcerpt = meta.themeMeta_All_Excerpt;

    const meta_course_startDate = meta.themeMeta_Course_Start;
    const meta_course_length = meta.themeMeta_Course_Length;
    const meta_course_campusID = meta.themeMeta_Course_CampusID;

    const meta_course_buttonText = meta.themeMeta_Course_ButtonText;
    const meta_course_buttonURL = meta.themeMeta_Course_ButtonURL;

    const meta_course_ucasCode = meta.themeMeta_Course_UCASCode;
    const meta_course_institutionCode = meta.themeMeta_Course_InstitutionCode;
    const meta_course_kisID = meta.themeMeta_Course_KISID;
    const meta_course_kisMode = meta.themeMeta_Course_KISMode;

    const modeOptions = [
        {
            label: 'Full Time',
            value: 'FullTime'
        },
        {
            label: 'Part Time',
            value: 'PartTime'
        }
    ];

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


    const [search, setSearch] = useState('');
    const posts = useSelect(
        (select) => {
            return select('core').getEntityRecords('postType', 'course', {
                search: search,
                per_page: -1, // fetch matching results only
            });
        },
        [search]
    );
    const options = posts?.map(post => ({ label: post.title.rendered, value: post.id })) || [];
    const selectedRelatedCourseIds = meta.themeMeta_Course_RelatedCourseIDs
        ? meta.themeMeta_Course_RelatedCourseIDs.split(',').map(Number)
        : [];
    const addRelatedCourse = (id) => {
        const current = meta.themeMeta_Course_RelatedCourseIDs ? meta.themeMeta_Course_RelatedCourseIDs.split(',').map(Number) : [];
        if (!current.includes(id)) {
            const newSelected = [...current, id];
            setMeta({ themeMeta_Course_RelatedCourseIDs: newSelected.join(',') }); // store as comma-separated string
        }
        setSearch('');
    };
    const removeRelatedCourse = (id) => {
        const current = meta.themeMeta_Course_RelatedCourseIDs ? meta.themeMeta_Course_RelatedCourseIDs.split(',').map(Number) : [];
        const newSelected = current.filter(c => c !== id);
        setMeta({ themeMeta_Course_RelatedCourseIDs: newSelected.join(',') }); // save string
    };

	return (
		<div>
			<Card>
				<CardBody>
					<h3 className="meta-title">Course Settings</h3>
					<div className="meta-halfs min-padding-bottom">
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
							<span className="meta-label">Listing Summary Description</span>
							<TextareaControl
								className="full-width"
								value={meta_general_listingExcerpt}
								placeholder=""
								onChange={(newValue) => { setMeta({ ...meta, themeMeta_All_Excerpt: newValue });}}
							/>
						</div>
					</div>
                    <div className="meta-thirds min-padding-bottom">
                        <div>
                            <span className="meta-label">Campus</span>
                            <div className="full-width">
                                <SelectControl
                                    __nextUnconstrainedWidth='true'
                                    options={fullCampusList}
                                    onChange={(newValue) => { setMeta({ ...meta, themeMeta_Course_CampusID: newValue }); }}
                                    value={meta_course_campusID}
                                />
                            </div>
                            <p className="meta-hint">New campus records can be created from the <strong>Campuses</strong> option in the main CMS menu.</p>
                        </div>
                        <div>
                            <span className="meta-label">Course Start Date</span>
                            <div className="full-width">
                                <DatePicker 
                                    className="full-width"
                                    selected={meta_course_startDate}
                                    placeholderText="Click to see date picker"
                                    onChange={( newDate ) => { setMeta({ ...meta, themeMeta_Course_Start: format(newDate, 'yyyy-MM-dd') });}}
                                    dateFormat="dd/MM/yyyy" 
                                />
                            </div>
                        </div>
                        <div>
                            <span className="meta-label">Course Length Detail</span>
                            <TextControl
                                className="full-width"
                                value={meta_course_length}
                                placeholder=""
                                onChange={(newValue) => { setMeta({ ...meta, themeMeta_Course_Length: newValue });}}
                            />
                        </div>
                    </div>
                    <div className="meta-halfs no-padding-bottom">
                        <div>
                            <span className="meta-label">Course Button Text</span>
                            <TextControl
                                className="full-width"
                                value={meta_course_buttonText}
                                placeholder=""
                                onChange={(newValue) => { setMeta({ ...meta, themeMeta_Course_ButtonText: newValue });}}
                            />
                        </div>
                        <div>
                            <span className="meta-label">Course Button URL</span>
                            <TextControl
                                className="full-width"
                                value={meta_course_buttonURL}
                                placeholder=""
                                onChange={(newValue) => { setMeta({ ...meta, themeMeta_Course_ButtonURL: newValue });}}
                            />
                        </div>
                    </div>
                    <div className="meta-quarts min-padding-bottom">
                        <div>
                            <span className="meta-label">UCAS Code</span>
                            <TextControl
                                className="full-width"
                                value={meta_course_ucasCode}
                                placeholder=""
                                onChange={(newValue) => { setMeta({ ...meta, themeMeta_Course_UCASCode: newValue });}}
                            />
                        </div>
                        <div>
                            <span className="meta-label">Institution Code</span>
                            <TextControl
                                className="full-width"
                                value={meta_course_institutionCode}
                                placeholder=""
                                onChange={(newValue) => { setMeta({ ...meta, themeMeta_Course_InstitutionCode: newValue });}}
                            />
                        </div>
                        <div>
                            <span className="meta-label">Kis Course ID</span>
                            <TextControl
                                className="full-width"
                                value={meta_course_kisID}
                                placeholder=""
                                onChange={(newValue) => { setMeta({ ...meta, themeMeta_Course_KISID: newValue });}}
                            />
                        </div>
                        <div>
                            <span className="meta-label">Kis Mode</span>
                            <SelectControl
                                __nextUnconstrainedWidth='true'
                                options={modeOptions}
                                onChange={(newValue) => { setMeta({ ...meta, themeMeta_Course_KISMode: newValue }); }}
                                value={meta_course_kisMode}
                            />
                        </div>
                    </div>
                    <div className="meta-halfs min-padding-bottom">
                        <div>
                            <span className='meta-label'>Choose Related Courses</span>
                            <ComboboxControl
                                value=""
                                onChange={(id) => addRelatedCourse(Number(id))}
                                options={ options }
                                multiple
                                onFilterValueChange={ setSearch } // live search
                            />
                            <p className="meta-hint">Search for active courses and select to add them as related courses.</p>
                        </div>
                        <div>
                            <span className='meta-label'>Active Related Courses</span>
                            <div style={{ marginTop: '0.5em' }}>
                                {selectedRelatedCourseIds.map(id => {
                                    const post = options.find(p => p.value === id) || { label: `Course #${id}` };
                                    return (
                                        <span key={id} className="meta-active-record">
                                            {post.label}{' '}
                                            <Button isSmall onClick={() => removeRelatedCourse(id)}>remove</Button>
                                        </span>
                                    );
                                })}
                            </div>
                        </div>
                    </div>
				</CardBody>
			</Card>
		</div>
	);
}


