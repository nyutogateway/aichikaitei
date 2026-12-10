// /js/top.js
(function ($) {
  // 画像の読み込み（<img>が0でもresolve）
  function waitImages($root) {
    var $imgs = $root.find('img');
    if ($imgs.length === 0) return Promise.resolve();
    return Promise.all($imgs.map(function (_, img) {
      return new Promise(function (res) {
        if (img.complete) return res();
        $(img).one('load error', res);
      });
    }).get());
  }

  // スライドが少ない時に複製して幅を稼ぐ
  function padSlides($wrap) {
    var vw = window.innerWidth || document.documentElement.clientWidth;
    var total = 0;
    $wrap.children().each(function () {
      total += this.getBoundingClientRect().width || $(this).outerWidth(true);
    });
    // 画面幅の1.5倍未満なら、子要素を複製（2回まで）
    var loop = 0;
    while (total < vw * 1.5 && loop < 2) {
      $wrap.children().clone(true).appendTo($wrap);
      loop++;
      $wrap.children().each(function (_, el) {
        total += el.getBoundingClientRect().width || $(el).outerWidth(true);
      });
    }
  }

  // slick 初期化
  function initSlick($wrap) {
    if (!$wrap.length) return;

    // 既に初期化済みなら何もしない
    if ($wrap.hasClass('slick-initialized')) return;

    // スライド0→何もしない / 1枚→スライド化しない
    var $slides = $wrap.children();
    if ($slides.length === 0) return;
    if ($slides.length === 1) {
      // 1枚でも“横流れ”っぽく見せたいなら、ここでcloneして2〜3枚に増やす
      $wrap.append($slides.eq(0).clone(true)).append($slides.eq(0).clone(true));
    }

    padSlides($wrap);

    $wrap.slick({
      infinite: true,
      autoplay: true,
      autoplaySpeed: 0,
      speed: 12000,
      cssEase: 'linear',
      variableWidth: true,
      slidesToScroll: 1,
      arrows: false,
      swipe: false,
      pauseOnHover: false,
      pauseOnFocus: false,
      touchMove: false,
      responsive: [
        { breakpoint: 1024, settings: { speed: 10000 } },
        { breakpoint: 640,  settings: { speed:  9000 } }
      ]
    });
  }

  // 初回：画像読み込みが安定してから
  $(window).on('load', function () {
    var $wrap = $('.slider-wrap');
    if (!$wrap.length) {
      console.warn('[slick] .slider-wrap が見つかりません');
      return;
    }
    if (typeof $.fn.slick !== 'function') {
      console.error('[slick] slick が読み込まれていません');
      return;
    }

    waitImages($wrap).then(function () {
      initSlick($wrap);
    });
  });
  // /js/top.js の末尾あたりに追記
(function ($) {
  // 既存のコード...（initSlick など）

  // --- 追加: デバウンス関数 ---
  function debounce(fn, wait){ let t; return function(){ clearTimeout(t); t=setTimeout(()=>fn.apply(this, arguments), wait); }; }

  // --- 追加: リサイズ/向き変更で再配置＆再開 ---
  var handleResize = debounce(function () {
    var $wrap = $('.slider-wrap.slick-initialized');
    if (!$wrap.length) return;

    // variableWidth でスライド幅がCSS依存の場合、setPositionで幅を再計算
    $wrap.slick('setPosition');

    // 念のため、再開（止まっていた場合の保険）
    $wrap.slick('slickPlay');
  }, 150);

  $(window).on('resize orientationchange', handleResize);

  // --- 追加: タブ復帰で再開（ブラウザによって停止することがあるため） ---
  document.addEventListener('visibilitychange', function(){
    if (document.visibilityState === 'visible') {
      var $wrap = $('.slider-wrap.slick-initialized');
      if ($wrap.length) {
        $wrap.slick('setPosition');
        $wrap.slick('slickPlay');
      }
    }
  });

})(jQuery);


})(jQuery);


jQuery(function($) {
  if ($('.sound').length > 0) {
    $(document).on('click', '.sound', function() {
      const $sound = $(this);
      const $icon = $sound.find('.sound-icon');
      const $video = $('#bg-video');

      if ($sound.hasClass('active')) {
        $video.prop('muted', true);
        $sound.removeClass('active').addClass('sound-mute');
        $icon.removeClass('fa-volume-up').addClass('fa-volume-off');
      } else {
        $video.prop('muted', false);
        $sound.addClass('active').removeClass('sound-mute');
        $icon.removeClass('fa-volume-off').addClass('fa-volume-up');
      }
    });
  }
});
