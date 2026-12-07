/**
 * Three step registration wizard: progress, per step validation, summary and
 * draft persistence.
 */
(function () {
	'use strict';

	var FC = window.FC || {};
	var form = document.querySelector('[data-wizard]');

	if (!form || !FC.validateField) {
		return;
	}

	var steps = Array.prototype.slice.call(form.querySelectorAll('[data-step]'));
	var segments = Array.prototype.slice.call(document.querySelectorAll('[data-progress]'));
	var label = document.querySelector('[data-step-label]');
	var stepName = document.querySelector('[data-step-name]');
	var storageKey = 'fc-wizard-draft';
	var names = {};

	try {
		names = JSON.parse(form.getAttribute('data-steps') || '{}');
	} catch (error) {
		names = {};
	}

	var current = 1;

	function fieldsOf(scope) {
		return Array.prototype.filter.call(
			scope.querySelectorAll('input[name], textarea[name]'),
			function (input) {
				return input.type !== 'hidden' && input.type !== 'submit' && input.name !== 'fc_hp';
			}
		);
	}

	function show(step, shouldFocus) {
		current = Math.min(Math.max(step, 1), steps.length);

		steps.forEach(function (section) {
			var active = Number(section.getAttribute('data-step')) === current;
			section.classList.toggle('is-active', active);
			if (active) {
				section.removeAttribute('hidden');
			} else {
				section.setAttribute('hidden', 'hidden');
			}
		});

		segments.forEach(function (segment) {
			segment.classList.toggle('is-done', Number(segment.getAttribute('data-progress')) <= current);
		});

		if (label) {
			label.textContent = 'Langkah ' + current + ' dari ' + steps.length;
		}

		if (stepName && names[current]) {
			stepName.textContent = names[current];
		}

		if (current === steps.length) {
			fillSummary();
		}

		if (shouldFocus) {
			var first = steps[current - 1].querySelector('input, textarea, select, button');
			if (first) {
				first.focus();
			}
		}
	}

	function fillSummary() {
		Array.prototype.forEach.call(form.querySelectorAll('[data-summary-for]'), function (cell) {
			var input = form.querySelector('[name="' + cell.getAttribute('data-summary-for') + '"]');
			var value = input && input.value ? input.value.trim() : '';
			cell.textContent = value || '-';
		});
	}

	function validateStep(section) {
		var firstInvalid = null;

		fieldsOf(section).forEach(function (input) {
			var message = FC.validateField(input);
			FC.setFieldError(input, message);
			if (message && !firstInvalid) {
				firstInvalid = input;
			}
		});

		return firstInvalid;
	}

	function saveDraft() {
		try {
			var data = {};
			fieldsOf(form).forEach(function (input) {
				data[input.name] = input.type === 'checkbox' ? input.checked : input.value;
			});
			window.sessionStorage.setItem(storageKey, JSON.stringify({ step: current, data: data }));
		} catch (error) {
			/* storage unavailable, ignore */
		}
	}

	function clearDraft() {
		try {
			window.sessionStorage.removeItem(storageKey);
		} catch (error) {
			/* storage unavailable, ignore */
		}
	}

	function restoreDraft() {
		try {
			var raw = window.sessionStorage.getItem(storageKey);
			if (!raw) {
				return;
			}

			var parsed = JSON.parse(raw);
			Object.keys(parsed.data || {}).forEach(function (name) {
				var input = form.querySelector('[name="' + name + '"]');
				if (!input) {
					return;
				}
				if (input.type === 'checkbox') {
					input.checked = Boolean(parsed.data[name]);
				} else {
					input.value = parsed.data[name];
				}
			});

			if (parsed.step) {
				show(parsed.step);
			}
		} catch (error) {
			/* corrupt draft, ignore */
		}
	}

	form.addEventListener('click', function (event) {
		var next = event.target.closest('[data-next]');
		var previous = event.target.closest('[data-prev]');

		if (next) {
			var invalid = validateStep(steps[current - 1]);
			if (invalid) {
				invalid.focus();
				if (FC.toast) {
					FC.toast((FC.strings && FC.strings.required) || 'Lengkapi data yang wajib diisi.', 'error');
				}
				return;
			}
			show(current + 1, true);
			saveDraft();
			return;
		}

		if (previous) {
			show(current - 1, true);
			saveDraft();
		}
	});

	form.addEventListener('input', saveDraft);
	form.addEventListener('change', saveDraft);

	form.addEventListener('fc:failed', function (event) {
		var errors = (event.detail && event.detail.errors) || {};
		var first = Object.keys(errors)[0];

		if (!first) {
			return;
		}

		for (var index = 0; index < steps.length; index++) {
			if (steps[index].querySelector('[name="' + first + '"]')) {
				show(index + 1);
				break;
			}
		}
	});

	form.addEventListener('fc:success', function () {
		clearDraft();

		var body = document.querySelector('.wizard__body');
		if (!body) {
			return;
		}

		var panel = document.createElement('div');
		panel.className = 'wizard-success';

		var title = document.createElement('h2');
		title.textContent = 'Pendaftaran terkirim';

		var text = document.createElement('p');
		text.textContent =
			'Terima kasih. Tim kami akan menghubungi Anda melalui email atau nomor telepon yang Anda isi dalam 1x24 jam kerja.';

		var action = document.createElement('a');
		action.className = 'btn btn--primary';
		action.href = FC.homeUrl || '/';
		action.textContent = 'Kembali ke beranda';

		panel.appendChild(title);
		panel.appendChild(text);
		panel.appendChild(action);

		body.innerHTML = '';
		body.appendChild(panel);
	});

	restoreDraft();
	show(current);
})();
