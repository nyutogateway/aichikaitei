/* =========================================================
   motion.js — 静的版で追加した動き（依存なし）
   ========================================================= */
(function () {
  'use strict';
  var doc = document.documentElement;
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var isTop = !!document.querySelector('.hero');
  // 画像・動画はこのファイル（…/js/motion.js）の隣の img/ から読む。静的版でも WordPress テーマでも同じ書き方で動く
  var assetBase = ((document.currentScript && document.currentScript.src) || '').replace(/js\/motion\.js(\?.*)?$/, '');
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* ---------- メニュー ---------- */
  var btn = $('.gnav-btn');
  var nav = $('#gnav');
  function setMenu(open) {
    if (!btn || !nav) return;
    var r = btn.getBoundingClientRect();
    nav.style.setProperty('--cx', (r.left + r.width / 2) + 'px');
    nav.style.setProperty('--cy', (r.top + r.height / 2) + 'px');
    doc.classList.toggle('is-menu-open', open);
    btn.setAttribute('aria-expanded', String(open));
    btn.setAttribute('aria-label', open ? 'メニューを閉じる' : 'メニューを開く');
    nav.setAttribute('aria-hidden', String(!open));
    if (open) { var a = $('a', nav); if (a) setTimeout(function () { a.focus({ preventScroll: true }); }, 400); }
  }
  if (btn && nav) {
    $$('.gnav__list li', nav).forEach(function (li, i) { li.firstElementChild.style.setProperty('--i', i); });
    btn.addEventListener('click', function () { setMenu(!doc.classList.contains('is-menu-open')); });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && doc.classList.contains('is-menu-open')) { setMenu(false); btn.focus(); }
    });
    // 同じページ内リンク（#voice など）はメニューを閉じてからスクロール
    $$('a', nav).forEach(function (a) {
      a.addEventListener('click', function () {
        var u = new URL(a.href, location.href);
        if (u.hash && u.pathname === location.pathname) setMenu(false);
      });
    });
  }

  /* ---------- カード全体をクリック可能に（元は矢印だけがリンク） ---------- */
  $$('.card').forEach(function (card) {
    var link = $('a.card__allow', card);
    if (!link) return;
    card.style.cursor = 'pointer';
    card.addEventListener('click', function (e) {
      if (e.target.closest('a')) return;
      link.click();
    });
  });

  /* ---------- スクロール：ヘッダーの出し入れ ---------- */
  var header = $('header.header');
  var lastY = window.scrollY;
  var ticking = false;
  var scrollFns = [];
  function onScroll() {
    var y = window.scrollY;
    if (header && !doc.classList.contains('is-menu-open')) {
      header.classList.toggle('is-scrolled', y > 10);
      if (y > 200 && y > lastY + 4) header.classList.add('is-hidden');
      else if (y < lastY - 4 || y < 200) header.classList.remove('is-hidden');
    }
    scrollFns.forEach(function (fn) { fn(y, y - lastY); });
    lastY = y;
    ticking = false;
  }
  window.addEventListener('scroll', function () {
    if (!ticking) { ticking = true; requestAnimationFrame(onScroll); }
  }, { passive: true });

  /* ---------- 動画の音声 ON/OFF（旧 top.js から移植） ---------- */
  var sound = $('.sound'), video = $('#bg-video');
  if (sound && video) {
    sound.addEventListener('click', function () {
      var on = !sound.classList.contains('active');
      video.muted = !on;
      sound.classList.toggle('active', on);
      sound.classList.toggle('sound-mute', !on);
      var icon = $('.sound-icon', sound);
      if (icon) {
        icon.classList.toggle('fa-volume-up', on);
        icon.classList.toggle('fa-volume-off', !on);
      }
    });
  }

  /* ---------- トップの動画：画面に入ったら読み込んで再生、外れたら止める（開いた瞬間に重い動画を読ませない） ---------- */
  if (video) {
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
          if (e.isIntersecting) { var p = video.play(); if (p && p.catch) p.catch(function () {}); }
          else video.pause();
        });
      }, { rootMargin: '200px 0px' }).observe(video);
    } else {
      video.autoplay = true; video.play();
    }
  }

  /* ---------- 記事：冒頭の本文を TOP の AICHI STORIES のように写真の上に置く ----------
     すぐ下の横長写真（.about-wrap__img）を冒頭ブロックの背景に移し、元の写真の帯は隠す */
  (function lead() {
    var body1 = $('.top + .about .about-wrap__body1');
    if (!body1) return;
    var img = body1.nextElementSibling;
    while (img && !img.classList.contains('about-wrap__img')) img = img.nextElementSibling;
    if (!img || !img.style.backgroundImage) return;
    body1.classList.add('m-lead');
    body1.style.setProperty('--lead-bg', img.style.backgroundImage);
    img.classList.add('is-merged');
    if (body1.parentElement.firstElementChild === body1) body1.parentElement.classList.add('has-lead');
  })();

  if (reduce) { onScroll(); return; }

  /* ---------- 出現アニメーションの割り当て ---------- */
  function mark(sel, type, stagger, base) {
    $$(sel).forEach(function (el, i) {
      if (el.hasAttribute('data-reveal')) return;
      el.setAttribute('data-reveal', type || '');
      el.style.setProperty('--d', ((base || 0) + (stagger ? (i % 6) * stagger : 0)) + 's');
    });
  }
  function splitChars(el) {
    if (!el || el.dataset.split) return;
    el.dataset.split = '1';
    var i = 0;
    (function walk(node) {
      Array.prototype.slice.call(node.childNodes).forEach(function (n) {
        if (n.nodeType === 3) {
          var frag = document.createDocumentFragment();
          n.textContent.split('').forEach(function (ch) {
            if (/\s/.test(ch)) { frag.appendChild(document.createTextNode(ch)); return; }
            var s = document.createElement('span');
            s.className = 'm-char';
            s.style.setProperty('--ci', i++);
            s.textContent = ch;
            frag.appendChild(s);
          });
          n.parentNode.replaceChild(frag, n);
        } else if (n.nodeType === 1 && n.tagName !== 'BR') {
          walk(n);
        }
      });
    })(el);
    el.classList.add('m-chars');
  }

  // トップ
  $$('.about-wrap__title p, .voice-wrap__title h2, .heart-wrap__title').forEach(splitChars);
  // 記事トップのキャッチコピーも <br> ごとに1行ずつ出す
  var catchP = $('.top-wrap__left__title p');
  if (catchP) {
    catchP.innerHTML = catchP.innerHTML.split(/<br\s*\/?>/i).map(function (l) {
      return '<span class="m-line">' + l.trim() + '</span>';
    }).join('');
    mark('.top-wrap__left__title .m-line', '', .12, .5);
  }
  // AICHI STORIES のコピーは <br> ごとに1行ずつ出す
  var storyP = $('.hero + .about .about-wrap__item p');
  if (storyP) {
    var lines = storyP.innerHTML.split(/<br\s*\/?>(?!<\/span>)/i);
    storyP.innerHTML = lines.map(function (l) { return '<span class="m-line">' + l.trim() + '</span>'; }).join('');
    mark('.hero + .about .m-line', '', .12, .2);
    // 下端で見切れる大見出しは自分の位置では判定できないので、セクションが4割見えたら出す
    var storyWrap = storyP.closest('.about-wrap');
    new IntersectionObserver(function (es, o) {
      if (!es[0].isIntersecting) return;
      $$('.about-wrap__title p', storyWrap).forEach(function (p) { p.classList.add('is-in'); });
      o.disconnect();
    }, { threshold: 0.4 }).observe(storyWrap);
  }
  mark('.about-wrap__item > *', '', .08);
  mark('.voice-wrap__groupright__left, .voice-wrap__groupleft__left', '');
  mark('.voice-wrap__groupright__right__head, .voice-wrap__groupleft__right__head', '');
  $$('.voice-wrap__groupright__right__grid, .voice-wrap__groupleft__right__grid').forEach(function (grid) {
    $$('.card', grid).forEach(function (c, i) {
      c.setAttribute('data-reveal', '');
      c.style.setProperty('--d', (i * 0.09) + 's');
      // ローマ字は1行ずつ下から出すため、行を包む（HTML は変えず、表示時に組み替え）
      var en = $('[class*="card__name-en"] p', c);
      if (en && !en.dataset.lines) {
        en.dataset.lines = '1';
        en.innerHTML = en.innerHTML.split(/<br\s*\/?>/i).map(function (l, k) {
          return '<span class="card-ln" style="--li:' + k + '"><span>' + l.trim() + '</span></span>';
        }).join('');
      }
    });
  });
  mark('.movie', '');
  mark('.heart-wrap__subtitle', '');
  mark('.heart-wrap__left__txt, .heart-wrap__left__banar, .heart-wrap__fre', '', .1);
  mark('.heart-wrap__right__img', 'clip');
  // 記事
  mark('.top-wrap__left', 'clip');
  mark('.top-wrap__right__txt > *', '', .08, .3);
  mark('.top-wrap__right__flag', '', 0, .5);
  mark('.about-wrap__body__title, .about-wrap__body__title2', '');
  mark('.about-wrap__body__txtonly__txt, .about-wrap__body__block__right__txt, .about-wrap__body__right', '');
  mark('.about-wrap__img, .about-wrap__body__block__left, .about-wrap__body__block2__left', 'clip');
  // お問い合わせ・プライバシー
  $$('.contact-wrap__title h2, .privacy-wrap__title h2').forEach(splitChars);
  mark('.contact-wrap__form__group', '', .06);
  mark('.privacy-wrap__con', '');
  // フッターはページ最下部で出現判定に届かないことがあるので、動きをつけず最初から表示

  // clip-path で隠した要素は面積0扱いになり交差判定されないので、親要素で判定する
  var proxies = new Map();
  // 画像を含む要素は、画像の読み込みが終わってから出す（空の枠が出て後から写真がパッと出るのを防ぐ）
  function whenLoaded(el, fn) {
    var imgs = (el.tagName === 'IMG' ? [el] : $$('img', el)).filter(function (i) { return !i.complete; });
    if (!imgs.length) return fn();
    imgs.forEach(function (i) { i.loading = 'eager'; });
    var done = false, go = function () { if (!done) { done = true; fn(); } };
    Promise.all(imgs.map(function (i) {
      return new Promise(function (r) { i.addEventListener('load', r, { once: true }); i.addEventListener('error', r, { once: true }); });
    })).then(go);
    setTimeout(go, 2500); // 遅い回線でも出し続けない
  }
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (!e.isIntersecting) return;
      io.unobserve(e.target);
      [e.target].concat(proxies.get(e.target) || []).forEach(function (el) {
        whenLoaded(el, function () { el.classList.add('is-in'); });
      });
    });
  }, { rootMargin: '0px 0px -12% 0px', threshold: 0 });
  // 画面に入る1.5画面ぶん手前から、遅延読み込みの画像を読み始める
  var preload = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (!e.isIntersecting) return;
      $$('img[loading="lazy"]', e.target).forEach(function (i) { i.loading = 'eager'; });
      preload.unobserve(e.target);
    });
  }, { rootMargin: '150% 0px' });
  function observeAll() {
    $$('[data-reveal], .m-chars').forEach(function (el) {
      var t = el;
      if (/^clip/.test(el.getAttribute('data-reveal') || '')) {
        t = el.parentElement;
        if (!proxies.has(t)) proxies.set(t, []);
        proxies.get(t).push(el);
      }
      io.observe(t);
      preload.observe(t);
    });
  }

  /* ---------- ヒーロー ---------- */
  function startHero() {
    var hero = $('.hero');
    if (!hero) return;
    requestAnimationFrame(function () { hero.classList.add('is-in'); });

    // “CLOSE UP”レンズ：マウスに追従、マウスが無いときはゆっくり漂う
    var fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    var target = null, lx = 0, ly = 0, t0 = performance.now();
    function drift(t, r) {
      var k = (t - t0) / 1000;
      if (r.width < 760) { // スマホ：コピーに重ならないよう右下の余白だけを漂う
        return {
          x: r.width * (0.72 + 0.1 * Math.sin(k * 0.45)),
          y: r.height * (0.87 + 0.03 * Math.sin(k * 0.7 + 1.2))
        };
      }
      return {
        x: r.width * (0.8 + 0.12 * Math.sin(k * 0.45)),
        y: r.height * (0.5 + 0.28 * Math.sin(k * 0.7 + 1.2))
      };
    }
    var r0 = hero.getBoundingClientRect();
    lx = r0.width * 0.8; ly = r0.height * (r0.width < 760 ? 0.87 : 0.5);
    (function loop(t) {
      var r = hero.getBoundingClientRect();
      if (r.bottom > 0 && r.top < window.innerHeight) {
        var g = target || drift(t, r);
        lx += (g.x - lx) * (target ? 0.14 : 0.05);
        ly += (g.y - ly) * (target ? 0.14 : 0.05);
        hero.style.setProperty('--lx', lx.toFixed(1) + 'px');
        hero.style.setProperty('--ly', ly.toFixed(1) + 'px');
      }
      requestAnimationFrame(loop);
    })(performance.now());

    if (fine) {
      hero.addEventListener('mousemove', function (e) {
        var r = hero.getBoundingClientRect();
        target = { x: e.clientX - r.left, y: e.clientY - r.top };
        hero.style.setProperty('--mx', ((e.clientX - r.left) / r.width - 0.5).toFixed(3));
        hero.style.setProperty('--my', ((e.clientY - r.top) / r.height - 0.5).toFixed(3));
      });
      hero.addEventListener('mouseleave', function () {
        target = null; t0 = performance.now() - 2000;
        hero.style.setProperty('--mx', 0); hero.style.setProperty('--my', 0);
        hero.classList.remove('is-zoom');
      });
      hero.addEventListener('mousedown', function () { hero.classList.add('is-zoom'); });
      window.addEventListener('mouseup', function () { hero.classList.remove('is-zoom'); });
    }
  }

  /* ---------- AICHI STORIES 背景：夕景の海の動画 ----------
     見えている間だけ再生。再生が始まってからふわっと出す（それまでは CSS の静止画） */
  (function sea() {
    var wrap = $('.hero + .about > .about-wrap');
    if (!wrap) return;
    var v = document.createElement('video');
    v.className = 'm-sea';
    v.setAttribute('aria-hidden', 'true');
    v.muted = true; v.loop = true; v.playsInline = true;
    v.setAttribute('muted', ''); v.setAttribute('playsinline', '');
    v.preload = 'none';
    v.poster = assetBase + 'img/aboutsea.jpg';
    v.src = assetBase + 'img/aboutsea.mp4';
    wrap.insertBefore(v, wrap.firstChild);
    v.addEventListener('playing', function () { v.classList.add('is-playing'); });
    new IntersectionObserver(function (es) {
      if (es[0].isIntersecting) { var p = v.play(); if (p && p.catch) p.catch(function () {}); }
      else v.pause();
    }, { rootMargin: '50% 0px' }).observe(wrap);
  })();

  /* ---------- VOICE 背景：縦書きの CLOSE UP AICHI が流れ続ける ----------
     左右対称：左は上へ、右は下へ、同じ速さ。止まらず常に流れる（スクロール中は少し速く） */
  (function voiceType() {
    var sec = $('#voice'), h1 = $('.voice-wrap__title h1', sec);
    if (!sec || !h1) return;
    var text = h1.textContent.trim();
    var box = document.createElement('div');
    box.className = 'm-vtype';
    box.setAttribute('aria-hidden', 'true');
    var cols = [['m-vtype__col', -1], ['m-vtype__col m-vtype__col--r', 1]].map(function (c) {
      var col = document.createElement('div'); col.className = c[0];
      var track = document.createElement('div'); track.className = 'm-vtype__track';
      col.appendChild(track); box.appendChild(col);
      return { track: track, dir: c[1], y: 0, unit: 0 };
    });
    sec.insertBefore(box, sec.firstChild);
    sec.classList.add('has-vtype');
    function fill() { // セクションの高さの2倍以上になるまで文字を足す
      cols.forEach(function (c) {
        c.track.innerHTML = '<span>' + text + '</span>';
        c.unit = c.track.firstChild.getBoundingClientRect().height;
        if (!c.unit) return; // 非表示の列（SP の右側）は高さ 0。割り算できないので何もしない
        var n = Math.max(2, Math.ceil(sec.offsetHeight / c.unit) + 2);
        c.track.innerHTML = new Array(n + 1).join('<span>' + text + '</span>');
      });
    }
    fill();
    var rt; window.addEventListener('resize', function () { clearTimeout(rt); rt = setTimeout(fill, 200); });
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(fill);
    var speed = 0, on = false;
    new IntersectionObserver(function (es) { on = es[0].isIntersecting; }).observe(sec);
    scrollFns.push(function (y, dy) { speed = Math.max(-60, Math.min(60, dy)); });
    (function loop() {
      if (on) {
        cols.forEach(function (c) {
          if (!c.unit) return;
          c.y += c.dir * (0.5 + Math.abs(speed) * 0.05);
          if (c.y <= -c.unit) c.y += c.unit;
          if (c.y >= 0) c.y -= c.unit;
          c.track.style.transform = 'translate3d(0,' + c.y.toFixed(1) + 'px,0)';
        });
        speed *= 0.92;
      }
      requestAnimationFrame(loop);
    })();
  })();

  /* ---------- パララックス ---------- */
  // 放送エリアの地図（.heart-wrap__right__img）は文字入りの図なので、拡大して端が切れないよう対象外
  var para = $$('.about-wrap__img img, .top-wrap__left img');
  if (para.length) {
    scrollFns.push(function () {
      var vh = window.innerHeight;
      para.forEach(function (img) {
        var r = img.parentElement.getBoundingClientRect();
        if (r.bottom < 0 || r.top > vh) return;
        var p = (r.top + r.height / 2 - vh / 2) / vh;
        img.style.translate = '0 ' + (p * -40).toFixed(1) + 'px';
        img.style.scale = '1.1';
      });
    });
  }

  /* ---------- ページ遷移 ---------- */
  var pt = document.createElement('div');
  pt.className = 'm-pt';
  pt.innerHTML = '<span>CLOSE UP AICHI</span>';
  document.body.appendChild(pt);
  if (doc.classList.contains('is-pt')) {
    pt.classList.add('is-cover');
    sessionStorage.removeItem('m-pt');
    requestAnimationFrame(function () {
      doc.classList.remove('is-pt');
      requestAnimationFrame(function () { pt.classList.remove('is-cover'); pt.classList.add('is-out'); });
    });
  }
  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a[href]');
    if (!a || e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0) return;
    if (a.target === '_blank' || a.hasAttribute('download')) return;
    var u = new URL(a.href, location.href);
    if (u.origin !== location.origin && u.protocol !== 'file:') return;
    if (u.pathname === location.pathname && u.hash) return; // 同一ページ内
    e.preventDefault();
    try { sessionStorage.setItem('m-pt', '1'); } catch (err) {}
    pt.classList.remove('is-out');
    void pt.offsetWidth;
    pt.classList.add('is-in');
    setTimeout(function () { location.href = a.href; }, 650);
  });
  window.addEventListener('pageshow', function (e) { // 戻るボタンで復帰したとき
    if (e.persisted) { pt.classList.remove('is-in', 'is-cover'); pt.classList.add('is-out'); }
  });

  /* ---------- スマホ（ホバーできない端末）：カードが画面の中央に来たら写真を切り替える ---------- */
  if (window.matchMedia('(hover: none)').matches && 'IntersectionObserver' in window) {
    var centerIo = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { e.target.classList.toggle('is-center', e.isIntersecting); });
    }, { rootMargin: '-50% 0px -50% 0px', threshold: 0 }); // 画面の真ん中の線にかかっている間
    $$('.card').forEach(function (c) {
      if (!c.classList.contains('is-soon') && c.querySelector('.card__imgwrap img.is-hover')) centerIo.observe(c);
    });
  }

  /* ---------- オープニング → 開始 ---------- */
  function begin() { observeAll(); startHero(); onScroll(); }
  if (isTop && doc.classList.contains('is-opening')) {
    var op = document.createElement('div');
    op.className = 'm-opening';
    op.innerHTML = '<div class="m-opening__panel m-opening__panel--top"></div><div class="m-opening__panel m-opening__panel--bottom"></div>' +
      '<div class="m-opening__body"><p class="m-opening__small">愛知の夢と希望を育む未来のカギ</p>' +
      '<p class="m-opening__name">CLOSE UP</p><p class="m-opening__word">' +
      'AICHI'.split('').map(function (c, i) { return '<span style="--ci:' + i + '">' + c + '</span>'; }).join('') +
      '</p><div class="m-opening__bar"><i></i></div></div>';
    document.body.appendChild(op);
    doc.classList.add('m-ready');
    requestAnimationFrame(function () { requestAnimationFrame(function () { op.classList.add('is-play'); }); });
    setTimeout(function () {
      try { sessionStorage.setItem('m-opened', '1'); } catch (err) {}
      op.classList.add('is-done');
      doc.classList.remove('is-opening');
      setTimeout(begin, 250);
      setTimeout(function () { op.remove(); }, 1200);
    }, 1900);
  } else {
    doc.classList.remove('is-opening'); // 念のため：トップ以外で黒い幕が残らないように
    begin();
  }
})();
