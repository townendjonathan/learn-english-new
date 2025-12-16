import { CountUp } from 'countup.js';
import $ from 'jquery';

export default function countUpJS() {

	$.each($('.count-up-number'), function () {


		const $this = $(this);
		const decimalPlaces = (typeof $this.attr('data-decimals') !== 'undefined') ? parseInt($this.attr('data-decimals')) : 0;
		const decimalString = (typeof $this.attr('data-decimal-string') !== 'undefined') ? $this.attr('data-decimal-string') : '.';
		const durationAmmn = (typeof $this.attr('data-duration') !== 'undefined') ? parseInt($this.attr('data-duration')) : 3;


		const startCount = $this.attr('data-start')

		const count = $this.attr('data-target');

		const numAnim = new CountUp(this, count, {
			startVal: startCount,
			duration: durationAmmn,
			decimalPlaces: decimalPlaces,
			useEasing: false,
			separator: '',
			decimal: decimalString,
		});


		const $animWaypoints = $this;
		var animWay;

		if ($animWaypoints.length > 0) {
			animWay = $animWaypoints.waypoint(function (direction) {
				$animWaypoints.each(function () {
					numAnim.start();
				});
			}, {
				offset: '70%'
			});
		}
	});
}