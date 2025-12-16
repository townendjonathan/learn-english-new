// eslint-disable-next-line import/no-extraneous-dependencies
import React from 'react';

import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';
import { RichText } from '@wordpress/block-editor';
import { Card, CardBody, TextControl, SelectControl, TextareaControl, ButtonGroup, Button } from '@wordpress/components';
import { SingleImageUpload } from '../../fc-components';

export default function MetaCourseBanner() {

	const postType = useSelect(
		(select) => select('core/editor').getCurrentPostType(),
		[]
	);
	const [meta, setMeta] = useEntityProp('postType', postType, 'meta');

	const meta_banner_imageID = meta.themeMeta_Course_Banner_ImageID;
	const meta_banner_imageURL = meta.themeMeta_Course_Banner_ImageURL;

	const meta_banner_layout = meta.themeMeta_Course_Banner_Layout;
	const meta_thin_layout = meta.themeMeta_Course_Thin_Layout;

	const meta_banner_overrideTitle = meta.themeMeta_Course_Banner_OverrideTitle;
	const meta_banner_positioningTitle = meta.themeMeta_Course_Banner_PositioningTitle;
	const meta_banner_otherText = meta.themeMeta_Course_Banner_OtherText;
	const meta_banner_otherList = meta.themeMeta_Course_Banner_OtherList || '<li></li>';

	const meta_banner_buttonText = meta.themeMeta_Course_Banner_ButtonText;
	const meta_banner_buttonURL = meta.themeMeta_Course_Banner_ButtonURL;

	return (
		<div>
			<Card>
				<CardBody>
					<h3 className="meta-title">Course Banner Settings</h3>
					<div className="meta-halfs min-padding-bottom">
						<div className="meta-image-control">
							<span className="meta-label">Banner Image</span>
							<SingleImageUpload
								className="margin-bottom image-upload"
								title='Banner image'
								setMeta={(value) => setMeta({ ...meta, themeMeta_Course_Banner_ImageID: String(value.id), themeMeta_Course_Banner_ImageURL: value.url })}
								url={meta_banner_imageURL} id={meta_banner_imageID}
							/>
						</div>
						<div>
							<div className="min-padding-bottom">
								<span className="meta-label">Banner Layout</span>
								<ButtonGroup>
									<Button
										variant={meta_banner_layout === 'standard' ? 'primary' : 'secondary'}
										onClick={() => setMeta({ ...meta, themeMeta_Course_Banner_Layout: 'standard' })}
									>
										Standard
									</Button>
									<Button
										variant={meta_banner_layout === 'split' ? 'primary' : 'secondary'}
										onClick={() => setMeta({ ...meta, themeMeta_Course_Banner_Layout: 'split' })}
									>
										Split
									</Button>
									<Button
										variant={meta_banner_layout === 'plain' ? 'primary' : 'secondary'}
										onClick={() => setMeta({ ...meta, themeMeta_Course_Banner_Layout: 'plain' })}
									>
										Plain
									</Button>
								</ButtonGroup>
								<p className="meta-hint"><strong>Split</strong> will make use of the "Quick View Details" available to set via the <strong>Course</strong> meta tab</p>
							</div>
							<div className="min-padding-bottom">
								<span className="meta-label">Thin Banner Layout</span>
								<ButtonGroup>
									<Button
										variant={meta_thin_layout === 'standard' ? 'primary' : 'secondary'}
										onClick={() => setMeta({ ...meta, themeMeta_Course_Thin_Layout: 'standard' })}
									>
										Standard
									</Button>
									<Button
										variant={meta_thin_layout === 'thin' ? 'primary' : 'secondary'}
										onClick={() => setMeta({ ...meta, themeMeta_Course_Thin_Layout: 'thin' })}
									>
										Thin
									</Button>
								</ButtonGroup>
								<p className="meta-hint"><strong>Thin</strong> will reduce the height of the banner for a more compact look</p>
							</div>
							<div>
								<span className="meta-label">Information</span>
								<p className="meta-hint">Additional information that may output on the hero banner, such as UCAS code, primary campus and course length can be managed via the <strong>Course</strong> meta tab.</p>
							</div>
						</div>
					</div>
					<div className="meta-halfs min-padding-bottom">
						<div>
							<div className="no-padding-bottom">
								<span className="meta-label">Banner Override Title</span>
								<TextControl
									className="full-width"
									value={meta_banner_overrideTitle}
									placeholder=""
									onChange={(newValue) => { setMeta({ ...meta, themeMeta_Course_Banner_OverrideTitle: newValue });}}
								/>
							</div>
							<div className="min-padding-bottom">
								<span className="meta-label">Banner Positioning Title</span>
								<TextControl
									className="full-width"
									value={meta_banner_positioningTitle}
									placeholder=""
									onChange={(newValue) => { setMeta({ ...meta, themeMeta_Course_Banner_PositioningTitle: newValue });}}
								/>
							</div>
							<div className="no-padding-bottom">
								<span className="meta-label">Banner Button Text</span>
								<TextControl
									className="full-width"
									value={meta_banner_buttonText}
									placeholder=""
									onChange={(newValue) => { setMeta({ ...meta, themeMeta_Course_Banner_ButtonText: newValue });}}
								/>
							</div>
							<div>
								<span className="meta-label">Banner Button URL</span>
								<TextControl
									className="full-width"
									value={meta_banner_buttonURL}
									placeholder=""
									onChange={(newValue) => { setMeta({ ...meta, themeMeta_Course_Banner_ButtonURL: newValue });}}
								/>
							</div>
						</div>
						{(meta_banner_layout === 'standard' || meta_banner_layout === 'plain') &&
						<div>
							<span className="meta-label">Banner Additional Text</span>
							<RichText
								tagName="p"
								value={meta_banner_otherText}
								onChange={(newValue) => { setMeta({ ...meta, themeMeta_Course_Banner_OtherText: newValue });}}
								placeholder="Additional information"
							/>
						</div>
						}
						{meta_banner_layout === 'split' &&
						<div>
							<span className="meta-label">Banner Features List</span>
							<RichText
								tagName="ul"
								multiline="li"
								value={meta_banner_otherList}
								onChange={(newValue) => { setMeta({ ...meta, themeMeta_Course_Banner_OtherList: newValue });}}
								placeholder="Add list items…"
							/>
						</div>
						}
					</div>
				</CardBody>
			</Card>
		</div>
	);
}


