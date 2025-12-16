// eslint-disable-next-line import/no-extraneous-dependencies
import React from 'react';
import 'react-datepicker/dist/react-datepicker.css';
import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';
import { Card, CardBody, TextControl, TextareaControl, ButtonGroup, Button } from '@wordpress/components';

export default function MetaEventVenue() {

	const postType = useSelect(
		(select) => select('core/editor').getCurrentPostType(),
		[]
	);
	const [meta, setMeta] = useEntityProp('postType', postType, 'meta');

	const meta_venue_address = meta.themeMeta_Venue_Address;
	const meta_venue_phone = meta.themeMeta_Venue_Phone;
    const meta_venue_website = meta.themeMeta_Venue_Website;

	return (
		<div>
			<Card>
				<CardBody>
					<h3 className="meta-title">Event Venue</h3>
					<div className="meta-halfs half-padding-bottom">
						<div className="meta-half">
							<span className="meta-label">Venue Address</span>
							<TextareaControl
								value={meta_venue_address}
								onChange={(value) => setMeta({ ...meta, themeMeta_Venue_Address: value })}
							/>
						</div>
						<div className="meta-half">
							<div className='half-padding-bottom'>
                                <span className="meta-label">Venue Phone</span>
                                <TextControl
                                    value={meta_venue_phone}
                                    onChange={(value) => setMeta({ ...meta, themeMeta_Venue_Phone: value })}
                                />
                            </div>
                            <div className="">
                                <span className="meta-label">Venue Website</span>
                                <TextControl
                                    value={meta_venue_website}
                                    onChange={(value) => setMeta({ ...meta, themeMeta_Venue_Website: value })}
                                />
                            </div>
						</div>
					</div>
				</CardBody>
			</Card>
		</div>
	);
}






