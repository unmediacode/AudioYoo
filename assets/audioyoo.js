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
    var knob = root.querySelector('.ay-progress-knob');
    var cur = root.querySelector('.ay-current');
    var dur = root.querySelector('.ay-duration');
    var vol = root.querySelector('.ay-volume-slider');
    var coverImg = root.querySelector('.ay-cover img');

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
    var isScrubbing = false;
    var lastUserSet = 0;

    function setFromPercent(percent){
      percent = Math.max(0, Math.min(100, percent));
      if (fill) fill.style.width = percent + '%';
      if (knob) knob.style.left = percent + '%';
    }

    audio.addEventListener('timeupdate', function(){
      if (audio.duration) {
        var p = (audio.currentTime / audio.duration) * 100;
        if (!isScrubbing) setFromPercent(p);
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
      function pctFromClientX(clientX){
        var rect = bar.getBoundingClientRect();
        var x = clientX - rect.left; var w = rect.width;
        return (x / w) * 100;
      }

      function onPointerMove(e){
        if (!isScrubbing || !audio.duration) return;
        var p = pctFromClientX(e.clientX);
        setFromPercent(p);
        lastUserSet = Math.max(0, Math.min(1, (p/100)));
        audio.currentTime = lastUserSet * audio.duration;
        e.preventDefault();
      }

      function endScrub(){
        if (!isScrubbing) return;
        isScrubbing = false;
        document.removeEventListener('pointermove', onPointerMove);
        document.removeEventListener('pointerup', endScrub);
        root.classList.remove('is-scrubbing');
      }

      function startScrub(e){
        if (!audio.duration) return;
        isScrubbing = true;
        root.classList.add('is-scrubbing');
        var p = pctFromClientX(e.clientX);
        setFromPercent(p);
        lastUserSet = Math.max(0, Math.min(1, (p/100)));
        audio.currentTime = lastUserSet * audio.duration;
        document.addEventListener('pointermove', onPointerMove);
        document.addEventListener('pointerup', endScrub);
        e.preventDefault();
      }

      // Click to seek (non-drag)
      bar.addEventListener('click', function(e){
        if (isScrubbing || !audio.duration) return;
        var p = pctFromClientX(e.clientX);
        audio.currentTime = Math.max(0, Math.min(1, (p/100))) * audio.duration;
      });
      // Drag gestures
      bar.addEventListener('pointerdown', startScrub);
      if (knob) knob.addEventListener('pointerdown', startScrub);
    }

    if (vol) {
      var initial = parseFloat(root.getAttribute('data-volume') || vol.value || '0.8');
      if (!isNaN(initial)) { audio.volume = Math.max(0, Math.min(1, initial)); vol.value = audio.volume; }
      vol.addEventListener('input', function(){ audio.volume = parseFloat(vol.value || '0'); });
    }

    updateIcons();
    tryAdaptBackground(root, coverImg);
    root.setAttribute('data-ay-init','1');
  }

  function tryAdaptBackground(root, img){
    if (!img) return;
    function applyFromColor(rgb){
      var r = rgb[0], g = rgb[1], b = rgb[2];
      // darker and darkest for pleasant gradient
      function shade(f){ return [Math.max(0, Math.floor(r*f)), Math.max(0, Math.floor(g*f)), Math.max(0, Math.floor(b*f))]; }
      var c1 = shade(0.8), c2 = shade(0.55);
      var bg = 'linear-gradient(135deg, rgb(' + c1.join(',') + ') 0%, rgb(' + c2.join(',') + ') 100%)';
      // accent: slight warm boost
      var accent = 'rgb(' + Math.min(255, r+40) + ',' + Math.max(0, g-10) + ',' + Math.max(0, b-10) + ')';
      var host = root.closest('.sap--audioyoo') || root.parentElement;
      if (host && host.style) {
        host.style.setProperty('--ay-bg', bg);
        host.style.setProperty('--ay-accent', accent);
        host.style.setProperty('--ay-text', '#fff');
        host.style.setProperty('--ay-subtext', 'rgba(255,255,255,.85)');
      }
    }
    function computeAverage(imgEl){
      try {
        var canvas = document.createElement('canvas');
        var w = canvas.width = 24; var h = canvas.height = 24;
        var ctx = canvas.getContext('2d');
        ctx.drawImage(imgEl, 0, 0, w, h);
        var data = ctx.getImageData(0,0,w,h).data;
        var r=0,g=0,b=0,count=0;
        for (var i=0;i<data.length;i+=4){ r+=data[i]; g+=data[i+1]; b+=data[i+2]; count++; }
        return [Math.round(r/count), Math.round(g/count), Math.round(b/count)];
      } catch(e) { return null; }
    }
    function process(){
      var avg = computeAverage(img);
      if (avg) applyFromColor(avg);
    }
    if (img.complete) { process(); }
    else { img.addEventListener('load', process, { once: true }); }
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
