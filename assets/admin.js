/* TiboFatura: yönetim paneli (fatura listesi, fiş önizlemesi, sayaçlar, bağlantı ışını) */
(function () {
	'use strict';
	var W = window.WTK,
		L = window.tibofaturaAdmin || {},
		D = document;
	if (!W) {
		return;
	}
	function json(el, attr) {
		try {
			return JSON.parse(attr ? el.getAttribute(attr) : el.textContent);
		} catch (e) {
			return null;
		}
	}
	D.querySelectorAll('[data-tibofatura-stats]').forEach(function (el) {
		var s = json(el, 'data-tibofatura-stats');
		if (s) {
			W.stats(el, s);
		}
	});
	D.querySelectorAll('[data-tibofatura-beam]').forEach(function (el) {
		var b = json(el, 'data-tibofatura-beam');
		if (b) {
			W.beam(el, b.nodes, b.state);
		}
	});

	var list = D.getElementById('tibofatura-list'),
		pv = D.getElementById('tibofatura-pv'),
		data = D.getElementById('tibofatura-data');
	if (!list || !pv || !data) {
		return;
	}
	var d = json(data) || { rows: [], filters: [] },
		act = D.querySelector('.tibofatura-pv-act'),
		cur = null;
	var dots = { kesildi: 'g', bekliyor: 'w', iptal: 'i' };
	function show(r, tr) {
		cur = r.id;
		list.querySelectorAll('tr.is-pick').forEach(function (x) {
			x.setAttribute('aria-selected', x === tr ? 'true' : 'false');
		});
		W.receipt(pv, r._r);
		act.hidden = false;
		D.getElementById('tibofatura-pv-edit').href = r._edit;
		D.getElementById('tibofatura-pv-print').href = r._pf;
	}
	d.filters.forEach(function (f) {
		f.test = function (r) {
			return r[f.k] === f.v;
		};
	});
	var tbl = W.table(list, {
		key: 'id',
		rows: d.rows,
		per: 8,
		sort: 'date',
		dir: -1,
		csv: 'faturalar.csv',
		placeholder: L.ph,
		search: ['no', 'ord', 'cust', 'type', 'status'],
		filters: d.filters,
		empty: { title: L.empty, text: L.emptyx },
		cols: [
			{
				k: 'no',
				label: L.invoice,
				html: function (r) {
					return (
						'<span class="wt-k-mono">' +
						W.esc(r.no || '—') +
						'</span><small class="tibofatura-sub">' +
						W.esc(r.ord) +
						'</small>'
					);
				},
			},
			{ k: 'cust', label: L.customer },
			{
				k: 'total',
				label: L.total,
				cls: 'wt-k-mono',
				html: function (r) {
					return W.esc(r._tf);
				},
			},
			{
				k: 'status',
				label: L.status,
				html: function (r) {
					return (
						'<span class="wt-k-st"><span class="wt-k-dot ' +
						(dots[r.st] || 'i') +
						'"></span>' +
						W.esc(r.status) +
						'</span>'
					);
				},
			},
			{
				k: 'date',
				label: L.date,
				cls: 'wt-k-mono',
				html: function (r) {
					var p = r.date.split('-');
					return W.esc(p.length > 2 ? p[2] + '.' + p[1] + '.' + p[0].slice(2) : r.date);
				},
			},
		],
		onRow: function (tr, r) {
			tr.className += ' is-pick';
			tr.tabIndex = 0;
			tr.setAttribute('aria-selected', r.id === cur ? 'true' : 'false');
			tr.addEventListener('click', function (e) {
				if (!e.target.closest('a,button,input')) {
					show(r, tr);
					W.snd.play('tap');
				}
			});
			tr.addEventListener('keydown', function (e) {
				if ('Enter' === e.key || ' ' === e.key) {
					e.preventDefault();
					show(r, tr);
				}
			});
		},
	});
	var top = tbl.list()[0];
	if (top) {
		show(top, list.querySelector('tr.is-pick'));
	} else {
		W.empty(pv, L.empty, L.pick);
	}
})();
