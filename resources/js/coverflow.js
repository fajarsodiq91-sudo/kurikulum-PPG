/**
 * 3D coverflow carousel for [data-coverflow] (see components/coverflow.blade.php):
 * the active card faces front, neighbours rotate back in depth. Arrows, keyboard,
 * swipe/drag, and clicking a side card all move it.
 */
const VISIBLE_SIDE_CARDS = 3;

const initCoverflow = (root) => {
	const stage = root.querySelector('[data-coverflow-stage]');
	const items = [...root.querySelectorAll('[data-coverflow-item]')];
	const counter = root.querySelector('[data-coverflow-counter]');
	const backdrop = root.querySelector('[data-coverflow-backdrop]');
	let backdropSrc = null;

	const updateBackdrop = () => {
		const src = items[active]?.querySelector('img')?.currentSrc || items[active]?.querySelector('img')?.src || null;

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

	if (items.length === 0) {
		root.querySelectorAll('[data-coverflow-prev], [data-coverflow-next], [data-coverflow-counter]').forEach((el) => el.classList.add('hidden'));

		return;
	}

	let active = 0;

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

		if (counter) {
			counter.textContent = `${active + 1} / ${items.length}`;
		}

		updateBackdrop();
	};

	const goTo = (index) => {
		active = Math.max(0, Math.min(items.length - 1, index));
		render();
	};

	root.querySelector('[data-coverflow-prev]')?.addEventListener('click', () => goTo(active - 1));
	root.querySelector('[data-coverflow-next]')?.addEventListener('click', () => goTo(active + 1));

	root.addEventListener('keydown', (event) => {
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

	new ResizeObserver(render).observe(stage);
	render();
};

document.querySelectorAll('[data-coverflow]').forEach(initCoverflow);
