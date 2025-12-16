// eslint-disable-next-line import/no-extraneous-dependencies
import React from 'react';
import 'react-datepicker/dist/react-datepicker.css';
import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';
import { Card, CardBody, TextControl, ButtonGroup, Button } from '@wordpress/components';
import { SingleImageUpload } from '../../fc-components';

export default function MetaNews() {

	const postType = useSelect(
		(select) => select('core/editor').getCurrentPostType(),
		[]
	);
	const [meta, setMeta] = useEntityProp('postType', postType, 'meta');
	
	const meta_module_optional = meta.themeMeta_Module_Optional;
	const meta_module_code = meta.themeMeta_Module_Code;


	return (
		<div>
			<Card>
				<CardBody>
					<h3 className="meta-title">Course Module</h3>
					<div className="meta-halfs half-padding-bottom">
						<div>
							<span className="meta-label">Listing snippet</span>
							<TextControl
								className="full-width"
								value={meta_module_code}
								onChange={(newValue) => { setMeta({ ...meta, themeMeta_Module_Code: newValue });}}
							/>
						</div>
						<div>
							<span className="meta-label">Is this a featured article?</span>
                                <div>
                                    <Button
                                        variant={themeMeta_Module_Optional === 'default' ? 'primary' : 'secondary'}
                                        onClick={() => setMeta({ ...meta, themeMeta_Module_Optional: 'default' })}
                                    >
                                        Default
                                    </Button>
                                    <Button
                                        variant={themeMeta_Module_Optional === 'optional' ? 'primary' : 'secondary'}
                                        onClick={() => setMeta({ ...meta, themeMeta_Module_Optional: 'optional' })}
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


