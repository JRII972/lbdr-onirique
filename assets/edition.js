(() => {
  if (!window.lbdrEdition?.page) return;
  const { createElement } = wp.element;
  const { useSelect, useDispatch } = wp.data;
  const { TextControl } = wp.components;
  const { PluginDocumentSettingPanel } = wp.editor;

  function Banniere() {
    const surtitre = useSelect(
      (select) => select('core/editor').getEditedPostAttribute('meta')?._lbdr_surtitre ?? '',
      [],
    );
    const { editPost } = useDispatch('core/editor');

    return createElement(PluginDocumentSettingPanel, {
      name: 'banniere',
      title: 'Bannière',
    }, createElement(TextControl, {
      label: 'Surtitre',
      help: 'Texte affiché au-dessus du titre dans la bannière courte. L’image se règle dans « Image mise en avant ».',
      value: surtitre,
      onChange: (value) => editPost({ meta: { _lbdr_surtitre: value } }),
    }));
  }

  wp.plugins.registerPlugin('lbdr-onirique-banniere', { render: Banniere });
})();

wp.domReady(() => {
  const config = window.lbdrEdition;
  const { select, subscribe } = wp.data;
  const frames = new WeakSet();
  let queued = false;

  function update() {
    queued = false;
    const editor = select('core/editor');
    const type = editor?.getCurrentPostType();
    if (!['page', 'post'].includes(type)) return;

    const home = Number(editor.getCurrentPostId()) === config.accueil;
    const joutes = editor.getEditedPostAttribute('slug') === 'joutes-oniriques';
    const template = editor.getEditedPostAttribute('template') || 'default';
    const short = !home && !joutes && type === 'page' && ['default', 'page-courte'].includes(template);
    const featured = editor.getEditedPostAttribute('featured_media');
    const media = featured ? select('core').getMedia(featured) : null;
    const banner = short || type === 'post';
    const image = media?.source_url || (short ? config.imageAccueil : '');
    const eyebrow = short ? editor.getEditedPostAttribute('meta')?._lbdr_surtitre : '';

    const iframe = document.querySelector('iframe[name="editor-canvas"]');
    if (iframe && !frames.has(iframe)) {
      frames.add(iframe);
      iframe.addEventListener('load', schedule);
    }
    const canvas = (iframe?.contentDocument || document).querySelector('.editor-styles-wrapper');
    if (!canvas) return;
    canvas.classList.add('lbdr-edition', 'lbdr-content', 'lbdr-onirique');
    canvas.classList.toggle('lbdr-content--continue', template === 'page-continue');
    canvas.dataset.lbdrFormat = home ? 'accueil' : joutes ? 'joutes' : banner ? 'banniere' : 'lecture';
    canvas.style.setProperty('--lbdr-image-banniere', image ? `url(${JSON.stringify(image)})` : 'none');
    canvas.style.setProperty('--lbdr-image-accueil', `url(${JSON.stringify(config.imageAccueil)})`);
    canvas.style.setProperty('--lbdr-image-joutes', `url(${JSON.stringify(config.imageJoutes)})`);
    canvas.style.setProperty('--lbdr-image-joutes-mobile', `url(${JSON.stringify(config.imageJoutesMobile)})`);
    canvas.dataset.lbdrSurtitre = eyebrow || '';
    const title = canvas.querySelector('.edit-post-visual-editor__post-title-wrapper, .editor-visual-editor__post-title-wrapper');
    if (title && title.dataset.lbdrSurtitre !== canvas.dataset.lbdrSurtitre) {
      title.dataset.lbdrSurtitre = canvas.dataset.lbdrSurtitre;
    }
  }

  function schedule() {
    if (queued) return;
    queued = true;
    requestAnimationFrame(update);
  }

  subscribe(schedule);
  // Le canevas peut être remonté lors du passage du bureau au mobile.
  new MutationObserver(schedule).observe(document.body, { childList: true, subtree: true });
  schedule();
});
