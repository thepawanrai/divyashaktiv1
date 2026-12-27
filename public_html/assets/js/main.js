/**
 * Gyankul Occult World - Main UI Interactions (Vanilla JS)
 * - Compact mobile menu drawer
 * - Accessible FAQ accordion with rotating chevron
 * - Copy UPI number to clipboard
 * - Hero VSL player (YouTube / Vimeo / Built-in HTML5 dummy MP4) + milestones
 * - Unified CTA & Exit-Intent Enrolment Modal
 */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    initMobileMenu();
    initFaqAccordion();
    initCopyControls();
    initVslPlayer();
    initEnrolModal();
    initSocialProofToast();
  });

  function initMobileMenu() {
    var toggleBtn = document.getElementById('mobile-menu-toggle');
    var drawer = document.getElementById('mobile-nav-drawer');
    if (!toggleBtn || !drawer) return;

    toggleBtn.addEventListener('click', function () {
      var isOpen = toggleBtn.getAttribute('aria-expanded') === 'true';
      toggleBtn.setAttribute('aria-expanded', String(!isOpen));
      drawer.hidden = isOpen;
    });

    drawer.querySelectorAll('a, button').forEach(function (item) {
      item.addEventListener('click', function () {
        toggleBtn.setAttribute('aria-expanded', 'false');
        drawer.hidden = true;
      });
    });
  }

  function initFaqAccordion() {
    var buttons = document.querySelectorAll('.faq-question');
    if (!buttons.length) return;

    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var expanded = btn.getAttribute('aria-expanded') === 'true';
        var targetId = btn.getAttribute('aria-controls');
        var panel = targetId ? document.getElementById(targetId) : null;

        btn.setAttribute('aria-expanded', String(!expanded));
        if (panel) {
          panel.hidden = expanded;
        }
      });
    });
  }

  function initCopyControls() {
    var copyButtons = document.querySelectorAll('[data-copy-target]');
    copyButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var value = btn.getAttribute('data-copy-value') || '';
        var feedbackId = btn.getAttribute('data-copy-target');
        var feedbackEl = feedbackId ? document.getElementById(feedbackId) : null;
        if (!value) return;

        var showSuccess = function () {
          if (feedbackEl) {
            feedbackEl.textContent = 'Copied';
            setTimeout(function () {
              feedbackEl.textContent = '';
            }, 2500);
          }
        };

        if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(value).then(showSuccess).catch(function () {
            fallbackCopy(value);
            showSuccess();
          });
        } else {
          fallbackCopy(value);
          showSuccess();
        }
      });
    });
  }

  function fallbackCopy(text) {
    var ta = document.createElement('textarea');
    ta.value = text;
    ta.setAttribute('readonly', '');
    ta.style.position = 'fixed';
    ta.style.left = '-9999px';
    document.body.appendChild(ta);
    ta.select();
    try {
      document.execCommand('copy');
    } catch (e) {}
    document.body.removeChild(ta);
  }

  function initVslPlayer() {
    var playBtn = document.getElementById('vsl-play-btn');
    var container = document.getElementById('vsl-media-container');
    if (!playBtn || !container) return;

    var embedUrl = playBtn.getAttribute('data-embed-url') || '';
    var provider = playBtn.getAttribute('data-provider') || 'mp4';
    var videoId = playBtn.getAttribute('data-video-id') || '';
    var mp4Src = playBtn.getAttribute('data-mp4-src') || '';

    var firedMilestones = { start: false, 25: false, 50: false, 75: false, 100: false };

    function fireMilestone(name) {
      if (!window.GOWTracking) return;
      window.GOWTracking.trackCustom(name, {
        course_name: (window.GOW_TRACKING_CONFIG && window.GOW_TRACKING_CONFIG.courseName) || 'Nitika Wealth Ritual Course',
        video_provider: provider
      });
    }

    function reportProgress(pct) {
      if (!firedMilestones.start && pct >= 0) {
        firedMilestones.start = true;
        fireMilestone('VideoStart');
      }
      if (!firedMilestones[25] && pct >= 25) {
        firedMilestones[25] = true;
        fireMilestone('Video25');
      }
      if (!firedMilestones[50] && pct >= 50) {
        firedMilestones[50] = true;
        fireMilestone('Video50');
      }
      if (!firedMilestones[75] && pct >= 75) {
        firedMilestones[75] = true;
        fireMilestone('Video75');
      }
      if (!firedMilestones[100] && pct >= 95) {
        firedMilestones[100] = true;
        fireMilestone('VideoComplete');
      }
    }

    function formatTime(sec) {
      var s = Math.max(0, Math.floor(sec || 0));
      var m = Math.floor(s / 60);
      var rem = s % 60;
      return m + ':' + (rem < 10 ? '0' + rem : String(rem));
    }

    playBtn.addEventListener('click', function () {
      if (!firedMilestones.start) {
        firedMilestones.start = true;
        fireMilestone('VideoStart');
      }

      if (provider === 'youtube' && videoId) {
        var metaLabel = playBtn.querySelector('.vsl-duration-meta');
        if (metaLabel) metaLabel.textContent = 'Loading Video...';
        container.hidden = false;
        loadYouTubePlayer(container, videoId, reportProgress, playBtn, formatTime);
      } else if (provider === 'vimeo' && embedUrl) {
        playBtn.hidden = true;
        container.hidden = false;
        var sep = embedUrl.indexOf('?') === -1 ? '?' : '&';
        var iframe = document.createElement('iframe');
        iframe.src = embedUrl + sep + 'autoplay=1&title=0&byline=0&portrait=0';
        iframe.title = 'Nitika Wealth Ritual Course Introduction Video';
        iframe.allow = 'autoplay; fullscreen; picture-in-picture';
        iframe.allowFullscreen = true;
        container.appendChild(iframe);
        bindVimeoPostMessage(iframe, reportProgress);
      } else if (mp4Src) {
        playBtn.hidden = true;
        container.hidden = false;
        var video = document.createElement('video');
        video.src = mp4Src;
        video.controls = true;
        video.autoplay = true;
        video.playsInline = true;
        video.setAttribute('controlsList', 'nodownload');
        video.addEventListener('timeupdate', function () {
          if (video.duration > 0) {
            reportProgress((video.currentTime / video.duration) * 100);
          }
        });
        video.addEventListener('ended', function () {
          reportProgress(100);
        });
        container.appendChild(video);
        video.play().catch(function () {});
      }
    });
  }

  function loadYouTubePlayer(container, videoId, reportProgress, playBtn, formatTime) {
    if (container.getAttribute('data-yt-mounted') === '1') return;
    container.setAttribute('data-yt-mounted', '1');

    var mount = document.createElement('div');
    mount.id = 'gow-yt-player';
    container.appendChild(mount);

    var shield = document.createElement('div');
    shield.className = 'vsl-click-shield';
    shield.setAttribute('aria-label', 'Toggle play or pause');
    container.appendChild(shield);

    var pauseOverlay = document.createElement('button');
    pauseOverlay.type = 'button';
    pauseOverlay.className = 'vsl-pause-overlay';
    pauseOverlay.hidden = true;
    pauseOverlay.setAttribute('aria-label', 'Resume video');
    pauseOverlay.innerHTML = '<span class="vsl-play-circle" aria-hidden="true"><svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><polygon points="7,4 20,12 7,20"/></svg></span>';
    container.appendChild(pauseOverlay);

    var controlsBar = document.createElement('div');
    controlsBar.className = 'vsl-controls-bar';

    var toggleBtn = document.createElement('button');
    toggleBtn.type = 'button';
    toggleBtn.className = 'vsl-ctrl-btn';
    toggleBtn.setAttribute('aria-label', 'Pause video');
    var pauseIconSvg = '<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>';
    var playIconSvg = '<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><polygon points="6,4 20,12 6,20"/></svg>';
    toggleBtn.innerHTML = pauseIconSvg;

    var progress = document.createElement('input');
    progress.type = 'range';
    progress.className = 'vsl-progress-range';
    progress.min = '0';
    progress.max = '100';
    progress.step = '0.1';
    progress.value = '0';
    progress.setAttribute('aria-label', 'Video progress');

    var timeReadout = document.createElement('span');
    timeReadout.className = 'vsl-time-readout';
    timeReadout.textContent = '0:00 / 0:00';

    var muteBtn = document.createElement('button');
    muteBtn.type = 'button';
    muteBtn.className = 'vsl-ctrl-btn';
    muteBtn.setAttribute('aria-label', 'Mute video');
    var unmutedSvg = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14"/></svg>';
    var mutedSvg = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><line x1="23" y1="9" x2="17" y2="15"/><line x1="17" y1="9" x2="23" y2="15"/></svg>';
    muteBtn.innerHTML = unmutedSvg;

    var fsBtn = document.createElement('button');
    fsBtn.type = 'button';
    fsBtn.className = 'vsl-ctrl-btn';
    fsBtn.setAttribute('aria-label', 'Toggle fullscreen');
    fsBtn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>';

    controlsBar.appendChild(toggleBtn);
    controlsBar.appendChild(progress);
    controlsBar.appendChild(timeReadout);
    controlsBar.appendChild(muteBtn);
    controlsBar.appendChild(fsBtn);
    container.appendChild(controlsBar);

    var ytPlayer = null;
    var hasPlayedOnce = false;
    var isScrubbing = false;

    var togglePlayPause = function () {
      if (!ytPlayer) return;
      var state = ytPlayer.getPlayerState();
      if (state === window.YT.PlayerState.PLAYING) {
        ytPlayer.pauseVideo();
      } else {
        ytPlayer.playVideo();
      }
    };

    shield.addEventListener('click', togglePlayPause);
    pauseOverlay.addEventListener('click', togglePlayPause);
    toggleBtn.addEventListener('click', togglePlayPause);

    muteBtn.addEventListener('click', function () {
      if (!ytPlayer) return;
      if (ytPlayer.isMuted()) {
        ytPlayer.unMute();
        muteBtn.innerHTML = unmutedSvg;
        muteBtn.setAttribute('aria-label', 'Mute video');
      } else {
        ytPlayer.mute();
        muteBtn.innerHTML = mutedSvg;
        muteBtn.setAttribute('aria-label', 'Unmute video');
      }
    });

    fsBtn.addEventListener('click', function () {
      var shell = container.closest('.vsl-player-shell') || container;
      if (document.fullscreenElement) {
        document.exitFullscreen().catch(function () {});
      } else if (shell.requestFullscreen) {
        shell.requestFullscreen().catch(function () {});
      }
    });

    progress.addEventListener('input', function () {
      isScrubbing = true;
      if (ytPlayer) {
        var dur = ytPlayer.getDuration() || 0;
        if (dur > 0) {
          timeReadout.textContent = formatTime((Number(progress.value) / 100) * dur) + ' / ' + formatTime(dur);
        }
      }
    });

    progress.addEventListener('change', function () {
      if (ytPlayer) {
        var dur = ytPlayer.getDuration() || 0;
        if (dur > 0) {
          ytPlayer.seekTo((Number(progress.value) / 100) * dur, true);
        }
      }
      isScrubbing = false;
    });

    var createPlayer = function () {
      var pollTimer = null;
      ytPlayer = new window.YT.Player('gow-yt-player', {
        width: '100%',
        height: '100%',
        videoId: videoId,
        host: 'https://www.youtube-nocookie.com',
        playerVars: {
          autoplay: 1,
          controls: 0,
          disablekb: 1,
          fs: 0,
          iv_load_policy: 3,
          modestbranding: 1,
          playsinline: 1,
          rel: 0
        },
        events: {
          onReady: function (event) {
            event.target.playVideo();
          },
          onStateChange: function (event) {
            if (event.data === window.YT.PlayerState.PLAYING) {
              hasPlayedOnce = true;
              if (playBtn) playBtn.hidden = true;
              pauseOverlay.hidden = true;
              toggleBtn.innerHTML = pauseIconSvg;
              toggleBtn.setAttribute('aria-label', 'Pause video');
              reportProgress(0);
              if (pollTimer) clearInterval(pollTimer);
              pollTimer = setInterval(function () {
                var dur = event.target.getDuration() || 0;
                var cur = event.target.getCurrentTime() || 0;
                if (dur > 0) {
                  var pct = (cur / dur) * 100;
                  reportProgress(pct);
                  if (!isScrubbing) {
                    progress.value = String(pct);
                    timeReadout.textContent = formatTime(cur) + ' / ' + formatTime(dur);
                  }
                }
              }, 250);
            } else if (event.data === window.YT.PlayerState.ENDED) {
              reportProgress(100);
              if (pollTimer) clearInterval(pollTimer);
              toggleBtn.innerHTML = playIconSvg;
              toggleBtn.setAttribute('aria-label', 'Replay video');
              pauseOverlay.hidden = false;
              var meta = pauseOverlay.querySelector('.vsl-duration-meta');
              if (meta) meta.textContent = 'Watch Again';
            } else if (event.data === window.YT.PlayerState.PAUSED) {
              if (pollTimer) clearInterval(pollTimer);
              toggleBtn.innerHTML = playIconSvg;
              toggleBtn.setAttribute('aria-label', 'Play video');
              if (hasPlayedOnce) {
                pauseOverlay.hidden = false;
                var metaP = pauseOverlay.querySelector('.vsl-duration-meta');
                if (metaP) metaP.textContent = 'Click to Resume';
              }
            }
          }
        }
      });
    };

    if (window.YT && window.YT.Player) {
      createPlayer();
      return;
    }

    var tag = document.createElement('script');
    tag.src = 'https://www.youtube.com/iframe_api';
    var prevReady = window.onYouTubeIframeAPIReady;
    window.onYouTubeIframeAPIReady = function () {
      if (typeof prevReady === 'function') prevReady();
      createPlayer();
    };
    document.head.appendChild(tag);
  }

  function bindVimeoPostMessage(iframe, reportProgress) {
    window.addEventListener('message', function (event) {
      if (!event.origin || event.origin.indexOf('vimeo.com') === -1) return;
      try {
        var data = typeof event.data === 'string' ? JSON.parse(event.data) : event.data;
        if (data && data.event === 'ready' && iframe.contentWindow) {
          iframe.contentWindow.postMessage(JSON.stringify({ method: 'addEventListener', value: 'timeupdate' }), '*');
          iframe.contentWindow.postMessage(JSON.stringify({ method: 'addEventListener', value: 'finish' }), '*');
        }
        if (data && data.event === 'timeupdate' && data.data && typeof data.data.percent === 'number') {
          reportProgress(data.data.percent * 100);
        }
        if (data && data.event === 'finish') {
          reportProgress(100);
        }
      } catch (e) {}
    });
  }

  function initEnrolModal() {
    var modal = document.getElementById('enrol-modal');
    if (!modal) return;

    var titleEl = document.getElementById('enrol-modal-title');
    var sourceInput = modal.querySelector('input[name="lead_source"]');
    var closeBtns = modal.querySelectorAll('[data-close-modal="true"]');
    var triggers = document.querySelectorAll('[data-open-enrol-modal]');
    var STORAGE_KEY = 'gow_exit_modal_shown';

    function openEnrolModal(source) {
      if (sourceInput) {
        sourceInput.value = source || 'cta_modal';
      }
      if (titleEl) {
        titleEl.textContent = (source === 'exit_popup')
          ? 'Before You Leave - Reserve Your Seat'
          : 'Reserve Your Seat in the Masterclass';
      }
      modal.hidden = false;
      document.body.classList.add('modal-open');
      var firstInput = modal.querySelector('input[name="full_name"]');
      if (firstInput) firstInput.focus();
    }

    function closeEnrolModal() {
      modal.hidden = true;
      document.body.classList.remove('modal-open');
    }

    triggers.forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        if (btn.tagName === 'A') {
          e.preventDefault();
        }
        var source = btn.getAttribute('data-open-enrol-modal') || 'cta_modal';
        openEnrolModal(source);
      });
    });

    closeBtns.forEach(function (btn) {
      btn.addEventListener('click', closeEnrolModal);
    });

    modal.addEventListener('click', function (e) {
      if (e.target === modal) closeEnrolModal();
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !modal.hidden) closeEnrolModal();
    });

    // Exit-Intent Detection (desktop top-edge mouseleave + mobile fast upward scroll, once per session)
    function wasExitTriggered() {
      try {
        return sessionStorage.getItem(STORAGE_KEY) === '1' || sessionStorage.getItem('gow_lead_submitted') === '1';
      } catch (e) {
        return false;
      }
    }

    function triggerExitPopup() {
      if (!modal.hidden || wasExitTriggered()) return;
      try {
        sessionStorage.setItem(STORAGE_KEY, '1');
      } catch (e) {}
      openEnrolModal('exit_popup');
    }

    var armedAt = Date.now() + 3000;
    document.addEventListener('mouseout', function (e) {
      if (Date.now() < armedAt) return;
      var target = e.relatedTarget || e.toElement;
      if (!target && e.clientY <= 12) {
        triggerExitPopup();
      }
    });

    var reachedDeep = false;
    var lastY = window.scrollY || 0;
    window.addEventListener('scroll', function () {
      if (Date.now() < armedAt) return;
      var curY = window.scrollY || 0;
      var docHeight = Math.max(document.body.scrollHeight - window.innerHeight, 1);
      if (curY / docHeight > 0.4) reachedDeep = true;
      if (reachedDeep && (lastY - curY) > 140 && curY < 260) {
        triggerExitPopup();
      }
      lastY = curY;
    }, { passive: true });
  }

  function initSocialProofToast() {
    var toast = document.getElementById('social-proof-toast');
    if (!toast) return;

    var STORAGE_KEY = 'gow_social_proof_dismissed';
    try {
      if (sessionStorage.getItem(STORAGE_KEY) === '1') return;
    } catch (e) {}

    var raw = toast.getAttribute('data-items') || '[]';
    var items = [];
    try {
      items = JSON.parse(raw);
    } catch (e) {
      items = [];
    }
    if (!Array.isArray(items) || !items.length) return;

    var avatarEl = document.getElementById('social-proof-avatar');
    var titleEl = document.getElementById('social-proof-title');
    var actionEl = document.getElementById('social-proof-action');
    var timeEl = document.getElementById('social-proof-time');
    var closeBtn = document.getElementById('social-proof-close');

    var idx = 0;
    var stopped = false;
    var showTimer = null;
    var hideTimer = null;

    function renderItem(item) {
      if (avatarEl && item.photo) {
        avatarEl.src = item.photo;
        avatarEl.alt = item.name || 'Student';
      }
      if (titleEl) {
        titleEl.textContent = (item.name || 'Participant') + (item.city ? ' from ' + item.city : '');
      }
      if (actionEl) {
        actionEl.textContent = item.action || 'Joined Nitika Angel Masterclass';
      }
      if (timeEl) {
        timeEl.textContent = item.time || 'Recently enrolled';
      }
    }

    function showNext() {
      if (stopped) return;
      renderItem(items[idx]);
      toast.hidden = false;
      window.requestAnimationFrame(function () {
        toast.classList.add('is-visible');
      });

      hideTimer = window.setTimeout(function () {
        toast.classList.remove('is-visible');
        idx = (idx + 1) % items.length;
        showTimer = window.setTimeout(showNext, 3000);
      }, 4500);
    }

    if (closeBtn) {
      closeBtn.addEventListener('click', function () {
        stopped = true;
        if (showTimer) clearTimeout(showTimer);
        if (hideTimer) clearTimeout(hideTimer);
        toast.classList.remove('is-visible');
        window.setTimeout(function () {
          toast.hidden = true;
        }, 300);
        try {
          sessionStorage.setItem(STORAGE_KEY, '1');
        } catch (e) {}
      });
    }

    showTimer = window.setTimeout(showNext, 3000);
  }
})();
