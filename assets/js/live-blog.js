(function () {
  'use strict';

  var config       = window.bellmanLiveBlog || {};
  var postId       = config.postId;
  var restUrl      = config.restUrl;
  var refreshRate  = config.refreshRate || 60000;
  var stream       = document.getElementById('live-blog-stream');
  var newEntriesBar = document.getElementById('live-blog-new-entries');

  if (!postId || !restUrl || !stream) return;

  // Count entries currently in the DOM
  function getCurrentEntryCount() {
    return stream.querySelectorAll('.live-blog-entry').length;
  }

  var knownCount = getCurrentEntryCount();

  function fetchLatestEntries() {
    fetch(restUrl + postId, {
      headers: { 'X-WP-Nonce': config.nonce || '' },
      cache: 'no-store',
    })
    .then(function (res) {
      if (!res.ok) throw new Error('Bad response');
      return res.json();
    })
    .then(function (data) {
      var serverCount = data.entry_count || 0;

      if (serverCount > knownCount) {
        // New entries available — show the notification bar
        if (newEntriesBar) {
          var diff = serverCount - knownCount;
          newEntriesBar.textContent = diff === 1
            ? '↑ 1 new update — click to load'
            : '↑ ' + diff + ' new updates — click to load';
          newEntriesBar.classList.add('is-visible');

          newEntriesBar.onclick = function () {
            window.location.reload();
          };
        }
      }
    })
    .catch(function () {
      // Silently fail — live blog updates are best-effort
    });
  }

  // Start polling
  setInterval(fetchLatestEntries, refreshRate);

})();
