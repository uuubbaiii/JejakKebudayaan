/* ============================================================
   JS ANIMASI HERO
   Mengukur tinggi layar pertama untuk animasi scroll hero.
   ============================================================ */
motionKit.scene('hero', () => {
  const section = document.getElementById('hero');
  const first = section.querySelector('.op-first');
  motionKit.measure(() => motionKit.set(section, { '--arrival-first': `${first.offsetHeight}px` }));
  const layers = [...section.querySelectorAll('[data-parallax-depth]')];
  if (layers.length) {
    motionKit.track(section, 'top bottom', 'bottom top', progress => {
      layers.forEach(layer => {
        const depth = Number(layer.getAttribute('data-parallax-depth'));
        layer.style.setProperty('--parallax-offset', `${(progress - 0.5) * 2 * depth}px`);
      });
    });
  }
});
