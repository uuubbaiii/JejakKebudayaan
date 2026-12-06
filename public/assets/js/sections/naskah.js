/* ============================================================
   JS NASKAH
   Ganti foto naskah di sisi sticky mengikuti paragraf penjelasan yang sedang dibaca.
   ============================================================ */
(() => {
  const section = document.getElementById('naskah');
  if (!section) return;
  const steps = [...section.querySelectorAll('.nk-step')];
  const pages = [...section.querySelectorAll('.nk-page')];
  const counter = section.querySelector('.nk-counter');
  const pad = n => String(n).padStart(2, '0');
  const show = i => {
    if (i < 0) return;
    steps.forEach((s, k) => s.classList.toggle('is-active', k === i));
    pages.forEach((p, k) => p.classList.toggle('is-active', k === i));
    if (counter) counter.textContent = pad(i + 1) + ' / ' + pad(steps.length);
  };
  show(0);
  if (!('IntersectionObserver' in window)) { steps.forEach(s => s.classList.add('is-active')); return; }
  const io = new IntersectionObserver(entries => entries.forEach(e => { if (e.isIntersecting) show(steps.indexOf(e.target)); }), { rootMargin: '-45% 0px -45% 0px' });
  steps.forEach(s => io.observe(s));
})();

(() => {
  const videos = [...document.querySelectorAll('.kesenian-video-frame video[data-frame-thumbnail]')];
  if (!videos.length || !('IntersectionObserver' in window)) return;

  const capturePoster = video => {
    if (video.dataset.frameThumbnail !== 'pending') return;
    video.dataset.frameThumbnail = 'loading';

    const savePoster = () => {
      if (!video.videoWidth || !video.videoHeight) {
        video.dataset.frameThumbnail = 'failed';
        console.warn('Could not generate video thumbnail:', video.currentSrc);
        return;
      }

      const canvas = document.createElement('canvas');
      canvas.width = video.videoWidth;
      canvas.height = video.videoHeight;
      const context = canvas.getContext('2d');
      if (!context) {
        video.dataset.frameThumbnail = 'failed';
        console.warn('Could not create canvas for video thumbnail:', video.currentSrc);
        return;
      }

      context.drawImage(video, 0, 0, canvas.width, canvas.height);
      video.poster = canvas.toDataURL('image/jpeg', 0.85);
      video.dataset.frameThumbnail = 'ready';
      video.removeEventListener('seeked', savePoster);
      if (video.paused && video.currentTime > 0) video.currentTime = 0;
    };

    const onMetadata = () => {
      if (!video.paused || video.currentTime > 0) {
        video.dataset.frameThumbnail = 'skipped';
        return;
      }

      const seekTo = Number.isFinite(video.duration) ? Math.min(0.12, video.duration / 2) : 0;
      if (seekTo > 0) {
        video.addEventListener('seeked', savePoster, { once: true });
        video.currentTime = seekTo;
      } else if (video.readyState >= 2) {
        savePoster();
      } else {
        video.addEventListener('loadeddata', savePoster, { once: true });
      }
    };

    video.addEventListener('loadedmetadata', onMetadata, { once: true });
    video.addEventListener('error', () => {
      video.dataset.frameThumbnail = 'failed';
      console.warn('Could not load video for thumbnail:', video.currentSrc);
    }, { once: true });
    video.preload = 'metadata';
    video.load();
  };

  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      observer.unobserve(entry.target);
      capturePoster(entry.target);
    });
  }, { rootMargin: '250px 0px' });

  videos.forEach(video => observer.observe(video));
})();
