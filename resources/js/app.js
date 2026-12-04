import './coverflow';

const sidebar = document.querySelector('#app-sidebar');
const backdrop = document.querySelector('#sidebar-backdrop');
const toggle = document.querySelector('[data-sidebar-toggle]');

const closeSidebar = () => {
	sidebar?.classList.add('-translate-x-full');
	backdrop?.classList.add('hidden');
	toggle?.setAttribute('aria-expanded', 'false');
};

const openSidebar = () => {
	sidebar?.classList.remove('-translate-x-full');
	backdrop?.classList.remove('hidden');
	toggle?.setAttribute('aria-expanded', 'true');
};

toggle?.addEventListener('click', () => {
	sidebar?.classList.contains('-translate-x-full') ? openSidebar() : closeSidebar();
});

backdrop?.addEventListener('click', closeSidebar);

let sidebarSearching = false;

document.querySelectorAll('[data-sidebar-accordion]').forEach((details) => {
	details.addEventListener('toggle', () => {
		if (sidebarSearching || !details.open) {
			return;
		}

		document.querySelectorAll('[data-sidebar-accordion]').forEach((other) => {
			if (other !== details) {
				other.open = false;
			}
		});
	});
});

const sidebarSearch = document.querySelector('[data-sidebar-search]');
const sidebarEmpty = document.querySelector('[data-sidebar-empty]');

sidebarSearch?.addEventListener('input', () => {
	const query = sidebarSearch.value.trim().toLowerCase();
	sidebarSearching = query.length > 0;
	let anyMatch = false;

	document.querySelectorAll('[data-sidebar-group]').forEach((group) => {
		let groupHasMatch = false;

		group.querySelectorAll(':scope > [data-sidebar-section]').forEach((section) => {
			const matches = !query || section.textContent.toLowerCase().includes(query);
			section.classList.toggle('hidden', !matches);

			if (matches) {
				groupHasMatch = true;
				anyMatch = true;
			}

			if (section.matches('[data-sidebar-accordion]')) {
				section.open = query ? matches : section.dataset.initialOpen === '1';
			}
		});

		group.classList.toggle('hidden', !groupHasMatch);
	});

	sidebarEmpty?.classList.toggle('hidden', anyMatch || !query);
});

const sidebarCollapseToggle = document.querySelector('[data-sidebar-collapse-toggle]');
const appMain = document.querySelector('#app-main');
const SIDEBAR_COLLAPSE_KEY = 'sidebar-collapsed';

const applySidebarCollapsed = (collapsed) => {
	sidebar?.classList.toggle('is-collapsed', collapsed);
	appMain?.classList.toggle('is-collapsed', collapsed);
	sidebarCollapseToggle?.setAttribute('aria-pressed', String(collapsed));
};

try {
	if (window.localStorage.getItem(SIDEBAR_COLLAPSE_KEY) === '1') {
		applySidebarCollapsed(true);
	}
} catch {
	// localStorage unavailable (e.g. private browsing) — default to expanded.
}

sidebarCollapseToggle?.addEventListener('click', () => {
	const collapsed = !sidebar?.classList.contains('is-collapsed');
	applySidebarCollapsed(collapsed);

	try {
		window.localStorage.setItem(SIDEBAR_COLLAPSE_KEY, collapsed ? '1' : '0');
	} catch {
		// localStorage unavailable (e.g. private browsing) — state just won't persist.
	}
});

const profileToggle = document.querySelector('[data-profile-toggle]');
const profileMenu = document.querySelector('[data-profile-menu]');

const closeProfileMenu = () => {
	profileMenu?.classList.add('hidden');
	profileToggle?.setAttribute('aria-expanded', 'false');
};

const openProfileMenu = () => {
	profileMenu?.classList.remove('hidden');
	profileToggle?.setAttribute('aria-expanded', 'true');
};

profileToggle?.addEventListener('click', (event) => {
	event.stopPropagation();
	profileMenu?.classList.contains('hidden') ? openProfileMenu() : closeProfileMenu();
});

document.addEventListener('click', (event) => {
	if (profileMenu && !profileMenu.classList.contains('hidden') && !profileMenu.contains(event.target)) {
		closeProfileMenu();
	}
});

document.querySelectorAll('[data-multiselect]').forEach((container) => {
	const multiselectToggle = container.querySelector('[data-multiselect-toggle]');
	const panel = container.querySelector('[data-multiselect-panel]');
	const label = container.querySelector('[data-multiselect-label]');
	const placeholder = container.dataset.multiselectPlaceholder ?? '';
	const checkboxes = container.querySelectorAll('[data-multiselect-option]');

	const closeMultiselect = () => {
		if (panel?.classList.contains('hidden')) {
			return;
		}

		panel?.classList.add('hidden');
		multiselectToggle?.setAttribute('aria-expanded', 'false');
		container.dispatchEvent(new CustomEvent('multiselect:close'));
	};

	const openMultiselect = () => {
		panel?.classList.remove('hidden');
		multiselectToggle?.setAttribute('aria-expanded', 'true');
	};

	const updateMultiselectLabel = () => {
		if (!label) {
			return;
		}

		const checkedLabels = Array.from(checkboxes)
			.filter((checkbox) => checkbox.checked)
			.map((checkbox) => checkbox.closest('[data-multiselect-item]')?.dataset.multiselectItemLabel ?? '');

		label.textContent = checkedLabels.length ? checkedLabels.join(', ') : placeholder;
	};

	multiselectToggle?.addEventListener('click', (event) => {
		event.stopPropagation();
		panel?.classList.contains('hidden') ? openMultiselect() : closeMultiselect();
	});

	checkboxes.forEach((checkbox) => {
		checkbox.addEventListener('change', updateMultiselectLabel);
	});

	document.addEventListener('click', (event) => {
		if (panel && !panel.classList.contains('hidden') && !container.contains(event.target)) {
			closeMultiselect();
		}
	});
});

document.querySelectorAll('[data-spreadsheet-import]').forEach((form) => {
	const fileInput = form.querySelector('[data-spreadsheet-import-file]');

	const triggers = [
		...form.querySelectorAll('[data-spreadsheet-import-trigger]'),
		...(form.id ? document.querySelectorAll(`[data-spreadsheet-import-trigger-for="${form.id}"]`) : []),
	];
	triggers.forEach((trigger) => trigger.addEventListener('click', () => fileInput.click()));

	fileInput.addEventListener('change', () => {
		const [file] = fileInput.files;

		if (file && window.confirm(`Import file "${file.name}"? Data dengan kunci yang sama akan diperbarui, yang baru ditambahkan.`)) {
			form.submit();
		} else {
			fileInput.value = '';
		}
	});
});

document.querySelectorAll('[data-filter-bar]').forEach((form) => {
	const searchInput = form.querySelector('[data-filter-search]');
	const fieldsPanel = form.querySelector('[data-filter-fields]');
	const toggleButton = form.querySelector('[data-filter-toggle]');
	const countBadge = form.querySelector('[data-filter-count]');
	const chipList = form.querySelector('[data-filter-chips]');
	const resetLink = form.querySelector('[data-filter-reset]');
	const focusKey = `filter-focus:${form.action}`;
	let searchTimer = null;

	const submit = (keepSearchFocus = false) => {
		try {
			keepSearchFocus ? sessionStorage.setItem(focusKey, '1') : sessionStorage.removeItem(focusKey);
		} catch {}
		form.requestSubmit();
	};

	form.querySelector('[data-filter-submit]')?.classList.add('hidden');

	try {
		if (sessionStorage.getItem(focusKey) && searchInput) {
			sessionStorage.removeItem(focusKey);
			searchInput.focus();
			searchInput.setSelectionRange(searchInput.value.length, searchInput.value.length);
		}
	} catch {}

	searchInput?.addEventListener('input', () => {
		clearTimeout(searchTimer);
		searchTimer = setTimeout(() => submit(true), 600);
	});

	form.querySelectorAll('[data-filter-field] select').forEach((select) => {
		select.addEventListener('change', () => submit());
	});

	form.querySelectorAll('[data-filter-field][data-multiselect]').forEach((multiselect) => {
		let changed = false;
		multiselect.querySelectorAll('[data-multiselect-option]').forEach((checkbox) => {
			checkbox.addEventListener('change', () => { changed = true; });
		});
		multiselect.addEventListener('multiselect:close', () => {
			if (changed) {
				submit();
			}
		});
	});

	const chips = [];
	const addChip = (text, clear) => chips.push({ text, clear });

	if (searchInput?.value.trim()) {
		addChip(`Cari: "${searchInput.value.trim()}"`, () => { searchInput.value = ''; });
	}

	let activeFilterCount = 0;
	form.querySelectorAll('[data-filter-field]').forEach((field) => {
		const label = field.dataset.filterLabel;
		const select = field.querySelector('select');

		if (select && select.value !== '') {
			activeFilterCount++;
			addChip(`${label}: ${select.selectedOptions[0]?.textContent.trim()}`, () => { select.value = ''; });
		}

		const checked = [...field.querySelectorAll('[data-multiselect-option]:checked')];
		if (checked.length) {
			activeFilterCount++;
		}
		checked.forEach((checkbox) => {
			const optionLabel = checkbox.closest('[data-multiselect-item]')?.dataset.multiselectItemLabel ?? checkbox.value;
			addChip(`${label}: ${optionLabel}`, () => { checkbox.checked = false; });
		});
	});

	chips.forEach(({ text, clear }) => {
		const chip = document.createElement('button');
		chip.type = 'button';
		chip.className = 'inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700 ring-1 ring-brand-200 transition hover:bg-brand-100';
		chip.setAttribute('aria-label', `Hapus filter ${text}`);
		chip.append(document.createTextNode(text));
		const cross = document.createElement('span');
		cross.setAttribute('aria-hidden', 'true');
		cross.className = 'text-brand-400';
		cross.textContent = '×';
		chip.append(cross);
		chip.addEventListener('click', () => { clear(); submit(); });
		chipList?.append(chip);
	});

	chipList?.classList.toggle('hidden', chips.length === 0);
	chipList?.classList.toggle('flex', chips.length > 0);
	resetLink?.classList.toggle('hidden', chips.length === 0);

	if (countBadge && activeFilterCount > 0) {
		countBadge.textContent = String(activeFilterCount);
		countBadge.classList.remove('hidden');
	}

	toggleButton?.addEventListener('click', () => {
		const isOpen = !fieldsPanel.classList.contains('hidden');
		fieldsPanel.classList.toggle('hidden', isOpen);
		fieldsPanel.classList.toggle('flex', !isOpen);
		toggleButton.setAttribute('aria-expanded', String(!isOpen));
	});
});

document.addEventListener('click', (event) => {
	const trigger = event.target.closest('[data-click-target]');

	if (trigger) {
		document.getElementById(trigger.dataset.clickTarget)?.click();
	}
});

document.addEventListener('DOMContentLoaded', () => {
	const errorData = document.getElementById('validation-errors');

	if (!errorData) {
		return;
	}

	const fieldNamesFor = (key) => {
		const [base, ...rest] = key.split('.');
		const bracketed = base + rest.map((part) => `[${part}]`).join('');

		return [key, bracketed, `${base}[]`];
	};

	const isVisible = (element) => element.offsetParent !== null || element.type === 'file';

	let firstInvalid = null;

	Object.entries(JSON.parse(errorData.textContent)).forEach(([key, messages]) => {
		const candidates = fieldNamesFor(key)
			.flatMap((name) => [...document.querySelectorAll(`#app-main [name="${CSS.escape(name)}"]`)])
			.filter((element) => element.type !== 'hidden');
		const field = candidates.find(isVisible) ?? candidates[0];

		if (!field) {
			return;
		}

		field.setAttribute('aria-invalid', 'true');

		const anchor = field.parentElement?.classList.contains('relative') ? field.parentElement : field;
		const next = anchor.nextElementSibling;
		const hasOwnMessage = next && /text-(rose|red)-600/.test(next.className);

		if (!hasOwnMessage) {
			const message = document.createElement('p');
			message.className = 'mt-1 text-sm text-rose-600';
			message.dataset.inlineError = '';
			message.textContent = messages[0];
			anchor.after(message);
		}

		firstInvalid ??= field;
	});

	if (firstInvalid && isVisible(firstInvalid)) {
		firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
		firstInvalid.focus({ preventScroll: true });
	}
});

document.addEventListener('keydown', (event) => {
	if (event.key !== 'Escape') {
		return;
	}

	const openModals = [...document.querySelectorAll('#app-main .fixed.inset-0.z-50')].filter((modal) => modal.offsetParent !== null || getComputedStyle(modal).display !== 'none');

	openModals.at(-1)?.querySelector('[aria-label="Tutup"]')?.click();
});
