(function ($) {
	'use strict';

	function setHeaderState() {
		var $header = $('#site-header');
		if ($(window).scrollTop() > 10) {
			$header.addClass('is-scrolled');
		} else {
			$header.removeClass('is-scrolled');
		}
	}

	function initMobileMenu() {
		var $toggle = $('.site-nav__toggle');
		var $nav = $('.site-nav');

		$toggle.on('click', function () {
			var isOpen = $nav.toggleClass('is-open').hasClass('is-open');
			$toggle.attr('aria-expanded', isOpen ? 'true' : 'false');
		});

		$('.site-nav a').on('click', function () {
			if ($(window).width() < 861) {
				$nav.removeClass('is-open');
				$toggle.attr('aria-expanded', 'false');
			}
		});
	}

	function initSmoothAnchors() {
		$('a[href^="#"]').on('click', function (event) {
			var target = $(this.getAttribute('href'));
			if (!target.length) {
				return;
			}

			event.preventDefault();
			var offset = (window.bplTheme && window.bplTheme.scrollOffset) ? window.bplTheme.scrollOffset : 84;
			$('html, body').animate({ scrollTop: target.offset().top - offset }, 650);
		});
	}

	function initProjectFilters() {
		var $buttons = $('[data-filter]');
		var $items = $('[data-tags]');

		$buttons.on('click', function () {
			var filter = $(this).data('filter');

			$buttons.removeClass('is-active');
			$(this).addClass('is-active');

			$items.each(function () {
				var tags = (($(this).data('tags') || '') + '').toString();
				var showItem = filter === 'all' || tags.indexOf(filter) !== -1;
				$(this).toggle(showItem);
			});
		});
	}

	function initRevealOnScroll() {
		var items = document.querySelectorAll('.reveal');
		if (!('IntersectionObserver' in window) || !items.length) {
			items.forEach(function (item) { item.classList.add('is-visible'); });
			return;
		}

		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-visible');
					observer.unobserve(entry.target);
				}
			});
		}, { threshold: 0.12 });

		items.forEach(function (item) {
			observer.observe(item);
		});
	}

	$(function () {
		setHeaderState();
		initMobileMenu();
		initSmoothAnchors();
		initProjectFilters();
		initRevealOnScroll();

		$(window).on('scroll', setHeaderState);
	});
})(jQuery);
