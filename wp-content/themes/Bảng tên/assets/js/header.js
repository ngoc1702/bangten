document.querySelectorAll('.site-header .widget_product_categories').forEach(function (widget, index) {
  var title = widget.querySelector('.widget-title');
  var list = widget.querySelector('.product-categories');
  if (!title || !list) return;

  var toggle = document.createElement('button');
  toggle.type = 'button';
  toggle.className = 'header-category-toggle';
  toggle.textContent = title.textContent.trim();
  list.id = list.id || 'header-product-categories-' + index;
  toggle.setAttribute('aria-controls', list.id);
  title.replaceWith(toggle);

  function setOpen(open) {
    list.hidden = !open;
    list.classList.toggle('is-open', open);
    toggle.setAttribute('aria-expanded', String(open));
  }

  setOpen(false);
  var canHover = window.matchMedia && window.matchMedia('(hover: hover)').matches;
  toggle.addEventListener('click', function () { if (!canHover) setOpen(list.hidden); });
  widget.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
      setOpen(false);
      toggle.focus();
    }
  });
  widget.addEventListener('focusout', function (event) {
    if (!widget.contains(event.relatedTarget)) setOpen(false);
  });
  document.addEventListener('click', function (event) {
    if (!widget.contains(event.target)) setOpen(false);
  });
});

// Desktop: rê chuột vào "Danh mục sản phẩm" là mở menu, rời chuột (có độ trễ ngắn) thì đóng.
(function () {
  if (!window.matchMedia || !window.matchMedia('(hover: hover)').matches) return;
  document.querySelectorAll('.site-header .widget_product_categories').forEach(function (widget) {
    var toggle = widget.querySelector('.header-category-toggle');
    var list = widget.querySelector('.product-categories');
    if (!toggle || !list) return;
    var timer;
    function setOpen(open) {
      list.hidden = !open;
      list.classList.toggle('is-open', open);
      toggle.setAttribute('aria-expanded', String(open));
    }
    widget.addEventListener('mouseenter', function () { clearTimeout(timer); setOpen(true); });
    widget.addEventListener('mouseleave', function () { timer = setTimeout(function () { setOpen(false); }, 150); });
  });
})();

// Mobile (<= 767px): bỏ thanh menu xanh phía dưới, thêm nút toggle ở thanh trên mở panel gồm ô tìm kiếm + danh mục + menu.
(function () {
  var mq = window.matchMedia ? window.matchMedia('(max-width: 767px)') : null;
  var bar = document.querySelector('.header-menusub-widget-area .wrap');
  var siteHeader = document.querySelector('.site-header');
  if (!bar || !siteHeader) return;

  var panel = document.createElement('div');
  panel.className = 'mobile-nav-panel';
  panel.id = 'mobile-nav-panel';
  panel.hidden = true;

  var searchUrl = (window.caiaHeader && window.caiaHeader.searchUrl) || '/';
  var form = document.createElement('form');
  form.className = 'mobile-nav-panel__search';
  form.setAttribute('role', 'search');
  form.method = 'get';
  form.action = searchUrl;
  form.innerHTML = '<input type="search" name="s" placeholder="Tìm kiếm sản phẩm" aria-label="Tìm kiếm sản phẩm" autocomplete="off">' +
    '<input type="hidden" name="post_type" value="product">' +
    '<button type="submit" aria-label="Tìm kiếm"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>';
  panel.appendChild(form);

  var cats = siteHeader.querySelector('.widget_product_categories .product-categories');
  if (cats) {
    var details = document.createElement('details');
    details.className = 'mobile-nav-panel__cats';
    var summary = document.createElement('summary');
    summary.textContent = 'Danh mục sản phẩm';
    details.appendChild(summary);
    var catsClone = cats.cloneNode(true);
    catsClone.removeAttribute('id');
    catsClone.removeAttribute('hidden');
    catsClone.className = 'mobile-nav-panel__list';
    details.appendChild(catsClone);
    panel.appendChild(details);
  }

  var menu = siteHeader.querySelector('.menu');
  if (menu) {
    var menuClone = menu.cloneNode(true);
    menuClone.removeAttribute('id');
    menuClone.className = 'mobile-nav-panel__menu';
    panel.appendChild(menuClone);
  }

  var toggle = document.createElement('button');
  toggle.type = 'button';
  toggle.className = 'mobile-nav-toggle';
  toggle.setAttribute('aria-label', 'Mở menu');
  toggle.setAttribute('aria-controls', panel.id);
  toggle.setAttribute('aria-expanded', 'false');
  toggle.innerHTML = '<span></span><span></span><span></span>';

  bar.appendChild(toggle);
  var host = bar.closest('.header-menusub-widget-area');
  host.parentNode.insertBefore(panel, host.nextSibling);

  // Nút chọn ngôn ngữ (GTranslate): trên mobile chuyển vào panel, về desktop trả lại thanh trên.
  var lang = bar.querySelector('.widget_gtranslate');
  var langHome = null;
  if (lang) {
    langHome = document.createComment('lang-home');
    lang.parentNode.insertBefore(langHome, lang);
    var langBox = document.createElement('div');
    langBox.className = 'mobile-nav-panel__lang';
    panel.insertBefore(langBox, form.nextSibling);
  }
  function placeLang() {
    if (!lang) return;
    if (mq && mq.matches) { panel.querySelector('.mobile-nav-panel__lang').appendChild(lang); }
    else if (langHome.parentNode) { langHome.parentNode.insertBefore(lang, langHome.nextSibling); }
  }
  placeLang();
  if (mq && mq.addEventListener) mq.addEventListener('change', placeLang);

  function setOpen(open) {
    panel.hidden = !open;
    toggle.classList.toggle('is-open', open);
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Đóng menu' : 'Mở menu');
    document.documentElement.classList.toggle('mobile-nav-open', open);
  }

  toggle.addEventListener('click', function () { setOpen(panel.hidden); });
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && !panel.hidden) { setOpen(false); toggle.focus(); }
  });
  panel.addEventListener('click', function (event) {
    if (event.target.closest('a')) setOpen(false);
  });
  if (mq) {
    var onChange = function () { if (!mq.matches) setOpen(false); };
    if (mq.addEventListener) mq.addEventListener('change', onChange);
  }
})();
