(function () {
  'use strict';

  const bar          = document.getElementById('reading-progress');
  const articleBody  = document.querySelector('.article-body');

  if (!bar || !articleBody) return;

  function updateProgress() {
    const rect        = articleBody.getBoundingClientRect();
    const articleTop  = rect.top + window.scrollY;
    const articleEnd  = articleTop + articleBody.offsetHeight;
    const viewportEnd = window.scrollY + window.innerHeight;
    const scrolled    = Math.max(0, viewportEnd - articleTop);
    const total       = articleEnd - articleTop;
    const percent     = Math.min(100, Math.max(0, (scrolled / total) * 100));

    bar.style.width = percent + '%';
  }

  window.addEventListener('scroll', updateProgress, { passive: true });
  updateProgress();
})();