/**
 * Main JavaScript File - Andy Hardy Style
 *
 * @package RawazPortfolio
 * @since 1.0.0
 */

(function($) {
	'use strict';

	/**
	 * Mobile Menu Toggle
	 */
	function initMobileMenu() {
		var $menuToggle = $('.menu-toggle');
		var $menu = $('#primary-menu');
		var $body = $('body');

		$menuToggle.on('click', function(e) {
			e.preventDefault();
			var isActive = $(this).hasClass('active');

			$(this).toggleClass('active');
			$menu.toggleClass('active');
			$(this).attr('aria-expanded', !isActive);

			// Prevent body scroll when menu is open
			if (!isActive) {
				$body.addClass('menu-open');
			} else {
				$body.removeClass('menu-open');
			}
		});

		// Close menu when clicking on a link
		$menu.find('a').on('click', function() {
			$menuToggle.removeClass('active');
			$menu.removeClass('active');
			$body.removeClass('menu-open');
			$menuToggle.attr('aria-expanded', 'false');
		});

		// Close menu when clicking outside
		$(document).on('click', function(e) {
			if (!$(e.target).closest('.main-navigation').length && $menu.hasClass('active')) {
				$menuToggle.removeClass('active');
				$menu.removeClass('active');
				$body.removeClass('menu-open');
				$menuToggle.attr('aria-expanded', 'false');
			}
		});

		// Close menu on ESC key
		$(document).on('keydown', function(e) {
			if (e.key === 'Escape' && $menu.hasClass('active')) {
				$menuToggle.removeClass('active');
				$menu.removeClass('active');
				$body.removeClass('menu-open');
				$menuToggle.attr('aria-expanded', 'false');
			}
		});
	}

	/**
	 * Portfolio Modal - Works with both scattered items and grid cards
	 */
	function initPortfolioModal() {
		var $modal = $('#portfolioModal');
		var $modalOverlay = $('.portfolio-modal__overlay');
		var $modalClose = $('.portfolio-modal__close');
		var $modalIframe = $('.portfolio-modal__iframe');
		var $modalTitle = $('.portfolio-modal__title');
		var $modalExternal = $('.portfolio-modal__external');
		var $body = $('body');

		// Open modal - handles both portfolio-item and portfolio-card
		$(document).on('click', '.portfolio-item, .portfolio-card', function(e) {
			e.preventDefault();
			var $item = $(this);
			var caseUrl = $item.data('case-url') || $item.attr('data-case-url');
			var itemTitle = $item.find('.portfolio-item__title, .portfolio-card__title').text() || 'Portfolio Case';

			if (!caseUrl || caseUrl === '#') {
				console.warn('No case URL found for portfolio item');
				return;
			}

			// Set iframe source
			$modalIframe.attr('src', caseUrl);
			$modalTitle.text(itemTitle);
			$modalExternal.attr('href', caseUrl);

			// Show modal
			$modal.addClass('active');
			$body.addClass('modal-open');

			// Prevent body scroll
			$body.css('overflow', 'hidden');
		});

		// Close modal function
		function closeModal() {
			$modal.removeClass('active');
			$body.removeClass('modal-open');
			$body.css('overflow', '');

			// Clear iframe source after animation
			setTimeout(function() {
				$modalIframe.attr('src', '');
			}, 300);
		}

		// Close on overlay click
		$modalOverlay.on('click', function(e) {
			if (e.target === this) {
				closeModal();
			}
		});

		// Close on close button
		$modalClose.on('click', closeModal);

		// Close on ESC key
		$(document).on('keydown', function(e) {
			if (e.key === 'Escape' && $modal.hasClass('active')) {
				closeModal();
			}
		});
	}

	/**
	 * Lazy Load Images
	 */
	function initLazyLoad() {
		if ('loading' in HTMLImageElement.prototype) {
			// Native lazy loading supported
			var images = document.querySelectorAll('img[data-src]');
			images.forEach(function(img) {
				img.src = img.dataset.src;
			});
		}
	}

	/**
	 * Initialize all functions on document ready
	 */
	$(document).ready(function() {
		initMobileMenu();
		initPortfolioModal();
		initLazyLoad();
	});

})(jQuery);