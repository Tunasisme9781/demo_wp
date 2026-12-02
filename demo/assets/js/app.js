(function () {
  var KEY = 'aquapark_cart';
  function load() { try { return JSON.parse(localStorage.getItem(KEY)) || {}; } catch (e) { return {}; } }
  function save() { try { localStorage.setItem(KEY, JSON.stringify(cart)); } catch (e) {} }
  function fmt(n) { return n.toLocaleString('vi-VN') + ' đ'; }
  function norm(s) { return s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd'); }
  var cart = load();
  var page = document.body.dataset.page;
  var params = new URLSearchParams(location.search);

  var toast = document.getElementById('toast'), timer;
  function say(msg) {
    toast.textContent = msg; toast.classList.add('show');
    clearTimeout(timer); timer = setTimeout(function () { toast.classList.remove('show'); }, 2200);
  }

  function cartItem(id) {
    var item = cart[id];
    if (!item) return null;
    if (typeof item === 'number') return { qty: item, name: 'Sản phẩm #' + id, url: '', image: '' };
    return {
      qty: Math.max(1, Math.min(99, parseInt(item.qty, 10) || 1)),
      name: item.name || ('Sản phẩm #' + id),
      url: item.url || '',
      image: item.image || ''
    };
  }

  function cartCount() {
    var count = 0;
    Object.keys(cart).forEach(function (id) { var item = cartItem(id); if (item) count += item.qty; });
    return count;
  }

  // Giỏ hàng WordPress: hiện các sản phẩm đã chọn từ thẻ sản phẩm.
  function render() {
    var count = cartCount();
    var box = document.getElementById('cartItems');
    if (box) {
      box.innerHTML = '';
      Object.keys(cart).forEach(function (id) {
        var item = cartItem(id);
        if (!item) return;
        var row = document.createElement('div');
        row.className = 'row';
        row.dataset.id = id;
        var thumb = document.createElement(item.url ? 'a' : 'span');
        thumb.className = 'thumb';
        if (item.url) thumb.href = item.url;
        if (item.image) {
          var img = document.createElement('img');
          img.src = item.image;
          img.alt = item.name;
          thumb.appendChild(img);
        }
        var info = document.createElement('div');
        var title = document.createElement(item.url ? 'a' : 'span');
        if (item.url) title.href = item.url;
        title.textContent = item.name;
        info.appendChild(title);
        var qty = document.createElement('input');
        qty.className = 'q';
        qty.type = 'number';
        qty.min = '1';
        qty.max = '99';
        qty.value = item.qty;
        var sub = document.createElement('p');
        sub.className = 'sub';
        sub.textContent = 'Liên hệ báo giá';
        var remove = document.createElement('button');
        remove.className = 'x';
        remove.type = 'button';
        remove.textContent = '×';
        remove.setAttribute('aria-label', 'Xóa ' + item.name);
        row.appendChild(thumb);
        row.appendChild(info);
        row.appendChild(qty);
        row.appendChild(sub);
        row.appendChild(remove);
        box.appendChild(row);
      });
      var empty = document.getElementById('empty');
      var cartBox = document.getElementById('cartBox');
      if (empty) empty.hidden = count > 0;
      if (cartBox) cartBox.hidden = count === 0;
    }
    var cc = document.getElementById('cc');
    if (cc) cc.textContent = count;
  }

  // Lọc + tìm kiếm trong danh sách tĩnh cũ
  var filter = 'all', search = document.getElementById('search');
  function apply() {
    var q = norm(search.value.trim()), n = 0;
    document.querySelectorAll('#plist .card').forEach(function (c) {
      var ok = (filter === 'all' || c.dataset.cat === filter) && (!q || norm(c.dataset.name).indexOf(q) > -1);
      c.hidden = !ok; if (ok) n++;
    });
    document.getElementById('none').hidden = n > 0;
    document.querySelectorAll('.fl button').forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.filter === filter ? 'true' : 'false'); });
  }
  if (search) {
    search.addEventListener('input', apply);
    filter = params.get('loai') || 'all';
    apply();
  }

  document.addEventListener('click', function (e) {
    var a = e.target.closest('.add');
    if (a) {
      var box = a.closest('.buy');
      var qty = box ? parseInt(box.querySelector('.qty').value, 10) || 1 : 1;
      var current = cartItem(a.dataset.id);
      cart[a.dataset.id] = {
        qty: Math.min(99, (current ? current.qty : 0) + qty),
        name: a.dataset.name || (current ? current.name : 'Sản phẩm'),
        url: a.dataset.url || (current ? current.url : ''),
        image: a.dataset.image || (current ? current.image : '')
      };
      save(); render(); say('Đã thêm vào giỏ hàng');
      return;
    }
    var x = e.target.closest('.x');
    if (x) { delete cart[x.closest('.row').dataset.id]; save(); render(); return; }
    var f = e.target.closest('.fl button');
    if (f) { filter = f.dataset.filter; search.value = ''; apply(); }
  });

  document.addEventListener('change', function (e) {
    var inp = e.target.closest('.row .q');
    if (!inp) return;
    var id = inp.closest('.row').dataset.id;
    var item = cartItem(id);
    if (!item) return;
    item.qty = Math.max(1, Math.min(99, parseInt(inp.value, 10) || 1));
    cart[id] = item;
    save(); render();
  });

  // Trang chi tiết: hiện khối có sẵn theo ?id=
  if (page === 'chi-tiet' || page === 'tin-chi-tiet') {
    var prefix = page === 'chi-tiet' ? 'sp-' : 'tin-';
    var target = document.getElementById(prefix + (params.get('id') || '1')) || document.getElementById(prefix + '1');
    document.querySelectorAll('.view').forEach(function (v) { v.hidden = v !== target; });
    var h = target.querySelector('h1');
    if (h) document.title = h.textContent + ' – AquaPark';
  }

  // Đặt hàng
  var form = document.getElementById('orderForm');
  if (form) form.addEventListener('submit', function (e) {
    e.preventDefault();
    try { localStorage.setItem('aquapark_order', 'AQ-' + String(Date.now()).slice(-6)); } catch (err) {}
    cart = {}; save();
    if (form.dataset.successUrl) location.href = form.dataset.successUrl;
  });
  var code = document.getElementById('code');
  if (code) { try { code.textContent = localStorage.getItem('aquapark_order') || 'AQ-000000'; } catch (e) {} }

  // Menu mobile
  var mb = document.getElementById('mb'), nav = document.getElementById('nav');
  mb.addEventListener('click', function () { mb.setAttribute('aria-expanded', nav.classList.toggle('open') ? 'true' : 'false'); });
  nav.addEventListener('click', function (e) { if (e.target.tagName === 'A') { nav.classList.remove('open'); mb.setAttribute('aria-expanded', 'false'); } });

  render();
})();
