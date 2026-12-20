/*! WebTibo component kit 1.0 (readable source, not minified) */
(function () {
	'use strict';
	if (window.WTK) {
		return;
	}
	var D = document;
	var $ = function (s, r) {
		return (r || D).querySelector(s);
	};
	var $$ = function (s, r) {
		return [].slice.call((r || D).querySelectorAll(s));
	};
	var RM = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
	var NS = 'http://www.w3.org/2000/svg';
	var L = window.tibofaturaKitL10n || {};
	var T = function (k, d) {
		return L[k] || d;
	};
	var esc = function (s) {
		return String(null == s ? '' : s).replace(/[&<>"']/g, function (c) {
			return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
		});
	};
	var loc = D.documentElement.lang || 'tr-TR';
	var fmt = function (n, d) {
		return Number(n || 0).toLocaleString(loc, { maximumFractionDigits: d || 0, minimumFractionDigits: d || 0 });
	};
	var bytes = function (b) {
		b = +b || 0;
		var u = ['B', 'KB', 'MB', 'GB', 'TB'],
			i = 0;
		while (b >= 1024 && i < 4) {
			b /= 1024;
			i++;
		}
		return fmt(b, i > 1 ? 1 : 0) + ' ' + u[i];
	};

	/* ---- ikonlar (24 ızgara) ---- */
	var I = {
		grid: 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z',
		mail: 'M3 6h18v12H3zM3 7l9 6 9-6',
		gauge: 'M4 16a8 8 0 1 1 16 0M12 16l4-5M12 16h.01',
		sliders: 'M4 7h10M18 7h2M4 17h4M12 17h8M16 5v4M10 15v4',
		list: 'M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01',
		check: 'M20 6L9 17l-5-5',
		x: 'M18 6L6 18M6 6l12 12',
		alert: 'M12 3l10 18H2zM12 10v4M12 17.5h.01',
		info: 'M12 3a9 9 0 1 0 0 18a9 9 0 1 0 0-18M12 11v6M12 7.5h.01',
		trash: 'M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3',
		refresh: 'M20 11a8 8 0 0 0-14.8-4M4 4v4h4M4 13a8 8 0 0 0 14.8 4M20 20v-4h-4',
		upload: 'M12 15V4M7 9l5-5 5 5M4 15v5h16v-5',
		download: 'M12 4v11M7 10l5 5 5-5M4 15v5h16v-5',
		send: 'M21 3L10 14M21 3l-7 18-4-7-7-4z',
		inbox: 'M3 13h5l2 3h4l2-3h5M5 5h14l2 8v6H3v-6z',
		globe: 'M12 3a9 9 0 1 0 0 18a9 9 0 1 0 0-18M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18',
		receipt: 'M6 3h12v18l-3-2-3 2-3-2-3 2zM9 8h6M9 12h6M9 16h3',
		truck: 'M3 6h11v10H3zM14 10h4l3 3v3h-7M7 19a2 2 0 1 0 0-4a2 2 0 1 0 0 4M17 19a2 2 0 1 0 0-4a2 2 0 1 0 0 4',
		play: 'M7 5l12 7-12 7z',
		pause: 'M8 5v14M16 5v14',
		stop: 'M6 6h12v12H6z',
		chev: 'M9 6l6 6-6 6',
		chevl: 'M15 6l-6 6 6 6',
		sort: 'M8 9l4-4 4 4M8 15l4 4 4-4',
		plus: 'M12 5v14M5 12h14',
		search: 'M11 4a7 7 0 1 0 0 14a7 7 0 1 0 0-14M21 21l-5-5',
		image: 'M3 5h18v14H3zM3 16l5-5 4 4 3-3 6 6M15 9h.01',
		hdd: 'M3 13h18v6H3zM5 13l3-8h8l3 8M7 16h.01',
		drag: 'M9 6l-6 6 6 6M15 6l6 6-6 6',
		zap: 'M13 3L4 14h7l-1 7 9-11h-7z',
		shield: 'M12 3l8 3v6c0 4.5-3.4 8-8 9-4.6-1-8-4.5-8-9V6zM9 12l2 2 4-4',
		file: 'M6 3h9l4 4v14H6zM14 3v5h5M9 13h6M9 17h4',
		box: 'M12 3l8 4.5v9L12 21l-8-4.5v-9zM4 7.5l8 4.5 8-4.5M12 12v9',
		printer: 'M7 9V3h10v6M7 17H4v-7h16v7h-3M7 14h10v7H7z',
		key: 'M8 15a4 4 0 1 0 0-.01M11 12l9-9M17 6l3 3',
		panel: 'M3 4h18v16H3zM9 4v16',
		bug: 'M8 8h8v8a4 4 0 0 1-8 0zM9 8V6a3 3 0 0 1 6 0v2M3 13h5M16 13h5M4 19l4-2M20 19l-4-2M4 7l4 2M20 7l-4 2',
		lock: 'M5 11h14v10H5zM8 11V7a4 4 0 0 1 8 0v4',
		cal: 'M4 5h16v16H4zM4 10h16M9 3v4M15 3v4',
		home: 'M4 11l8-7 8 7v9H4zM10 20v-6h4v6',
		user: 'M12 4a4 4 0 1 0 0 8a4 4 0 1 0 0-8M4 21a8 8 0 0 1 16 0',
		link: 'M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1',
		eye: 'M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12zM12 9a3 3 0 1 0 0 6a3 3 0 1 0 0-6',
		clock: 'M12 3a9 9 0 1 0 0 18a9 9 0 1 0 0-18M12 7v5l3 2',
		chart: 'M4 20V10M10 20V4M16 20v-7M22 20H2',
		vol: 'M4 9h4l5-4v14l-5-4H4zM16 9a4 4 0 0 1 0 6M19 6a8 8 0 0 1 0 12',
		mute: 'M4 9h4l5-4v14l-5-4H4zM17 9l5 6M22 9l-5 6',
		cookie: 'M12 3a9 9 0 1 0 9 9 3 3 0 0 1-4-4 3 3 0 0 1-5-5zM8 11h.01M12 15h.01M15 12h.01',
		msg: 'M4 5h16v11H8l-4 4z',
		csv: 'M6 3h9l4 4v14H6zM14 3v5h5M9 13l2 4 2-4M15 13h2',
	};
	var ic = function (n, st) {
		return (
			'<svg class="wt-k-ic" viewBox="0 0 24 24" aria-hidden="true"' +
			(st ? ' style="' + st + '"' : '') +
			'><path d="' +
			(I[n] || I.info) +
			'"/></svg>'
		);
	};
	function paint(r) {
		$$('svg[data-wtk-i]', r).forEach(function (s) {
			s.setAttribute('viewBox', '0 0 24 24');
			s.setAttribute('aria-hidden', 'true');
			s.classList.add('wt-k-ic');
			s.innerHTML = '<path d="' + (I[s.getAttribute('data-wtk-i')] || I.info) + '"/>';
			s.removeAttribute('data-wtk-i');
		});
	}

	/* ---- tema kökü ve katman ---- */
	function host() {
		return $('[data-wt-theme]');
	}
	var layer = null;
	function lay() {
		if (!layer || !layer.isConnected) {
			layer = D.createElement('div');
			layer.className = 'wt-k wt-k-layer';
			D.body.appendChild(layer);
		}
		var h = host();
		layer.setAttribute('data-wt-theme', h ? h.getAttribute('data-wt-theme') : 'auto');
		return layer;
	}

	/* ---- ses motoru (Web Audio, dosya yok; varsayılan kapalı; ilk kullanıcı hareketinden önce çalmaz) ---- */
	var Snd = {
		armed: false,
		ctx: null,
		on: function () {
			var h = host();
			return !!h && 'on' === h.getAttribute('data-wt-sound');
		},
		R: {
			tap: [['sine', 880, 880, 0.04, 0.1]],
			toggle: [['triangle', 620, 930, 0.07, 0.1]],
			success: [
				['sine', 523, 523, 0.09, 0.1, 0],
				['sine', 784, 784, 0.16, 0.1, 0.09],
			],
			error: [['sawtooth', 220, 170, 0.18, 0.05]],
			notify: [['sine', 660, 990, 0.15, 0.1]],
			send: [['sine', 480, 1150, 0.13, 0.09]],
			receive: [
				['sine', 1050, 620, 0.12, 0.09],
				['sine', 880, 880, 0.09, 0.07, 0.11],
			],
		},
		play: function (n) {
			if (!this.armed || !this.on() || !this.R[n]) {
				return;
			}
			var AC = window.AudioContext || window.webkitAudioContext;
			if (!AC) {
				return;
			}
			try {
				var c = this.ctx || (this.ctx = new AC());
				if ('suspended' === c.state) {
					c.resume();
				}
				this.R[n].forEach(function (t) {
					var o = c.createOscillator(),
						g = c.createGain(),
						s = c.currentTime + (t[5] || 0);
					o.type = t[0];
					o.frequency.setValueAtTime(t[1], s);
					o.frequency.exponentialRampToValueAtTime(t[2], s + t[3]);
					g.gain.setValueAtTime(0, s);
					g.gain.linearRampToValueAtTime(t[4], s + 0.005);
					g.gain.exponentialRampToValueAtTime(0.0001, s + t[3]);
					o.connect(g);
					g.connect(c.destination);
					o.start(s);
					o.stop(s + t[3] + 0.02);
				});
			} catch (e) {}
		},
	};
	D.addEventListener(
		'pointerdown',
		function () {
			Snd.armed = true;
		},
		{ capture: true, once: true },
	);
	D.addEventListener(
		'keydown',
		function () {
			Snd.armed = true;
		},
		{ capture: true, once: true },
	);

	/* ---- odometre ---- */
	function odo(el, str) {
		str = String(str);
		if (RM) {
			el.textContent = str;
			el._s = str;
			return;
		}
		var old = el._s || '';
		if (str.replace(/\d/g, '0') !== old.replace(/\d/g, '0') || el.children.length !== str.length) {
			el.innerHTML = '';
			str.split('').forEach(function (ch) {
				var d = D.createElement('span');
				if (/\d/.test(ch)) {
					d.className = 'd';
					d.innerHTML =
						'<span>' +
						'0123456789'
							.split('')
							.map(function (n) {
								return '<span>' + n + '</span>';
							})
							.join('') +
						'</span>';
				} else {
					d.textContent = ch;
				}
				el.appendChild(d);
			});
			void el.offsetWidth;
		}
		str.split('').forEach(function (ch, i) {
			var s = el.children[i] && el.children[i].firstChild;
			if (/\d/.test(ch) && s && s.style) {
				s.style.transform = 'translateY(-' + ch + 'em)';
			}
		});
		el._s = str;
		el.setAttribute('aria-label', str);
	}
	function mkOdo() {
		var s = D.createElement('span');
		s.className = 'wt-k-odo';
		s.setAttribute('role', 'img');
		return s;
	}

	/* ---- bildirim (durum yalnız ikonla) ---- */
	var TI = { ok: 'check', er: 'x', wa: 'alert', in: 'info' };
	function toast(t, h, p) {
		t = TI[t] ? t : 'in';
		var box = $('.wt-k-toasts', lay());
		if (!box) {
			box = D.createElement('div');
			box.className = 'wt-k-toasts';
			layer.appendChild(box);
		}
		var d = D.createElement('div');
		d.className = 'wt-k-toast ' + t;
		d.setAttribute('role', 'er' === t ? 'alert' : 'status');
		d.innerHTML =
			ic(TI[t]) +
			'<div><b></b><p></p></div><button type="button" aria-label="' +
			esc(T('close', 'Close')) +
			'">' +
			ic('x') +
			'</button>';
		$('b', d).textContent = h || '';
		$('p', d).textContent = p || '';
		box.appendChild(d);
		var k = function () {
			if (d._k) {
				return;
			}
			d._k = 1;
			d.classList.add('is-out');
			setTimeout(
				function () {
					d.remove();
				},
				RM ? 0 : 250,
			);
		};
		$('button', d).onclick = k;
		setTimeout(k, 'er' === t ? 7000 : 4200);
		Snd.play('ok' === t ? 'success' : 'er' === t ? 'error' : 'notify');
		return d;
	}

	/* ---- onay penceresi (yazarak onay seçeneği) ---- */
	function confirmM(o) {
		o = o || {};
		return new Promise(function (res) {
			var last = D.activeElement,
				ov = D.createElement('div');
			ov.className = 'wt-k-ov';
			ov.innerHTML =
				'<div class="wt-k-mdl" role="alertdialog" aria-modal="true" aria-labelledby="wtk-mt" aria-describedby="wtk-md"><div class="mi' +
				(false === o.danger ? ' in' : '') +
				'">' +
				ic(false === o.danger ? 'info' : 'alert') +
				'</div><h2 id="wtk-mt"></h2><p id="wtk-md"></p><div class="wx"></div><div class="ft"><button type="button" class="wt-k-btn is-g" data-x="0"></button><button type="button" class="wt-k-btn ' +
				(false === o.danger ? 'is-p' : 'is-p') +
				'" data-x="1"></button></div></div>';
			$('h2', ov).textContent = o.title || T('sure', 'Are you sure?');
			$('p', ov).textContent = o.text || '';
			$('[data-x="0"]', ov).textContent = o.cancel || T('cancel', 'Cancel');
			var okb = $('[data-x="1"]', ov);
			okb.textContent = o.ok || T('ok', 'Confirm');
			if (o.alert) {
				$('[data-x="0"]', ov).remove();
			}
			var inp = null;
			if (o.word) {
				$('.wx', ov).innerHTML =
					'<label><span></span><input type="text" autocomplete="off" spellcheck="false"></label>';
				$('.wx span', ov).textContent = T('typeword', 'Type %s to confirm').replace('%s', o.word);
				inp = $('input', ov);
				okb.disabled = true;
				inp.oninput = function () {
					okb.disabled = inp.value.trim().toLocaleUpperCase('tr-TR') !== String(o.word).toLocaleUpperCase('tr-TR');
				};
				inp.onkeydown = function (e) {
					if ('Enter' === e.key && !okb.disabled) {
						done(true);
					}
				};
			}
			lay().appendChild(ov);
			Snd.play('notify');
			(inp || (o.alert ? okb : $('[data-x="0"]', ov))).focus();
			function done(v) {
				if (ov._d) {
					return;
				}
				ov._d = 1;
				D.removeEventListener('keydown', key, true);
				ov.classList.add('is-out');
				setTimeout(
					function () {
						ov.remove();
						if (last && last.focus) {
							try {
								last.focus();
							} catch (e) {}
						}
					},
					RM ? 0 : 200,
				);
				res(v);
			}
			function key(e) {
				if ('Escape' === e.key) {
					e.preventDefault();
					done(false);
				}
				if ('Tab' === e.key) {
					var f = $$('button:not([disabled]),input', ov);
					if (!f.length) {
						return;
					}
					if (e.shiftKey && D.activeElement === f[0]) {
						e.preventDefault();
						f[f.length - 1].focus();
					} else if (!e.shiftKey && D.activeElement === f[f.length - 1]) {
						e.preventDefault();
						f[0].focus();
					}
				}
			}
			D.addEventListener('keydown', key, true);
			ov.addEventListener('click', function (e) {
				if (e.target === ov) {
					done(false);
				}
				var b = e.target.closest('[data-x]');
				if (b && !b.disabled) {
					done('1' === b.getAttribute('data-x'));
				}
			});
		});
	}
	function alertM(text, title) {
		return confirmM({
			title: title || T('notice', 'Notice'),
			text: text,
			ok: T('okay', 'OK'),
			alert: true,
			danger: false,
		});
	}

	/* data-wtk-confirm: bağlantı, gönder düğmesi veya form için tarayıcı confirm() yerine */
	D.addEventListener(
		'click',
		function (e) {
			var el = e.target.closest('[data-wtk-confirm]');
			if (!el || 'FORM' === el.tagName || el._wtkOk) {
				if (el) {
					el._wtkOk = 0;
				}
				return;
			}
			e.preventDefault();
			e.stopImmediatePropagation();
			confirmM({
				title: el.getAttribute('data-wtk-title') || '',
				text: el.getAttribute('data-wtk-confirm'),
				ok: el.getAttribute('data-wtk-ok') || '',
				word: el.getAttribute('data-wtk-word') || '',
				danger: 'no' !== el.getAttribute('data-wtk-danger'),
			}).then(function (ok) {
				if (!ok) {
					return;
				}
				if (el.href) {
					location.href = el.href;
					return;
				}
				el._wtkOk = 1;
				if (el.form && ('submit' === el.type || ('BUTTON' === el.tagName && !el.getAttribute('type')))) {
					if (el.form.requestSubmit) {
						el.form._wtkOk = 1;
						el.form.requestSubmit(el);
					} else {
						if (el.name) {
							var h = D.createElement('input');
							h.type = 'hidden';
							h.name = el.name;
							h.value = el.value;
							el.form.appendChild(h);
						}
						el.form.submit();
					}
				} else {
					el.click();
				}
			});
		},
		true,
	);
	D.addEventListener(
		'submit',
		function (e) {
			var f = e.target;
			if (!f.hasAttribute || !f.hasAttribute('data-wtk-confirm') || f._wtkOk) {
				if (f) {
					f._wtkOk = 0;
				}
				return;
			}
			e.preventDefault();
			e.stopImmediatePropagation();
			var sub = e.submitter;
			confirmM({
				title: f.getAttribute('data-wtk-title') || '',
				text: f.getAttribute('data-wtk-confirm'),
				ok: f.getAttribute('data-wtk-ok') || '',
				word: f.getAttribute('data-wtk-word') || '',
			}).then(function (ok) {
				if (!ok) {
					return;
				}
				f._wtkOk = 1;
				if (f.requestSubmit) {
					f.requestSubmit(sub && sub.form === f ? sub : undefined);
				} else {
					f.submit();
				}
			});
		},
		true,
	);

	/* ---- basılı tut ---- */
	function hold(b, cb, ms) {
		ms = ms || 1400;
		var t;
		b.classList.add('wt-k-hold');
		function down(e) {
			if ('keydown' === e.type && ((' ' !== e.key && 'Enter' !== e.key) || e.repeat)) {
				return;
			}
			if (b.disabled) {
				return;
			}
			b.classList.add('is-on', 'is-pr');
			Snd.play('tap');
			t = setTimeout(function () {
				b.classList.remove('is-on', 'is-pr');
				cb();
			}, ms);
		}
		function up() {
			clearTimeout(t);
			b.classList.remove('is-on', 'is-pr');
		}
		b.addEventListener('pointerdown', down);
		b.addEventListener('keydown', down);
		['pointerup', 'pointerleave', 'pointercancel', 'keyup', 'blur'].forEach(function (ev) {
			b.addEventListener(ev, up);
		});
		b.addEventListener('click', function (e) {
			e.preventDefault();
		});
		if (!b.title) {
			b.title = T('hold', 'Press and hold to confirm');
		}
	}

	/* ---- segment ---- */
	function seg(el, val, cb) {
		var ind = D.createElement('i');
		ind.className = 'wt-k-ind';
		el.insertBefore(ind, el.firstChild);
		var bs = $$('button', el);
		function set(b, silent) {
			if (!b) {
				return;
			}
			bs.forEach(function (x) {
				x.setAttribute('aria-pressed', x === b ? 'true' : 'false');
			});
			ind.style.width = b.offsetWidth + 'px';
			ind.style.transform = 'translateX(' + (b.offsetLeft - 3) + 'px)';
			if (!silent) {
				Snd.play('toggle');
				if (cb) {
					cb(b.getAttribute('data-v'));
				}
			}
		}
		bs.forEach(function (b) {
			if (!b.getAttribute('type')) {
				b.type = 'button';
			}
			b.addEventListener('click', function () {
				set(b);
			});
		});
		var first =
			bs.filter(function (b) {
				return b.getAttribute('data-v') === val || 'true' === b.getAttribute('aria-pressed');
			})[0] || bs[0];
		set(first, true);
		el._wtkRe = function () {
			set($('[aria-pressed=true]', el) || first, true);
		};
		return {
			set: function (v) {
				set(
					bs.filter(function (b) {
						return b.getAttribute('data-v') === v;
					})[0],
					true,
				);
			},
		};
	}
	window.addEventListener('resize', function () {
		$$('.wt-k-seg').forEach(function (s) {
			if (s._wtkRe) {
				s._wtkRe();
			}
		});
	});

	/* ---- anahtar ---- */
	D.addEventListener('click', function (e) {
		var t = e.target.closest('.wt-k-tg');
		if (t && !t.disabled) {
			var v = 'true' !== t.getAttribute('aria-checked');
			t.setAttribute('aria-checked', v ? 'true' : 'false');
			var inp = t.getAttribute('data-input') && D.getElementById(t.getAttribute('data-input'));
			if (inp) {
				inp.value = v ? '1' : '0';
				inp.dispatchEvent(new Event('change', { bubbles: true }));
			}
			Snd.play('toggle');
			return;
		}
		var b = e.target.closest('.wt-k-btn');
		if (b && !b.classList.contains('wt-k-hold')) {
			Snd.play('tap');
		}
	});

	/* ---- kota ---- */
	function quota(el, o) {
		var f =
				o.fmt ||
				function (v) {
					return fmt(v);
				},
			used = o.parts.reduce(function (a, p) {
				return a + (+p[1] || 0);
			}, 0),
			tot = Math.max(+o.total || used, used, 1),
			free = tot - used;
		el.classList.add('wt-k-quota');
		el.innerHTML =
			'<div class="wt-k-row" style="justify-content:space-between"><div><span style="font-size:22px;font-weight:600" class="wt-k-mono">' +
			esc(f(used)) +
			'</span> <span class="wt-k-mut">/ ' +
			esc(o.totalLabel || f(tot)) +
			'</span></div><span class="wt-k-mut">' +
			esc(T('full', '{n}% full').replace('{n}', Math.round((used / tot) * 100))) +
			'</span></div><div class="wt-k-qbar" role="img" aria-label="' +
			esc(
				o.parts
					.map(function (p) {
						return p[0] + ' ' + f(p[1]);
					})
					.join(', '),
			) +
			'">' +
			o.parts
				.map(function (p) {
					return (
						'<i class="' +
						esc(p[2] || 'c2') +
						'" style="flex-grow:0;flex-basis:0" data-g="' +
						(+p[1] || 0) +
						'" title="' +
						esc(p[0] + ': ' + f(p[1])) +
						'"></i>'
					);
				})
				.join('') +
			(o.noFree
				? ''
				: '<i class="free" style="flex-grow:0" data-g="' + free + '" title="' + esc(T('free', 'Free')) + '"></i>') +
			'</div><div class="wt-k-leg">' +
			o.parts
				.map(function (p) {
					return '<span><i class="' + esc(p[2] || 'c2') + '"></i>' + esc(p[0]) + ' <b>' + esc(f(p[1])) + '</b></span>';
				})
				.join('') +
			(o.noFree
				? ''
				: '<span><i style="background:var(--wk-line)"></i>' +
					esc(T('free', 'Free')) +
					' <b>' +
					esc(f(free)) +
					'</b></span>') +
			'</div>';
		requestAnimationFrame(function () {
			requestAnimationFrame(function () {
				$$('.wt-k-qbar i', el).forEach(function (i) {
					i.style.flexGrow = i.getAttribute('data-g');
				});
			});
		});
	}

	/* ---- iş yürütücü ----
	 * o.step(state) -> Promise<{done,total,items:[{n,st,m}],cur,finished,stats:[[label,value]]}>
	 * Sunucu her adımda kalıcı durumunu tutar; burası yalnız döngü, süre ve görünüm. */
	var MX = {
		ok: [0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 1, 0, 1, 0, 1, 0, 0, 0, 1, 0, 0, 0],
		x: [1, 0, 0, 0, 1, 0, 1, 0, 1, 0, 0, 0, 1, 0, 0, 0, 1, 0, 1, 0, 1, 0, 0, 0, 1],
		p: [0, 1, 0, 1, 0, 0, 1, 0, 1, 0, 0, 1, 0, 1, 0, 0, 1, 0, 1, 0, 0, 1, 0, 1, 0],
	};
	function job(el, o) {
		var ST = {
			idle: T('j_idle', 'Ready'),
			running: T('j_run', 'Running'),
			paused: T('j_pause', 'Paused'),
			done: T('j_done', 'Completed'),
			error: T('j_err', 'Stopped with an error'),
			cancel: T('j_cancel', 'Cancelled'),
		};
		el.classList.add('wt-k-job');
		el.innerHTML =
			'<div class="wt-k-jtop"><div class="wt-k-mx" aria-hidden="true"></div><div class="t"><b></b><span class="wt-k-mut st"></span><span class="wt-k-jcur"></span></div><div class="big"></div></div><div><div class="wt-k-prog" role="progressbar" aria-valuemin="0" aria-valuemax="100"><i></i></div><div class="wt-k-meta"><span class="cnt"></span><span class="eta"></span></div></div><div class="wt-k-jstats"></div><ul class="wt-k-log" aria-live="polite"></ul><div class="wt-k-row ctl"><button type="button" class="wt-k-btn is-p is-sm go">' +
			ic('play') +
			'<span></span></button><button type="button" class="wt-k-btn is-sm pz" disabled></button><button type="button" class="wt-k-btn is-sm is-g cx" disabled>' +
			ic('stop') +
			'<span></span></button></div>';
		$('.t b', el).textContent = o.title || '';
		$('.wt-k-log', el).setAttribute(
			'data-empty',
			o.emptyLog || T('j_log', 'Nothing yet. Each item appears here as it is processed.'),
		);
		$('.cx span', el).textContent = T('cancel', 'Cancel');
		if (o.noPause) {
			$('.pz', el).remove();
		}
		if (o.noCancel) {
			$('.cx', el).remove();
		}
		if (o.noStart) {
			$('.go', el).remove();
		}
		var mx = $('.wt-k-mx', el);
		for (var k = 0; k < 25; k++) {
			var d = D.createElement('i');
			d.style.setProperty('--k', (k % 5) + Math.floor(k / 5));
			if (MX.ok[k]) {
				d.classList.add('ok');
			}
			if (MX.x[k]) {
				d.classList.add('x');
			}
			if (MX.p[k]) {
				d.classList.add('p');
			}
			mx.appendChild(d);
		}
		var big = mkOdo();
		$('.big', el).appendChild(big);
		var pc = D.createElement('span');
		pc.textContent = '%';
		pc.style.cssText = 'font-size:15px;color:var(--wk-mut);margin-left:2px';
		$('.big', el).appendChild(pc);
		var S = { st: 'idle', done: 0, total: 0, t0: 0, d0: 0, busy: false, stop: false, run: 0, data: {} };
		function ui(st) {
			if (st) {
				S.st = st;
			}
			el.setAttribute('data-st', 'cancel' === S.st ? 'idle' : S.st);
			$('.st', el).textContent = ST[S.st];
			var p = S.total ? Math.min(100, Math.floor((S.done / S.total) * 100)) : 'done' === S.st ? 100 : 0;
			$('.wt-k-prog i', el).style.width = p + '%';
			$('.wt-k-prog', el).setAttribute('aria-valuenow', p);
			odo(big, p);
			$('.cnt', el).textContent = S.total ? fmt(S.done) + ' / ' + fmt(S.total) + (o.unit ? ' ' + o.unit : '') : '';
			var eta = '';
			if ('running' === S.st && S.done > S.d0 && S.total) {
				var per = (Date.now() - S.t0) / (S.done - S.d0),
					r = Math.max(1, Math.round((per * (S.total - S.done)) / 1000));
				eta = T('j_eta', '~%s left').replace(
					'%s',
					r > 90 ? Math.round(r / 60) + ' ' + T('min', 'min') : r + ' ' + T('sec', 's'),
				);
			} else if ('running' === S.st) {
				eta = T('j_calc', 'estimating…');
			} else if ('paused' === S.st) {
				eta = T('j_wait', 'waiting');
			}
			$('.eta', el).textContent = eta;
			var go = $('.go', el),
				pz = $('.pz', el),
				cx = $('.cx', el),
				act = 'running' === S.st || 'paused' === S.st;
			if (go) {
				go.disabled = act || !!o.disabled;
				$('span', go).textContent =
					'idle' === S.st || 'cancel' === S.st
						? o.startLabel || T('start', 'Start')
						: o.restartLabel || T('restart', 'Run again');
			}
			if (pz) {
				pz.disabled = !act;
				pz.innerHTML =
					'paused' === S.st
						? ic('play') + '<span>' + esc(T('resume', 'Resume')) + '</span>'
						: ic('pause') + '<span>' + esc(T('pause', 'Pause')) + '</span>';
			}
			if (cx) {
				cx.disabled = !act;
			}
		}
		function log(st, n, m) {
			var li = D.createElement('li');
			li.innerHTML =
				'<span class="' +
				('er' === st ? 'er' : 'wa' === st ? 'wa' : 'ok') +
				'" style="flex:none">' +
				ic('er' === st ? 'x' : 'wa' === st ? 'alert' : 'check') +
				'</span><span></span><em></em>';
			li.children[1].textContent = n || '';
			li.children[2].textContent = m || '';
			var ul = $('.wt-k-log', el);
			ul.insertBefore(li, ul.firstChild);
			while (ul.children.length > 300) {
				ul.lastChild.remove();
			}
		}
		function apply(r) {
			if (!r) {
				return;
			}
			if (null != r.total) {
				S.total = +r.total;
			}
			if (null != r.done) {
				S.done = +r.done;
			}
			(r.items || []).forEach(function (it) {
				log(it.st, it.n, it.m);
			});
			if (null != r.cur) {
				$('.wt-k-jcur', el).textContent = r.cur;
			}
			if (r.stats) {
				$('.wt-k-jstats', el).innerHTML = r.stats
					.map(function (s) {
						return '<span>' + esc(s[0]) + '<b>' + esc(s[1]) + '</b></span>';
					})
					.join('');
			}
			if (r.data) {
				S.data = r.data;
			}
		}
		function loop() {
			if (S.stop || 'running' !== S.st) {
				S.busy = false;
				return;
			}
			S.busy = true;
			var run = S.run;
			Promise.resolve(o.step(S))
				.then(function (r) {
					if (run !== S.run || S.stop) {
						S.busy = false;
						return;
					}
					apply(r);
					if (r && r.finished) {
						S.busy = false;
						$('.wt-k-jcur', el).textContent = r.cur || '';
						ui('done');
						if (o.onDone) {
							o.onDone(r, S);
						} else {
							toast('ok', o.doneTitle || ST.done, o.title || '');
						}
						return;
					}
					ui();
					if ('running' === S.st) {
						setTimeout(loop, o.delay || 0);
					} else {
						S.busy = false;
					}
				})
				.catch(function (err) {
					S.busy = false;
					if (run !== S.run || S.stop) {
						return;
					}
					var m = err && err.message ? err.message : String(err || '');
					log('er', o.title || '', m);
					ui('error');
					if (o.onError) {
						o.onError(m);
					} else {
						toast('er', ST.error, m);
					}
				});
		}
		var api = {
			el: el,
			state: S,
			log: log,
			apply: function (r) {
				apply(r);
				ui();
			},
			start: function (keepLog) {
				if (!keepLog) {
					$('.wt-k-log', el).innerHTML = '';
					S.done = 0;
				}
				S.stop = false;
				S.run++;
				S.busy = false;
				S.t0 = Date.now();
				S.d0 = S.done;
				ui('running');
				Promise.resolve(o.begin ? o.begin(S) : null)
					.then(function (r) {
						apply(r);
						S.t0 = Date.now();
						S.d0 = S.done;
						ui();
						if (!S.busy) {
							loop();
						}
					})
					.catch(function (err) {
						ui('error');
						toast('er', ST.error, err && err.message ? err.message : '');
					});
			},
			pause: function () {
				if ('running' === S.st) {
					ui('paused');
					if (o.onPause) {
						o.onPause(S);
					}
				}
			},
			resume: function () {
				if ('paused' === S.st) {
					S.t0 = Date.now();
					S.d0 = S.done;
					ui('running');
					if (!S.busy) {
						loop();
					}
				}
			},
			cancel: function () {
				confirmM({
					title: T('j_cq', 'Cancel this job?'),
					text: o.cancelText || T('j_ct', 'Work already done is kept. You can start again later.'),
					ok: T('j_cok', 'Cancel job'),
					cancel: T('j_keep', 'Keep running'),
				}).then(function (ok) {
					if (!ok) {
						return;
					}
					S.stop = true;
					ui('cancel');
					Promise.resolve(o.onCancel ? o.onCancel(S) : null).then(function () {
						toast('wa', T('j_cd', 'Job cancelled'), o.title || '');
					});
				});
			},
			ui: ui,
		};
		var go = $('.go', el);
		if (go) {
			go.onclick = function () {
				api.start();
			};
		}
		var pz = $('.pz', el);
		if (pz) {
			pz.onclick = function () {
				if ('paused' === S.st) {
					api.resume();
				} else {
					api.pause();
				}
			};
		}
		var cx = $('.cx', el);
		if (cx) {
			cx.onclick = api.cancel;
		}
		if (o.total) {
			S.total = +o.total;
		}
		if (null != o.done) {
			S.done = +o.done;
		}
		ui(o.state || 'idle');
		if (o.autostart) {
			api.start(true);
		}
		return api;
	}

	/* ---- noktalı küre (boş durum) ---- */
	function sphere(svg) {
		var P = [],
			n = 150,
			ga = Math.PI * (3 - Math.sqrt(5));
		for (var k = 0; k < n; k++) {
			var y = 1 - (k / (n - 1)) * 2,
				r = Math.sqrt(1 - y * y),
				t = ga * k;
			P.push([Math.cos(t) * r, y, Math.sin(t) * r]);
		}
		var cs = P.map(function () {
				var c = D.createElementNS(NS, 'circle');
				svg.appendChild(c);
				return c;
			}),
			a = 0;
		function draw() {
			var ca = Math.cos(a),
				sa = Math.sin(a);
			P.forEach(function (p, k) {
				var x = p[0] * ca - p[2] * sa,
					z = p[0] * sa + p[2] * ca;
				cs[k].setAttribute('cx', 60 + x * 50);
				cs[k].setAttribute('cy', 60 + p[1] * 50);
				cs[k].setAttribute('r', (1 + z * 0.5 + 0.4).toFixed(2));
				cs[k].setAttribute('opacity', (0.18 + (z + 1) * 0.35).toFixed(2));
			});
		}
		draw();
		if (!RM) {
			(function lp() {
				if (!svg.isConnected) {
					return;
				}
				a += 0.006;
				draw();
				requestAnimationFrame(lp);
			})();
		}
	}
	function empty(title, text, btn) {
		return (
			'<div class="wt-k-empty"><svg class="sph" viewBox="0 0 120 120" aria-hidden="true"></svg><b>' +
			esc(title) +
			'</b>' +
			(text ? '<p>' + esc(text) + '</p>' : '') +
			(btn || '') +
			'</div>'
		);
	}
	function emptyInto(el, title, text, btn) {
		el.innerHTML = empty(title, text, btn);
		$$('svg.sph', el).forEach(sphere);
	}

	/* ---- veri tablosu ----
	 * o: {cols:[{k,label,sort,html(row),cls}], rows, key, per, search:[keys], filters:[{k,label,v,dot}],
	 *     bulk:[{id,label,icon,danger,confirm,run(ids)->Promise}], empty:{title,text}, csv:'name.csv', onRow(tr,row), sort:'k', dir:-1, pick:fn(row) } */
	function table(el, o) {
		var S = { q: '', tok: [], sort: o.sort || '', dir: o.dir || -1, page: 0, sel: {}, sk: false },
			PER = o.per || 10,
			rows = o.rows || [],
			key = o.key || 'id';
		var hasB = !!(o.bulk && o.bulk.length);
		el.classList.add('wt-k-dt');
		el.innerHTML =
			'<div class="wt-k-tbar"><div class="wt-k-tokens"><span class="tks wt-k-row" style="gap:6px"></span><input type="search" aria-label="' +
			esc(T('search', 'Search')) +
			'">' +
			(o.filters && o.filters.length
				? '<button type="button" class="wt-k-btn is-sm is-g add" aria-haspopup="true" aria-expanded="false">' +
					ic('plus') +
					esc(T('filter', 'Filter')) +
					'</button><div class="wt-k-menu" hidden role="menu"></div>'
				: '') +
			'</div>' +
			(o.csv
				? '<button type="button" class="wt-k-btn is-sm csv">' +
					ic('download') +
					esc(T('csv', 'Export CSV')) +
					'</button>'
				: '') +
			(o.tools || '') +
			'</div><div class="wt-k-bulk" hidden><b class="bn"></b><span class="wt-k-mut">' +
			esc(T('selected', 'selected')) +
			'</span><span style="flex:1"></span></div><div class="wt-k-tw"><table><thead><tr>' +
			(hasB
				? '<th class="cb"><input type="checkbox" class="all" aria-label="' + esc(T('selall', 'Select all')) + '"></th>'
				: '') +
			o.cols
				.map(function (c) {
					return (
						'<th' +
						(c.sort !== false
							? ' data-k="' + esc(c.k) + '"><button type="button">' + esc(c.label) + ic('sort') + '</button>'
							: '>' + esc(c.label)) +
						'</th>'
					);
				})
				.join('') +
			'</tr></thead><tbody></tbody></table></div><div class="wt-k-pg"></div>';
		$('input[type=search]', el).placeholder = o.placeholder || T('search', 'Search');
		var bulk = $('.wt-k-bulk', el);
		(o.bulk || []).forEach(function (b) {
			var x = D.createElement('button');
			x.type = 'button';
			x.className = 'wt-k-btn is-sm' + (b.danger ? ' is-d' : '');
			x.innerHTML = ic(b.icon || (b.danger ? 'trash' : 'check')) + esc(b.label);
			x.onclick = function () {
				var ids = Object.keys(S.sel);
				if (!ids.length) {
					return;
				}
				var go = function () {
					x.disabled = true;
					Promise.resolve(b.run(ids))
						.then(function () {
							S.sel = {};
							x.disabled = false;
							draw();
						})
						.catch(function (e) {
							x.disabled = false;
							toast('er', T('failed', 'Failed'), e && e.message ? e.message : '');
						});
				};
				if (b.danger || b.confirm) {
					confirmM({
						title: b.confirm || T('delq', 'Delete selected items?'),
						text: b.confirmText
							? String(b.confirmText).replace('%s', ids.length)
							: T('deltx', '%s items will be deleted permanently. This cannot be undone.').replace('%s', ids.length),
						ok: b.label,
						danger: !!b.danger,
					}).then(function (ok) {
						if (ok) {
							go();
						}
					});
				} else {
					go();
				}
			};
			bulk.appendChild(x);
		});
		var menu = $('.wt-k-menu', el),
			add = $('.add', el);
		if (menu) {
			menu.innerHTML = o.filters
				.map(function (f, k) {
					return (
						'<button type="button" role="menuitem" data-o="' +
						k +
						'"><span class="wt-k-dot ' +
						esc(f.dot || 'i') +
						'"></span>' +
						esc(f.label + ': ' + (f.vl || f.v)) +
						'</button>'
					);
				})
				.join('');
			add.onclick = function (e) {
				e.stopPropagation();
				menu.hidden = !menu.hidden;
				add.setAttribute('aria-expanded', menu.hidden ? 'false' : 'true');
				if (!menu.hidden) {
					var f = $('button', menu);
					if (f) {
						f.focus();
					}
				}
			};
			D.addEventListener('click', function (e) {
				if (!e.target.closest('.wt-k-menu')) {
					menu.hidden = true;
					add.setAttribute('aria-expanded', 'false');
				}
			});
			menu.addEventListener('keydown', function (e) {
				var it = $$('button', menu),
					i = it.indexOf(D.activeElement),
					n = { ArrowDown: 1, ArrowUp: -1 }[e.key];
				if (n) {
					e.preventDefault();
					it[(i + n + it.length) % it.length].focus();
				} else if ('Escape' === e.key) {
					menu.hidden = true;
					add.focus();
				}
			});
			menu.onclick = function (e) {
				var b = e.target.closest('button');
				if (!b) {
					return;
				}
				var f = o.filters[+b.getAttribute('data-o')];
				S.tok = S.tok.filter(function (t) {
					return t.k !== f.k || f.multi;
				});
				if (S.tok.indexOf(f) < 0) {
					S.tok.push(f);
				}
				menu.hidden = true;
				S.page = 0;
				draw();
				if (o.onFilter) {
					o.onFilter(S);
				}
			};
		}
		var sIn = $('input[type=search]', el),
			qt;
		sIn.oninput = function () {
			clearTimeout(qt);
			qt = setTimeout(function () {
				S.q = sIn.value.trim().toLocaleLowerCase('tr-TR');
				S.page = 0;
				draw();
			}, 120);
		};
		$$('th[data-k] button', el).forEach(function (b) {
			b.onclick = function () {
				var k = b.parentNode.getAttribute('data-k');
				S.dir = S.sort === k ? -S.dir : 1;
				S.sort = k;
				draw();
			};
		});
		if (o.csv) {
			$('.csv', el).onclick = function () {
				csv(list(), o.csv);
			};
		}
		function val(r, k) {
			var v = r[k];
			return null == v ? '' : v;
		}
		function list() {
			var by = {};
			S.tok.forEach(function (t) {
				(by[t.k] = by[t.k] || []).push(t);
			});
			var keys =
				o.search ||
				o.cols.map(function (c) {
					return c.k;
				});
			var L2 = rows.filter(function (r) {
				for (var k in by) {
					if (
						!by[k].some(function (t) {
							return t.test ? t.test(r) : String(val(r, t.k)) === String(t.v);
						})
					) {
						return false;
					}
				}
				if (S.q) {
					return (
						keys
							.map(function (k) {
								return val(r, k);
							})
							.join(' ')
							.toLocaleLowerCase('tr-TR')
							.indexOf(S.q) > -1
					);
				}
				return true;
			});
			if (S.sort) {
				var sk = (o.sortKeys && o.sortKeys[S.sort]) || S.sort;
				L2.sort(function (a, b) {
					var x = val(a, sk),
						y = val(b, sk);
					if (!isNaN(parseFloat(x)) && !isNaN(parseFloat(y)) && isFinite(x) && isFinite(y)) {
						x = +x;
						y = +y;
					} else {
						x = String(x).toLocaleLowerCase('tr-TR');
						y = String(y).toLocaleLowerCase('tr-TR');
					}
					return (x > y ? 1 : x < y ? -1 : 0) * S.dir;
				});
			}
			return L2;
		}
		function draw() {
			var Ls = list(),
				pages = Math.max(1, Math.ceil(Ls.length / PER)),
				tb = $('tbody', el),
				nc = o.cols.length + (hasB ? 1 : 0);
			S.page = Math.min(S.page, pages - 1);
			var V = Ls.slice(S.page * PER, S.page * PER + PER);
			$('.tks', el).innerHTML = S.tok
				.map(function (t, k) {
					return (
						'<span class="wt-k-tok"><em>' +
						esc(t.label) +
						':</em> ' +
						esc(t.vl || t.v) +
						'<button type="button" data-k="' +
						k +
						'" aria-label="' +
						esc(T('rmf', 'Remove filter')) +
						'">' +
						ic('x') +
						'</button></span>'
					);
				})
				.join('');
			$$('.wt-k-tok button', el).forEach(function (b) {
				b.onclick = function () {
					S.tok.splice(+b.getAttribute('data-k'), 1);
					S.page = 0;
					draw();
					if (o.onFilter) {
						o.onFilter(S);
					}
				};
			});
			$$('th[data-k]', el).forEach(function (th) {
				if (th.getAttribute('data-k') === S.sort) {
					th.setAttribute('aria-sort', S.dir > 0 ? 'ascending' : 'descending');
				} else {
					th.removeAttribute('aria-sort');
				}
			});
			if (S.sk) {
				tb.innerHTML = new Array(Math.min(PER, 6) + 1).join(
					'<tr>' + new Array(nc + 1).join('<td><span class="wt-k-sk" style="width:70%"></span></td>') + '</tr>',
				);
			} else if (!Ls.length) {
				var filtered = S.q || S.tok.length;
				tb.innerHTML = '<tr><td colspan="' + nc + '"></td></tr>';
				emptyInto(
					$('td', tb),
					filtered ? T('nores', 'No results') : (o.empty && o.empty.title) || T('none', 'Nothing here yet'),
					filtered ? T('noresx', 'No records match this search.') : (o.empty && o.empty.text) || '',
					filtered
						? '<button type="button" class="wt-k-btn is-sm clr">' + esc(T('clr', 'Clear filters')) + '</button>'
						: (o.empty && o.empty.btn) || '',
				);
				var clr = $('.clr', tb);
				if (clr) {
					clr.onclick = function () {
						S.tok = [];
						S.q = '';
						sIn.value = '';
						draw();
						if (o.onFilter) {
							o.onFilter(S);
						}
					};
				}
			} else {
				tb.innerHTML = '';
				V.forEach(function (r) {
					var tr = D.createElement('tr'),
						id = String(r[key]);
					if (S.sel[id]) {
						tr.className = 'is-sel';
					}
					tr.innerHTML =
						(hasB
							? '<td class="cb"><input type="checkbox" data-id="' +
								esc(id) +
								'"' +
								(S.sel[id] ? ' checked' : '') +
								' aria-label="' +
								esc(T('sel', 'Select')) +
								'"></td>'
							: '') +
						o.cols
							.map(function (c) {
								return (
									'<td' +
									(c.cls ? ' class="' + esc(c.cls) + '"' : '') +
									'>' +
									(c.html ? c.html(r) : esc(val(r, c.k))) +
									'</td>'
								);
							})
							.join('');
					if (o.onRow) {
						o.onRow(tr, r);
					}
					tb.appendChild(tr);
				});
				$$('tbody input[type=checkbox]', el).forEach(function (c) {
					c.onchange = function () {
						if (c.checked) {
							S.sel[c.getAttribute('data-id')] = 1;
						} else {
							delete S.sel[c.getAttribute('data-id')];
						}
						draw();
					};
				});
			}
			var n = Object.keys(S.sel).length;
			bulk.hidden = !n;
			$('.bn', el).textContent = n;
			var all = $('.all', el);
			if (all) {
				all.checked =
					V.length > 0 &&
					V.every(function (r) {
						return S.sel[r[key]];
					});
				all.indeterminate =
					!all.checked &&
					V.some(function (r) {
						return S.sel[r[key]];
					});
				all.onchange = function () {
					V.forEach(function (r) {
						if (all.checked) {
							S.sel[r[key]] = 1;
						} else {
							delete S.sel[r[key]];
						}
					});
					draw();
				};
			}
			var pg =
				'<span class="wt-k-mut">' +
				(Ls.length ? fmt(S.page * PER + 1) + '–' + fmt(Math.min(Ls.length, S.page * PER + PER)) : 0) +
				' / ' +
				fmt(Ls.length) +
				'</span>';
			if (pages > 1) {
				pg +=
					'<div class="wt-k-row"><button type="button" class="wt-k-btn is-sm is-icn pv" aria-label="' +
					esc(T('prev', 'Previous page')) +
					'"' +
					(S.page ? '' : ' disabled') +
					'>' +
					ic('chevl') +
					'</button>';
				var from = Math.max(0, Math.min(S.page - 2, pages - 5)),
					to = Math.min(pages, from + 5);
				for (var k = from; k < to; k++) {
					pg +=
						'<button type="button" class="wt-k-btn is-sm pn" data-p="' +
						k +
						'"' +
						(k === S.page ? ' aria-current="page"' : '') +
						'>' +
						(k + 1) +
						'</button>';
				}
				pg +=
					'<button type="button" class="wt-k-btn is-sm is-icn nx" aria-label="' +
					esc(T('next', 'Next page')) +
					'"' +
					(S.page < pages - 1 ? '' : ' disabled') +
					'>' +
					ic('chev') +
					'</button></div>';
			}
			var pgEl = $('.wt-k-pg', el);
			pgEl.innerHTML = pg;
			$$('.pn', pgEl).forEach(function (b) {
				b.onclick = function () {
					S.page = +b.getAttribute('data-p');
					draw();
				};
			});
			if ($('.pv', pgEl)) {
				$('.pv', pgEl).onclick = function () {
					S.page--;
					draw();
				};
				$('.nx', pgEl).onclick = function () {
					S.page++;
					draw();
				};
			}
			if (o.onDraw) {
				o.onDraw(Ls, S);
			}
		}
		draw();
		return {
			set: function (r) {
				rows = r || [];
				S.sk = false;
				var ids = {};
				rows.forEach(function (x) {
					ids[x[key]] = 1;
				});
				Object.keys(S.sel).forEach(function (k) {
					if (!ids[k]) {
						delete S.sel[k];
					}
				});
				draw();
			},
			rows: function () {
				return rows;
			},
			remove: function (ids) {
				var m = {};
				ids.forEach(function (i) {
					m[i] = 1;
				});
				rows = rows.filter(function (r) {
					return !m[r[key]];
				});
				ids.forEach(function (i) {
					delete S.sel[i];
				});
				draw();
			},
			loading: function (v) {
				S.sk = v !== false;
				draw();
			},
			filter: function (f) {
				S.tok = [f];
				S.page = 0;
				draw();
			},
			state: S,
			draw: draw,
			list: list,
		};
	}
	function csv(rows, name) {
		if (!rows.length) {
			return;
		}
		var ks = Object.keys(rows[0]).filter(function (k) {
			return '_' !== k.charAt(0);
		});
		var q = function (v) {
			v = null == v ? '' : String(v);
			if (/^[=+\-@\t\r]/.test(v)) {
				v = "'" + v;
			}
			return '"' + v.replace(/"/g, '""') + '"';
		};
		var s =
			'﻿' +
			ks.map(q).join(';') +
			'\r\n' +
			rows
				.map(function (r) {
					return ks
						.map(function (k) {
							return q(r[k]);
						})
						.join(';');
				})
				.join('\r\n');
		var a = D.createElement('a');
		a.href = URL.createObjectURL(new Blob([s], { type: 'text/csv;charset=utf-8' }));
		a.download = name || 'export.csv';
		D.body.appendChild(a);
		a.click();
		setTimeout(function () {
			URL.revokeObjectURL(a.href);
			a.remove();
		}, 500);
	}

	/* ---- istatistik kartları + mini çizgi / çubuk ---- */
	function spark(series, bars) {
		var s = (series || []).map(Number),
			mx = Math.max.apply(null, s.concat([1])),
			n = s.length;
		if (!n) {
			return '';
		}
		if (bars) {
			var w = 140 / n;
			return (
				'<svg class="wt-k-sp" viewBox="0 0 140 38" preserveAspectRatio="none" aria-hidden="true">' +
				s
					.map(function (v, z) {
						var h = Math.max(1.5, (v / mx) * 34);
						return (
							'<rect x="' +
							(z * w).toFixed(1) +
							'" y="' +
							(38 - h).toFixed(1) +
							'" width="' +
							Math.max(1, w * 0.7).toFixed(1) +
							'" height="' +
							h.toFixed(1) +
							'" rx="1.5"' +
							(z === n - 1 ? ' class="h"' : '') +
							'/>'
						);
					})
					.join('') +
				'</svg>'
			);
		}
		return (
			'<svg class="wt-k-sp" viewBox="0 0 140 38" preserveAspectRatio="none" aria-hidden="true"><path class="l" d="' +
			s
				.map(function (v, z) {
					return (
						(z ? 'L' : 'M') + (n > 1 ? (z * 140) / (n - 1) : 70).toFixed(1) + ' ' + (36 - (v / mx) * 32).toFixed(1)
					);
				})
				.join('') +
			'"/></svg>'
		);
	}
	function stats(g, list) {
		g.classList.add('wt-k-grid');
		g.innerHTML = '';
		list.forEach(function (s, k) {
			var c = D.createElement('div');
			c.className = 'wt-k-card wt-k-stat';
			c.innerHTML =
				'<div class="k">' +
				ic(s.icon || 'chart') +
				'<span></span></div><div class="v"></div><span class="s"></span>' +
				spark(s.series, s.bars);
			$('.k span', c).textContent = s.label;
			$('.s', c).textContent = s.sub || '';
			var o = mkOdo();
			$('.v', c).appendChild(o);
			if (s.unit) {
				var u = D.createElement('small');
				u.textContent = s.unit;
				$('.v', c).appendChild(u);
			}
			g.appendChild(c);
			var str = 'string' === typeof s.value ? s.value : fmt(s.value, s.dec || 0);
			odo(o, str.replace(/\d/g, '0'));
			setTimeout(
				function () {
					odo(o, str);
				},
				200 + k * 120,
			);
		});
	}
	function barList(el, items) {
		var mx = Math.max.apply(
			null,
			items
				.map(function (x) {
					return +x[1] || 0;
				})
				.concat([1]),
		);
		el.classList.add('wt-k-bl');
		el.innerHTML = items
			.map(function (x) {
				return (
					'<li><i data-w="' +
					(((+x[1] || 0) / mx) * 100).toFixed(1) +
					'"></i><span>' +
					esc(x[0]) +
					'</span><b>' +
					esc(fmt(x[1])) +
					'</b></li>'
				);
			})
			.join('');
		requestAnimationFrame(function () {
			requestAnimationFrame(function () {
				$$('i', el).forEach(function (i) {
					i.style.width = i.getAttribute('data-w') + '%';
				});
			});
		});
	}

	/* ---- gösterge, halka, izleyici ---- */
	function gauge(g, v, label) {
		v = Math.max(0, Math.min(100, Math.round(+v || 0)));
		var col = v >= 80 ? 'var(--wk-good)' : v >= 50 ? 'var(--wk-warn)' : 'var(--wk-bad)',
			tk = '';
		for (var k = 0; k <= 10; k++) {
			var a = Math.PI * (1 - k / 10),
				c = Math.cos(a),
				s = Math.sin(a);
			tk +=
				'<line class="tk" x1="' +
				(100 + c * 96).toFixed(1) +
				'" y1="' +
				(104 - s * 96).toFixed(1) +
				'" x2="' +
				(100 + c * (k % 5 ? 91 : 88)).toFixed(1) +
				'" y2="' +
				(104 - s * (k % 5 ? 91 : 88)).toFixed(1) +
				'"/>';
		}
		g.classList.add('wt-k-gauge');
		g.innerHTML =
			'<svg viewBox="0 0 200 112" role="img" aria-label="' +
			esc((label || '') + ' ' + v + ' / 100') +
			'">' +
			tk +
			'<path class="tr" d="M20 104A80 80 0 0 1 180 104" pathLength="100"/><path class="vl" d="M20 104A80 80 0 0 1 180 104" pathLength="100" style="stroke:' +
			col +
			'"/></svg><div class="gv"><span class="o"></span><p></p></div>';
		$('.gv p', g).textContent = label || '';
		var o = mkOdo();
		$('.gv .o', g).appendChild(o);
		odo(o, String(v).replace(/\d/g, '0'));
		requestAnimationFrame(function () {
			requestAnimationFrame(function () {
				$('.vl', g).style.strokeDasharray = v + ' 100';
				odo(o, String(v));
			});
		});
	}
	function ring(r, d) {
		var t = d.reduce(function (a, x) {
				return a + (+x[1] || 0);
			}, 0),
			acc = 0,
			cs = '';
		if (!t) {
			cs = '<circle cx="60" cy="60" r="48" pathLength="100" style="stroke:var(--wk-line)" stroke-dasharray="100 0"/>';
		}
		d.forEach(function (x) {
			if (!t || !+x[1]) {
				return;
			}
			var p = (x[1] / t) * 100;
			cs +=
				'<circle cx="60" cy="60" r="48" pathLength="100" style="stroke:' +
				esc(x[2]) +
				';stroke-dashoffset:' +
				-acc +
				'" stroke-dasharray="0 100" data-p="' +
				Math.max(p - (d.length > 1 ? 0.8 : 0), 0.4) +
				'"/>';
			acc += p;
		});
		r.classList.add('wt-k-ring');
		r.innerHTML =
			'<svg viewBox="0 0 120 120" role="img" aria-label="' +
			esc(
				d
					.map(function (x) {
						return x[0] + ' ' + x[1];
					})
					.join(', '),
			) +
			'">' +
			cs +
			'</svg><div class="wt-k-leg">' +
			d
				.map(function (x) {
					return (
						'<span><i style="background:' + esc(x[2]) + '"></i>' + esc(x[0]) + ' <b>' + esc(fmt(x[1])) + '</b></span>'
					);
				})
				.join('') +
			'</div>';
		requestAnimationFrame(function () {
			requestAnimationFrame(function () {
				$$('circle[data-p]', r).forEach(function (c) {
					c.setAttribute('stroke-dasharray', c.getAttribute('data-p') + ' 100');
				});
			});
		});
	}
	function tracker(el, items, from, to) {
		var h = '';
		items.forEach(function (x) {
			h += '<i class="' + esc(x.c || '') + '" title="' + esc(x.t || '') + '"></i>';
		});
		var b = D.createElement('div');
		b.className = 'wt-k-trk';
		b.innerHTML = h;
		b.setAttribute('role', 'img');
		var cnt = { w: 0, b: 0, n: 0 };
		items.forEach(function (x) {
			if (cnt[x.c] !== undefined) {
				cnt[x.c]++;
			}
		});
		b.setAttribute(
			'aria-label',
			T('trk', '%1$s warnings, %2$s problems, %3$s days without data')
				.replace('%1$s', cnt.w)
				.replace('%2$s', cnt.b)
				.replace('%3$s', cnt.n),
		);
		el.innerHTML = '';
		el.appendChild(b);
		var m = D.createElement('div');
		m.className = 'wt-k-trkm';
		m.innerHTML = '<span></span><span></span>';
		m.children[0].textContent = from || '';
		m.children[1].textContent = to || '';
		el.appendChild(m);
	}

	/* ---- önce / sonra (gerçek görsellerle) ---- */
	function cmp(c, a, b, la, lb) {
		c.classList.add('wt-k-cmp');
		c.innerHTML =
			'<img alt="" src="" class="af"><div class="bf"><img alt="" src=""></div><span class="lb l"></span><span class="lb r"></span><div class="hd"><b>' +
			ic('drag') +
			'</b></div><input type="range" min="0" max="100" value="50">';
		$('.af', c).src = b;
		$('.bf img', c).src = a;
		$('.lb.l', c).textContent = la || '';
		$('.lb.r', c).textContent = lb || '';
		var r = $('input', c);
		r.setAttribute('aria-label', T('cmp', 'Before and after comparison slider'));
		var Lb = $('.lb.l', c),
			Rb = $('.lb.r', c),
			cur = 50,
			tgt = 50,
			raf = 0;
		function pt() {
			c.style.setProperty('--x', cur + '%');
			Lb.style.opacity = cur < 22 ? 0 : 1;
			Rb.style.opacity = cur > 78 ? 0 : 1;
		}
		function st() {
			cur += (tgt - cur) * 0.22;
			if (Math.abs(tgt - cur) < 0.1) {
				cur = tgt;
			}
			pt();
			raf = cur !== tgt ? requestAnimationFrame(st) : 0;
		}
		r.oninput = function () {
			tgt = +r.value;
			if (RM) {
				cur = tgt;
				pt();
			} else if (!raf) {
				raf = requestAnimationFrame(st);
			}
		};
		pt();
	}

	/* ---- bağlantı ışını ---- */
	function beam(el, nodes, state) {
		el.className = 'wt-k-beam' + ('w' === state ? ' is-w' : 'off' === state ? ' is-off' : '');
		el.innerHTML = nodes
			.map(function (n, k) {
				return (
					(k
						? '<svg class="ln" viewBox="0 0 100 24" preserveAspectRatio="none" aria-hidden="true"><path class="bl" d="M0 12H100"/><path class="bp" d="M0 12H100" pathLength="100"/></svg>'
						: '') +
					'<div class="wt-k-node"><i>' +
					ic(n.icon || 'globe') +
					'</i><span></span></div>'
				);
			})
			.join('');
		$$('.wt-k-node span', el).forEach(function (s, k) {
			s.textContent = nodes[k].label || '';
		});
		el.setAttribute('role', 'img');
		el.setAttribute(
			'aria-label',
			nodes
				.map(function (n) {
					return n.label;
				})
				.join(' → '),
		);
	}

	/* ---- fiş yazıcı ---- */
	function receipt(el, r) {
		var bc = '',
			seed = String(r.no || '')
				.split('')
				.reduce(function (a, ch) {
					return a + ch.charCodeAt(0);
				}, 7);
		for (var z = 0; z < 34; z++) {
			bc += '<i style="--w:' + (1 + ((z * 7 + seed) % 3)) + 'px"></i>';
		}
		var line = function (x, b) {
			return '<div class="l">' + (b ? '<b></b><b></b>' : '<span></span><span></span>') + '</div>';
		};
		var rows = [];
		var h =
			'<div class="slot"></div><div class="pw"><div class="wt-k-paper"><div class="c"><b class="t"></b><br><span class="s"></span></div><hr>';
		(r.head || []).forEach(function (x) {
			h += line(x);
			rows.push(x);
		});
		h += '<hr>';
		(r.items || []).forEach(function (x) {
			h += line(x);
			rows.push(x);
		});
		h += '<hr>';
		(r.totals || []).forEach(function (x, i) {
			h += line(x, i === r.totals.length - 1);
			rows.push(x);
		});
		h += '<div class="bc">' + bc + '</div><div class="c f" style="margin-top:6px"></div></div></div>';
		el.classList.add('wt-k-prn');
		el.innerHTML = h;
		$('.t', el).textContent = r.title || '';
		$('.s', el).textContent = r.sub || '';
		$('.f', el).textContent = r.foot || '';
		$$('.l', el).forEach(function (l, i) {
			l.children[0].textContent = rows[i][0];
			l.children[1].textContent = rows[i][1];
		});
		var p = $('.wt-k-paper', el);
		void p.offsetWidth;
		p.classList.add('is-go');
		Snd.play('send');
	}

	/* ---- zarf anı ---- */
	function envelope(el, text) {
		if (!el) {
			return;
		}
		if (!el.firstChild) {
			el.classList.add('wt-k-env');
			el.innerHTML =
				'<svg viewBox="0 0 40 30" aria-hidden="true"><g class="bx"><rect x="2" y="6" width="36" height="22" rx="2"/><path class="lt" d="M8 2h24v16H8z"/><path class="fl" d="M2 6l18 13 18-13z"/></g></svg><span></span>';
		}
		$('span', el).textContent = text || '';
		el.classList.remove('is-on');
		void el.offsetWidth;
		el.classList.add('is-on');
		clearTimeout(el._t);
		el._t = setTimeout(function () {
			el.classList.remove('is-on');
		}, 2800);
		Snd.play('send');
	}

	/* ---- bırakma alanı: var olan dosya girişini sarar ---- */
	function drop(el, o) {
		o = o || {};
		var inp = o.input || $('input[type=file]', el);
		el.classList.add('wt-k-drop');
		el.tabIndex = 0;
		el.setAttribute('role', 'button');
		['dragenter', 'dragover'].forEach(function (ev) {
			el.addEventListener(ev, function (e) {
				e.preventDefault();
				el.classList.add('is-over');
			});
		});
		['dragleave', 'drop'].forEach(function (ev) {
			el.addEventListener(ev, function (e) {
				e.preventDefault();
				el.classList.remove('is-over');
			});
		});
		el.addEventListener('drop', function (e) {
			var fs = e.dataTransfer && e.dataTransfer.files;
			if (!fs || !fs.length) {
				return;
			}
			if (inp) {
				try {
					inp.files = fs;
				} catch (x) {}
			}
			if (o.onFiles) {
				o.onFiles(fs);
			}
			if (inp) {
				inp.dispatchEvent(new Event('change', { bubbles: true }));
			}
		});
		el.addEventListener('click', function (e) {
			if (inp && e.target !== inp && !e.target.closest('button,a')) {
				inp.click();
			}
		});
		el.addEventListener('keydown', function (e) {
			if (('Enter' === e.key || ' ' === e.key) && inp && e.target === el) {
				e.preventDefault();
				inp.click();
			}
		});
		if (inp && o.onFiles) {
			inp.addEventListener('change', function (e) {
				if (e.isTrusted && inp.files.length) {
					o.onFiles(inp.files);
				}
			});
		}
	}

	/* ---- alan doğrulama ---- */
	var V = {
		email: function (v) {
			return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v)
				? ['ok', T('v_email', 'Valid address')]
				: ['err', v ? T('v_email2', 'The address looks incomplete') : T('v_req', 'This field is required')];
		},
		port: function (v) {
			var n = +v;
			return /^\d+$/.test(v) && n > 0 && n < 65536
				? [
						'ok',
						[25, 465, 587, 2525].indexOf(n) > -1
							? T('v_port', 'Common SMTP port')
							: T('v_port2', 'Valid, but check that your provider uses it'),
					]
				: ['err', T('v_port3', 'Enter a number between 1 and 65535')];
		},
		host: function (v) {
			return /^[a-z0-9]([a-z0-9-]*[a-z0-9])?(\.[a-z0-9]([a-z0-9-]*[a-z0-9])?)+$/i.test(v)
				? ['ok', T('v_host', 'Looks right')]
				: [
						'err',
						v ? T('v_host2', 'Enter a server name such as smtp.example.com') : T('v_req', 'This field is required'),
					];
		},
		req: function (v) {
			return v ? ['ok', ''] : ['err', T('v_req', 'This field is required')];
		},
	};
	function validate(inp, fn, opt) {
		fn = 'string' === typeof fn ? V[fn] : fn;
		var m = D.createElement('div');
		m.className = 'wt-k-msg';
		m.setAttribute('aria-live', 'polite');
		m.id = 'wtk-m-' + Math.random().toString(36).slice(2, 8);
		inp.setAttribute('aria-describedby', ((inp.getAttribute('aria-describedby') || '') + ' ' + m.id).trim());
		(opt && opt.after ? opt.after : inp).insertAdjacentElement('afterend', m);
		function run(quiet) {
			var v = inp.value.trim();
			if (quiet && !v && opt && opt.optional) {
				m.innerHTML = '';
				return true;
			}
			var r = fn(v),
				ok = 'ok' === r[0];
			if (!v && opt && opt.optional) {
				ok = true;
				r = ['ok', ''];
			}
			m.setAttribute('data-st', ok ? 'ok' : 'err');
			inp.classList.toggle('wt-k-inv', !ok);
			inp.setAttribute('aria-invalid', ok ? 'false' : 'true');
			m.innerHTML = r[1] ? ic(ok ? 'check' : 'alert') + '<span></span>' : '';
			if (r[1]) {
				$('span', m).textContent = r[1];
			}
			return ok;
		}
		inp.addEventListener('input', function () {
			run();
		});
		if (inp.value) {
			run(true);
		}
		var api = {
			run: run,
			fail: function () {
				if (!run()) {
					inp.classList.add('wt-k-shake');
					setTimeout(function () {
						inp.classList.remove('wt-k-shake');
					}, 400);
					Snd.play('error');
					inp.focus();
					return true;
				}
				return false;
			},
		};
		inp._wtkV = api;
		return api;
	}

	/* ---- doğrulama kodu ---- */
	function otp(o, n, cb) {
		n = n || 6;
		o.classList.add('wt-k-otp');
		o.innerHTML = '';
		for (var k = 0; k < n; k++) {
			o.insertAdjacentHTML(
				'beforeend',
				'<input inputmode="numeric" maxlength="1" placeholder=" " autocomplete="one-time-code">',
			);
		}
		var ins = $$('input', o);
		ins.forEach(function (i, k) {
			i.setAttribute('aria-label', T('digit', 'Digit %s').replace('%s', k + 1));
		});
		function check() {
			var v = ins
				.map(function (i) {
					return i.value;
				})
				.join('');
			o.classList.remove('is-ok', 'is-er');
			if (v.length < n || !cb) {
				return;
			}
			Promise.resolve(cb(v)).then(function (ok) {
				if (ok) {
					o.classList.add('is-ok');
					Snd.play('success');
				} else {
					o.classList.add('is-er', 'wt-k-shake');
					Snd.play('error');
					setTimeout(function () {
						o.classList.remove('wt-k-shake');
					}, 400);
				}
			});
		}
		ins.forEach(function (inp, k) {
			inp.addEventListener('input', function () {
				inp.value = inp.value.replace(/\D/g, '').slice(-1);
				if (inp.value && ins[k + 1]) {
					ins[k + 1].focus();
				}
				check();
			});
			inp.addEventListener('keydown', function (e) {
				if ('Backspace' === e.key && !inp.value && ins[k - 1]) {
					ins[k - 1].focus();
				}
			});
			inp.addEventListener('paste', function (e) {
				e.preventDefault();
				var d = ((e.clipboardData && e.clipboardData.getData('text')) || '').replace(/\D/g, '').slice(0, n).split('');
				d.forEach(function (c, i) {
					if (ins[i]) {
						ins[i].value = c;
					}
				});
				(ins[d.length] || ins[n - 1]).focus();
				check();
			});
		});
		return {
			value: function () {
				return ins
					.map(function (i) {
						return i.value;
					})
					.join('');
			},
		};
	}

	/* ---- takvim kartı ---- */
	function cal(el, y, m, counts, days) {
		counts = counts || {};
		days = days || ['Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa', 'Su'];
		var first = new Date(y, m, 1),
			off = (first.getDay() + 6) % 7,
			nd = new Date(y, m + 1, 0).getDate(),
			now = new Date(),
			h = '';
		days.forEach(function (d) {
			h += '<b>' + esc(d) + '</b>';
		});
		for (var i = 0; i < off; i++) {
			h += '<span class="is-out"></span>';
		}
		for (var d = 1; d <= nd; d++) {
			var today = now.getFullYear() === y && now.getMonth() === m && now.getDate() === d,
				c = counts[d] || 0;
			h +=
				'<span' +
				(today ? ' class="is-today"' : '') +
				(c ? ' title="' + esc(T('appts', '%s appointments').replace('%s', c)) + '"' : '') +
				'>' +
				d +
				(c ? '<em>' + c + '</em>' : '') +
				'</span>';
		}
		el.classList.add('wt-k-cal');
		el.innerHTML = h;
	}

	/* ---- Ctrl+K komut paleti: window.tibofaturaKitPalette = [[grup, ikon, ad, url], ...] ---- */
	var pal = null;
	function palette() {
		var items = window.tibofaturaKitPalette;
		if (!items || !items.length) {
			return;
		}
		if (!pal) {
			pal = D.createElement('div');
			pal.className = 'wt-k-ov';
			pal.hidden = true;
			pal.innerHTML =
				'<div class="wt-k-mdl wt-k-pal" role="dialog" aria-modal="true"><span class="si">' +
				ic('search') +
				'</span><input type="text" role="combobox" aria-expanded="true" aria-controls="wtk-pl" autocomplete="off" spellcheck="false"><ul id="wtk-pl" role="listbox"></ul><div class="pf"><span>↑↓ ' +
				esc(T('p_move', 'move')) +
				'</span><span>Enter ' +
				esc(T('p_open', 'open')) +
				'</span><span>Esc ' +
				esc(T('close', 'Close')) +
				'</span></div></div>';
			$('input', pal).placeholder = T('p_ph', 'Search pages and settings');
			$('input', pal).setAttribute('aria-label', T('p_ph', 'Search pages and settings'));
		}
		lay().appendChild(pal);
		var pin = $('input', pal),
			pul = $('ul', pal),
			psel = 0,
			plast = null;
		function draw() {
			var q = pin.value.toLocaleLowerCase('tr-TR'),
				Ls = items.filter(function (x) {
					return (x[2] + ' ' + x[0]).toLocaleLowerCase('tr-TR').indexOf(q) > -1;
				}),
				g = '',
				h = '';
			psel = Math.min(psel, Math.max(0, Ls.length - 1));
			Ls.forEach(function (x, k) {
				if (x[0] !== g) {
					g = x[0];
					h += '<li class="gh" role="presentation">' + esc(g) + '</li>';
				}
				h +=
					'<li role="option" id="wtk-po' +
					k +
					'" data-k="' +
					items.indexOf(x) +
					'" aria-selected="' +
					(k === psel) +
					'">' +
					ic(x[1]) +
					'<span>' +
					esc(x[2]) +
					'</span><small>' +
					esc(x[0]) +
					'</small></li>';
			});
			pul.innerHTML = h || '<li class="gh">' + esc(T('nores', 'No results')) + '</li>';
			$$('[role=option]', pul).forEach(function (li) {
				li.onclick = function () {
					run(li);
				};
			});
			var s = $('[aria-selected=true]', pul);
			if (s) {
				pin.setAttribute('aria-activedescendant', s.id);
				s.scrollIntoView({ block: 'nearest' });
			}
		}
		function run(li) {
			var x = items[+li.getAttribute('data-k')];
			close();
			if (x && x[3]) {
				location.href = x[3];
			}
		}
		function close() {
			pal.hidden = true;
			if (plast && plast.focus) {
				plast.focus();
			}
		}
		pin.oninput = function () {
			psel = 0;
			draw();
		};
		pin.onkeydown = function (e) {
			var n = $$('[role=option]', pul).length;
			if (('ArrowDown' === e.key || 'ArrowUp' === e.key) && n) {
				e.preventDefault();
				psel = (psel + ('ArrowDown' === e.key ? 1 : -1) + n) % n;
				draw();
			} else if ('Enter' === e.key) {
				e.preventDefault();
				var s = $('[aria-selected=true]', pul);
				if (s) {
					run(s);
				}
			} else if ('Escape' === e.key) {
				e.preventDefault();
				close();
			} else if ('Tab' === e.key) {
				e.preventDefault();
			}
		};
		pal.onclick = function (e) {
			if (e.target === pal) {
				close();
			}
		};
		return {
			open: function () {
				plast = D.activeElement;
				pal.hidden = false;
				pin.value = '';
				psel = 0;
				draw();
				pin.focus();
				Snd.play('tap');
			},
			close: close,
			isOpen: function () {
				return !pal.hidden;
			},
		};
	}
	var P = null;
	D.addEventListener('keydown', function (e) {
		if ((e.ctrlKey || e.metaKey) && !e.altKey && 'k' === String(e.key).toLowerCase() && window.tibofaturaKitPalette) {
			e.preventDefault();
			P = P || palette();
			if (P) {
				if (P.isOpen()) {
					P.close();
				} else {
					P.open();
				}
			}
		}
	});
	D.addEventListener('click', function (e) {
		if (e.target.closest('[data-wtk-pal]') && window.tibofaturaKitPalette) {
			e.preventDefault();
			P = P || palette();
			if (P) {
				P.open();
			}
		}
	});

	/* ---- daraltılabilir kenar çubuğu: [data-wtk-collapse] düğmesi, en yakın .wt-k-app'e wt-k-col ekler ---- */
	D.addEventListener('click', function (e) {
		var b = e.target.closest('[data-wtk-collapse]');
		if (!b) {
			return;
		}
		var app = b.closest('.wt-k-app');
		if (!app) {
			return;
		}
		var v = !app.classList.contains('wt-k-col');
		app.classList.toggle('wt-k-col', v);
		b.setAttribute('aria-expanded', v ? 'false' : 'true');
		b.setAttribute('aria-label', v ? T('expand', 'Expand sidebar') : T('collapse', 'Collapse sidebar'));
		try {
			localStorage.setItem('wtk-col', v ? '1' : '0');
		} catch (x) {}
		Snd.play('toggle');
	});
	function initCollapse() {
		var col = false;
		try {
			col = '1' === localStorage.getItem('wtk-col');
		} catch (x) {}
		$$('[data-wtk-collapse]').forEach(function (b) {
			b.setAttribute('aria-label', T('collapse', 'Collapse sidebar'));
			b.setAttribute('aria-expanded', 'true');
			if (!b.innerHTML.trim()) {
				b.innerHTML = ic('panel');
			}
			var app = b.closest('.wt-k-app');
			if (app && col && window.innerWidth > 960) {
				app.classList.add('wt-k-col');
				b.setAttribute('aria-expanded', 'false');
				b.setAttribute('aria-label', T('expand', 'Expand sidebar'));
			}
		});
	}

	/* ---- POST yardımcısı (admin-ajax) ---- */
	function post(url, data) {
		var b = new URLSearchParams();
		Object.keys(data || {}).forEach(function (k) {
			var v = data[k];
			if (Array.isArray(v)) {
				v.forEach(function (x) {
					b.append(k + '[]', x);
				});
			} else if (null != v) {
				b.append(k, v);
			}
		});
		return fetch(url, {
			method: 'POST',
			credentials: 'same-origin',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
			body: b.toString(),
		}).then(function (r) {
			return r.text().then(function (t) {
				var j;
				if ('-1' === t.trim() || '0' === t.trim()) {
					throw new Error(T('expired', 'Your session has expired. Reload the page and try again.'));
				}
				try {
					j = JSON.parse(t);
				} catch (e) {
					throw new Error(r.ok ? T('badres', 'Unexpected server response') : 'HTTP ' + r.status);
				}
				if (j && false === j.success) {
					throw new Error(
						(j.data && (j.data.message || ('string' === typeof j.data ? j.data : ''))) || T('failed', 'Failed'),
					);
				}
				return j && null != j.data && null != j.success ? j.data : j;
			});
		});
	}

	/* ---- açılış ---- */
	function init() {
		paint();
		initCollapse();
		$$('.wt-k-seg[data-wtk-auto]').forEach(function (s) {
			seg(s);
		});
		/* sunucudan gelen tek seferlik bildirim: data-wtk-toast="ok|Başlık|Metin" */
		$$('[data-wtk-toast]').forEach(function (n) {
			var a = n.getAttribute('data-wtk-toast').split('|');
			n.removeAttribute('data-wtk-toast');
			setTimeout(function () {
				toast(a[0], a[1], a.slice(2).join('|'));
			}, 150);
		});
	}
	if ('loading' === D.readyState) {
		D.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}

	window.WTK = {
		v: '1.0',
		ic: ic,
		icons: I,
		paint: paint,
		esc: esc,
		fmt: fmt,
		bytes: bytes,
		t: T,
		snd: Snd,
		odo: odo,
		mkOdo: mkOdo,
		toast: toast,
		confirm: confirmM,
		alert: alertM,
		hold: hold,
		seg: seg,
		quota: quota,
		job: job,
		table: table,
		csv: csv,
		empty: emptyInto,
		sphere: sphere,
		spark: spark,
		stats: stats,
		barList: barList,
		gauge: gauge,
		ring: ring,
		tracker: tracker,
		cmp: cmp,
		beam: beam,
		receipt: receipt,
		envelope: envelope,
		drop: drop,
		validate: validate,
		otp: otp,
		cal: cal,
		post: post,
		reduced: RM,
	};
})();
