import $ from 'jquery';
import Swiper from 'swiper';
import { Autoplay, Navigation, Pagination, EffectFade } from 'swiper/modules';



export function loadSwiper($swiper) {
	

	//Swiper
	const $swiperContainer = $('.swiper-container');

	const checkWidth = $(window).width();

	const $this = $swiper;
	//console.log($this);
	const nextArrowSet = (typeof $this.attr('data-swiper-next') !== 'undefined') ? $this.attr('data-swiper-next') : '.swiper-button-next';
	const prevArrowSet = (typeof $this.attr('data-swiper-prev') !== 'undefined') ? $this.attr('data-swiper-prev') : '.swiper-button-prev';
	const autoPlay = (typeof $this.attr('data-swiper-auto') !== 'undefined' || typeof $this.attr('data-swiper-autospeed') !== 'undefined') ? true : false;
	let loopStop = (typeof $this.attr('data-swiper-stop-infinite') !== 'undefined') ? false : true;
	let centerMode = (typeof $this.attr('data-swiper-centermode') !== 'undefined') ? true : false;
	const verticalMode = (typeof $this.attr('data-swiper-vertical') !== 'undefined') ? 'vertical' : 'horizontal';
	const slideToClickedSlideMode = (typeof $this.attr('data-swiper-slideToClickedSlide') !== 'undefined') ? true : false;
	const dots = (typeof $this.attr('data-swiper-dots') !== 'undefined') ? $this.attr('data-swiper-dots') : '.swiper-pagination';
	const swipe = (typeof $this.attr('data-swiper-stop-swipe') !== 'undefined') ? false : true;
	const effect = (typeof $this.attr('data-swiper-effect') !== 'undefined' || typeof $this.attr('data-swiper-effect') !== 'undefined') ? $this.attr('data-swiper-effect') : false;
	const freeMode = (typeof $this.attr('data-swiper-free-mode') !== 'undefined') ? true : false;
	const delay = (typeof $this.attr('data-swiper-autospeed') !== 'undefined') ? $this.attr('data-swiper-autospeed') : 3000;

	//var asNavFor = (typeof $this.attr('data-swiper-asnavfor') !=='undefined') ? $this.attr('data-swiper-asnavfor') : false;

	let altSlideBy = 1;
	let theAmount = 1;
	//var spaceBetween = 0;

	if (typeof $this.attr('data-swiper-view') !== 'undefined') {

		//const theAmountOfSlides = $('.slide', $this).length;

		if (typeof $this.attr('data-swiper-break') !== 'undefined') {

			const theBreaks = $this.attr('data-swiper-break').split(',');
			//alert(theBreaks[0]);
			for (let i = 0; i <= theBreaks.length - 1; i++) {

				const setDets = theBreaks[i].split('-');

				if (checkWidth <= setDets[0]) {
					theAmount = parseFloat(setDets[1]);
					altSlideBy = parseInt(setDets[2]);
					//spaceBetween = parseInt(setDets[3]);
					//alert(theAmount);
				}
			}
		}
	}

	if ($this.find('.swiper-slide').length < theAmount || loopStop === false) {
		loopStop = false;
		//var autoPlay = false;
	}

	if ($this.find('.swiper-slide').length + 1 <= theAmount || centerMode === false) {
		centerMode = false;
	} else {
		centerMode = true;
	}

	// if($this.hasClass('testimonial-slider')){
	// 	theAmount = '1.2'; 
	// }

	let autoplay = [];
	if (autoPlay === true && delay === 3000) {

		autoplay = {
			delay: 3000,
		};
	} else if (autoPlay === true) {

		autoplay = {
			delay: parseInt(delay),
			enabled: true
		};
	} else if (autoPlay === false) {
		autoplay = {
			enabled: false
		};
	} else {
		autoplay = {
			delay: parseInt((typeof $this.attr('data-swiper-delay') !== 'undefined' || typeof $this.attr('data-swiper-delay') !== 'undefined') ? $this.attr('data-swiper-delay') : 1000),
			disableOnInteraction: false

		};
	}


	const swiper = new Swiper($this[0], {
		modules: [Autoplay, Navigation, Pagination, EffectFade],

		//Optional parameters
		autoplay,
		direction: verticalMode,
		loop: loopStop,
		allowTouchMove: swipe,
		observer: true,
		observeParents: true,
		effect,
		slidesPerView: parseFloat(theAmount),
		slidesPerGroup: altSlideBy,
		freeMode,
		pagination: {
			el: dots,
			clickable: true,
			type: 'bullets'
		},


		//Positioning
		centeredSlides: centerMode,

		//Navigation arrows
		navigation: {
			nextEl: nextArrowSet,
			prevEl: prevArrowSet,
		},
		slideToClickedSlide: slideToClickedSlideMode,
	});

	swiper.params.speed = parseInt((typeof $this.attr('data-swiper-speed') !== 'undefined' || typeof $this.attr('data-swiper-speed') !== 'undefined') ? $this.attr('data-swiper-speed') : 600);

	if (swiper.slides.length <= swiper.slidesPerView) {
		swiper.destroy(false, false);
		swiper.params.loop = false;
		$this.addClass('no-arrows');
	}

	$('.slider-controls').click(function (e) {

		e.preventDefault();

		const $thisControl = $(this);

		if(swiper.isPaused){
			swiper.autoplay.start();
			swiper.slideNext();
			swiper.isPaused = false;
			$thisControl.addClass('playing'); 
		}else{ 
			swiper.autoplay.stop();
			swiper.isPaused = true;
			$thisControl.removeClass('playing');
		}
	});

	//alert(theAmount);

	swiper.update();
	swiper.init();
	//console.log(swiper);
}

export function destroySwiper() {
	if (typeof swiper !== 'undefined') {
		$('.swiper-container').each(function () {
			this.swiper.destroy(true, true);
		});
		loadSwiper();
	}
}