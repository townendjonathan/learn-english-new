// eslint-disable-next-line import/no-extraneous-dependencies
import React from 'react';
import { Card, CardBody } from '@wordpress/components';
export default function MetaInstruction() {

	return (
		<div>
			<Card>
				<CardBody>
					<h3 className="meta-title">Information and Instructions</h3>
					<div className="meta-halfs min-padding-bottom">
						<div>
							<p className="meta-content">You can manage all additional settings for the record in this section.</p>
							<p className="meta-content"><strong>General</strong> contains standard settings used for all / most content records in the site.</p>
							<p className="meta-content">Any additional tabs will contain settings specific to the record type you are currently editing.</p>
						</div>
						<div>
							<p className="meta-content">When editing a content record, please ensure you check this area to ensure you have provided all relevant information.</p>
							<p className="meta-content">Missing information in this area may result in incorrect output or behaviour on the front end.</p>
						</div>
					</div>
				</CardBody>
			</Card>
		</div>
	);
}