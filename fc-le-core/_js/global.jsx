/* eslint-disable no-undef */
import $ from 'jquery';
import Splide from '@splidejs/splide';

import { dropdown } from '../base/dropdown/fc-dropdown';
import { search } from '@wordpress/icons';

//General Vars  
// const siteHost = location.protocol + '//' + location.host;
const transDur = 300;   

// //Widths  
// const tabletW = 900; //NB: must be the same as the CSS variable option, less one
// const mobileW = 500;
// const $menuChangeWidth = 1000;  
let windowW = $(window).width();

$(function () { 

	splideCheck();
	videoController();
	dropdownController();
	mobileMenu();
	searchPopup();

	dropdown();

	countdownTimer();

	courseCalls();
	generalSearchCalls();

	campusFinder();

	videoPopupController();

});

$(window).on('load', function () {
	//console.log(window.devicePixelRatio);
});

$(window).on('resize', function () {
	if ($(window).width() !== windowW) {
		if (this.resizeTO) clearTimeout(this.resizeTO); 
		this.resizeTO = setTimeout(function () {
			$(this).trigger('resizeEnd');
		}, 500);
		windowW = $(window).width();
	}
});

$(window).on('resizeEnd', function () {

});


function splideCheck() {

	const $splide = $('.splide');

	if ($splide.length > 0) {
		$splide.each(function () {
			const $this = $(this);
			const $splideOptions = $this.attr('data-splide');
			const $splideExtentions = $this.attr('data-splide-extensions');

			let $splideOptionsObj = {};

			if ($splideOptions) {
				$splideOptionsObj = JSON.parse($splideOptions);
			} else {
				// Apply default values if $splideOptions is not present
				$splideOptionsObj = {
					type: 'fade',
					perPage: 1,
					perMove: 1,
					autoplay: true,
					interval: 5000,
					pagination: false,
					arrows: false,
				};
			}

			if ($splideExtentions != null) {
				new Splide($this[0], $splideOptionsObj).mount({ AutoScroll });
			} else {
				new Splide($this[0], $splideOptionsObj).mount();
			}

		});
	}
}



function videoController() {

		const $videoContainer = $('.video-container');

		$videoContainer.each(function () {
			const $container = $(this);
			const $vidType = $container.attr('data-video-type');
			const $videoDiv = $container.find('.video-div');
			const $vimeoDiv = $container.find('.vimeo-video');
			const $playPause = $container.find('.play-pause');
			const $mute = $container.find('.mute');
			const $fullScreen = $container.find('.full-screen');
			const $videoImage = $container.find('.video-image');
			let $vidAttr = '';
			let $vidTarget = '';

			// Scope all variables per video instance
			let player = null;
			let ytInterval = false;
			let ytDuration = false;

			if ($vidType === 'youtube') {
				$vidTarget = $videoDiv.attr('id');
				$vidAttr = $videoDiv.attr('data-video');
				var videoTitleAttr = $videoDiv.attr('title');
			} else if ($vidType === 'vimeo') {
				$vidTarget = $vimeoDiv.attr('id');
				$vidAttr = $container.attr('data-video');
			}

			let dl_title = 'unavailable';
			const $inner_block = $container.closest('.wp-block-fc-block-fc-text-inner');
			if ($inner_block.length > 0) {
				const $heading = $inner_block.find('h1,h2,h3,h4,h5,h6');
				if ($heading.length > 0) {
					dl_title = $heading[0].textContent;
				}
			}

			const delayed_button_reference = $container.attr('data-delayed-button');
			let $delayed_button = false, button_delay = 0;
			if (delayed_button_reference) {
				$delayed_button = $('#' + delayed_button_reference);
				button_delay = parseFloat($delayed_button.attr('data-delay'));
			}

			function onPlayerReady(event) {
				if ($container.find('iframe').attr('data-auto') === 'true') {
					player.mute();
					player.playVideo();
				}
				$playPause.on('click', function () {
					console.log($videoImage);
					$videoImage.fadeOut();
					const $thisButton = $(this);
					if (player.getPlayerState() === 1) {
						player.pauseVideo();
						$playPause.removeClass('playing');
					} else {
						player.playVideo();
						$playPause.addClass('playing');
						if ($thisButton.hasClass('play-button')) {
							$thisButton.fadeOut();
						}
					}
				});
				$mute.on('click', function () {
					if (player.isMuted()) {
						player.unMute();
						$mute.removeClass('muted');
					} else {
						player.mute();
						$mute.addClass('muted');
					}
				});
				$fullScreen.on('click', function () {
					const iframe = document.getElementById($vidTarget, 'iframe');
					const requestFullScreen = iframe.requestFullScreen || iframe.mozRequestFullScreen || iframe.webkitRequestFullScreen;
					if (requestFullScreen) {
						requestFullScreen.bind(iframe)();
					}
				});
			}

			function ytIntervalStop() {
				clearInterval(ytInterval);
				ytInterval = false;
			}

			function onPlayerStateChange(event) {

				if (event.data === YT.PlayerState.PLAYING) {

					
					if (player && typeof player.getDuration === 'function') {
						ytDuration = player.getDuration();
						if ($videoImage.length > 0) {
							$videoImage.fadeOut();
						}
						if (!$container.hasClass('dl-play-tracked')) {
							const layer_data = {
								'event': 'video_action',
								'title': dl_title,
								'action': 'play',
							};
							window.dataLayer = window.dataLayer || [];
							dataLayer.push(layer_data);
							$container.addClass('dl-play-tracked');
						}
						ytIntervalStop();
						ytInterval = setInterval(function () {
							const progress = parseInt((player.getCurrentTime() / ytDuration) * 100);
							const layer_data = {
								'event': 'video_action',
								'title': dl_title,
								'action': 'progress'
							};
							if (progress >= 10 && !$container.hasClass('dl-play-10')) {
								layer_data.progress = '10';
								window.dataLayer = window.dataLayer || [];
							 dataLayer.push(layer_data);
							 $container.addClass('dl-play-10');
							}
							else if (progress >= 25 && !$container.hasClass('dl-play-25')) {
								layer_data.progress = '25';
							 window.dataLayer = window.dataLayer || [];
							 dataLayer.push(layer_data);
							 $container.addClass('dl-play-25');
							}
							else if (progress >= 50 && !$container.hasClass('dl-play-50')) {
								layer_data.progress = '50';
							 window.dataLayer = window.dataLayer || [];
							 dataLayer.push(layer_data);
							 $container.addClass('dl-play-50');
							}
							else if (progress >= 75 && !$container.hasClass('dl-play-75')) {
								layer_data.progress = '75';
							 window.dataLayer = window.dataLayer || [];
							 dataLayer.push(layer_data);
							 $container.addClass('dl-play-75');
							}
							else if (progress >= 90 && !$container.hasClass('dl-play-90')) {
								layer_data.progress = '90';
							 window.dataLayer = window.dataLayer || [];
							 dataLayer.push(layer_data);
							 $container.addClass('dl-play-90');
							}
						}, 500);
					}
				}

				if (event.data === YT.PlayerState.PAUSED) {
					if (ytInterval !== false) {
						ytIntervalStop();
					}
				}

				if (event.data === YT.PlayerState.ENDED) {
					if (ytInterval !== false) {
						ytIntervalStop();
					}
					if (!$container.hasClass('dl-play-finished')) {
						const layer_data = {
							'event': 'video_action',
							'title': dl_title,
							'action': 'progress',
							'progress': '100'
						};
						window.dataLayer = window.dataLayer || [];
					 dataLayer.push(layer_data);
					 $container.addClass('dl-play-finished');
					}
				}

			}

			if ($vidType === 'youtube') {
				window.YT.ready(function () {
					// Only create the player here!
					if ($videoDiv.length && !$container.find('iframe').length) {
						var $iframe = $('<iframe>', {
							src: 'https://www.youtube.com/embed/' + $vidAttr,
							frameborder: 0,
							allow: 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture',
							allowfullscreen: true,
							title: videoTitleAttr || 'example title',
						});
						$videoDiv.append($iframe);
					}
					if (!player) {
						player = new YT.Player($vidTarget, {
							height: '100%',
							width: '100%',
							videoId: $vidAttr,
							playerVars: {
								'loop': 1
							},
							events: {
								'onReady': onPlayerReady,
								'onStateChange': onPlayerStateChange
							},
						});
					}
					player.playVideo();
					$playPause.addClass('playing');
					if ($videoImage.length > 0) {
						$videoImage.fadeOut();
					}
					if ($(this).hasClass('play-button')) {
						$(this).fadeOut();
					}
				});
			} else if ($vidType === 'vimeo') {

			const backgroundSet = $this.find('.vimeo-video').attr('data-background');
			const options = {
				id: $this.find('.vimeo-video').attr('data-video-code'),
				background: backgroundSet && backgroundSet ? true : false,
				controls: false
			};

			//alert('here');
			const player = new Vimeo.Player($vidTarget, options);


			player.setVolume(0);

			if (typeof $delayed_button !== 'undefined' && $delayed_button !== false) {
				player.on('play', function () {
					if (typeof checkVideoTimeline != 'undefined') {
						clearInterval(checkVideoTimeline);
					}
					checkVideoTimeline = setInterval(function () {
						player.getCurrentTime().then(function (seconds) {
							var current_time = seconds; var active_timestamp = false;
							if (current_time >= button_delay) {
								if ($delayed_button.is(':hidden')) {
									$delayed_button.fadeIn('fast');
								}
							} else {
								if ($delayed_button.is(':visible')) {
									$delayed_button.hide();
								}
							}
						});
					}, 100);
				});
				player.on('pause', function () {
					if (typeof checkVideoTimeline != 'undefined') {
						clearInterval(checkVideoTimeline);
					}
				});
			}

			var vimInterval = false;
			function vimIntervalStop() {
				clearInterval(vimInterval);
			}
			var vimDuration = false; var vimPosition = 0;

			$playPause.click(function () {
				const $thisButton = $(this);

				player.getPaused().then(function (paused) {

					if (paused) {
						player.play();
						$playPause.addClass('playing');
						if ($thisButton.hasClass('play-button')) {
							$thisButton.fadeOut();
						}

						if (!$this.hasClass('dl-play-tracked')) {
							const layer_data = {
								'event': 'video_action',
								'title': dl_title,
								'action': 'play',
							};
							window.dataLayer = window.dataLayer || [];
							dataLayer.push(layer_data);

							$this.addClass('dl-play-tracked');
						}

						player.getDuration().then(function (duration) { vimDuration = duration; });
						vimInterval = setInterval(function () {
							player.getCurrentTime().then(function (current_time) { vimPosition = current_time; });

							const progress = parseInt((vimPosition / vimDuration) * 100);

							const layer_data = {
								'event': 'video_action',
								'title': dl_title,
								'action': 'progress'
							};

							if (progress >= 10 && !$this.hasClass('dl-play-10')) {
								layer_data.progress = '10';
							 window.dataLayer = window.dataLayer || [];
							 dataLayer.push(layer_data);
							 $this.addClass('dl-play-10');
							}
							else if (progress >= 25 && !$this.hasClass('dl-play-25')) {
								layer_data.progress = '25';
							 window.dataLayer = window.dataLayer || [];
							 dataLayer.push(layer_data);
							 $this.addClass('dl-play-25');
							}
							else if (progress >= 50 && !$this.hasClass('dl-play-50')) {
								layer_data.progress = '50';
							 window.dataLayer = window.dataLayer || [];
							 dataLayer.push(layer_data);
							 $this.addClass('dl-play-50');
							}
							else if (progress >= 75 && !$this.hasClass('dl-play-75')) {
								layer_data.progress = '75';
							 window.dataLayer = window.dataLayer || [];
							 dataLayer.push(layer_data);
							 $this.addClass('dl-play-75');
							}
							else if (progress >= 90 && !$this.hasClass('dl-play-90')) {
								layer_data.progress = '90';
							 window.dataLayer = window.dataLayer || [];
							 dataLayer.push(layer_data);
							 $this.addClass('dl-play-90');
							}

							const isEnded = player.getEnded().then(function (ended) {
								if (ended) {
									if (!$this.hasClass('dl-play-100')) {
										layer_data.progress = '100';
									 window.dataLayer = window.dataLayer || [];
									 dataLayer.push(layer_data);
									 $this.addClass('dl-play-100');
									}
									vimIntervalStop();
								}
							});
						}, 500);
					} else {
						player.pause();
						$playPause.removeClass('playing');
						vimIntervalStop();
					}
				});
			});
			$mute.click(function () {
				player.getVolume().then(function (volume) {
					//alert(volume);
					if (volume > 0) {
						player.setVolume(0);
						$mute.addClass('muted');
					} else {
						player.setVolume(1);
						$mute.removeClass('muted');
					}
				});
			});
			$fullScreen.click(function () {
				player.requestFullscreen();
			});
		} else {

			   $playPause.on('click', function () {
					   const $thisButton = $(this);
					   const $videoDom = $container.find('video');
					   const $video = $videoDom[0];
					   if ($video.paused) {
							   $video.play();
							   $playPause.addClass('playing');
							   if ($thisButton.hasClass('play-button')) {
									   $thisButton.fadeOut();
							   }
							   if ($videoImage.length > 0) {
									   $videoImage.fadeOut();
							   }
					   } else {
							   $video.pause();
							   $playPause.removeClass('playing');
					   }
					   $videoDom.on('play', function () {
							   if (!$videoDom.hasClass('dl-play-tracked')) {
									   const layer_data = {
											   'event': 'video_action',
											   'title': dl_title,
											   'action': 'play',
											   'media_type': 'audio'
									   };
									   window.dataLayer = window.dataLayer || [];
									   dataLayer.push(layer_data);
									   $videoDom.addClass('dl-play-tracked');
							   }
					   });
					   $videoDom.on('timeupdate', function () {
							   const video_file_length = $videoDom[0].duration;
							   const video_file_current = $videoDom[0].currentTime;
							   const progress = parseInt((video_file_current / video_file_length) * 100);
							   const layer_data = {
									   'event': 'video_action',
									   'title': dl_title,
									   'action': 'progress'
							   };
							   if (progress >= 10 && !$videoDom.hasClass('dl-play-10')) {
									   layer_data.progress = '10';
									   window.dataLayer = window.dataLayer || [];
									   dataLayer.push(layer_data);
									   $videoDom.addClass('dl-play-10');
							   }
							   else if (progress >= 25 && !$videoDom.hasClass('dl-play-25')) {
									   layer_data.progress = '25';
									   window.dataLayer = window.dataLayer || [];
									   dataLayer.push(layer_data);
									   $videoDom.addClass('dl-play-25');
							   }
							   else if (progress >= 50 && !$videoDom.hasClass('dl-play-50')) {
									   layer_data.progress = '50';
									   window.dataLayer = window.dataLayer || [];
									   dataLayer.push(layer_data);
									   $videoDom.addClass('dl-play-50');
							   }
							   else if (progress >= 75 && !$videoDom.hasClass('dl-play-75')) {
									   layer_data.progress = '75';
									   window.dataLayer = window.dataLayer || [];
									   dataLayer.push(layer_data);
									   $videoDom.addClass('dl-play-75');
							   }
							   else if (progress >= 90 && !$videoDom.hasClass('dl-play-90')) {
									   layer_data.progress = '90';
									   window.dataLayer = window.dataLayer || [];
									   dataLayer.push(layer_data);
									   $videoDom.addClass('dl-play-90');
							   }
					   });
					   $videoDom.on('ended', function () {
							   if (!$videoDom.hasClass('dl-play-finished')) {
									   const layer_data = {
											   'event': 'video_action',
											   'title': dl_title,
											   'action': 'progress',
											   'progress': '100'
									   };
									   window.dataLayer = window.dataLayer || [];
									   dataLayer.push(layer_data);
									   $videoDom.addClass('dl-play-finished');
							   }
					   });
			   });
			$mute.click(function () {
				const $video = $this.find('video')[0];
				if ($video.muted) {
					$video.muted = false;
					$mute.removeClass('muted');
				} else {
					$video.muted = true;
					$mute.addClass('muted');
				}
			});
			$fullScreen.click(function () {
				const $video = $this.find('video')[0];
				if ($video.requestFullscreen) {
					$video.requestFullscreen();
				} else if ($video.mozRequestFullScreen) {
					$video.mozRequestFullScreen();
				} else if ($video.webkitRequestFullscreen) {
					$video.webkitRequestFullscreen();
				} else if ($video.msRequestFullscreen) {
					$video.msRequestFullscreen();
				}
			});
		}
	});
}

function dropdownController() {

    function closeDropdown($link, $dropdown) {
        $link.removeClass('active');
        $dropdown.removeClass('active');
        $dropdown.hide();
        $dropdown.css('left', '');
    }

    $('.with-child').on('click', function (e) {
        e.preventDefault();

        var $this = $(this);
        var $dropdown = $this.siblings('.dropdown-menu');
        var $parent = $this.hasClass('dropdown-button')
            ? $this.closest('.header__inner__top-menu')
            : $this.closest('.main-menu');

        if ($this.hasClass('active')) {
            closeDropdown($this, $dropdown);
        } else {
            // Hide any currently active dropdowns before opening a new one
            $('.with-child.active').each(function () {
                var $activeLink = $(this);
                var $activeDropdown = $activeLink.siblings('.dropdown-menu.active');
                if ($activeDropdown.length) {
                    closeDropdown($activeLink, $activeDropdown);
                }
            });

            $this.addClass('active');
            $dropdown.addClass('active');
            $dropdown.show();

            // Align dropdown left edge with parent menu left edge
            var parentLeft = $parent.offset().left;
            var dropdownLeft = $dropdown.offset().left;
            var diff = dropdownLeft - parentLeft;
            $dropdown.css('left', ($dropdown.position().left - diff) + 'px');

            // Add document click handler to close dropdown when clicking outside
            $(document).on('mousedown.dropdownClose', function (event) {
                // If click is not inside the dropdown or the link, close it
                if (
                    !$dropdown.is(event.target) &&
                    $dropdown.has(event.target).length === 0 &&
                    !$this.is(event.target) &&
                    $this.has(event.target).length === 0
                ) {
                    closeDropdown($this, $dropdown);
                    $(document).off('mousedown.dropdownClose');
                }
            });
        }
    });

    $('.close-dropdown-menu').on('click', function (e) {
        e.preventDefault();
        var $this = $(this);
        var $dropdown = $this.closest('.dropdown-menu');
        var $link = $this.closest('.main-menu').find('.with-child');
        closeDropdown($link, $dropdown);
        $(document).off('mousedown.dropdownClose');
    });
}


function mobileMenu() {

	//Vars

	var $mainMenuMob = $('.mobile-menu');
	var $wrapper = $('.wrapper');
	var menuTimer = transDur;
	var $menuHeight = $('.header').height();

	$('.mMenuOpen').on('click', function (e) {

		//Events
		e.preventDefault();

		//vars
		var $this = $(this);

		console.log('mMenuOpen');

		if ($mainMenuMob.hasClass('closed')) {

			//Vars
			var curPos = $(window).scrollTop();
			$mainMenuMob.removeClass('closed');

			$mainMenuMob.animate({ right: 0 }, { duration: menuTimer, queue: false });

			$wrapper.addClass('is-fixed-hundred').css('top', -curPos);
			$('.hamburger').addClass('is-active');
			$('body').addClass('mobile-menu-open');
			setTimeout(function () {
				$mainMenuMob.addClass('open');
			}, 500);
			$this.attr('aria-expanded', 'true');
			$('.mobile-menu .main-logo').focus();

		} else {

			//Vars
			var curPoint = Math.abs(parseInt($('.wrapper').css('top')));

			$mainMenuMob.animate({ right: '-100%' }, { duration: menuTimer, queue: false });
			$wrapper.removeClass('is-fixed-hundred');
			$('body').removeClass('mobile-menu-open');
			$mainMenuMob.addClass('closed');
			$mainMenuMob.removeClass('open');
			$('.hamburger').removeClass('is-active');
			$(window).scrollTop(curPoint);
			$this.attr('aria-expanded', 'false');
		}
	});

	$('.mobile-menu ul li .with-child').on('click', function (e) {


		var $this = $(this);

		$this.siblings('.sub-menu').slideToggle(200);
		$this.toggleClass('is-active');
		$this.find('.sub-menu').toggleClass('is-active');
	});

	$('.open-sub-menu').on('click', function (e) {

		e.preventDefault();

		var $this = $(this);
		var $subMenu = $this.siblings('.sub-menu');

		if ($subMenu.hasClass('is-active')) {
			$subMenu.slideUp(200);
			$this.removeClass('is-active');
			$subMenu.removeClass('is-active');
		} else {
			// Close any other open sub-menus before opening this one
			$('.sub-menu.is-active').not($subMenu).each(function() {
				$(this).slideUp(200).removeClass('is-active');
				$(this).siblings('.open-sub-menu').removeClass('is-active');
			});
			$subMenu.slideDown(200);
			$this.addClass('is-active');
			$subMenu.addClass('is-active');
		}
	});
}

function searchPopup() {
	const $searchPopup = $('.search-popup');
	const $searchPopupForm = $('form.search-popup__form');
    const $openBtn = $('.search-popup-button');
    const $closeBtn = $searchPopup.find('.close-popup, .search-popup__close');
    const $overlay = $searchPopup.find('.popup-overlay');
    const $input = $searchPopup.find('input[type="search"], input[type="text"]').first();
    const $select = $searchPopup.find('.search-popup__select');
    const $divider = $searchPopup.find('.search-popup__divider');
    const $coursesRadio = $('#search-type-courses');
    const $otherRadio = $('#search-type-other');

    // Open popup
    $openBtn.on('click', function (e) { 
        e.preventDefault();
        $searchPopup.addClass('active').fadeIn(200);
        setTimeout(() => {
            $input.focus();
        }, 200);
        $('body').addClass('search-popup-open');
        // Set initial select/divider visibility
        if ($coursesRadio.is(':checked')) {
            $select.show();
            $divider.show();
        } else {
            $select.hide();
            $divider.hide();
        }
    });

    // Show select/divider when "Courses" is selected
    $coursesRadio.on('change', function () {
        if (this.checked) {
            $select.show();
            $divider.show();
        }
    });

    // Hide select/divider when "Something else" is selected
    $otherRadio.on('change', function () {
        if (this.checked) {
            $select.hide();
            $divider.hide();
        }
    });

    // Close popup
    function closePopup() {
        $searchPopup.removeClass('active').fadeOut(200);
        $('body').removeClass('search-popup-open');
        $select.show(); // Reset select visibility when closing
        $divider.show(); // Reset divider visibility when closing
    }

    $closeBtn.on('click', function (e) {
        e.preventDefault();
        closePopup();
    });

    $overlay.on('click', function () {
        closePopup();
    });

    // Close on Escape key
    $(document).on('keydown', function (e) {
        if ($searchPopup.hasClass('active') && e.key === 'Escape') {
            closePopup();
        }
    });

    // Active class for radio labels
    function updateActiveRadioLabel() {
        $('.search-popup__inner__top__buttons label').removeClass('active');
        $('.search-popup__inner__top__buttons input[type="radio"]:checked').each(function() {
            $(this).closest('label').addClass('active');
			buildSearchRequest($searchPopupForm);
        });
    }

    $('.search-popup__inner__top__buttons input[type="radio"]').on('change', updateActiveRadioLabel);
    updateActiveRadioLabel();

	// Watch Search Term input for changes
	var debounceTimer;

	$input.on('input', function() {
		clearTimeout(debounceTimer);
		var search_term = $(this).val();
		debounceTimer = setTimeout(function() {
			if (search_term && search_term.length >= 3) {
				// Trigger search logic here
				buildSearchRequest($searchPopupForm);
			} else {
				// Handle cases where the search term is invalid
				$('.quick-search-result__output', $searchPopupForm).remove();
			}
		}, 1000);
	});

	$searchPopupForm.on('submit', function (e) {
		e.preventDefault();
		const $form = $(this);
		const search_term = $form.find('input[type="search"], input[type="text"]').first().val().trim();
		const search_type = $form.find('input[name="search-type"]:checked').val();
		const learning_level = $form.find('select[name="learning-level"]').val();
		
		let actionURL = $form.attr('data-course-action');
		if(search_type === 'courses') {
			actionURL += '/keyword/' + encodeURIComponent(search_term);
			if(learning_level && learning_level !== '' && learning_level !== 'all') {
				actionURL += '?level=' + encodeURIComponent(learning_level);
			}
		} else {
			actionURL = $form.attr('data-other-action');
			actionURL += '?s=' + encodeURIComponent(search_term);
		}

		window.location.href = actionURL;
	});
}

function buildSearchRequest($form) {
	
	$('.quick-search-result__output', $form).remove();

	const search_term = $form.find('input[type="search"], input[type="text"]').first().val().trim();
	const search_type = $form.find('input[name="search-type"]:checked').val();
	const learning_level = $form.find('select[name="learning-level"]').val();

	$.ajax({
		type: 'POST',
		url: fcTheme.restURL + 'fc-uoc/v1/search-quick-result',
		data: {
			search_term: search_term,
			search_type: search_type,
			learning_level: learning_level
		},
		beforeSend (xhr) {
			xhr.setRequestHeader('X-WP-Nonce', fcTheme.nonce);
		},
		success (response) { 
			$('.search-popup__input-surround', $form).append(response);
		},
		error (error) {
			console.log(error);
		}
	});

	
}

function countdownTimer() {
	const timers = document.querySelectorAll('.countdown-timer');
	if (!timers.length) return;

	function updateCountdown(timer) {
		const endTimeStr = timer.getAttribute('data-endtime');
		if (!endTimeStr) return;
		const endTime = new Date(endTimeStr);
		const now = new Date();
		let diff = Math.max(0, endTime - now);

		const days = Math.floor(diff / (1000 * 60 * 60 * 24));
		diff -= days * (1000 * 60 * 60 * 24);
		const hours = Math.floor(diff / (1000 * 60 * 60));
		diff -= hours * (1000 * 60 * 60);
		const minutes = Math.floor(diff / (1000 * 60));
		diff -= minutes * (1000 * 60);
		const seconds = Math.floor(diff / 1000);

		const daysEl = timer.querySelector('.countdown-timer__days');
		const hoursEl = timer.querySelector('.countdown-timer__hours');
		const minutesEl = timer.querySelector('.countdown-timer__minutes');
		const secondsEl = timer.querySelector('.countdown-timer__seconds');
		if (daysEl) daysEl.textContent = days;
		if (hoursEl) hoursEl.textContent = hours;
		if (minutesEl) minutesEl.textContent = minutes;
		if (secondsEl) secondsEl.textContent = seconds;
	}

	function updateAllCountdowns() {
		timers.forEach(updateCountdown);
	}

	updateAllCountdowns();
	setInterval(updateAllCountdowns, 1000);
	console.log('Countdown timers initialized');
}
function courseCalls() {

	coursesLoadMore();
	courseFilters();
}

function coursesLoadMore() {
	const $load_more = $('.load-more-courses');
	if($load_more.length > 0) {
		$load_more.on('click', function(e) {
			e.preventDefault();

			const exclude_ids = [];
			const $course_records = $('.courses-block__listings__list-item');
			if($course_records.length > 0) {
				$course_records.each(function() {
					const record_id = $(this).attr('data-course-id');
					if(record_id) {
						exclude_ids.push(record_id);
					}
				});
			}
			const active_filters = buildActiveCourseFilters();
			loadCourseRecords(exclude_ids, active_filters);
		});
	}
}

function courseFilters() {
	const $filters = $('.course-filter');
	const $keyword = $('.course-keyword-inp');
	if($filters.length > 0) {
		$filters.on('change', function(e) {
			const active_filters = buildActiveCourseFilters();
			loadCourseRecords([], active_filters, true);
		});
	}

	if($keyword.length > 0) {
		let debounceTimer;

		function triggerAction() {
			const active_filters = buildActiveCourseFilters();
			loadCourseRecords([], active_filters, true);
		}

		$keyword.on('input', function() {
			clearTimeout(debounceTimer);
			debounceTimer = setTimeout(triggerAction, 1000); // 1s debounce
		});

		$keyword.on('keydown', function(e) {
			if(e.key === 'Enter') {
				clearTimeout(debounceTimer);
				triggerAction();
			}
		});
	}

	const $clear_filters = $('.clear-course-filters');
	if($clear_filters.length > 0) {
		$clear_filters.on('click', function(e) { 
			e.preventDefault();
			if($filters.length > 0) {
				$filters.each(function(){
					$(this).prop('checked', false);
				});
			}
			if($keyword.length > 0) {
				$keyword.val('');
			}
			loadCourseRecords([], [], true);
		});
	}
}

function buildActiveCourseFilters() {
	const $filters = $('.course-filter');
	const $keyword = $('.course-keyword-inp');

	const active_filters = [];
	
	if($keyword.length > 0) {
		$filters.each(function(){
			if($(this).is(':checked')) {
				const filter_key = $(this).attr('data-filter-key');
				const filter_value = $(this).val();
				if(filter_key && filter_value) {
					active_filters.push({key: filter_key, value: filter_value});
				}
			}
		});
	}

	if($keyword.length > 0) {
		const keyword_value = $keyword.val().trim();
		if(keyword_value && keyword_value.length > 2) {
			active_filters.push({key: 'keyword', value: keyword_value});
		}
	}
	
	return active_filters;
}

function loadCourseRecords(exclude_ids = [], active_filters = [], replace = false) {
	
	data = {
		exclude_ids,
		active_filters,
	};

	const $load_more = $('.load-more-courses');
	const $no_results = $('.no-results-row');
	const $course_number = $('.course-number');
	if($no_results.length > 0) {
		$no_results.hide();
	}

	$.ajax({
		type: 'POST',
		url: fcTheme.restURL + 'fc-uoc/v1/courses-load-records',
		data: data,
		beforeSend (xhr) {
			xhr.setRequestHeader('X-WP-Nonce', fcTheme.nonce);
		},
		success (response) { 
			response_split = response.split('|SEP|');
			const found_courses_val = parseInt(response_split[0]);
			if(found_courses_val > 0) {
				
				$course_number.text(found_courses_val + ' Course' + (found_courses_val === 1 ? '' : 's') + ' found');
				$course_number.show();

				if(replace)
				{
					$('.courses-block__listings__list').html(response_split[1]);
					if($load_more.length > 0) {
						$load_more.show();
					}
				}
				else
				{
					$('.courses-block__listings__list').append(response_split[1]);
				}
			}
			else
			{
				if(replace) {
					$('.courses-block__listings__list').html('');
					$no_results.show();
					$load_more.hide();
					$course_number.hide();
				} else {
					$load_more.hide();
				}
			}
		},
		error (error) {
			console.log(error);
		}
	});
}

function generalSearchCalls() {
	generalSearchLoadMore();
	generalSearchFilters();
}

function generalSearchLoadMore() {
	const $load_more = $('.load-more-results');
	if($load_more.length > 0) {
		$load_more.on('click', function(e) {
			e.preventDefault();

			const exclude_ids = [];
			const $course_records = $('.search-result-item');
			if($course_records.length > 0) {
				$course_records.each(function() {
					const record_id = $(this).attr('data-result-id');
					if(record_id) {
						exclude_ids.push(record_id);
					}
				});
			}
			const active_filters = buildActiveGenSearchFilters();
			loadGenSearchRecords(exclude_ids, active_filters);
		});
	}
}

function generalSearchFilters() { 
	const $filters = $('.search-filter');
	const $keyword = $('.general-keyword-inp');
	if($filters.length > 0) {
		$filters.on('change', function(e) {
			const active_filters = buildActiveGenSearchFilters();
			loadGenSearchRecords([], active_filters, true);
		});
	}

	if($keyword.length > 0) {
		let debounceTimer;

		function triggerAction() {
			const active_filters = buildActiveGenSearchFilters();
			loadGenSearchRecords([], active_filters, true);
		}

		$keyword.on('input', function() {
			clearTimeout(debounceTimer);
			debounceTimer = setTimeout(triggerAction, 1000); // 1s debounce
		});

		$keyword.on('keydown', function(e) {
			if(e.key === 'Enter') {
				clearTimeout(debounceTimer);
				triggerAction();
			}
		});
	}

	const $clear_filters = $('.clear-general-filters');
	if($clear_filters.length > 0) {
		$clear_filters.on('click', function(e) { 
			e.preventDefault();
			if($filters.length > 0) {
				$filters.each(function(){
					$(this).prop('checked', false);
				});
			}
			if($keyword.length > 0) {
				$keyword.val('');
			}
			loadGenSearchRecords([], [], true);
		});
	}
}

function buildActiveGenSearchFilters() {
	const $filters = $('.search-filter');
	const $keyword = $('.general-keyword-inp');

	const active_filters = [];
	
	if($keyword.length > 0) {
		$filters.each(function(){
			if($(this).is(':checked')) {
				const filter_key = $(this).attr('data-filter-key');
				const filter_value = $(this).val();
				if(filter_key && filter_value) {
					active_filters.push({key: filter_key, value: filter_value});
				}
			}
		});
	}

	if($keyword.length > 0) {
		const keyword_value = $keyword.val().trim();
		if(keyword_value && keyword_value.length > 2) {
			active_filters.push({key: 'keyword', value: keyword_value});
		}
	}
	console.log(active_filters);
	return active_filters;
}

function loadGenSearchRecords(exclude_ids = [], active_filters = [], replace = false) {
	
	data = {
		exclude_ids,
		active_filters,
	};

	const $load_more = $('.load-more-results');
	const $no_results = $('.no-results-row');
	const $results_number = $('.results-number');
	if($no_results.length > 0) {
		$no_results.hide();
	}

	$.ajax({
		type: 'POST',
		url: fcTheme.restURL + 'fc-uoc/v1/search-results-load-records',
		data: data,
		beforeSend (xhr) {
			xhr.setRequestHeader('X-WP-Nonce', fcTheme.nonce);
		},
		success (response) { 
			response_split = response.split('|SEP|');
			const found_results_val = parseInt(response_split[0]);
			if(found_results_val > 0) {
				
				$results_number.text(found_results_val + ' result' + (found_results_val === 1 ? '' : 's') + ' found');
				$results_number.show();

				$('.results-number, .search-results__listings__list, .load-more-row').removeClass('hide');

				if(replace)
				{
					$('.search-results__listings__list').html(response_split[1]);
					if($load_more.length > 0) {
						$load_more.show();
					}
				}
				else
				{
					$('.search-results__listings__list').append(response_split[1]);
				}
			}
			else
			{
				if(replace) {
					$('.search-results__listings__list').html('');
					$no_results.show();
					$load_more.hide();
					$results_number.hide();
				} else {
					$load_more.hide();
				}
			}
		},
		error (error) {
			console.log(error);
		}
	});
}

function campusFinder() {
	$campus_finder_box = $('.wp-block-fc-block-fc-campus-finder');
	if($campus_finder_box.length > 0) {
		$campus_finder_box.each(function(){
			const $this_box = $(this);
			const $subject_select = $('.subject-select', $this_box);
			$subject_select.on('change', function(e) {
				e.preventDefault();

				const subject_slug = $(this).val();
				if(subject_slug && subject_slug.length > 0) {
					$.ajax({
						type: 'POST',
						url: fcTheme.restURL + 'fc-uoc/v1/campus-finder',
						data: {
							subject_slug
						},
						beforeSend (xhr) {
							xhr.setRequestHeader('X-WP-Nonce', fcTheme.nonce);
						},
						success (response) { 
							$('.campus-info-container', $this_box).html(response);
						},
						error (error) {
							console.log(error);
						}
					});
				} else {
					$('.campus-info-container', $this_box).html('');
				}
			});
		});
	}
}

function videoPopupController() {
  const $videoLinks = $('.video-slide__link');
  if (!$videoLinks.length) return;

  $videoLinks.on('click', function (e) {
    e.preventDefault();
    const $link = $(this);
    const videoCode = $link.data('video-code');
    const videoSource = $link.data('video-source');
    let embedUrl = '';
    if (videoSource === 'youtube' && videoCode) {
      // Accept both full URLs and just IDs
      const ytId = videoCode.match(/(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=))([\w-]{11})/) ? videoCode.match(/(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=))([\w-]{11})/)[1] : videoCode;
      embedUrl = 'https://www.youtube.com/embed/' + ytId + '?autoplay=1';
    } else if (videoSource === 'vimeo' && videoCode) {
      // Accept both full URLs and just IDs
      const vmId = videoCode.match(/vimeo\.com\/(\d+)/) ? videoCode.match(/vimeo\.com\/(\d+)/)[1] : videoCode;
      embedUrl = 'https://player.vimeo.com/video/' + vmId + '?autoplay=1';
    } else if (videoCode) {
      // fallback: use as is
      embedUrl = videoCode;
    }
    const $popup = $('.video-popup');
    const $iframe = $popup.find('.video-popup__video');
    if (embedUrl) {
      $iframe.attr('src', embedUrl);
    }
    $popup.addClass('is-visible');
    $('body').css('overflow', 'hidden');
    //console.log(embedUrl);
  });

  // Close video popup and stop video
  $('.video-popup__close').on('click', function (e) {
    e.preventDefault();
    const $popup = $('.video-popup');
    const $iframe = $popup.find('.video-popup__video');
    $popup.removeClass('is-visible');
    $('body').css('overflow', '');
    // Stop the video by removing src
    $iframe.attr('src', '');
  });
}

// Call this in your $(function () { ... }) block if needed:
// videoPopupController();
