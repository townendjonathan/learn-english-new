// eslint-disable-next-line import/no-extraneous-dependencies
import React from 'react';
import 'react-datepicker/dist/react-datepicker.css';
import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';
import { Card, CardBody, TextControl, ButtonGroup, Button } from '@wordpress/components';

export default function MetaCourseModule() {

	const postType = useSelect(
		(select) => select('core/editor').getCurrentPostType(),
		[]
	);
	const [meta, setMeta] = useEntityProp('postType', postType, 'meta');

	const meta_courseModule_moduleCode = meta.themeMeta_CourseModule_ModuleCode;
	const meta_courseModule_moduleOptional = meta.themeMeta_CourseModule_ModuleOptional;

	return (
		<div>
			<Card>
				<CardBody>
					<h3 className="meta-title">Course Module</h3>
					<div className="meta-halfs half-padding-bottom">
						<div className="meta-half">
							<span className="meta-label">Module Code</span>
							<TextControl
								value={meta_courseModule_moduleCode}
								onChange={(value) => setMeta({ ...meta, themeMeta_CourseModule_ModuleCode: value })}
							/>
						</div>
						<div className="meta-half">
							<span className="meta-label">Module Optional</span>
							<div>
								<Button
									variant={meta_courseModule_moduleOptional === 'default' ? 'primary' : 'secondary'}
									onClick={() => setMeta({ ...meta, themeMeta_CourseModule_ModuleOptional: 'default' })}
								>
									Default
								</Button>
								<Button
									variant={meta_courseModule_moduleOptional === 'optional' ? 'primary' : 'secondary'}
									onClick={() => setMeta({ ...meta, themeMeta_CourseModule_ModuleOptional: 'optional' })}
								>
									Optional
								</Button>
							</div>
						</div>
					</div>
				</CardBody>
			</Card>
		</div>
	);
}


