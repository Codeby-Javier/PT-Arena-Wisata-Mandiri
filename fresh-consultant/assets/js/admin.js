/**
 * Repeatable rows for the training meta boxes.
 */
(function () {
	'use strict';

	function nextIndex(input) {
		if (!input) {
			return 0;
		}
		var value = parseInt(input.value, 10);
		input.value = String(value + 1);
		return value;
	}

	function fillTemplate(html, group, item) {
		return html.split('__g__').join(group).split('__i__').join(item);
	}

	document.addEventListener('click', function (event) {
		var remove = event.target.closest('[data-remove]');
		if (remove) {
			event.preventDefault();
			var row = remove.closest('[data-row]');
			if (row) {
				row.remove();
			}
			return;
		}

		var addGroup = event.target.closest('[data-add-group]');
		if (addGroup) {
			event.preventDefault();
			var groupRepeater = addGroup.closest('[data-repeater="modules"]');
			if (!groupRepeater) {
				return;
			}
			var template = groupRepeater.querySelector('[data-template-group]');
			var rows = groupRepeater.querySelector('[data-rows]');
			var groupIndex = nextIndex(groupRepeater.querySelector('[data-next-group]'));
			if (template && rows) {
				var wrapper = document.createElement('div');
				wrapper.innerHTML = fillTemplate(template.innerHTML, groupIndex, 0);
				rows.appendChild(wrapper.firstElementChild);
			}
			return;
		}

		var addItem = event.target.closest('[data-add-item]');
		if (addItem) {
			event.preventDefault();
			var group = addItem.closest('.fc-group');
			var repeater = addItem.closest('[data-repeater="modules"]');
			if (!group || !repeater) {
				return;
			}
			var itemTemplate = repeater.querySelector('[data-template-item]');
			var items = group.querySelector('[data-items]');
			var groupField = group.querySelector('[data-group-index]');
			var itemField = group.querySelector('[data-item-index]');
			var itemIndex = nextIndex(itemField);
			if (itemTemplate && items) {
				var el = document.createElement('div');
				el.innerHTML = fillTemplate(itemTemplate.innerHTML, groupField ? groupField.value : 0, itemIndex);
				items.appendChild(el.firstElementChild);
			}
			return;
		}

		var addSchedule = event.target.closest('[data-add-schedule]');
		if (addSchedule) {
			event.preventDefault();
			var scheduleRepeater = addSchedule.closest('[data-repeater="schedule"]');
			if (!scheduleRepeater) {
				return;
			}
			var scheduleTemplate = scheduleRepeater.querySelector('[data-template-schedule]');
			var scheduleRows = scheduleRepeater.querySelector('[data-rows]');
			var scheduleIndex = nextIndex(scheduleRepeater.querySelector('[data-next-schedule]'));
			if (scheduleTemplate && scheduleRows) {
				var row = document.createElement('div');
				row.innerHTML = fillTemplate(scheduleTemplate.innerHTML, 0, scheduleIndex);
				scheduleRows.appendChild(row.firstElementChild);
			}
		}
	});
})();
