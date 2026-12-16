(function () {
  var form = document.getElementById('catalog-filter-form');
  if (!form) { return; }
  var order = document.getElementById('catalog-orderby');
  var details = document.querySelector('.catalog-filters');
  var shopUrl = form.getAttribute('data-shop-url') || form.action;
  var desktop = window.matchMedia('(min-width: 901px)');

  // Desktop: bộ lọc luôn mở. Mobile: thu gọn, bấm tiêu đề để mở.
  function syncDetails() {
    if (!details) { return; }
    if (desktop.matches) { details.setAttribute('open', ''); }
  }
  syncDetails();
  if (desktop.addEventListener) { desktop.addEventListener('change', syncDetails); }
  if (details && !desktop.matches) { details.removeAttribute('open'); }

  // Mirror caia_catalog_view_url(): 1 danh mục -> trang danh mục, còn lại -> cửa hàng + ?categories[].
  function go() {
    var cats = [], params = new URLSearchParams(), url = shopUrl, catUrl = '';
    form.querySelectorAll('input[type=checkbox]:checked').forEach(function (box) {
      if (box.name === 'categories[]') {
        cats.push(box.value);
        catUrl = box.getAttribute('data-url') || '';
      } else {
        params.append(box.name, box.value);
      }
    });
    if (cats.length === 1 && catUrl) {
      url = catUrl;
    } else {
      cats.forEach(function (slug) { params.append('categories[]', slug); });
    }
    if (order && order.value && order.value !== order.options[0].value) { params.set('orderby', order.value); }
    var query = params.toString();
    window.location.href = query ? url + (url.indexOf('?') > -1 ? '&' : '?') + query : url;
  }

  form.addEventListener('change', function (event) {
    if (event.target.matches('input[type=checkbox]')) { go(); }
  });
  form.addEventListener('submit', function (event) { event.preventDefault(); go(); });
  if (order) { order.addEventListener('change', go); }
})();
