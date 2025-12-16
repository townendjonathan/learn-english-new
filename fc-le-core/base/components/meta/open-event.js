// eslint-disable-next-line import/no-extraneous-dependencies
import React from 'react';
import DatePicker from 'react-datepicker';
import 'react-datepicker/dist/react-datepicker.css';
import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';
import { Card, CardBody, TextControl, SelectControl, TextareaControl } from '@wordpress/components';
import { format } from 'date-fns';

export default function MetaOpenEvent() {

	const postType = useSelect(
		(select) => select('core/editor').getCurrentPostType(),
		[]
	);
	const [meta, setMeta] = useEntityProp('postType', postType, 'meta');
	
	const meta_event_date = meta.themeMeta_Event_Date;
	const meta_event_time = meta.themeMeta_Event_Time;
	const meta_event_timeFullFormat = meta.themeMeta_Event_TimeFullFormat;
	
	return (
		<div>
			<Card>
				<CardBody>
					<h3 className="meta-title">Open Event Settings</h3>
					<div className="meta-thirds no-padding-bottom">
						<div>
							<span className="meta-label">Open Event Date</span>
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
							<span className="meta-label">Open Event Start Time</span>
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
							<span className="meta-label">Open Event Targetting</span>
							<div className="full-width">
								<p className="meta-hint">An Open Event <strong>MUST</strong> have an associated <strong>Open Event Type</strong> in order to display on course pages.</p>
								<p className="meta-hint">If you assign specific <strong>Learning Levels</strong> and/or <strong>Departments</strong> to this open event, then it will only display on courses that have the same association.</p>
								<p className="meta-hint">Leave these associations blank for this to be a globally promoted Open Event.</p>
							</div>
						</div>
					</div>
				</CardBody>
			</Card>
		</div>
	);
}


