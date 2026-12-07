/**
 * Live filtering for the training catalogue, with a no-JS fallback.
 */
(function () {
	'use strict';

	var FC = window.FC || {};
	var form = document.querySelector('[data-filter-form]');
	var results = document.querySelector('[data-listing-results]');

	if (!form || !results) {
		return;
	}

	var controller = null;

	function collect() {
		var params = new URLSearchParams();
		new FormData(form).forEach(function (value, key) {
			var text = String(value).trim();
			if (text !== '') {
				params.append(key, text);
			}
		});
		return params;
	}

	function syncActive() {
		Array.prototype.forEach.call(form.querySelectorAll('[data-filter]'), function (select) {
			var wrapper = select.closest('.pill-select');
			if (wrapper) {
				wrapper.classList.toggle('is-active', Boolean(select.value));
			}
		});
	}

	function updateUrl(params) {
		if (!window.history.replaceState) {
			return;
		}
		var query = params.toString();
		window.history.replaceState(null, '', window.location.pathname + (query ? '?' + query : ''));
	}

	function setBusy(busy) {
		results.classList.toggle('is-busy', busy);
		results.setAttribute('aria-busy', busy ? 'true' : 'false');
	}

	function load(paged) {
		var params = collect();
		var body = new URLSearchParams(params.toString());
		body.set('action', 'fc_filter');
		body.set('nonce', FC.nonce);
		body.set('paged', String(paged || 1));

		if (controller) {
			controller.abort();
		}
		controller = new AbortController();
		setBusy(true);

		fetch(FC.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
			body: body.toString(),
			signal: controller.signal
		})
			.then(function (response) {
				return response.json();
			})
			.then(function (json) {
				if (!json || !json.success) {
					throw new Error('filter failed');
				}
				results.innerHTML = json.data.html;
				updateUrl(params);
				syncActive();
				if (FC.reveal) {
					FC.reveal();
				}
			})
			.catch(function (error) {
				if (error.name !== 'AbortError' && FC.toast) {
					FC.toast(FC.strings.error, 'error');
				}
			})
			.finally(function () {
				setBusy(false);
			});
	}

	form.addEventListener('change', function () {
		load(1);
	});

	form.addEventListener('submit', function (event) {
		event.preventDefault();
		load(1);
	});

	results.addEventListener('click', function (event) {
		var link = event.target.closest('.pagination a');
		if (!link) {
			return;
		}

		var url = new URL(link.href, window.location.origin);
		var paged = url.searchParams.get('paged') || url.searchParams.get('paged_non') || '1';
		event.preventDefault();
		load(paged);
	});

	document.addEventListener('click', function (event) {
		var reset = event.target.closest('[data-filter-reset]');
		if (!reset) {
			return;
		}
		event.preventDefault();
		Array.prototype.forEach.call(form.querySelectorAll('select'), function (select) {
			select.value = '';
		});
		syncActive();
		load(1);
	});

	syncActive();
})();
