/* Kuy Shoes Store storefront behaviour. Vanilla JS, no dependencies.
   Talks to the existing endpoints in serviceforajax/ (form-encoded POST). */
(function () {
  'use strict';

  var base = document.body.getAttribute('data-base') || '/';
  var progress = document.getElementById('progress');
  var pending = 0;

  function $(sel, root) { return (root || document).querySelector(sel); }
  function $all(sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); }

  function busy(on) {
    pending += on ? 1 : -1;
    if (progress) progress.classList.toggle('is-active', pending > 0);
  }

  function post(path, data) {
    busy(true);
    var body = new URLSearchParams();
    Object.keys(data || {}).forEach(function (k) { body.append(k, data[k]); });
    return fetch(base + path, {
      method: 'POST',
      body: body,
      credentials: 'same-origin',
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    }).then(function (r) {
      if (!r.ok) throw new Error('HTTP ' + r.status);
      return r.text();
    }).finally(function () { busy(false); });
  }

  function toast(message, opts) {
    opts = opts || {};
    var region = document.getElementById('toasts');
    if (!region) return;
    var el = document.createElement('div');
    el.className = 'toast' + (opts.error ? ' toast--error' : '');
    var span = document.createElement('span');
    span.textContent = message;
    el.appendChild(span);
    if (opts.link) {
      var a = document.createElement('a');
      a.href = opts.link.href;
      a.textContent = opts.link.text;
      el.appendChild(a);
    }
    region.appendChild(el);
    setTimeout(function () { el.remove(); }, opts.error ? 6000 : 3500);
  }

  function setCartCount(text) {
    var n = parseInt(String(text).trim(), 10);
    if (isNaN(n)) return;
    var badge = document.getElementById('totalqty');
    if (badge) {
      badge.textContent = n;
      badge.setAttribute('data-count', n);
    }
  }

  function failed() { toast('Something went wrong. Please try again.', { error: true }); }

  /* ---------- header: mobile nav + account popover ---------- */
  var navToggle = $('.nav-toggle');
  var nav = document.getElementById('main_nav');
  if (navToggle && nav) {
    navToggle.addEventListener('click', function () {
      var open = !nav.classList.contains('is-open');
      nav.classList.toggle('is-open', open);
      navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  var accToggle = document.getElementById('account_toggle');
  var accPanel = document.getElementById('account_panel');
  function setAccount(open) {
    if (!accPanel) return;
    accPanel.hidden = !open;
    accToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (open) {
      var first = $('input, a', accPanel);
      if (first) first.focus();
    }
  }
  if (accToggle && accPanel) {
    accToggle.addEventListener('click', function () { setAccount(accPanel.hidden); });
    document.addEventListener('click', function (e) {
      if (!accPanel.hidden && !accPanel.contains(e.target) && !accToggle.contains(e.target)) setAccount(false);
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !accPanel.hidden) { setAccount(false); accToggle.focus(); }
    });
  }

  /* ---------- customer sign in ---------- */
  $all('.js-login-form').forEach(function (form) {
    var user = $('input[name="username"]', form);
    var pass = $('input[name="password"]', form);
    var error = $('.js-login-error', form);
    var submit = $('button[type="submit"]', form);

    function showError(msg) {
      $('span', error).textContent = msg;
      error.hidden = false;
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      error.hidden = true;
      if (!user.value.trim()) { showError('Please fill in your username.'); user.focus(); return; }
      if (!pass.value) { showError('Please fill in your password.'); pass.focus(); return; }
      submit.setAttribute('aria-busy', 'true');
      post('serviceforajax/ceklogin.php', { username: user.value, password: pass.value, level: 'user' })
        .then(function (res) {
          if (res.trim() === '' || res.trim() === 'failed') {
            showError('Wrong username or password. Please try again.');
            pass.select();
            return;
          }
          window.location.reload();
        })
        .catch(function () { showError('Could not sign in right now. Please try again.'); })
        .finally(function () { submit.removeAttribute('aria-busy'); });
    });

    var fill = $('.js-demo-fill', form);
    if (fill) {
      fill.addEventListener('click', function () {
        user.value = 'demo';
        pass.value = 'demo1234';
        submit.focus();
      });
    }
  });

  /* ---------- add to cart ---------- */
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('.addtocart');
    if (!btn) return;
    var qty = 1;
    var inputId = btn.getAttribute('data-qty-input');
    if (inputId) {
      var input = document.getElementById(inputId);
      qty = Math.max(1, Math.min(999, parseInt(input && input.value, 10) || 1));
    }
    btn.setAttribute('aria-busy', 'true');
    post('serviceforajax/addtocart.php', { shoes_id: btn.getAttribute('data-shoes-id'), qty: qty })
      .then(function (res) {
        setCartCount(res);
        toast('Added ' + (btn.getAttribute('data-name') || 'item') + ' to your cart', {
          link: { href: base + 'index.php?shoppingcart', text: 'View cart' }
        });
      })
      .catch(failed)
      .finally(function () { btn.removeAttribute('aria-busy'); });
  });

  /* ---------- product page: quantity + gallery ---------- */
  var qtyInput = document.getElementById('qty');
  function stepQty(d) {
    var v = parseInt(qtyInput.value, 10);
    qtyInput.value = Math.max(1, Math.min(999, (isNaN(v) ? 1 : v) + d));
  }
  var plus = document.getElementById('plus');
  var minus = document.getElementById('minus');
  if (qtyInput && plus && minus) {
    plus.addEventListener('click', function () { stepQty(1); });
    minus.addEventListener('click', function () { stepQty(-1); });
  }

  var mainImg = document.getElementById('gallery_main');
  $all('.gallery__thumbs button').forEach(function (b, _, all) {
    b.addEventListener('click', function () {
      mainImg.src = b.getAttribute('data-full');
      all.forEach(function (o) { o.setAttribute('aria-pressed', o === b ? 'true' : 'false'); });
    });
  });
  var zoom = $('[data-zoom]');
  var lightbox = document.getElementById('lightbox');
  if (zoom && lightbox && typeof lightbox.showModal === 'function') {
    zoom.addEventListener('click', function () {
      document.getElementById('lightbox_img').src = mainImg.src;
      lightbox.showModal();
    });
    lightbox.addEventListener('click', function (e) { if (e.target === lightbox) lightbox.close(); });
  }

  /* ---------- cart page ---------- */
  var cartRegion = document.getElementById('cart_region');
  function refreshCart() {
    busy(true);
    return fetch(base + 'serviceforajax/showcart.php', { method: 'POST', credentials: 'same-origin' })
      .then(function (r) { return r.text(); })
      .then(function (html) { cartRegion.innerHTML = html; })
      .finally(function () { busy(false); });
  }
  function editcart(id) {
    var input = document.getElementById('qty' + id);
    var qty = parseInt(input && input.value, 10);
    if (!(qty >= 1 && qty <= 999)) {
      toast('Quantity must be between 1 and 999.', { error: true });
      if (input) input.focus();
      return Promise.resolve(false);
    }
    return post('serviceforajax/editcart.php', { shoes_id: id, qty: qty }).then(setCartCount);
  }
  if (cartRegion) {
    cartRegion.addEventListener('click', function (e) {
      var t = e.target.closest('button');
      if (!t) return;
      var id = t.getAttribute('data-shoes-id');
      if (t.classList.contains('editcart')) {
        editcart(id).then(function (ok) { if (ok !== false) { refreshCart(); toast('Quantity updated'); } }).catch(failed);
      } else if (t.classList.contains('removecart')) {
        if (!window.confirm('Remove ' + (t.getAttribute('data-name') || 'this item') + ' from your cart?')) return;
        post('serviceforajax/removecart.php', { shoes_id: id }).then(setCartCount).then(refreshCart).catch(failed);
      } else if (t.id === 'updateallcart') {
        var ids = $all('.editcart', cartRegion).map(function (b) { return b.getAttribute('data-shoes-id'); });
        ids.reduce(function (p, i) { return p.then(function () { return editcart(i); }); }, Promise.resolve())
          .then(refreshCart).then(function () { toast('Cart updated'); }).catch(failed);
      } else if (t.id === 'clearcart') {
        if (!window.confirm('Remove every item from your cart?')) return;
        post('serviceforajax/clearcart.php', {}).then(setCartCount).then(refreshCart).catch(failed);
      }
    });
    cartRegion.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' && e.target.matches('input[id^="qty"]')) {
        e.preventDefault();
        var b = e.target.parentNode.querySelector('.editcart');
        if (b) b.click();
      }
    });
  }

  /* ---------- contact form (demo: nothing is sent) ---------- */
  var contact = document.getElementById('contact_form');
  if (contact) {
    contact.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!contact.reportValidity()) return;
      contact.reset();
      document.getElementById('contact_notice').hidden = false;
    });
  }
})();
