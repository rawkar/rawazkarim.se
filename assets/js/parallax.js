/**
 * Parallax & Scroll Animations - Andy Hardy Style
 *
 * @package RawazPortfolio
 * @since 1.0.0
 */

(function() {
	'use strict';

	// Check if device is mobile/touch
	const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) || window.innerWidth < 1024;

	/**
	 * Smooth Parallax Effect for Hero Background
	 */
	function initHeroParallax() {
		if (isMobile) return;

		const heroBackground = document.querySelector('.hero__background');
		if (!heroBackground) return;

		const heroImg = heroBackground.querySelector('img');
		if (!heroImg) return;

		const speed = parseFloat(heroBackground.dataset.parallax) || 0.3;
		let ticking = false;

		function updateParallax() {
			const scrolled = window.pageYOffset;
			const heroHeight = document.querySelector('.hero').offsetHeight;

			// Only apply parallax when hero is visible
			if (scrolled < heroHeight * 1.5) {
				const yPos = scrolled * speed;
				heroImg.style.transform = `translate3d(0, ${yPos}px, 0) scale(1.1)`;
			}

			ticking = false;
		}

		window.addEventListener('scroll', function() {
			if (!ticking) {
				requestAnimationFrame(updateParallax);
				ticking = true;
			}
		}, { passive: true });

		// Initial position
		updateParallax();
	}

	/**
	 * Parallax Effect for Portfolio Items (Scattered)
	 */
	function initPortfolioParallax() {
		if (isMobile) return;

		const portfolioItems = document.querySelectorAll('[data-parallax-item]');
		if (!portfolioItems.length) return;

		let ticking = false;

		function updatePortfolioParallax() {
			const scrolled = window.pageYOffset;
			const windowHeight = window.innerHeight;

			portfolioItems.forEach((item) => {
				const speed = parseFloat(item.dataset.parallaxItem) || 0.1;
				const rect = item.getBoundingClientRect();
				const itemTop = rect.top + scrolled;

				// Check if item is in viewport
				if (scrolled + windowHeight > itemTop - 200 && scrolled < itemTop + rect.height + 200) {
					const yPos = (scrolled - itemTop + windowHeight) * speed;

					// Preserve rotation, add translateY
					const baseRotation = item.className.match(/portfolio-item--(\d)/);
					let rotation = 0;
					if (baseRotation) {
						const rotations = [-5, 3, -2, 4, -3, 2];
						rotation = rotations[parseInt(baseRotation[1]) - 1] || 0;
					}

					item.style.transform = `rotate(${rotation}deg) translateY(${yPos}px)`;
				}
			});

			ticking = false;
		}

		window.addEventListener('scroll', function() {
			if (!ticking) {
				requestAnimationFrame(updatePortfolioParallax);
				ticking = true;
			}
		}, { passive: true });
	}

	/**
	 * Scroll-triggered Animations
	 */
	function initScrollAnimations() {
		const animatedElements = document.querySelectorAll('[data-animate]');
		if (!animatedElements.length) return;

		const observerOptions = {
			root: null,
			rootMargin: '0px 0px -100px 0px',
			threshold: 0.1
		};

		const observer = new IntersectionObserver((entries) => {
			entries.forEach((entry) => {
				if (entry.isIntersecting) {
					// Add delay if specified
					const delay = entry.target.dataset.animateDelay || 0;

					setTimeout(() => {
						entry.target.classList.add('is-visible');
					}, delay);

					// Unobserve after animation
					observer.unobserve(entry.target);
				}
			});
		}, observerOptions);

		animatedElements.forEach((el) => {
			observer.observe(el);
		});
	}

	/**
	 * Smooth Scroll for Anchor Links
	 */
	function initSmoothScroll() {
		document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
			anchor.addEventListener('click', function(e) {
				const href = this.getAttribute('href');
				if (href === '#') return;

				const target = document.querySelector(href);
				if (target) {
					e.preventDefault();
					const headerOffset = 80;
					const elementPosition = target.getBoundingClientRect().top;
					const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

					window.scrollTo({
						top: offsetPosition,
						behavior: 'smooth'
					});
				}
			});
		});
	}

	/**
	 * Header Scroll Effect
	 */
	function initHeaderScroll() {
		const header = document.querySelector('.site-header');
		if (!header) return;

		let ticking = false;
		const scrollThreshold = 50;

		function updateHeader() {
			if (window.pageYOffset > scrollThreshold) {
				header.classList.add('site-header--scrolled');
			} else {
				header.classList.remove('site-header--scrolled');
			}
			ticking = false;
		}

		window.addEventListener('scroll', function() {
			if (!ticking) {
				requestAnimationFrame(updateHeader);
				ticking = true;
			}
		}, { passive: true });

		// Initial check
		updateHeader();
	}

	/**
	 * Mouse-based Parallax for Hero (subtle effect)
	 */
	function initMouseParallax() {
		if (isMobile) return;

		const hero = document.querySelector('.hero');
		const heroImg = document.querySelector('.hero__background img');
		if (!hero || !heroImg) return;

		let mouseX = 0;
		let mouseY = 0;
		let currentX = 0;
		let currentY = 0;

		hero.addEventListener('mousemove', (e) => {
			const rect = hero.getBoundingClientRect();
			mouseX = (e.clientX - rect.left - rect.width / 2) / rect.width;
			mouseY = (e.clientY - rect.top - rect.height / 2) / rect.height;
		});

		function animateParallax() {
			// Smooth interpolation
			currentX += (mouseX - currentX) * 0.05;
			currentY += (mouseY - currentY) * 0.05;

			const moveX = currentX * 20;
			const moveY = currentY * 20;

			// Combine with scroll parallax
			const scrolled = window.pageYOffset;
			const scrollY = scrolled * 0.3;

			heroImg.style.transform = `translate3d(${moveX}px, ${scrollY + moveY}px, 0) scale(1.1)`;

			requestAnimationFrame(animateParallax);
		}

		animateParallax();
	}

	/**
	 * Service Cards Hover Tilt Effect
	 */
	function initCardTilt() {
		if (isMobile) return;

		const cards = document.querySelectorAll('.service-card, .portfolio-card');

		cards.forEach((card) => {
			card.addEventListener('mousemove', (e) => {
				const rect = card.getBoundingClientRect();
				const x = e.clientX - rect.left;
				const y = e.clientY - rect.top;
				const centerX = rect.width / 2;
				const centerY = rect.height / 2;
				const rotateX = (y - centerY) / 20;
				const rotateY = (centerX - x) / 20;

				card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-10px)`;
			});

			card.addEventListener('mouseleave', () => {
				card.style.transform = '';
			});
		});
	}

	/**
	 * Initialize all effects on DOM ready
	 */
	function init() {
		initHeroParallax();
		initPortfolioParallax();
		initScrollAnimations();
		initSmoothScroll();
		initHeaderScroll();
		initMouseParallax();
		initCardTilt();
	}

	// Run when DOM is ready
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}

})();