<?php
/**
 * メンテナンス中の画面（functions.php の「メンテナンス中の画面」から読み込む）
 * 他の CSS・JS に頼らず、このファイルだけで完結させる。
 */
$theme = get_template_directory_uri();
?><!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex">
  <title>メンテナンス中 | CLOSE UP AICHI</title>
  <link rel="icon" href="<?php echo esc_url( $theme . '/img/favicon.png' ); ?>" type="image/png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Noto+Sans+JP:wght@400;700&display=swap" rel="stylesheet">
  <style>
    :root { --night:#101012; --red:#e6002d; --paper:#f3f2ef; }
    * { box-sizing:border-box; margin:0; padding:0; }
    html, body { height:100%; }
    body {
      min-height:100svh; display:grid; grid-template-rows:auto 1fr auto;
      background:var(--night); color:var(--paper);
      font-family:"Noto Sans JP", sans-serif; -webkit-font-smoothing:antialiased;
      overflow:hidden;
    }
    /* ざらっとした質感（サイト共通の --grain と同じ） */
    body::before {
      content:""; position:fixed; inset:0; pointer-events:none; opacity:.35;
      background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='2' stitchTiles='stitch'/%3E%3CfeColorMatrix values='0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 .5 0'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    }
    .en { font-family:"Bebas Neue", sans-serif; letter-spacing:.04em; }

    .head, .foot { display:flex; align-items:center; justify-content:space-between; gap:24px; padding:28px clamp(20px,5vw,56px); }
    .logo { color:inherit; text-decoration:none; line-height:1; }
    .logo small { display:block; font-size:10px; letter-spacing:.12em; opacity:.6; margin-bottom:6px; }
    .logo b { font-weight:400; font-size:26px; }
    .logo b span { color:var(--red); }
    .heart img { display:block; height:28px; width:auto; }

    /* 主役：消えたオンエアランプ。ときどき赤くまたたく */
    .main { display:grid; place-content:center; justify-items:center; text-align:center; padding:0 20px; }
    .lamp {
      font-size:clamp(88px,19vw,240px); line-height:.9; padding:.12em .28em .06em;
      border:2px solid rgba(243,242,239,.14); border-radius:.14em;
      color:rgba(243,242,239,.1);
      animation:flicker 7s steps(1) infinite;
    }
    @keyframes flicker {
      0%, 100% { color:rgba(243,242,239,.1); border-color:rgba(243,242,239,.14); text-shadow:none; }
      62%      { color:var(--red); border-color:var(--red); text-shadow:0 0 .25em rgba(230,0,45,.55); }
      63%      { color:rgba(243,242,239,.1); border-color:rgba(243,242,239,.14); text-shadow:none; }
      66%      { color:var(--red); border-color:var(--red); text-shadow:0 0 .25em rgba(230,0,45,.55); }
      70%      { color:rgba(243,242,239,.1); border-color:rgba(243,242,239,.14); text-shadow:none; }
    }
    .msg { margin-top:clamp(36px,5vw,56px); }
    .msg h1 { font-size:clamp(20px,2.6vw,28px); font-weight:700; letter-spacing:.08em; }
    .msg p { margin-top:14px; font-size:14px; line-height:2; opacity:.7; }

    .foot { font-size:11px; opacity:.5; justify-content:center; }

    @media (max-width:560px) {
      .logo b { font-size:22px; }
      .heart img { height:22px; }
    }
    @media (prefers-reduced-motion: reduce) { .lamp { animation:none; } }
  </style>
</head>
<body>
  <header class="head">
    <a class="logo" href="<?php echo esc_url( home_url('/') ); ?>">
      <small>愛知の夢と希望を育む未来のカギ</small>
      <b class="en">CLOSE UP <span>AICHI</span></b>
    </a>
    <a class="heart" href="https://heartfm.jp/" target="_blank" rel="noopener"><img src="<?php echo esc_url( $theme . '/img/logo.png' ); ?>" alt="Heart FM 公式サイト"></a>
  </header>

  <main class="main">
    <p class="lamp en" aria-hidden="true">ON AIR</p>
    <div class="msg">
      <h1>ただいまメンテナンス中です</h1>
      <p>しばらくしてから、もう一度お越しください。</p>
    </div>
  </main>

  <footer class="foot">Copyright © Heart FM. All Rights Reserved.</footer>
</body>
</html>
