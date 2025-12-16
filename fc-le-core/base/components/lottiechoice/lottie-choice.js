import React from 'react';
import { __ } from '@wordpress/i18n';
import { callLottieEles } from '../../lottie-function.js';


export default class LottieChoice extends React.Component {

    render() {

        const { postOptions} = this.props;

        //Random number
        const randomNum = Math.floor(Math.random() * 1000);

        return (
            <>
            {postOptions != '' &&
                    <div id={randomNum} class="lottie-ani loop-lottie full-width ani-trigger slide-down-out fcAniDirUp" data-fcwp-down-offset="-40" data-fcwp-up-offset="-20" data-lottie-src={postOptions}></div>
            }
            </>
        );
    }
}