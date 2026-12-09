'use strict';

const toggle = document.querySelector('.menu-toggle');
const nav = document.querySelector('#site-nav');

if (toggle && nav) {
	toggle.addEventListener('click', () => {
		const open = nav.classList.toggle('open');
		toggle.setAttribute('aria-expanded', String(open));
	});

	nav.addEventListener('click', (event) => {
		if (event.target.closest('a')) {
			nav.classList.remove('open');
			toggle.setAttribute('aria-expanded', 'false');
		}
	});
}

const search = document.querySelector('#maker-search');
const category = document.querySelector('#maker-category');

if (search && category) {
	const cards = [...document.querySelectorAll('[data-maker]')];
	const count = document.querySelector('#maker-count');
	const empty = document.querySelector('#maker-empty');

	const filter = () => {
		const query = search.value.normalize('NFKC').trim().toLowerCase();
		let total = 0;

		cards.forEach((card) => {
			const matches =
				(!category.value || card.dataset.category === category.value)
				&& card.dataset.search.normalize('NFKC').toLowerCase().includes(query);
			card.hidden = !matches;

			if (matches) {
				total++;
			}
		});

		count.textContent = `${total} 件の出店者`;
		empty.hidden = total !== 0;
	};

	search.addEventListener('input', filter);
	category.addEventListener('change', filter);

	document.querySelector('#filter-reset').addEventListener('click', () => {
		search.value = '';
		category.value = '';
		filter();
		search.focus();
	});
}

const form = document.querySelector('#application-form');

if (form) {
	const review = document.querySelector('#application-review');
	const values = document.querySelector('#review-values');
	const description = document.querySelector('#shop-description');
	const success = document.querySelector('#demo-success');
	const demo = form.dataset.demo === 'yes';
	let reviewed = false;

	const labels = {
		name: '担当者名',
		kana: 'フリガナ',
		email: 'メール',
		phone: '電話番号',
		shop: '出店名',
		category: 'ジャンル',
		description: '紹介文',
		social: 'SNS / URL',
		booths: 'ブース数',
		tables: 'テーブル',
		chairs: '椅子',
	};

	const update = () => {
		document.querySelector('#description-count').textContent =
			`${description.value.length} / 300`;
	};

	description.addEventListener('input', update);
	update();

	function invalidate() {
		reviewed = false;
		review.hidden = true;
		success.hidden = true;
	}

	form.addEventListener('input', invalidate);
	form.addEventListener('change', invalidate);

	document.querySelector('#review-button').addEventListener('click', () => {
		if (!form.reportValidity()) {
			return;
		}

		values.replaceChildren();
		const data = new FormData(form);

		Object.entries(labels).forEach(([key, label]) => {
			const dt = document.createElement('dt');
			const dd = document.createElement('dd');
			dt.textContent = label;
			dd.textContent = data.get(key) || '—';
			values.append(dt, dd);
		});

		reviewed = true;
		review.hidden = false;
		review.focus();
	});

	document.querySelector('#edit-button').addEventListener('click', () => {
		invalidate();
		form.elements.name.focus();
	});

	form.addEventListener('submit', (event) => {
		if (demo || !reviewed || !form.checkValidity()) {
			event.preventDefault();
		}
	});

	if (demo) {
		document.querySelector('#send-button').addEventListener('click', () => {
			if (!reviewed || !form.reportValidity()) {
				return;
			}

			form.reset();
			update();
			values.replaceChildren();
			reviewed = false;
			success.hidden = false;
			document.querySelector('#send-button').disabled = true;
		});

		document.querySelector('#review-button').addEventListener('click', () => {
			if (reviewed) {
				document.querySelector('#send-button').disabled = false;
				success.hidden = true;
			}
		});
	}
}
