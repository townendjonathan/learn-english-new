import $ from 'jquery';

export function scrollToEle(scroll_class = '.scroll-to') {
	const $scrollButton = $(scroll_class); 
	if ($scrollButton.length > 0) {
		$scrollButton.off('click');
		$scrollButton.each(function () {
			const $this = $(this); //console.log($this);
			$this.on('click', function (e) {
				e.preventDefault();
				const thehref = $this.attr('href');
				const $theTarget = $(thehref);
				let addOffset = (typeof $this.attr('data-add-scroll-offset') !=='undefined') ? $this.attr('data-add-scroll-offset') : 0;

				const $core_header = $('.wp-block-fc-block-fc-core-header');
				if($core_header.length > 0) {
					const core_header_height = $core_header.outerHeight();
					addOffset = parseInt(addOffset) + core_header_height;
				}

				scrollToFunction($this, $theTarget, addOffset);
			});
		});
	}
}


//Function to scroll to a particular element
export function scrollToFunction($this, $theTarget, addOffset) {
	addOffset = typeof addOffset !== 'undefined' ? addOffset : 0;
	const theOffset = $theTarget.offset().top - addOffset;
	let requiredOffset = $this.offset().top - theOffset;
	//alert(requiredOffset);

	//only do this if the distance is there
	if (requiredOffset > 0 || requiredOffset < -5) {
		//alert('1');
		requiredOffset = Math.abs(requiredOffset) * 0.5;
		if (requiredOffset <= 500) {
			requiredOffset = 500;
		}
		if (requiredOffset >= 700) {
			requiredOffset = 700;
		}
		if ($this.hasClass('delayScroll')) {
			$('html, body').delay(800).animate({ scrollTop: theOffset }, requiredOffset);
		} else {
			$('html, body').animate({ scrollTop: theOffset }, requiredOffset);
		}
		$('body,html').bind('scroll mousedown wheel DOMMouseScroll mousewheel keyup', function (e) {
			$('html, body').stop();
		});
	}
}

export function cleanSlug(title) {
	let slug = title;

	slug = slug.toLowerCase();
	slug = slug.replaceAll('--', '-');
	slug = slug.replaceAll('  ', ' ');
	slug = slug.replace(/[^\w\s]/gi, ''); // use replace with regex
	slug = slug.trim();
	slug = slug.replaceAll(' ', '-');

	return slug;
}

export function createCookie(name, value, days) {
	let expires;
	if (days) {
		const date = new Date();
		date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
		expires = '; expires=' + date.toGMTString();
	}
	else {
		expires = '';
	}
	document.cookie = name + '=' + value + expires + '; path=/';
}

export function getCookie(cname) {
	const name = cname + '=';
	const decodedCookie = decodeURIComponent(document.cookie);
	const ca = decodedCookie.split(';');
	for (let i = 0; i < ca.length; i++) {
		let c = ca[i];
		while (c.charAt(0) === ' ') {
			c = c.substring(1);
		}
		if (c.indexOf(name) === 0) {
			return c.substring(name.length, c.length);
		}
	}
	return '';
}

export function deleteAllCookies() {
	const cookies = document.cookie.split(';');
	let eqPos;
	for (let i = 0; i < cookies.length; i++) {
		const cookie = cookies[i];
		eqPos = cookie.indexOf('=');
		const name = eqPos > -1 ? cookie.substr(0, eqPos) : cookie;
		if (name.trim() !== 'CookieControl') {
			document.cookie = name + '="";expires=Thu, 01 Jan 1970 00:00:00 GMT';
			document.cookie = name + '="";expires=Thu, 01 Jan 1970 00:00:00 GMT;path=/';
		}
	}
}

export function deleteCookie(cookie_name) {
	document.cookie = cookie_name + '="";expires=Thu, 01 Jan 1970 00:00:00 GMT';
	document.cookie = cookie_name + '="";expires=Thu, 01 Jan 1970 00:00:00 GMT;path=/';
}
