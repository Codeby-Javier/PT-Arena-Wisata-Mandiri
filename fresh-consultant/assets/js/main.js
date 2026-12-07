/**
 * Theme interactions: header, navigation, search, reveals, tabs, accordion,
 * video modal and toast notifications.
 */
(function () {
	'use strict';

	var FC = (window.FC = window.FC || {});
	var doc = document;
	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	doc.documentElement.classList.add('js');

	FC.reducedMotion = reduceMotion;

	FC.raf = function (fn) {
		var queued = false;
		return function () {
			if (queued) {
				return;
			}
			queued = true;
			window.requestAnimationFrame(function () {
				queued = false;
				fn();
			});
		};
	};

	/* Sticky header --------------------------------------------------- */
	var header = doc.querySelector('[data-header]');

	if (header) {
		var syncHeader = function () {
			header.classList.toggle('is-stuck', window.scrollY > 40);
		};
		syncHeader();
		window.addEventListener('scroll', FC.raf(syncHeader), { passive: true });
	}

	/* Mobile navigation ----------------------------------------------- */
	var navToggle = doc.querySelector('[data-nav-toggle]');
	var nav = doc.getElementById('site-nav');

	function closeNav() {
		if (!nav || !navToggle) {
			return;
		}
		nav.classList.remove('is-open');
		navToggle.setAttribute('aria-expanded', 'false');
		doc.body.classList.remove('nav-open');
	}

	if (navToggle && nav) {
		navToggle.addEventListener('click', function () {
			var open = navToggle.getAttribute('aria-expanded') === 'true';
			navToggle.setAttribute('aria-expanded', open ? 'false' : 'true');
			nav.classList.toggle('is-open', !open);
			doc.body.classList.toggle('nav-open', !open);
		});

		nav.addEventListener('click', function (event) {
			if (event.target.closest('a') && window.innerWidth < 992) {
				closeNav();
			}
		});

		doc.addEventListener('keydown', function (event) {
			if (event.key === 'Escape') {
				closeNav();
			}
		});
	}

	/* Search drawer ---------------------------------------------------- */
	var searchToggle = doc.querySelector('[data-search-toggle]');
	var searchDrawer = doc.querySelector('[data-search-drawer]');

	if (searchToggle && searchDrawer) {
		searchToggle.addEventListener('click', function () {
			var willOpen = searchDrawer.hidden;
			searchDrawer.hidden = !willOpen;
			searchToggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
			if (willOpen) {
				var input = searchDrawer.querySelector('input[type="search"]');
				if (input) {
					window.setTimeout(function () {
						input.focus();
					}, 60);
				}
			}
		});

		doc.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && !searchDrawer.hidden) {
				searchDrawer.hidden = true;
				searchToggle.setAttribute('aria-expanded', 'false');
				searchToggle.focus();
			}
		});
	}

	/* Scroll reveal ---------------------------------------------------- */
	var revealObserver = null;

	function observeReveals() {
		var items = doc.querySelectorAll('.reveal:not(.is-visible)');

		if (!items.length) {
			return;
		}

		if (reduceMotion || !('IntersectionObserver' in window)) {
			Array.prototype.forEach.call(items, function (item) {
				item.classList.add('is-visible');
			});
			return;
		}

		if (!revealObserver) {
			revealObserver = new IntersectionObserver(
				function (entries) {
					entries.forEach(function (entry) {
						if (entry.isIntersecting) {
							entry.target.classList.add('is-visible');
							revealObserver.unobserve(entry.target);
						}
					});
				},
				{ rootMargin: '0px 0px -6% 0px', threshold: 0.06 }
			);
		}

		Array.prototype.forEach.call(items, function (item) {
			revealObserver.observe(item);
		});
	}

	FC.reveal = observeReveals;
	observeReveals();

	/* Tabs ------------------------------------------------------------- */
	Array.prototype.forEach.call(doc.querySelectorAll('[data-tabs]'), function (root) {
		var buttons = Array.prototype.slice.call(root.querySelectorAll('[data-tab]'));
		var panels = Array.prototype.slice.call(root.querySelectorAll('[data-panel]'));
		var indicator = root.querySelector('[data-tab-indicator]');

		if (!buttons.length) {
			return;
		}

		function moveIndicator() {
			if (!indicator) {
				return;
			}
			var active = root.querySelector('.tabs__button.is-active');
			if (!active) {
				return;
			}
			indicator.style.width = active.offsetWidth + 'px';
			indicator.style.transform = 'translateX(' + active.offsetLeft + 'px)';
		}

		function activate(key, shouldFocus) {
			buttons.forEach(function (button) {
				var isActive = button.dataset.tab === key;
				button.classList.toggle('is-active', isActive);
				button.setAttribute('aria-selected', isActive ? 'true' : 'false');
				button.tabIndex = isActive ? 0 : -1;
				if (isActive && shouldFocus) {
					button.focus();
				}
			});

			panels.forEach(function (panel) {
				panel.classList.toggle('is-active', panel.dataset.panel === key);
			});

			moveIndicator();
		}

		buttons.forEach(function (button, index) {
			button.addEventListener('click', function () {
				activate(button.dataset.tab, false);
				if (window.history.replaceState) {
					window.history.replaceState(null, '', '#' + button.dataset.tab);
				}
			});

			button.addEventListener('keydown', function (event) {
				if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') {
					return;
				}
				event.preventDefault();
				var offset = event.key === 'ArrowRight' ? 1 : -1;
				var next = (index + offset + buttons.length) % buttons.length;
				activate(buttons[next].dataset.tab, true);
			});
		});

		moveIndicator();
		window.addEventListener('resize', FC.raf(moveIndicator));
		window.addEventListener('load', moveIndicator);

		var hash = window.location.hash.replace('#', '');
		if (hash && buttons.some(function (button) { return button.dataset.tab === hash; })) {
			activate(hash, false);
		}
	});

	/* Accordion -------------------------------------------------------- */
	Array.prototype.forEach.call(doc.querySelectorAll('.accordion__item'), function (item) {
		var summary = item.querySelector('summary');
		var content = item.querySelector('.accordion__content');

		if (!summary || !content || reduceMotion || !content.animate) {
			return;
		}

		summary.addEventListener('click', function (event) {
			event.preventDefault();

			if (!item.open) {
				item.open = true;
				content.animate(
					[
						{ opacity: 0, transform: 'translateY(-6px)' },
						{ opacity: 1, transform: 'none' }
					],
					{ duration: 260, easing: 'cubic-bezier(0.16, 1, 0.3, 1)' }
				);
				return;
			}

			var closing = content.animate(
				[
					{ opacity: 1, transform: 'none' },
					{ opacity: 0, transform: 'translateY(-6px)' }
				],
				{ duration: 170, easing: 'ease-out' }
			);
			closing.onfinish = function () {
				item.open = false;
			};
		});
	});

	/* Video modal ------------------------------------------------------ */
	var lastFocused = null;

	function embedUrl(url) {
		var match = url.match(/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([\w-]{11})/);
		if (match) {
			return 'https://www.youtube.com/embed/' + match[1] + '?autoplay=1&rel=0';
		}
		match = url.match(/vimeo\.com\/(\d+)/);
		if (match) {
			return 'https://player.vimeo.com/video/' + match[1] + '?autoplay=1';
		}
		return '';
	}

	function closeModal() {
		var modal = doc.querySelector('.modal');
		if (!modal) {
			return;
		}
		modal.remove();
		doc.body.style.overflow = '';
		if (lastFocused) {
			lastFocused.focus();
		}
	}

	function openModal(url) {
		lastFocused = doc.activeElement;
		var modal = doc.createElement('div');
		modal.className = 'modal';
		modal.setAttribute('role', 'dialog');
		modal.setAttribute('aria-modal', 'true');

		var dialog = doc.createElement('div');
		dialog.className = 'modal__dialog';

		var frame = doc.createElement('div');
		frame.className = 'modal__frame';

		var embed = embedUrl(url);
		if (embed) {
			var iframe = doc.createElement('iframe');
			iframe.src = embed;
			iframe.title = 'Video pelatihan';
			iframe.allow = 'autoplay; encrypted-media; fullscreen; picture-in-picture';
			iframe.allowFullscreen = true;
			frame.appendChild(iframe);
		} else {
			var video = doc.createElement('video');
			video.src = url;
			video.controls = true;
			video.autoplay = true;
			video.playsInline = true;
			frame.appendChild(video);
		}

		var close = doc.createElement('button');
		close.type = 'button';
		close.className = 'modal__close';
		close.setAttribute('aria-label', 'Tutup video');
		close.innerHTML = '';
		close.textContent = '\u00d7';

		dialog.appendChild(frame);
		dialog.appendChild(close);
		modal.appendChild(dialog);
		doc.body.appendChild(modal);
		doc.body.style.overflow = 'hidden';
		close.focus();
		close.addEventListener('click', closeModal);

		modal.addEventListener('click', function (event) {
			if (event.target === modal) {
				closeModal();
			}
		});

		doc.addEventListener(
			'keydown',
			function onKey(event) {
				if (event.key === 'Escape') {
					closeModal();
					doc.removeEventListener('keydown', onKey);
				}
			}
		);
	}

	Array.prototype.forEach.call(doc.querySelectorAll('[data-video]'), function (button) {
		button.addEventListener('click', function () {
			openModal(button.dataset.video);
		});
	});

	/* Toast ------------------------------------------------------------ */
	var toastTimer = null;

	function hideToast() {
		var toast = doc.querySelector('[data-toast]');
		if (!toast) {
			return;
		}
		toast.classList.remove('is-visible');
		window.setTimeout(function () {
			toast.hidden = true;
		}, 300);
	}

	function showToast(message, type) {
		var toast = doc.querySelector('[data-toast]');
		var text = doc.querySelector('[data-toast-text]');
		if (!toast || !text) {
			return;
		}

		toast.classList.toggle('toast--error', type === 'error');
		text.textContent = message;
		toast.hidden = false;

		window.requestAnimationFrame(function () {
			toast.classList.add('is-visible');
		});

		window.clearTimeout(toastTimer);
		toastTimer = window.setTimeout(hideToast, 6500);
	}

	FC.toast = showToast;

	var toastClose = doc.querySelector('[data-toast-close]');
	if (toastClose) {
		toastClose.addEventListener('click', hideToast);
	}
})();
