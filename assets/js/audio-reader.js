(function () {
  'use strict';

  const btn         = document.getElementById('audio-reader-btn');
  const articleBody = document.querySelector('.article-body');

  if (!btn || !articleBody || !window.speechSynthesis) {
    if (btn) btn.style.display = 'none';
    return;
  }

  const synth    = window.speechSynthesis;
  const label    = btn.querySelector('.audio-reader-btn__label');
  let utterance  = null;
  let isPaused   = false;

  function getArticleText() {
    // Clone the body so we can strip elements we don't want read aloud
    const clone = articleBody.cloneNode(true);

    // Remove ad slots, share buttons, figure captions from reading text
    clone.querySelectorAll('.ad-slot, .share-buttons, figcaption, .tag-list').forEach(function (el) {
      el.remove();
    });

    return clone.innerText || clone.textContent || '';
  }

  function startReading() {
    const text = getArticleText();
    if (!text.trim()) return;

    utterance = new SpeechSynthesisUtterance(text);
    utterance.lang  = 'en-NG';  // Nigerian English — falls back to en-GB or en-US
    utterance.rate  = 0.95;
    utterance.pitch = 1;

    // Prefer a natural-sounding voice when available
    const voices = synth.getVoices();
    const preferred = voices.find(function (v) {
      return v.lang.startsWith('en') && /natural|premium|enhanced/i.test(v.name);
    }) || voices.find(function (v) {
      return v.lang.startsWith('en-GB') || v.lang.startsWith('en');
    });

    if (preferred) utterance.voice = preferred;

    utterance.onend = function () {
      setIdle();
    };

    utterance.onerror = function () {
      setIdle();
    };

    synth.speak(utterance);
    setPlaying();
  }

  function setPlaying() {
    btn.classList.add('is-playing');
    btn.setAttribute('aria-label', 'Pause article audio');
    if (label) label.textContent = 'Pause';
    isPaused = false;
  }

  function setIdle() {
    btn.classList.remove('is-playing');
    btn.setAttribute('aria-label', 'Listen to this article');
    if (label) label.textContent = 'Listen';
    isPaused = false;
    utterance = null;
  }

  btn.addEventListener('click', function () {
    if (!synth.speaking && !synth.pending) {
      startReading();
      return;
    }

    if (synth.speaking && !isPaused) {
      synth.pause();
      isPaused = true;
      btn.classList.remove('is-playing');
      btn.setAttribute('aria-label', 'Resume article audio');
      if (label) label.textContent = 'Resume';
      return;
    }

    if (isPaused) {
      synth.resume();
      setPlaying();
      return;
    }

    // Stop if anything else is happening
    synth.cancel();
    setIdle();
  });

  // Stop reading if the user navigates away
  window.addEventListener('beforeunload', function () {
    synth.cancel();
  });

  // Voices load asynchronously in some browsers
  if (synth.onvoiceschanged !== undefined) {
    synth.onvoiceschanged = function () {}; // trigger voice list load
  }

})();
