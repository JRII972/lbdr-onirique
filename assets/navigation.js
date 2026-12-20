(() => {
  const navRow = document.querySelector('.lbdr-nav-row');
  const search = navRow?.querySelector('.lbdr-nav-search');
  const menuContent = navRow?.querySelector('.lbdr-primary-nav .wp-block-navigation__responsive-container-content');
  if (search && menuContent) {
    const mobile = window.matchMedia('(max-width: 1023px)');
    const placeSearch = () => {
      if (mobile.matches) {
        menuContent.before(search);
      } else {
        navRow.append(search);
      }
    };

    placeSearch();
    mobile.addEventListener('change', placeSearch);
  }

  const header = document.querySelector('.lbdr-nav-superposee .wp-site-blocks > header.wp-block-template-part');
  if (!header) {
    return;
  }

  const body = document.body;
  const updateHeight = () => {
    body.style.setProperty('--lbdr-header-height', `${header.offsetHeight}px`);
  };
  const updateBackground = () => {
    body.classList.toggle('lbdr-nav-defilee', window.scrollY > 8);
  };

  updateHeight();
  updateBackground();
  new ResizeObserver(updateHeight).observe(header);
  window.addEventListener('scroll', updateBackground, { passive: true });
  window.addEventListener('pageshow', updateBackground);
})();
