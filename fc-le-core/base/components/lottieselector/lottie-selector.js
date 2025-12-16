import React from 'react';
import { __ } from '@wordpress/i18n';
import {
    PanelBody,
    PanelRow,
    ToggleControl,
    CustomSelectControl
} from '@wordpress/components';
import { callLottieEles } from '../../lottie-function.js';


export default class LottieSelector extends React.Component {

    render() {
        const { attributes, setAttributes, postOptions, newArray, onChange, theValue } = this.props;

        //Pull through thisArray from the lottie-loop.js file give it an extra option of 'select option'

        //callLottieEles();

        return (

            <>
                <PanelBody>
                    <PanelRow>
                        <fieldset>
                            {/* <ToggleControl
                                label="Loop lottie."
                                help={
                                    lottie_loop
                                        ? 'Loop lottie'
                                        : 'Play lottie once'
                                }
                                checked={lottie_loop}
                                onChange={() => {
                                    setAttributes({ lottie_loop: !lottie_loop })
                                }}
                            /> */}
                        </fieldset>
                    </PanelRow>
                </PanelBody>
                <PanelBody>
                    <PanelRow> 
                        <CustomSelectControl
                            __nextUnconstrainedWidth='true'
                            label={__('Select a lottie:')}
                            value={theValue}
                            onChange={onChange}
                            options={newArray}
                            className="full-width"
                        />
                    </PanelRow>
                </PanelBody>
            </>
        );
    };
}