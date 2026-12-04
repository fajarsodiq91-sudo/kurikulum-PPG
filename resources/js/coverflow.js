/**
 * 3D coverflow carousel for [data-coverflow] (see components/coverflow.blade.php): the active
 * card faces front, neighbours rotate back in depth over a blurred copy of the active photo.
 * Moves with arrows, keyboard, swipe/drag, clicking a side card or thumbnail, "jump to name",
 * and an optional autoplay that pauses while the carousel is hovered, touched or focused.
 */
const VISIBLE_SIDE_CARDS = 3;
const AUTOPLAY_INTERVAL_MS = 4000;

const initCoverflow = (root) => {
	const stage = root.querySelector('[data-coverflow-stage]');
	const items = [...root.querySelectorAll('[data-coverflow-item]')];
	const counter = root.querySelector('[data-coverflow-counter]');
	const backdrop = root.querySelector('[data-coverflow-backdrop]');
	const thumbs = root.querySelector('[data-coverflow-thumbs]');
	const find = root.querySelector('[data-coverflow-find]');
	const autoplayButton = root.querySelector('[data-coverflow-autoplay]');

	if (items.length === 0) {
		return;
	}

	let active = 0;
	let backdropSrc = null;

	const photoOf = (item) => item.querySelector('img');

	const thumbButtons = items.map((item, index) => {
		const button = document.createElement('button');
		const photo = photoOf(item);

		button.type = 'button';
		button.className = 'relative h-12 w-12 shrink-0 overflow-hidden rounded-full border-2 border-transparent bg-brand-700 text-xs font-bold text-white/90 opacity-60 transition hover:opacity-100';
		button.setAttribute('aria-label', `Tampilkan ${item.querySelector('h3')?.textContent?.trim() ?? index + 1}`);

		if (photo) {
			const image = document.createElement('img');
			image.src = photo.getAttribute('src').replace('size=card', 'size=thumb');
			image.alt = '';
			image.loading = 'lazy';
			image.draggable = false;
			image.className = 'h-full w-full object-cover';
			button.append(image);
		} else {
			button.textContent = item.dataset.initials ?? '';
		}

		button.addEventListener('click', () => goTo(index));
		thumbs?.append(button);

		return button;
	});

	const updateBackdrop = () => {
		const photo = photoOf(items[active]);
		const src = photo ? photo.currentSrc || photo.src : null;

		if (!backdrop || src === backdropSrc) {
			return;
		}

		backdropSrc = src;
		backdrop.style.opacity = '0';

		if (src === null) {
			return;
		}

		const image = new Image();
		image.onload = () => {
			if (backdropSrc === src) {
				backdrop.style.backgroundImage = `url("${src}")`;
				backdrop.style.opacity = '0.55';
			}
		};
		image.src = src;
	};

	const render = () => {
		const spacing = stage.clientWidth < 640 ? 120 : 190;

		items.forEach((item, index) => {
			const offset = index - active;
			const distance = Math.abs(offset);
			const hidden = distance > VISIBLE_SIDE_CARDS;

			item.style.transform = `translate(-50%, -50%) translateX(${offset * spacing}px) translateZ(${-distance * 160}px) rotateY(${Math.max(-1, Math.min(1, offset)) * -40}deg) scale(${1 - Math.min(distance, VISIBLE_SIDE_CARDS) * 0.06})`;
			item.style.zIndex = String(100 - distance);
			item.style.opacity = hidden ? '0' : String(1 - distance * 0.15);
			item.style.filter = offset === 0 ? 'none' : `brightness(${1 - Math.min(distance, VISIBLE_SIDE_CARDS) * 0.18})`;
			item.style.pointerEvents = hidden ? 'none' : 'auto';
			item.style.cursor = offset === 0 ? 'default' : 'pointer';
			item.setAttribute('aria-hidden', offset === 0 ? 'false' : 'true');
			item.querySelectorAll('a, button').forEach((el) => (el.tabIndex = offset === 0 ? 0 : -1));
		});

		thumbButtons.forEach((button, index) => {
			const isActive = index === active;

			button.classList.toggle('border-white', isActive);
			button.classList.toggle('opacity-100', isActive);
			button.classList.toggle('border-transparent', !isActive);
			button.classList.toggle('opacity-60', !isActive);
			button.setAttribute('aria-current', isActive ? 'true' : 'false');
		});

		thumbButtons[active]?.scrollIntoView({ block: 'nearest', inline: 'center', behavior: 'smooth' });

		if (counter) {
			counter.textContent = `${active + 1} / ${items.length}`;
		}

		updateBackdrop();
	};

	function goTo(index) {
		active = Math.max(0, Math.min(items.length - 1, index));
		render();
	}

	root.querySelector('[data-coverflow-prev]')?.addEventListener('click', () => goTo(active - 1));
	root.querySelector('[data-coverflow-next]')?.addEventListener('click', () => goTo(active + 1));

	root.addEventListener('keydown', (event) => {
		if (event.target === find) {
			return;
		}

		if (event.key === 'ArrowLeft') {
			event.preventDefault();
			goTo(active - 1);
		} else if (event.key === 'ArrowRight') {
			event.preventDefault();
			goTo(active + 1);
		}
	});

	items.forEach((item, index) => {
		item.addEventListener('click', (event) => {
			if (index !== active) {
				event.preventDefault();
				goTo(index);
			}
		});
	});

	find?.addEventListener('input', () => {
		const term = find.value.trim().toLowerCase();

		if (term === '') {
			find.classList.remove('border-rose-300');

			return;
		}

		const match = items.findIndex((item) => (item.dataset.search ?? '').includes(term));

		find.classList.toggle('border-rose-300', match === -1);

		if (match !== -1) {
			goTo(match);
		}
	});

	let dragStartX = null;
	let dragged = false;

	stage.addEventListener('pointerdown', (event) => {
		dragStartX = event.clientX;
		dragged = false;
	});

	stage.addEventListener('pointermove', (event) => {
		if (dragStartX === null) {
			return;
		}

		const delta = event.clientX - dragStartX;

		if (Math.abs(delta) > 50) {
			goTo(active + (delta < 0 ? 1 : -1));
			dragStartX = event.clientX;
			dragged = true;
		}
	});

	const endDrag = () => {
		dragStartX = null;
	};

	stage.addEventListener('pointerup', endDrag);
	stage.addEventListener('pointerleave', endDrag);
	stage.addEventListener('click', (event) => {
		if (dragged) {
			event.preventDefault();
			event.stopPropagation();
			dragged = false;
		}
	}, true);

	let autoplayTimer = null;
	let autoplayOn = false;
	let interacting = false;

	const tick = () => {
		if (!interacting) {
			goTo(active + 1 < items.length ? active + 1 : 0);
		}
	};

	const setAutoplay = (on) => {
		autoplayOn = on;
		clearInterval(autoplayTimer);
		autoplayTimer = on ? setInterval(tick, AUTOPLAY_INTERVAL_MS) : null;
		autoplayButton?.setAttribute('aria-pressed', on ? 'true' : 'false');
		autoplayButton?.querySelector('[data-icon-play]')?.classList.toggle('hidden', on);
		autoplayButton?.querySelector('[data-icon-pause]')?.classList.toggle('hidden', !on);
	};

	autoplayButton?.addEventListener('click', () => setAutoplay(!autoplayOn));

	const pause = () => {
		interacting = true;
	};
	const resume = () => {
		interacting = false;
	};

	stage.addEventListener('pointerenter', pause);
	stage.addEventListener('pointerleave', resume);
	stage.addEventListener('pointerdown', pause);
	root.addEventListener('focusin', (event) => {
		if (event.target !== autoplayButton) {
			pause();
		}
	});
	root.addEventListener('focusout', resume);

	new ResizeObserver(render).observe(stage);
	render();
};

document.querySelectorAll('[data-coverflow]').forEach(initCoverflow);
