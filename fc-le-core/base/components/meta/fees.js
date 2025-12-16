// eslint-disable-next-line import/no-extraneous-dependencies
import React from 'react';
import 'react-datepicker/dist/react-datepicker.css';
import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';
import { Card, CardBody, TextareaControl, TextControl } from '@wordpress/components';
import { SingleImageUpload } from '../../fc-components';

export default function MetaFees() {

	const postType = useSelect(
		(select) => select('core/editor').getCurrentPostType(),
		[]
	);
	const [meta, setMeta] = useEntityProp('postType', postType, 'meta');

	const meta_fees_label1 = meta.themeMeta_Fees_FeeLabel_1;
	const meta_fees_cost1 = meta.themeMeta_Fees_FeeCost_1;
	const meta_fees_detail1 = meta.themeMeta_Fees_FeeDetail_1;

	const meta_fees_label2 = meta.themeMeta_Fees_FeeLabel_2;
	const meta_fees_cost2 = meta.themeMeta_Fees_FeeCost_2;
	const meta_fees_detail2 = meta.themeMeta_Fees_FeeDetail_2;

	const meta_fees_label3 = meta.themeMeta_Fees_FeeLabel_3;
	const meta_fees_cost3 = meta.themeMeta_Fees_FeeCost_3;
	const meta_fees_detail3 = meta.themeMeta_Fees_FeeDetail_3;

	const meta_fees_label4 = meta.themeMeta_Fees_FeeLabel_4;
	const meta_fees_cost4 = meta.themeMeta_Fees_FeeCost_4;
	const meta_fees_detail4 = meta.themeMeta_Fees_FeeDetail_4;

	const feeFields = [
		{
			label: meta_fees_label1,
			cost: meta_fees_cost1,
			detail: meta_fees_detail1,
			labelKey: 'themeMeta_Fees_FeeLabel_1',
			costKey: 'themeMeta_Fees_FeeCost_1',
			detailKey: 'themeMeta_Fees_FeeDetail_1',
		},
		{
			label: meta_fees_label2,
			cost: meta_fees_cost2,
			detail: meta_fees_detail2,
			labelKey: 'themeMeta_Fees_FeeLabel_2',
			costKey: 'themeMeta_Fees_FeeCost_2',
			detailKey: 'themeMeta_Fees_FeeDetail_2',
		},
		{
			label: meta_fees_label3,
			cost: meta_fees_cost3,
			detail: meta_fees_detail3,
			labelKey: 'themeMeta_Fees_FeeLabel_3',
			costKey: 'themeMeta_Fees_FeeCost_3',
			detailKey: 'themeMeta_Fees_FeeDetail_3',
		},
		{
			label: meta_fees_label4,
			cost: meta_fees_cost4,
			detail: meta_fees_detail4,
			labelKey: 'themeMeta_Fees_FeeLabel_4',
			costKey: 'themeMeta_Fees_FeeCost_4',
			detailKey: 'themeMeta_Fees_FeeDetail_4',
		},
	];

	return (
		<div>
			<Card>
				<CardBody>
					<h3 className="meta-title">Tuition Fees</h3>
					<div className="meta-quarts">
						{feeFields.map((fee, idx) => (
							<div key={idx}>
								<div className="min-padding-bottom">
									<span className="meta-label">Fee Label</span>
									<TextControl
										value={fee.label}
										placeholder="eg. UK Fees"
										onChange={(value) =>
											setMeta({ ...meta, [fee.labelKey]: value })
										}
									/>
								</div>
								<div className="min-padding-bottom">
									<span className="meta-label">Fee Cost / Amount</span>
									<TextControl
										placeholder="eg. £9,535"
										value={fee.cost}
										onChange={(value) =>
											setMeta({ ...meta, [fee.costKey]: value })
										}
									/>
								</div>
								<div>
									<span className="meta-label">Fee Additional Detail</span>
									<TextareaControl
										placeholder="eg. Specific qualification details or additions etc"
										value={fee.detail}
										onChange={(value) =>
											setMeta({ ...meta, [fee.detailKey]: value })
										}
									/>
									<p className="meta-hint">Provide if applicable</p>
								</div>
							</div>
						))}
					</div>
				</CardBody>
			</Card>
		</div>
	);
}


