// eslint-disable-next-line import/no-extraneous-dependencies
import React from 'react';
import DatePicker from 'react-datepicker';
import 'react-datepicker/dist/react-datepicker.css';
import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';
import { Card, CardBody, TextControl, TextareaControl, SelectControl } from '@wordpress/components';
import { SingleImageUpload } from '../../fc-components';
import { format } from 'date-fns';

export default function MetaEvents() {

	const postType = useSelect(
		(select) => select('core/editor').getCurrentPostType(),
		[]
	);
	const [meta, setMeta] = useEntityProp('postType', postType, 'meta');

	const meta_event_date = meta.themeMeta_Event_Date;
	const meta_event_time = meta.themeMeta_Event_Time;
	const meta_event_timeFullFormat = meta.themeMeta_Event_TimeFullFormat;

	const meta_event_endDate = meta.themeMeta_Event_EndDate;
	const meta_event_endTime = meta.themeMeta_Event_EndTime;
	const meta_event_endTimeFullFormat = meta.themeMeta_Event_EndTimeFullFormat;

	const meta_event_venue = meta.themeMeta_Event_Venue;
	const meta_event_url = meta.themeMeta_Event_URL;

	const meta_general_listingImageURL = meta.themeMeta_General_ListingImageURL;
	const meta_general_listingImageID = meta.themeMeta_General_ListingImageID;	
	const meta_general_listingExcerpt = meta.themeMeta_All_Excerpt;

	const postObjs = useSelect((select) => {
		return select('core').getEntityRecords('postType', 'event_venue', {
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
		label: 'Please choose a venue',
		value: ''
	};
	const fullVenuesList = objsList ? objsList.concat(defaultOption) : [defaultOption];

	return (
		<div>
			<Card>
				<CardBody>
					<h3 className="meta-title">Event</h3>
					<div className="meta-quarts no-padding-bottom">
						<div>
							<span className="meta-label">Event Date</span>
							<div className="full-width">
								<DatePicker 
									className="full-width"
									selected={meta_event_date}
									placeholderText="Click to see date picker"
									onChange={( newDate ) => { setMeta({ ...meta, themeMeta_Event_Date: format(newDate, 'yyyy-MM-dd') });}}
									dateFormat="dd/MM/yyyy" 
								/>
							</div>
						</div>
						<div>
							<span className="meta-label">Event End Date</span>
							<div className="full-width">
								<DatePicker 
									className="full-width"
									selected={meta_event_endDate} 
									placeholderText="Click to see date picker"
									onChange={( newDate ) => { setMeta({ ...meta, themeMeta_Event_EndDate: newDate });}} 
									dateFormat="dd/MM/yyyy" 
								/>
							</div>
						</div>
						<div>
							<span className="meta-label">Event Time</span>
							<div className="full-width">
								<DatePicker 
									className="full-width"
									selected={meta_event_timeFullFormat ? new Date(meta_event_timeFullFormat) : null}
									placeholderText="Click to see time picker"
									onChange={( newDate ) => { 
										setMeta({ 
											...meta, 
											themeMeta_Event_Time: format(newDate, 'HH:mm'),
											themeMeta_Event_TimeFullFormat: newDate 
										});
									}}
									dateFormat="HH:mm" 
									showTimeSelect
									showTimeSelectOnly
									timeIntervals={15}
								/>
							</div>
						</div>
						<div>
							<span className="meta-label">Event End Time</span>
							<div className="full-width">
								<DatePicker
									className="full-width"
									selected={meta_event_endTimeFullFormat ? new Date(meta_event_endTimeFullFormat) : null}
									placeholderText="Click to see time picker"
									onChange={( newDate ) => { 
										setMeta({ 
											...meta, 
											themeMeta_Event_EndTime: format(newDate, 'HH:mm'),
											themeMeta_Event_EndTimeFullFormat: newDate 
										});
									}}
									dateFormat="HH:mm"
									showTimeSelect
									showTimeSelectOnly
									timeIntervals={15}
								/>
							</div>
						</div>
					</div>
					<div className="meta-full half-padding-bottom">
						<p className="meta-hint">Event Date is required for this event to display. End Date, Time and End Time are all optional.</p>
					</div>
					<div className="meta-halfs half-padding-bottom">
						<div>
							<span className="meta-label">Event Venue</span>
							<div className="full-width">
								<SelectControl
									__nextUnconstrainedWidth='true'
									options={fullVenuesList}
									onChange={(newValue) => { setMeta({ ...meta, themeMeta_Event_Venue: newValue }); }}
									value={meta_event_venue}
								/>
							</div>
							<p className="meta-hint">New venues can be created from the <strong>Events Venues</strong> option in the main CMS menu.</p>
						</div>
						<div>
							<span className="meta-label">Event Website / Booking URL</span>
							<TextControl
								className="full-width"
								value={meta_event_url}
								placeholder="URL for the event website or booking page..."
								onChange={(newValue) => { setMeta({ ...meta, themeMeta_Event_URL: newValue });}}
							/>
						</div>
					</div>
					<div className="meta-thirds half-padding-bottom">
						<div className="meta-image-control">
							<span className="meta-label">Listing image</span>
							<SingleImageUpload
								className="margin-bottom image-upload"
								title='Listing image'
								setMeta={(value) => setMeta({ ...meta, themeMeta_General_ListingImageID: String(value.id), themeMeta_General_ListingImageURL: value.url })}
								url={meta_general_listingImageURL} id={meta_general_listingImageURL}
							/>
							<p className="meta-hint">This image will be used as the listing image for this news item. Please use an appropriately sized and optimised image only.</p>
						</div>
						<div>
							<span className="meta-label">Listing snippet</span>
							<TextareaControl
								className="full-width"
								value={meta_general_listingExcerpt}
								placeholder="Excerpt for the listing..."
								onChange={(newValue) => { setMeta({ ...meta, themeMeta_All_Excerpt: newValue });}}
							/>
							<p className="meta-hint">This excerpt will be displayed on the listing block for this news item.</p>
						</div>
					</div>
				</CardBody>
			</Card>
		</div>
	);
}


