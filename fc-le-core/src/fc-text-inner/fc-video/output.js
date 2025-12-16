// /* eslint-disable no-undef */
// /* eslint-disable no-inner-declarations */
// /* eslint-disable no-unused-vars */
// import $ from 'jquery';
// $(document).ready(function () {
// 	scrollInVideo();
// 	autplayWithSound();
// });
// function autplayWithSound() {
// 	const $iframe = $('.fc-text-block-video');

// 	$.each($iframe, function () {
// 		//Vars
// 		const $this = $(this);

// 		if ($this.attr('data-video-type') === 'vimeo') {
// 			const player = new Vimeo.Player($this);

// 			// const animWay = $this.waypoint(
// 			// 	function (direction) {
// 			// 		player.play();
// 			// 	},
// 			// 	{
// 			// 		offset: '90%',
// 			// 	}
// 			// );

// 			$('.video-overlay').on('click', function () {
// 				player.play();
// 				$(this).fadeOut();
// 			});
// 		}


// 		if ($this.attr('data-video-type') === 'youtube') {
// 			const yt_player = $this.attr('id'); 
// 			const videoCode = $this.attr('data-video-code');

// 			const YTdeferred = $.Deferred();
// 			window.onYouTubeIframeAPIReady = function () {
// 				YTdeferred.resolve(window.YT);
// 			};

// 			if (typeof yt_player !== 'undefined' && yt_player !== '') {
// 				YTdeferred.done(function (YT) {
// 					const player = new YT.Player(yt_player, {
// 						videoId: videoCode,
// 						events: {
// 							onReady: onPlayerReady,
// 						},
// 					});
// 					$('.video-overlay').on('click', function () {
// 						//player.playVideo();
// 						$(this).fadeOut();
// 					});
// 				});
// 			}

// 			function onPlayerReady(event) {
// 				// const animWay = $this.waypoint(
// 				// 	function (direction) {
// 				// 		event.target.mute();
// 				// 		event.target.playVideo();
// 				// 	},
// 				// 	{
// 				// 		offset: '90%',
// 				// 	}
// 				// );
// 			}

			
// 		}
// 	});
// }
// function scrollInVideo() {
// 	$.each($('.scroll-in-video'), function () {
// 		const $this = $(this);

// 		const videoSource = $this.find('.video-scroll-in').attr('data-video');

// 		const $animWaypoints = $this;

// 		if ($animWaypoints.length > 0) {
// 			const animWay = $animWaypoints.waypoint(
// 				function (direction) {
// 					if (direction === 'down') {
// 						$this
// 							.find('.video-scroll-in')
// 							.html(
// 								'<iframe class="fc-text-block-video show-video" src="' +
// 									videoSource +
// 									'" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen loading="lazy"></iframe>'
// 							);
// 						setTimeout(function () {
// 							$this.addClass('fade-in');
// 						}, 600);
// 					} else {
// 						$this.removeClass('fade-in');
// 					}
// 				},
// 				{
// 					offset: $(window).height(),
// 				}
// 			);
// 		}
// 	});
// }
