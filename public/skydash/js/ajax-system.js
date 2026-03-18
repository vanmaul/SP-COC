(function () {
  var tokenMeta = document.querySelector('meta[name="csrf-token"]');
  var csrfToken = tokenMeta ? tokenMeta.getAttribute('content') : '';
  var contentWrapperSelector = '#app-content-wrapper';
  var bypassPathParts = ['/print', '/pdf', '/download', '/export', '/verify', '/view', '/impersonate'];
  var bypassExactPaths = ['/logout'];
  var optOutClasses = ['ajax-optout', 'no-ajax', 'js-no-ajax'];
  var activeRequestCount = 0;
  var loaderWatchdog = null;
  var hasBootstrap = typeof window !== 'undefined' && typeof window.bootstrap !== 'undefined';

  var overlay = document.createElement('div');
  overlay.className = 'ajax-loading-overlay';
  overlay.innerHTML =
    '<div class="cocms-loader-topbar" aria-hidden="true"></div>' +
    '<div class="cocms-loader-chip" role="status" aria-live="polite">' +
    '<span class="cocms-loader-chip__dot"></span>' +
    '<span class="cocms-loader-chip__label">Memuat...</span>' +
    '</div>';
  document.body.appendChild(overlay);

  function forceHideLoader() {
    activeRequestCount = 0;
    overlay.classList.remove('is-active');
    if (loaderWatchdog) {
      clearTimeout(loaderWatchdog);
      loaderWatchdog = null;
    }
  }

  function showLoader() {
    activeRequestCount += 1;
    overlay.classList.add('is-active');
    if (loaderWatchdog) {
      clearTimeout(loaderWatchdog);
    }
    loaderWatchdog = setTimeout(function () {
      forceHideLoader();
    }, 15000);
  }

  function hideLoader() {
    activeRequestCount = Math.max(0, activeRequestCount - 1);
    if (activeRequestCount === 0) {
      overlay.classList.remove('is-active');
      if (loaderWatchdog) {
        clearTimeout(loaderWatchdog);
        loaderWatchdog = null;
      }
    }
  }

  function getToastContainer() {
    var existing = document.getElementById('cocms-toast-container');
    if (existing) {
      return existing;
    }

    var wrap = document.createElement('div');
    wrap.id = 'cocms-toast-container';
    wrap.className = 'cocms-toast-container toast-container position-fixed top-0 end-0 p-3';
    document.body.appendChild(wrap);
    return wrap;
  }

  function showToast(message, type, title) {
    var toastType = type || 'danger';
    var toastTitle = title || 'Notifikasi';
    var container = getToastContainer();

    var toastEl = document.createElement('div');
    toastEl.className = 'toast border-0 text-bg-' + toastType;
    toastEl.setAttribute('role', 'alert');
    toastEl.setAttribute('aria-live', 'assertive');
    toastEl.setAttribute('aria-atomic', 'true');

    var header = document.createElement('div');
    header.className = 'toast-header';

    var strong = document.createElement('strong');
    strong.className = 'me-auto';
    strong.textContent = toastTitle;

    var closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.className = 'btn-close';
    closeBtn.setAttribute('data-bs-dismiss', 'toast');
    closeBtn.setAttribute('aria-label', 'Close');

    header.appendChild(strong);
    header.appendChild(closeBtn);

    var body = document.createElement('div');
    body.className = 'toast-body';
    body.style.whiteSpace = 'pre-line';
    body.textContent = message || 'Terjadi kesalahan.';

    toastEl.appendChild(header);
    toastEl.appendChild(body);
    container.appendChild(toastEl);

    if (hasBootstrap && bootstrap.Toast) {
      var toast = bootstrap.Toast.getOrCreateInstance(toastEl, {
        autohide: true,
        delay: 6500
      });
      toast.show();

      toastEl.addEventListener('hidden.bs.toast', function () {
        toastEl.remove();
      });
    } else {
      setTimeout(function () {
        toastEl.remove();
      }, 5000);
    }
  }

  function hasOptOut(element) {
    if (!element) {
      return false;
    }

    if (element.hasAttribute('data-no-ajax')) {
      return true;
    }

    if (element.closest('[data-no-ajax]')) {
      return true;
    }

    return optOutClasses.some(function (className) {
      return element.classList.contains(className) || !!element.closest('.' + className);
    });
  }

  function request(url, options) {
    showLoader();
    var opts = options || {};
    opts.headers = opts.headers || {};
    opts.headers['X-CSRF-TOKEN'] = csrfToken;
    opts.headers['X-Requested-With'] = 'XMLHttpRequest';

    return fetch(url, opts)
      .then(function (res) {
        var resultUrl = res.url;
        var ct = res.headers.get('content-type') || '';

        var parsePromise;
        if (ct.indexOf('application/json') > -1) {
          parsePromise = res.json();
        } else {
          parsePromise = res.text();
        }

        return parsePromise.then(function (payload) {
          if (!res.ok) {
            var message = 'Request failed';
            if (typeof payload === 'string' && payload.trim()) {
              message = summarizeServerError(payload, res.status);
            } else if (payload && typeof payload.message === 'string') {
              message = payload.message;
            }
            throw {
              status: res.status,
              payload: payload,
              url: resultUrl,
              contentType: ct,
              message: message
            };
          }

          return {
            payload: payload,
            url: resultUrl,
            contentType: ct,
            status: res.status
          };
        });
      })
      .finally(function () {
        hideLoader();
      });
  }

  function summarizeServerError(payloadText, statusCode) {
    var text = (payloadText || '').trim();
    if (!text) {
      return 'Terjadi kesalahan server (' + statusCode + ').';
    }

    var isHtml = /^<!doctype html/i.test(text) || /^<html/i.test(text);
    if (!isHtml) {
      return text;
    }

    var nullPropertyMatch = text.match(/Attempt to read property\s+[^<\n]+/i);
    if (nullPropertyMatch && nullPropertyMatch[0]) {
      return 'Terjadi kesalahan data: ' + nullPropertyMatch[0] + '.';
    }

    return 'Terjadi kesalahan server (' + statusCode + '). Silakan muat ulang halaman.';
  }

  function isAjaxNavigableUrl(rawUrl) {
    try {
      var u = new URL(rawUrl, window.location.origin);
      if (u.origin !== window.location.origin) {
        return false;
      }
      if (u.pathname === '/' || u.pathname === '/login') {
        return false;
      }
      if (bypassExactPaths.indexOf(u.pathname) > -1) {
        return false;
      }
      if (bypassPathParts.some(function (part) { return u.pathname.indexOf(part) > -1; })) {
        return false;
      }
      if (/\.(pdf|csv|xlsx|zip|rar|doc|docx|xls|png|jpg|jpeg)$/i.test(u.pathname)) {
        return false;
      }
      return true;
    } catch (e) {
      return false;
    }
  }

  function syncSidebarActiveStateFromDoc(doc) {
    var currentNavLinks = document.querySelectorAll('#sidebar .nav-link');
    var nextNavLinks = doc.querySelectorAll('#sidebar .nav-link');
    if (!currentNavLinks.length || !nextNavLinks.length) {
      return;
    }

    var activeHrefs = new Set();
    nextNavLinks.forEach(function (nextLink) {
      if (nextLink.classList.contains('active')) {
        activeHrefs.add(nextLink.getAttribute('href') || '');
      }
    });

    currentNavLinks.forEach(function (currentLink) {
      var href = currentLink.getAttribute('href') || '';
      if (activeHrefs.has(href)) {
        currentLink.classList.add('active');
      } else {
        currentLink.classList.remove('active');
      }
    });
  }

  function syncTopFlashAlertsFromDoc(doc) {
    var currentWrapper = document.querySelector(contentWrapperSelector);
    var nextWrapper = doc.querySelector(contentWrapperSelector);
    if (!currentWrapper || !nextWrapper) {
      return;
    }

    var existing = currentWrapper.querySelectorAll('[data-cocms-top-alert="1"]');
    existing.forEach(function (el) { el.remove(); });

    var nextChildren = nextWrapper.children;
    for (var i = 0; i < nextChildren.length; i++) {
      var node = nextChildren[i];
      if (node.classList && node.classList.contains('alert')) {
        var clone = node.cloneNode(true);
        clone.setAttribute('data-cocms-top-alert', '1');
        currentWrapper.insertBefore(clone, currentWrapper.firstChild);
      } else {
        break;
      }
    }
  }

  function fieldNameCandidates(errorKey) {
    var parts = errorKey.split('.');
    var bracket = parts[0];
    for (var i = 1; i < parts.length; i++) {
      bracket += '[' + parts[i] + ']';
    }
    return [errorKey, bracket, bracket + '[]'];
  }

  function clearFormValidationErrors(form) {
    form.querySelectorAll('.is-invalid').forEach(function (el) {
      el.classList.remove('is-invalid');
    });
    form.querySelectorAll('.invalid-feedback[data-ajax-error="1"]').forEach(function (el) {
      el.remove();
    });
  }

  function applyFormValidationErrors(form, errors) {
    clearFormValidationErrors(form);

    Object.keys(errors || {}).forEach(function (key) {
      var messages = errors[key] || [];
      var candidates = fieldNameCandidates(key);
      var target = null;

      for (var i = 0; i < candidates.length; i++) {
        target = form.querySelector('[name="' + candidates[i] + '"]');
        if (target) {
          break;
        }
      }

      if (!target) {
        return;
      }

      target.classList.add('is-invalid');
      var feedback = document.createElement('div');
      feedback.className = 'invalid-feedback';
      feedback.setAttribute('data-ajax-error', '1');
      feedback.textContent = messages[0] || 'Input tidak valid.';

      if (target.parentNode) {
        target.parentNode.appendChild(feedback);
      }
    });
  }

  function summarizeValidationErrors(errors) {
    var lines = [];
    Object.keys(errors || {}).forEach(function (field) {
      var first = (errors[field] || [])[0];
      if (first) {
        lines.push('- ' + first);
      }
    });

    if (!lines.length) {
      return 'Data tidak valid. Mohon periksa kembali input Anda.';
    }

    return 'Validasi gagal:\n' + lines.slice(0, 6).join('\n');
  }

  function isAjaxForm(form) {
    if (!form || form.tagName !== 'FORM') {
      return false;
    }
    if (hasOptOut(form)) {
      return false;
    }
    var action = form.getAttribute('action') || window.location.href;
    if (!isAjaxNavigableUrl(action)) {
      return false;
    }
    var method = (form.getAttribute('method') || 'GET').toUpperCase();
    if (method === 'GET') {
      return true;
    }
    if (action.indexOf('/login') > -1) {
      return false;
    }
    return true;
  }

  function serializeGetForm(form) {
    var action = form.getAttribute('action') || window.location.href;
    var url = new URL(action, window.location.origin);
    var fd = new FormData(form);
    url.search = '';
    fd.forEach(function (value, key) {
      if (value !== null && value !== undefined && String(value).trim() !== '') {
        url.searchParams.append(key, value);
      }
    });
    return url.toString();
  }

  function isAjaxLink(link, href) {
    if (!link || !href) {
      return false;
    }
    if (hasOptOut(link)) {
      return false;
    }
    if (link.target === '_blank' || link.hasAttribute('download')) {
      return false;
    }
    if (link.getAttribute('data-bs-toggle') || link.getAttribute('data-toggle')) {
      return false;
    }
    if (href.indexOf('#') === 0 || href.indexOf('javascript:') === 0) {
      return false;
    }
    return isAjaxNavigableUrl(href);
  }

  function isAjaxPopstateUrl(rawUrl) {
    try {
      var u = new URL(rawUrl, window.location.origin);
      if (u.origin !== window.location.origin) {
        return false;
      }
      if (u.pathname === '/' || u.pathname === '/login') {
        return false;
      }
      return true;
    } catch (e) {
      return false;
    }
  }

  function isRedirectToLoginDocument(html) {
    return /<form[^>]+action=["'][^"']*\/login[^"']*["']/i.test(html);
  }

  function shouldPushStateFromResultUrl(resUrl) {
    return !!resUrl && isAjaxNavigableUrl(resUrl);
  }

  function shouldInterceptFormAsGet(form) {
    var method = (form.getAttribute('method') || 'GET').toUpperCase();
    return method === 'GET';
  }

  function shouldInterceptFormAsMutation(form) {
    return !shouldInterceptFormAsGet(form);
  }

  function isHtmlString(v) {
    return typeof v === 'string';
  }

  function createDoc(html) {
    var parser = new DOMParser();
    return parser.parseFromString(html, 'text/html');
  }

  function cleanupTransientUi() {
    // Hide open overlays before DOM swap, then remove stale backdrops.
    if (hasBootstrap && bootstrap.Modal && bootstrap.Offcanvas) {
      document.querySelectorAll('.modal.show').forEach(function (modalEl) {
        var modalInst = bootstrap.Modal.getInstance(modalEl);
        if (modalInst) {
          modalInst.hide();
        }
      });

      document.querySelectorAll('.offcanvas.show').forEach(function (offcanvasEl) {
        var offcanvasInst = bootstrap.Offcanvas.getInstance(offcanvasEl);
        if (offcanvasInst) {
          offcanvasInst.hide();
        }
      });
    } else {
      document.querySelectorAll('.modal.show').forEach(function (modalEl) {
        modalEl.classList.remove('show');
        modalEl.style.display = 'none';
      });

      document.querySelectorAll('.offcanvas.show').forEach(function (offcanvasEl) {
        offcanvasEl.classList.remove('show');
      });
    }

    document.querySelectorAll('.modal-backdrop, .offcanvas-backdrop').forEach(function (el) {
      el.remove();
    });

    document.body.classList.remove('modal-open');
    document.body.style.removeProperty('overflow');
    document.body.style.removeProperty('padding-right');
  }

  function swapWrapper(doc) {
    var nextWrapper = doc.querySelector(contentWrapperSelector);
    var currentWrapper = document.querySelector(contentWrapperSelector);
    if (!nextWrapper || !currentWrapper) {
      return false;
    }

    currentWrapper.innerHTML = nextWrapper.innerHTML;

    var scripts = currentWrapper.querySelectorAll('script');
    scripts.forEach(function (oldScript) {
      var newScript = document.createElement('script');
      Array.from(oldScript.attributes).forEach(function (attr) {
        newScript.setAttribute(attr.name, attr.value);
      });
      newScript.text = oldScript.text;
      oldScript.parentNode.replaceChild(newScript, oldScript);
    });

    document.dispatchEvent(new CustomEvent('cocms:page-loaded'));
    return true;
  }

  function replaceWrapperFromHtml(html) {
    if (!isHtmlString(html)) {
      return false;
    }

    cleanupTransientUi();

    if (isRedirectToLoginDocument(html)) {
      window.location.href = '/login';
      return false;
    }

    var doc = createDoc(html);
    syncSidebarActiveStateFromDoc(doc);
    syncTopFlashAlertsFromDoc(doc);
    document.title = doc.title || document.title;
    return swapWrapper(doc);
  }

  function loadPage(url, pushState) {
    return request(url, { method: 'GET', headers: { 'Accept': 'text/html' } })
      .then(function (res) {
        if (!isHtmlString(res.payload)) {
          return;
        }
        var replaced = replaceWrapperFromHtml(res.payload);
        if (replaced && pushState) {
          window.history.pushState({ cocmsAjax: true }, '', url);
        }
      })
      .catch(function (err) {
        showToast(err.message || 'Gagal memuat halaman.', 'danger', 'AJAX Error');
      });
  }

  function submitFormAjax(form) {
    var method = (form.getAttribute('method') || 'POST').toUpperCase();
    var action = form.getAttribute('action') || window.location.href;
    var body = new FormData(form);

    clearFormValidationErrors(form);

    return request(action, {
      method: method,
      body: body,
      headers: { 'Accept': 'text/html, application/json' }
    }).then(function (res) {
      if (res.contentType.indexOf('application/json') > -1) {
        if (res.payload && res.payload.redirect) {
          return loadPage(res.payload.redirect, true);
        }
        showToast('Aksi berhasil diproses.', 'success', 'Berhasil');
        return;
      }

      if (isHtmlString(res.payload)) {
        replaceWrapperFromHtml(res.payload);
        if (shouldPushStateFromResultUrl(res.url)) {
          window.history.pushState({ cocmsAjax: true }, '', res.url);
        }
      }
    }).catch(function (err) {
      if (err && err.status === 422) {
        if (err.payload && err.payload.errors) {
          applyFormValidationErrors(form, err.payload.errors);
          showToast(summarizeValidationErrors(err.payload.errors), 'warning', 'Validasi Gagal');
          return;
        }
        if (isHtmlString(err.payload)) {
          replaceWrapperFromHtml(err.payload);
          showToast('Validasi gagal. Mohon cek field yang ditandai.', 'warning', 'Validasi Gagal');
          return;
        }
      }

      showToast((err && err.message) || 'Terjadi kesalahan saat memproses data.', 'danger', 'AJAX Error');
    });
  }

  document.addEventListener('click', function (e) {
    var link = e.target.closest('a[href]');
    if (!link) {
      return;
    }

    var href = link.getAttribute('href');
    if (!isAjaxLink(link, href)) {
      return;
    }

    e.preventDefault();
    loadPage(href, true);
  });

  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!isAjaxForm(form)) {
      return;
    }

    e.preventDefault();
    if (shouldInterceptFormAsGet(form)) {
      loadPage(serializeGetForm(form), true);
      return;
    }
    if (shouldInterceptFormAsMutation(form)) {
      submitFormAjax(form);
    }
  });

  window.addEventListener('popstate', function () {
    if (isAjaxPopstateUrl(window.location.href)) {
      loadPage(window.location.href, false);
    }
  });

  window.addEventListener('pageshow', function () {
    forceHideLoader();
  });

  window.addEventListener('beforeunload', function () {
    forceHideLoader();
  });

  window.cocmsAjax = {
    request: request,
    loadPage: loadPage,
    refreshTarget: function (url, targetSelector) {
      return request(url, { method: 'GET', headers: { 'Accept': 'text/html' } }).then(function (res) {
        var target = document.querySelector(targetSelector);
        if (target && typeof res.payload === 'string') {
          target.innerHTML = res.payload;
        }
      });
    },
    isModuleUrl: isAjaxNavigableUrl,
    showToast: showToast
  };
})();
