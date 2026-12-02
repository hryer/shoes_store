/* Kuy Shoes Store admin behaviour. Vanilla JS, no dependencies.
   Uses the admin-only endpoints in serviceforajax/ (all check the admin session). */
(function () {
  'use strict';

  var base = document.body.getAttribute('data-base') || '/';
  var progress = document.getElementById('progress');
  var pending = 0;

  function $(id) { return document.getElementById(id); }
  function busy(on) {
    pending += on ? 1 : -1;
    if (progress) progress.classList.toggle('is-active', pending > 0);
  }
  function request(path, body) {
    busy(true);
    return fetch(base + path, { method: 'POST', body: body, credentials: 'same-origin' })
      .then(function (r) {
        if (r.status === 403) { window.location.href = 'index.php'; throw new Error('signed out'); }
        if (!r.ok) throw new Error('HTTP ' + r.status);
        return r;
      })
      .finally(function () { busy(false); });
  }
  function form(data) {
    var b = new URLSearchParams();
    Object.keys(data).forEach(function (k) { b.append(k, data[k]); });
    return b;
  }
  function toast(message, error) {
    var region = $('toasts');
    if (!region) return;
    var el = document.createElement('div');
    el.className = 'toast' + (error ? ' toast--error' : '');
    el.textContent = message;
    region.appendChild(el);
    setTimeout(function () { el.remove(); }, error ? 6000 : 3500);
  }

  /* ---------- login page ---------- */
  var login = $('admin_login');
  if (login) {
    var msg = $('success');
    var show = function (text) { msg.textContent = text; msg.hidden = false; };
    login.addEventListener('submit', function (e) {
      e.preventDefault();
      msg.hidden = true;
      if (!$('username').value.trim()) { show('Please fill in your username.'); $('username').focus(); return; }
      if (!$('password').value) { show('Please fill in your password.'); $('password').focus(); return; }
      $('login_submit').setAttribute('aria-busy', 'true');
      request('serviceforajax/ceklogin.php', form({ username: $('username').value, password: $('password').value, level: 'admin' }))
        .then(function (r) { return r.text(); })
        .then(function (res) {
          if (res.trim() === '1') { window.location.href = 'admin.php'; return; }
          show('Wrong username or password.');
          $('password').select();
        })
        .catch(function () { show('Could not sign in right now. Please try again.'); })
        .finally(function () { $('login_submit').removeAttribute('aria-busy'); });
    });
    $('demo_fill').addEventListener('click', function () {
      $('username').value = 'demo';
      $('password').value = 'demo1234';
      $('login_submit').focus();
    });
    return;
  }

  /* ---------- confirm before destructive form posts (brands) ---------- */
  Array.prototype.forEach.call(document.querySelectorAll('form.js-confirm'), function (f) {
    f.addEventListener('submit', function (e) {
      if (!window.confirm(f.getAttribute('data-confirm') || 'Are you sure?')) e.preventDefault();
    });
  });

  /* ---------- products page ---------- */
  var panel = $('dataformplaceholder');
  if (!$('addshoes') || !panel) return;

  var tbody = document.querySelector('#datalisttable tbody');
  var status = $('updatestatus');
  var fields = ['shoes_name', 'brand_id', 'price', 'stock', 'desc'];
  var labels = { shoes_name: 'the product name', brand_id: 'a brand', price: 'the price', stock: 'the stock', desc: 'the description' };

  function showStatus(text) { status.textContent = text; status.hidden = !text; }
  function setMode(mode) {
    $('product_form_title').textContent = mode === 'edit' ? 'Edit product' : 'Add product';
    $('addshoes').hidden = mode === 'edit';
    $('editshoes').hidden = mode !== 'edit';
    $('field_upload').hidden = mode !== 'edit';
  }
  function clearForm() {
    fields.forEach(function (f) { $(f).value = ''; });
    $('shoes_id').value = '';
    $('shoes_image').value = '';
    $('currentimage').innerHTML = '';
    showStatus('');
  }
  function openPanel() {
    panel.hidden = false;
    panel.scrollIntoView({ block: 'start' });
    $('shoes_name').focus({ preventScroll: true });
  }
  function closePanel() {
    panel.hidden = true;
    clearForm();
    Array.prototype.forEach.call(tbody.querySelectorAll('tr.is-selected'), function (tr) { tr.classList.remove('is-selected'); });
  }
  function validate() {
    for (var i = 0; i < fields.length; i++) {
      var el = $(fields[i]);
      if (String(el.value).trim() === '') {
        showStatus('Please fill in ' + labels[fields[i]] + '.');
        el.focus();
        return false;
      }
      if ((fields[i] === 'price' || fields[i] === 'stock') && !(Number(el.value) >= 0)) {
        showStatus('The ' + fields[i] + ' must be 0 or more.');
        el.focus();
        return false;
      }
    }
    showStatus('');
    return true;
  }
  function values() {
    return { shoes_name: $('shoes_name').value, brand_id: $('brand_id').value, price: $('price').value, stock: $('stock').value, description: $('desc').value };
  }
  function setImage(url) {
    var box = $('currentimage');
    box.innerHTML = '';
    if (!url) return;
    var img = document.createElement('img');
    img.src = url;
    img.alt = 'Current main photo';
    box.appendChild(img);
    var span = document.createElement('span');
    span.className = 'hint';
    span.textContent = 'Current main photo';
    box.appendChild(span);
  }
  function loadList() {
    return request('serviceforajax/showshoesadmin.php', form({}))
      .then(function (r) { return r.text(); })
      .then(function (html) {
        tbody.innerHTML = html;
        $('product_count').textContent = tbody.querySelectorAll('tr[data-id]').length + ' total';
      })
      .catch(function () { toast('Could not load the products.', true); });
  }

  tbody.addEventListener('click', function (e) {
    var btn = e.target.closest('button');
    if (!btn) return;
    var id = btn.getAttribute('data-shoes-id');
    if (btn.classList.contains('linkedit')) {
      clearForm();
      setMode('edit');
      Array.prototype.forEach.call(tbody.querySelectorAll('tr'), function (tr) { tr.classList.toggle('is-selected', tr.getAttribute('data-id') === id); });
      request('serviceforajax/showdatashoesedit.php', form({ shoes_id: id }))
        .then(function (r) { return r.json(); })
        .then(function (d) {
          $('shoes_id').value = d.shoes_id;
          $('shoes_name').value = d.shoes_name;
          $('brand_id').value = d.brand_id;
          $('price').value = d.price;
          $('stock').value = d.stock;
          $('desc').value = d.description;
          setImage(d.image);
          openPanel();
        })
        .catch(function () { toast('Could not load this product.', true); });
    } else if (btn.classList.contains('linkdelete')) {
      var name = btn.getAttribute('data-name') || 'this product';
      if (!window.confirm('Delete ' + name + '? This cannot be undone.')) return;
      request('serviceforajax/deleteshoes.php', form({ shoes_id: id }))
        .then(function (r) { return r.text(); })
        .then(function (res) {
          if (res.trim() !== '1') { toast('Could not delete ' + name + '.', true); return; }
          if ($('shoes_id').value === id) closePanel();
          toast(name + ' deleted');
          return loadList();
        })
        .catch(function () { toast('Could not delete ' + name + '.', true); });
    }
  });

  document.querySelector('.add_data').addEventListener('click', function () {
    clearForm();
    setMode('add');
    openPanel();
  });
  $('closeform').addEventListener('click', closePanel);
  $('cancelform').addEventListener('click', closePanel);

  $('addshoes').addEventListener('click', function () {
    if (!validate()) return;
    request('serviceforajax/addshoes.php', form(values()))
      .then(function (r) { return r.text(); })
      .then(function (res) {
        if (res.indexOf('success') < 0) { showStatus(res); return; }
        toast('Product added. Edit it to upload a photo.');
        closePanel();
        return loadList();
      })
      .catch(function () { showStatus('Could not add the product. Please try again.'); });
  });

  $('editshoes').addEventListener('click', function () {
    if (!validate()) return;
    var data = values();
    data.shoes_id = $('shoes_id').value;
    request('serviceforajax/editshoes.php', form(data))
      .then(function (r) { return r.text(); })
      .then(function (res) {
        if (res.indexOf('success') < 0) { showStatus(res); return; }
        toast('Changes saved');
        closePanel();
        return loadList();
      })
      .catch(function () { showStatus('Could not save the changes. Please try again.'); });
  });

  $('uploadimage').addEventListener('click', function () {
    var file = $('shoes_image').files[0];
    if (!file) { showStatus('Please choose an image first.'); $('shoes_image').focus(); return; }
    var fd = new FormData();
    fd.append('shoes_id', $('shoes_id').value);
    fd.append('shoes_image', file);
    request('serviceforajax/uploadshoesimage.php', fd)
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (!res.ok) { showStatus(res.error || 'Upload failed.'); return; }
        showStatus('');
        setImage(res.image);
        $('shoes_image').value = '';
        toast('Photo uploaded');
        return loadList().then(function () {
          var tr = tbody.querySelector('tr[data-id="' + $('shoes_id').value + '"]');
          if (tr) tr.classList.add('is-selected');
        });
      })
      .catch(function () { showStatus('Upload failed. Please try again.'); });
  });

  loadList();
})();
