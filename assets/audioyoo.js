(function(){
  function fmtTime(s) { if (isNaN(s)) return '0:00'; var m = Math.floor(s/60); var ss = Math.floor(s%60); return m + ':' + (ss < 10 ? '0' : '') + ss; }

  function initAY(root){
    if (!root || root.getAttribute('data-ay-init') === '1') return;
    var audio = root.querySelector('.ay-audio');
    var btn = root.querySelector('.ay-play');
    var playIcon = root.querySelector('.ay-icon-play');
    var pauseIcon = root.querySelector('.ay-icon-pause');
    var bar = root.querySelector('.ay-progress');
    var fill = root.querySelector('.ay-progress-fill');
    var cur = root.querySelector('.ay-current');
    var dur = root.querySelector('.ay-duration');
    var vol = root.querySelector('.ay-volume-slider');

    // Allow optional UI parts: only audio + button are required
    if (!audio || !btn) { root.setAttribute('data-ay-init','1'); return; }

    function updateIcons() {
      if (audio.paused) { if (playIcon) playIcon.style.display = 'inline-block'; if (pauseIcon) pauseIcon.style.display = 'none'; }
      else { if (playIcon) playIcon.style.display = 'none'; if (pauseIcon) pauseIcon.style.display = 'inline-block'; }
    }

    btn.addEventListener('click', function (e) {
      e.preventDefault();
      if (audio.paused) audio.play().catch(function(err){ console.error('Audio play failed:', err); });
      else audio.pause();
    });

    audio.addEventListener('loadedmetadata', function(){ if (dur) dur.textContent = fmtTime(audio.duration); });
    audio.addEventListener('timeupdate', function(){
      if (audio.duration) {
        var p = (audio.currentTime / audio.duration) * 100;
        if (fill) fill.style.width = p + '%';
        if (cur) cur.textContent = fmtTime(audio.currentTime);
        if (bar) bar.setAttribute('aria-valuenow', String(Math.round(p)));
      }
    });
    audio.addEventListener('play', function(){
      // Pause all other players and refresh their icons
      try {
        var others = document.querySelectorAll('.ay-audio');
        others.forEach(function(other){
          if (other !== audio && !other.paused) {
            other.pause();
            var oroot = other.closest('.ay-player');
            if (oroot) {
              var oPlay = oroot.querySelector('.ay-icon-play');
              var oPause = oroot.querySelector('.ay-icon-pause');
              if (oPlay) oPlay.style.display = 'inline-block';
              if (oPause) oPause.style.display = 'none';
              oroot.classList.remove('is-playing');
            }
          }
        });
      } catch(e) { /* noop */ }
      root.classList.add('is-playing');
      updateIcons();
    });
    audio.addEventListener('pause', function(){ root.classList.remove('is-playing'); updateIcons(); });
    audio.addEventListener('ended', function(){ root.classList.remove('is-playing'); updateIcons(); });

    if (bar) {
      bar.addEventListener('click', function(e){
        if (!audio.duration) return;
        var rect = bar.getBoundingClientRect();
        var x = e.clientX - rect.left; var w = rect.width;
        audio.currentTime = (x / w) * audio.duration;
      });
    }

    if (vol) {
      var initial = parseFloat(root.getAttribute('data-volume') || vol.value || '0.8');
      if (!isNaN(initial)) { audio.volume = Math.max(0, Math.min(1, initial)); vol.value = audio.volume; }
      vol.addEventListener('input', function(){ audio.volume = parseFloat(vol.value || '0'); });
    }

    updateIcons();
    root.setAttribute('data-ay-init','1');
  }

  function initAll(){
    document.querySelectorAll('.ay-player').forEach(initAY);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAll);
  } else { initAll(); }

  // Observe dynamically added players
  if (window.MutationObserver) {
    var obs = new MutationObserver(function(muts){
      muts.forEach(function(m){
        m.addedNodes && m.addedNodes.forEach(function(n){
          if (!(n instanceof Element)) return;
          if (n.matches && n.matches('.ay-player')) initAY(n);
          n.querySelectorAll && n.querySelectorAll('.ay-player').forEach(initAY);
        });
      });
    });
    obs.observe(document.documentElement || document.body, { childList: true, subtree: true });
  }
})();
