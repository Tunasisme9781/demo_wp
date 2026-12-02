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

  // Giỏ hàng: các dòng đã viết sẵn trong gio-hang.html, JS chỉ bật/tắt và cập nhật số
  function render() {
    var count = 0, total = 0, hasRows = !!document.querySelector('.row');
    if (hasRows) {
      document.querySelectorAll('.row').forEach(function (r) {
        var q = cart[r.dataset.id] || 0;
        r.hidden = q === 0;
        if (q) {
          r.querySelector('.q').value = q;
          var s = q * Number(r.dataset.price);
          r.querySelector('.sub').textContent = fmt(s);
          count += q; total += s;
        }
      });
      document.getElementById('total').textContent = fmt(total);
      document.getElementById('empty').hidden = count > 0;
      document.getElementById('cartBox').hidden = count === 0;
    } else {
      Object.keys(cart).forEach(function (k) { count += cart[k]; });
    }
    document.getElementById('cc').textContent = count;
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
      cart[a.dataset.id] = Math.min(99, (cart[a.dataset.id] || 0) + qty);
      save(); render(); say('Đã thêm vào giỏ hàng');
      return;
    }
    var x = e.target.closest('.x');
    if (x) { delete cart[x.closest('.row').dataset.id]; save(); render(); return; }
    var f = e.target.closest('.fl button');
    if (f) { filter = f.dataset.filter; search.value = ''; apply(); }
  });

  document.querySelectorAll('.row .q').forEach(function (inp) {
    inp.addEventListener('change', function () {
      cart[inp.closest('.row').dataset.id] = Math.max(1, Math.min(99, parseInt(inp.value, 10) || 1));
      save(); render();
    });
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
