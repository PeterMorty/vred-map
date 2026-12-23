(() => {
	'use strict';

	const selector = '.vred-map__canvas[data-vred-map]';
	const maps = new Map();
	const pending = new Set();

	function safeURL(value) {
		if (!value) {
			return '';
		}

		try {
			const url = new URL(value, document.baseURI);
			return ['http:', 'https:'].includes(url.protocol) ? url.href : '';
		} catch {
			return '';
		}
	}

	function markerMarkup(config) {
		const link = safeURL(config.link);
		const anchor = document.createElement(link ? 'a' : 'span');
		if (link) {
			anchor.href = link;
			anchor.setAttribute('aria-label', config.label || 'Map location');
			anchor.rel = (config.external ? 'noopener noreferrer' : '') + (config.nofollow ? ' nofollow' : '');
			if (config.external) {
				anchor.target = '_blank';
			}
		}
		anchor.className = 'vred-map__marker-anchor';
		const pin = document.createElement('span');
		pin.className = 'vred-map__pin' + (config.bounce ? ' vred-map__pin--bounce' : '');
		const image = safeURL(config.image);

		if (image) {
			const icon = document.createElement('img');
			icon.src = image;
			icon.alt = '';
			icon.draggable = false;
			pin.append(icon);
		} else {
			// Static SVG markup only. Never interpolate user input into markup.
			pin.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" d="M20 0C11.3 0 4 7.3 4 16c0 12 16 24 16 24s16-12 16-24C36 7.3 28.7 0 20 0Zm0 8a8 8 0 1 0 0 16 8 8 0 0 0 0-16Z"/></svg>';
		}

		anchor.append(pin);
		return anchor;
	}

	function initialize(canvas) {
		if (maps.has(canvas) || !canvas.isConnected || !window.L) {
			return;
		}

		const fallback = canvas.parentElement.querySelector('.vred-map__fallback');
		let map;
		let resize;

		try {
			const config = JSON.parse(canvas.dataset.vredMap);
			const latitude = Number(config.latitude);
			const longitude = Number(config.longitude);
			const zoom = Number(config.zoom);

			if (!Number.isFinite(latitude) || !Number.isFinite(longitude) || !Number.isFinite(zoom)
				|| Math.abs(latitude) > 85.05112878 || Math.abs(longitude) > 180 || zoom < 1 || zoom > 19) {
				return;
			}

			const point = [latitude, longitude];
			map = window.L.map(canvas, {
				scrollWheelZoom: config.scrollWheelZoom === true,
				zoomControl: true,
				maxZoom: 19
			}).setView(point, zoom);

			const tiles = window.L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
				attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
				maxZoom: 19
			});

			tiles.on('tileload', () => {
				if (fallback) {
					fallback.hidden = true;
				}
			});

			tiles.addTo(map);

			const link = safeURL(config.link);
			const marker = window.L.marker(point, {
				icon: window.L.divIcon({
					className: 'vred-map__marker',
					html: markerMarkup(config),
					iconSize: [44, 44],
					iconAnchor: [22, 44]
				}),
				title: config.label || '',
				alt: config.label || '',
				keyboard: !link
			}).addTo(map);

			if (link) {
				const anchor = marker.getElement()?.querySelector('a');
				if (anchor) {
					window.L.DomEvent.disableClickPropagation(anchor);
				}
			} else if (config.label) {
				const name = document.createElement('span');
				name.textContent = config.label;
				marker.bindTooltip(name);
			}

			// Let one-finger swipes scroll the page; keep pinch zoom and mouse dragging.
			const preventTouchDrag = () => map.dragging.disable();
			const allowMouseDrag = () => map.dragging.enable();
			canvas.addEventListener('touchstart', preventTouchDrag, {capture: true, passive: true});
			canvas.addEventListener('mousedown', allowMouseDrag, true);
			map.on('unload', () => {
				canvas.removeEventListener('touchstart', preventTouchDrag, true);
				canvas.removeEventListener('mousedown', allowMouseDrag, true);
			});

			if ('ResizeObserver' in window) {
				resize = new ResizeObserver(() => map.invalidateSize({pan: false}));
				resize.observe(canvas);
			}

			maps.set(canvas, {map, resize});
			requestAnimationFrame(() => map.invalidateSize({pan: false}));
		} catch (error) {
			resize?.disconnect();
			map?.remove();
			// Keep the direct link usable if the tile service or map cannot load.
			if (fallback) {
				fallback.hidden = false;
			}
			console.warn('VRED Map could not initialize.', error);
		}
	}

	const observer = 'IntersectionObserver' in window ? new IntersectionObserver(entries => {
		for (const entry of entries) {
			if (entry.isIntersecting) {
				observer.unobserve(entry.target);
				pending.delete(entry.target);
				initialize(entry.target);
			}
		}
	}, {rootMargin: '200px'}) : null;

	function queue(canvas) {
		if (maps.has(canvas) || pending.has(canvas)) {
			return;
		}

		if (!observer || window.elementorFrontend?.isEditMode?.()) {
			initialize(canvas);
		} else {
			pending.add(canvas);
			observer.observe(canvas);
		}
	}

	function scan(root) {
		if (root.matches?.(selector)) {
			queue(root);
		}

		root.querySelectorAll?.(selector).forEach(queue);
	}

	function cleanup() {
		for (const canvas of pending) {
			if (!canvas.isConnected) {
				observer?.unobserve(canvas);
				pending.delete(canvas);
			}
		}

		for (const [canvas, state] of maps) {
			if (!canvas.isConnected) {
				state.resize?.disconnect();
				state.map.remove();
				maps.delete(canvas);
			}
		}
	}

	function start() {
		scan(document);
		// Elementor replaces widget markup in the editor and can insert it dynamically.
		const changes = new MutationObserver(records => {
			let removed = false;

			for (const record of records) {
				for (const node of record.addedNodes) {
					if (node.nodeType === 1) {
						scan(node);
					}
				}

				removed ||= record.removedNodes.length > 0;
			}

			if (removed) {
				cleanup();
			}
		});

		changes.observe(document.body, {childList: true, subtree: true});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', start, {once: true});
	} else {
		start();
	}
})();
