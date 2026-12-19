/* ==========================================================================
   StudioKiss — интерактивность темы
   - липкая шапка и кнопка «наверх»
   - мобильное меню
   - анимации появления при скролле
   - отправка формы «Заказать мероприятие» через AJAX
   - лайтбокс галереи
   ========================================================================== */
(function () {
	'use strict';

	var doc = document;
	var body = doc.body;
	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var data = window.studiokissData || {};

	/* ---------- Шапка и кнопка «наверх» ---------- */
	var header = doc.getElementById('site-header');
	var toTop = doc.querySelector('.to-top');

	function updateScrollState() {
		var y = window.pageYOffset || doc.documentElement.scrollTop || 0;
		if (header) {
			header.classList.toggle('is-scrolled', y > 12);
		}
		if (toTop) {
			toTop.classList.toggle('is-visible', y > 560);
		}
	}

	updateScrollState();
	window.addEventListener('scroll', updateScrollState, { passive: true });

	if (toTop) {
		toTop.addEventListener('click', function () {
			window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
		});
	}

	/* ---------- Мобильное меню ---------- */
	var navToggle = doc.querySelector('.nav-toggle');
	var primaryNav = doc.getElementById('primary-nav');
	var navBackdrop = doc.querySelector('.nav-backdrop');

	function setNavOpen(open) {
		if (!navToggle || !primaryNav) {
			return;
		}
		navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		navToggle.setAttribute('aria-label', open ? 'Закрыть меню' : 'Открыть меню');
		primaryNav.classList.toggle('is-open', open);
		body.classList.toggle('nav-open', open);
		if (navBackdrop) {
			if (open) {
				navBackdrop.hidden = false;
				window.requestAnimationFrame(function () {
					navBackdrop.classList.add('is-visible');
				});
			} else {
				navBackdrop.classList.remove('is-visible');
				window.setTimeout(function () {
					if (!primaryNav.classList.contains('is-open')) {
						navBackdrop.hidden = true;
					}
				}, 300);
			}
		}
	}

	if (navToggle && primaryNav) {
		navToggle.addEventListener('click', function () {
			setNavOpen(!primaryNav.classList.contains('is-open'));
		});

		primaryNav.addEventListener('click', function (event) {
			var link = event.target.closest('a');
			if (link) {
				setNavOpen(false);
			}
		});

		if (navBackdrop) {
			navBackdrop.addEventListener('click', function () {
				setNavOpen(false);
			});
		}

		doc.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && primaryNav.classList.contains('is-open')) {
				setNavOpen(false);
				navToggle.focus();
			}
		});

		window.addEventListener('resize', function () {
			if (window.innerWidth > 1080 && primaryNav.classList.contains('is-open')) {
				setNavOpen(false);
			}
		});
	}

	/* ---------- Минимальная дата для поля «Предполагаемая дата» ---------- */
	doc.querySelectorAll('input[type="date"]').forEach(function (input) {
		if (input.min) {
			return;
		}
		var now = new Date();
		var yyyy = now.getFullYear();
		var mm = String(now.getMonth() + 1).padStart(2, '0');
		var dd = String(now.getDate()).padStart(2, '0');
		input.min = yyyy + '-' + mm + '-' + dd;
	});

	/* ---------- Появление блоков при скролле ---------- */
	var revealEls = Array.prototype.slice.call(doc.querySelectorAll('[data-reveal]'));

	if (!revealEls.length) {
		// nothing to do
	} else if (reduceMotion || !('IntersectionObserver' in window)) {
		revealEls.forEach(function (el) {
			el.classList.add('is-visible');
		});
	} else {
		var revealPending = revealEls.slice();
		var revealObserver = null;
		var revealTimer = null;

		var stopRevealWatch = function () {
			window.removeEventListener('scroll', revealCheck);
			window.removeEventListener('resize', revealCheck);
			window.removeEventListener('load', revealCheck);
			if (revealTimer) {
				window.clearInterval(revealTimer);
				revealTimer = null;
			}
			if (revealObserver) {
				revealObserver.disconnect();
				revealObserver = null;
			}
		};

		var revealElement = function (el) {
			if (!el.classList.contains('is-visible')) {
				el.classList.add('is-visible');
			}
			revealPending = revealPending.filter(function (item) {
				return item !== el;
			});
			if (revealObserver) {
				revealObserver.unobserve(el);
			}
			if (!revealPending.length) {
				stopRevealWatch();
			}
		};

		// Резервная проверка по координатам: срабатывает при скролле, изменении
		// размера окна, загрузке страницы и по таймеру, даже если
		// IntersectionObserver не вызвал колбэк (например, в фоновой вкладке).
		var revealCheck = function () {
			if (!revealPending.length) {
				stopRevealWatch();
				return;
			}
			var viewport = window.innerHeight || doc.documentElement.clientHeight || 0;
			revealPending.slice().forEach(function (el) {
				var rect = el.getBoundingClientRect();
				if (rect.top < viewport * 0.94 && rect.bottom > 0) {
					revealElement(el);
				}
			});
		};

		revealObserver = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						revealElement(entry.target);
					}
				});
			},
			{ threshold: 0, rootMargin: '0px 0px -6% 0px' }
		);
		revealEls.forEach(function (el) {
			revealObserver.observe(el);
		});

		window.addEventListener('scroll', revealCheck, { passive: true });
		window.addEventListener('resize', revealCheck);
		window.addEventListener('load', revealCheck);
		revealCheck();
		revealTimer = window.setInterval(revealCheck, 700);
	}

	/* ---------- Предвыбор мероприятия из ссылки ---------- */
	var query = new URLSearchParams(window.location.search);
	var preselect = query.get('event');
	var preselectStudio = query.get('studio');

	/* ---------- Форма заявки ---------- */
	var messages = data.messages || {};

	doc.querySelectorAll('[data-booking-form]').forEach(function (form) {
		var card = form.parentElement;
		var success = card ? card.querySelector('[data-booking-success]') : null;
		var resetBtn = card ? card.querySelector('[data-booking-reset]') : null;
		var status = form.querySelector('[data-form-status]');
		var submit = form.querySelector('.booking-form__submit');
		var submitText = form.querySelector('.booking-form__submit-text');
		var originalText = submitText ? submitText.textContent : '';
		var controls = {
			event: form.querySelector('[name="event"]'),
			name: form.querySelector('[name="name"]'),
			phone: form.querySelector('[name="phone"]'),
			email: form.querySelector('[name="email"]'),
			date: form.querySelector('[name="date"]')
		};

		// Предвыбор мероприятия / студии из параметров адреса.
		if (controls.event) {
			if (preselect) {
				var wanted = decodeURIComponent(preselect).toLowerCase().replace(/[_\s]+/g, '-');
				Array.prototype.forEach.call(controls.event.options, function (option) {
					if (!option.value) {
						return;
					}
					var value = option.value.toLowerCase().replace(/[_\s]+/g, '-');
					if (value === wanted || value.indexOf(wanted) !== -1 || wanted.indexOf(value) !== -1) {
						controls.event.value = option.value;
					}
				});
			} else if (preselectStudio && controls.event.value === '') {
				controls.event.value = 'Другое';
			}
		}

		Object.keys(controls).forEach(function (key) {
			var control = controls[key];
			if (!control) {
				return;
			}
			control.addEventListener('input', function () {
				control.classList.remove('is-invalid');
			});
			control.addEventListener('change', function () {
				control.classList.remove('is-invalid');
			});
		});

		function setStatus(text, isSuccess) {
			if (!status) {
				return;
			}
			status.textContent = text || '';
			status.hidden = !text;
			status.classList.toggle('is-success', !!isSuccess);
		}

		form.addEventListener('submit', function (event) {
			event.preventDefault();
			if (!submit || submit.classList.contains('is-loading')) {
				return;
			}

			var formData = new FormData(form);
			var values = {
				event: String(formData.get('event') || '').trim(),
				name: String(formData.get('name') || '').trim(),
				phone: String(formData.get('phone') || '').trim(),
				email: String(formData.get('email') || '').trim(),
				date: String(formData.get('date') || '').trim()
			};

			Object.keys(controls).forEach(function (key) {
				if (controls[key]) {
					controls[key].classList.remove('is-invalid');
				}
			});

			var invalid = [];
			if (!values.event) {
				invalid.push('event');
			}
			if (!values.name) {
				invalid.push('name');
			}
			if (!values.phone || values.phone.replace(/\D/g, '').length < 10) {
				invalid.push('phone');
			}
			var emailOk = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(values.email);
			if (!emailOk) {
				invalid.push('email');
			}
			if (!values.date) {
				invalid.push('date');
			}

			if (invalid.length) {
				invalid.forEach(function (key) {
					if (controls[key]) {
						controls[key].classList.add('is-invalid');
					}
				});
				var text = invalid.length === 1 && invalid[0] === 'email'
					? (messages.email || 'Проверьте адрес электронной почты.')
					: (messages.required || 'Пожалуйста, заполните обязательные поля формы.');
				setStatus(text, false);
				if (controls[invalid[0]]) {
					controls[invalid[0]].focus();
				}
				return;
			}

			setStatus('', false);
			submit.classList.add('is-loading');
			if (submitText) {
				submitText.textContent = messages.sending2 || 'Отправка…';
			}

			formData.append('action', 'sk_booking');
			formData.append('nonce', data.nonce || '');

			fetch(data.ajaxUrl || '/wp-admin/admin-ajax.php', {
				method: 'POST',
				body: formData,
				credentials: 'same-origin'
			})
				.then(function (response) {
					return response.json().catch(function () {
						return { success: false, data: { message: messages.error } };
					});
				})
				.then(function (json) {
					if (!json || !json.success) {
						var serverMessage = json && json.data && json.data.message ? json.data.message : (messages.error || 'Не удалось отправить заявку. Попробуйте ещё раз.');
						if (json && json.data && json.data.errors) {
							Object.keys(json.data.errors).forEach(function (key) {
								if (controls[key]) {
									controls[key].classList.add('is-invalid');
								}
							});
						}
						throw new Error(serverMessage);
					}

					form.hidden = true;
					if (success) {
						var successTitle = success.querySelector('.booking-success__title');
						if (json.data && json.data.message) {
							var successText = success.querySelector('.booking-success__text');
							if (successText && json.data.message) {
								// Серверное сообщение уже содержит благодарность; дополняем пояснение.
								successText.textContent = json.data.message;
							}
						}
						success.hidden = false;
						if (successTitle) {
							successTitle.setAttribute('tabindex', '-1');
							successTitle.focus({ preventScroll: false });
						}
					} else {
						setStatus('Спасибо! Заявка отправлена.', true);
					}
				})
				.catch(function (error) {
					setStatus(error && error.message ? error.message : (messages.error || 'Ошибка отправки.'), false);
				})
				.then(function () {
					submit.classList.remove('is-loading');
					if (submitText) {
						submitText.textContent = originalText;
					}
				});
		});

		if (resetBtn && success) {
			resetBtn.addEventListener('click', function () {
				form.reset();
				// После сброса снова убираем выбранное значение placeholder.
				if (controls.event) {
					controls.event.selectedIndex = 0;
				}
				Object.keys(controls).forEach(function (key) {
					if (controls[key]) {
						controls[key].classList.remove('is-invalid');
					}
				});
				setStatus('', false);
				success.hidden = true;
				form.hidden = false;
				if (controls.event) {
					controls.event.focus();
				}
			});
		}
	});

	/* ---------- Лайтбокс галереи ---------- */
	var galleryItems = Array.prototype.slice.call(doc.querySelectorAll('[data-lightbox]'));
	var lightbox = doc.getElementById('lightbox');

	if (lightbox && galleryItems.length) {
		var lbImg = lightbox.querySelector('.lightbox__img');
		var lbCaption = lightbox.querySelector('.lightbox__caption');
		var lbClose = lightbox.querySelector('.lightbox__close');
		var lbPrev = lightbox.querySelector('.lightbox__nav--prev');
		var lbNext = lightbox.querySelector('.lightbox__nav--next');
		var lbIndex = 0;
		var lbLastFocus = null;
		var touchStartX = null;

		var showItem = function (index) {
			lbIndex = (index + galleryItems.length) % galleryItems.length;
			var item = galleryItems[lbIndex];
			var thumb = item.querySelector('img');
			lbImg.src = item.getAttribute('data-full') || (thumb ? thumb.src : '');
			var caption = item.getAttribute('data-caption') || (thumb ? thumb.alt : '');
			lbImg.alt = caption;
			if (lbCaption) {
				lbCaption.textContent = caption;
			}
			var single = galleryItems.length < 2;
			if (lbPrev) {
				lbPrev.hidden = single;
			}
			if (lbNext) {
				lbNext.hidden = single;
			}
		};

		var openLightbox = function (index) {
			lbLastFocus = doc.activeElement;
			showItem(index);
			lightbox.hidden = false;
			body.classList.add('no-scroll');
			if (lbClose) {
				lbClose.focus();
			}
		};

		var closeLightbox = function () {
			lightbox.hidden = true;
			body.classList.remove('no-scroll');
			lbImg.removeAttribute('src');
			if (lbLastFocus && typeof lbLastFocus.focus === 'function') {
				lbLastFocus.focus();
			}
		};

		galleryItems.forEach(function (item, index) {
			item.addEventListener('click', function () {
				openLightbox(index);
			});
		});

		if (lbClose) {
			lbClose.addEventListener('click', closeLightbox);
		}
		if (lbPrev) {
			lbPrev.addEventListener('click', function () {
				showItem(lbIndex - 1);
			});
		}
		if (lbNext) {
			lbNext.addEventListener('click', function () {
				showItem(lbIndex + 1);
			});
		}

		lightbox.addEventListener('click', function (event) {
			if (event.target === lightbox) {
				closeLightbox();
			}
		});

		doc.addEventListener('keydown', function (event) {
			if (lightbox.hidden) {
				return;
			}
			if (event.key === 'Escape') {
				closeLightbox();
			} else if (event.key === 'ArrowLeft') {
				showItem(lbIndex - 1);
			} else if (event.key === 'ArrowRight') {
				showItem(lbIndex + 1);
			}
		});

		lightbox.addEventListener(
			'touchstart',
			function (event) {
				touchStartX = event.touches[0].clientX;
			},
			{ passive: true }
		);

		lightbox.addEventListener(
			'touchend',
			function (event) {
				if (touchStartX === null) {
					return;
				}
				var dx = event.changedTouches[0].clientX - touchStartX;
				touchStartX = null;
				if (Math.abs(dx) > 50) {
					showItem(lbIndex + (dx < 0 ? 1 : -1));
				}
			},
			{ passive: true }
		);
	}
})();
