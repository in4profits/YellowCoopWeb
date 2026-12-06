// Site nav: mobile menu and dropdowns. Dropdowns open on hover (desktop) or via the small toggle button
// (click, Enter, Space); Esc or an outside click closes them.
(function () {
  var menuBtn = document.querySelector('.nav-toggle');
  var links = document.getElementById('nav-links');
  if (!menuBtn || !links) return;
  var wide = window.matchMedia('(min-width: 900px)');
  var hover = window.matchMedia('(hover: hover)');
  var items = [].slice.call(links.querySelectorAll('.has-sub'));

  function set(item, open) {
    item.classList.toggle('open', open);
    item.querySelector('.sub-toggle').setAttribute('aria-expanded', open ? 'true' : 'false');
  }
  function closeAll(except) {
    items.forEach(function (i) { if (i !== except) set(i, false); });
  }
  function setMenu(open) {
    links.classList.toggle('open', open);
    menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
  }

  menuBtn.addEventListener('click', function () { setMenu(!links.classList.contains('open')); });

  items.forEach(function (item) {
    var btn = item.querySelector('.sub-toggle');
    var timer;
    btn.addEventListener('click', function (e) {
      item.classList.remove('dismissed');
      // A mouse click on desktop lands after hover already opened it: keep it open.
      var open = wide.matches && hover.matches && e.detail > 0 ? true : !item.classList.contains('open');
      closeAll(item);
      set(item, open);
    });
    item.addEventListener('mouseenter', function () {
      if (!wide.matches || !hover.matches) return;
      clearTimeout(timer);
      closeAll(item);
      set(item, true);
    });
    item.addEventListener('mouseleave', function () {
      item.classList.remove('dismissed');
      if (!wide.matches || !hover.matches) return;
      timer = setTimeout(function () { set(item, false); }, 150);
    });
    item.addEventListener('focusout', function (e) {
      if (wide.matches && !item.contains(e.relatedTarget)) set(item, false);
    });
  });

  document.addEventListener('click', function (e) {
    if (wide.matches && !e.target.closest('.has-sub')) closeAll();
  });

  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    var open = items.filter(function (i) { return i.classList.contains('open'); })[0];
    if (open) {
      set(open, false);
      open.classList.add('dismissed');
      if (open.contains(document.activeElement)) open.querySelector('.sub-toggle').focus();
    } else if (links.classList.contains('open')) {
      setMenu(false);
      menuBtn.focus();
    }
  });

  wide.addEventListener('change', function () { closeAll(); setMenu(false); });
})();
