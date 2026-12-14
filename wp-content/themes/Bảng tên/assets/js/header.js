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
  toggle.addEventListener('click', function () { setOpen(list.hidden); });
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
