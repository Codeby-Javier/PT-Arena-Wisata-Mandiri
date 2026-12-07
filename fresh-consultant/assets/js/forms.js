/**
 * Form validation and AJAX submission shared by the inquiry form and the
 * registration wizard.
 */
(function () {
	'use strict';

	var FC = window.FC || {};
	var strings = FC.strings || {};
	var doc = document;

	function validateField(input) {
		var value = (input.value || '').trim();

		if (input.type === 'checkbox') {
			if (input.required && !input.checked) {
				return strings.consent || 'Centang persetujuan untuk melanjutkan.';
			}
			return '';
		}

		if (input.required && value === '') {
			return strings.required || 'Wajib diisi.';
		}

		if (value === '') {
			return '';
		}

		if (input.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value)) {
			return strings.email || 'Format email tidak valid.';
		}

		if (input.type === 'tel') {
			var digits = value.replace(/\D/g, '');
			if (digits.length < 9 || digits.length > 15) {
				return strings.phone || 'Nomor HP tidak valid.';
			}
		}

		if (input.name === 'participants') {
			var count = Number(value);
			if (!Number.isInteger(count) || count < 1 || count > 999) {
				return strings.number || 'Jumlah peserta harus antara 1 dan 999.';
			}
		}

		return '';
	}

	function setFieldError(input, message) {
		var wrapper = input.closest('[data-field]');
		if (!wrapper) {
			return;
		}

		var slot = wrapper.querySelector('[data-error]');
		wrapper.classList.toggle('has-error', Boolean(message));
		input.setAttribute('aria-invalid', message ? 'true' : 'false');

		if (slot) {
			slot.textContent = message || '';
		}
	}

	function scopeFields(scope) {
		return Array.prototype.filter.call(
			scope.querySelectorAll('input[name], textarea[name]'),
			function (input) {
				return input.type !== 'hidden' && input.type !== 'submit' && input.name !== 'fc_hp';
			}
		);
	}

	function validateScope(scope) {
		var firstInvalid = null;

		scopeFields(scope).forEach(function (input) {
			var message = validateField(input);
			setFieldError(input, message);
			if (message && !firstInvalid) {
				firstInvalid = input;
			}
		});

		return firstInvalid;
	}

	FC.validateField = validateField;
	FC.setFieldError = setFieldError;
	FC.validateScope = validateScope;

	function submit(form) {
		var button = form.querySelector('[data-submit]');
		var data = new FormData(form);
		data.set('action', 'fc_register');

		if (!data.get('nonce') && FC.nonce) {
			data.set('nonce', FC.nonce);
		}

		if (button) {
			button.classList.add('is-loading');
			button.disabled = true;
		}

		fetch(FC.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			body: data
		})
			.then(function (response) {
				return response.json();
			})
			.then(function (json) {
				if (json && json.success) {
					if (FC.toast) {
						FC.toast(json.data.message || strings.success);
					}
					form.dispatchEvent(new CustomEvent('fc:success', { detail: json.data }));
					form.reset();

					var nonce = form.querySelector('[name="nonce"]');
					if (nonce && FC.nonce) {
						nonce.value = FC.nonce;
					}
					var started = form.querySelector('[name="started"]');
					if (started) {
						started.value = String(Math.floor(Date.now() / 1000));
					}
					return;
				}

				var payload = (json && json.data) || {};

				if (payload.errors) {
					Object.keys(payload.errors).forEach(function (name) {
						var input = form.querySelector('[name="' + name + '"]');
						if (input) {
							setFieldError(input, payload.errors[name]);
						}
					});
				}

				if (FC.toast) {
					FC.toast(payload.message || strings.error, 'error');
				}

				form.dispatchEvent(new CustomEvent('fc:failed', { detail: payload }));
			})
			.catch(function () {
				if (FC.toast) {
					FC.toast(strings.error, 'error');
				}
			})
			.finally(function () {
				if (button) {
					button.classList.remove('is-loading');
					button.disabled = false;
				}
			});
	}

	Array.prototype.forEach.call(doc.querySelectorAll('[data-registration-form]'), function (form) {
		form.addEventListener('submit', function (event) {
			event.preventDefault();

			var invalid = validateScope(form);
			if (invalid) {
				form.dispatchEvent(new CustomEvent('fc:invalid', { detail: { field: invalid } }));
				invalid.focus();
				if (FC.toast) {
					FC.toast(strings.required || 'Lengkapi data yang wajib diisi.', 'error');
				}
				return;
			}

			submit(form);
		});

		form.addEventListener(
			'blur',
			function (event) {
				if (!event.target.matches('input[name], textarea[name]')) {
					return;
				}
				setFieldError(event.target, validateField(event.target));
			},
			true
		);

		form.addEventListener('input', function (event) {
			var wrapper = event.target.closest('[data-field]');
			if (wrapper && wrapper.classList.contains('has-error')) {
				setFieldError(event.target, validateField(event.target));
			}
		});
	});
})();
