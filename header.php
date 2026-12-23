<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="CLOSE UP AICHI" />
  <meta property="og:title" content="CLOSE UP AICHI" />
  <meta property="og:description" content="地域に変革をもたらすプロフェッショナルたち——愛知から広がる無限の可能性。その最前線に迫るストーリー。" />
  <meta property="og:url" content="<?php echo esc_url( home_url( add_query_arg( null, null ) ) ); ?>" />
  <meta property="og:image" content="<?php echo esc_url( get_template_directory_uri() . '/img/og.png' ); ?>" />

  <link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/img/favicon.png' ); ?>" type="image/png">
  <link rel="apple-touch-icon" href="<?php echo esc_url( get_template_directory_uri() . '/img/apple-touch-icon.png' ); ?>">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Noto+Sans+JP:wght@100..900&display=swap" rel="stylesheet">

  <?php /* 描画前に html へ状態クラスを付ける（オープニング・ページ遷移のチラつき防止）。motion.js と対
     オープニング（is-opening＝黒い幕）はトップだけ。記事ページで付くと、幕を外す処理がなく真っ黒のままになる */ ?>
  <script>(function(d){d.classList.add('js-m');try{var r=matchMedia('(prefers-reduced-motion: reduce)').matches;if(<?php echo is_front_page() ? 'true' : 'false'; ?>&&!r&&!sessionStorage.getItem('m-opened'))d.classList.add('is-opening');if(!r&&sessionStorage.getItem('m-pt'))d.classList.add('is-pt');}catch(e){}})(document.documentElement);</script>

  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
$home = home_url('/');
$nav  = [
  ['01', 'TOP',            'トップ',             $home],
  ['02', 'STORIES',        'インタビュー',       $home . '#voice'],
  ['03', 'ABOUT HEART FM', 'ハートFMについて',   $home . '#heart'],
  ['04', 'CONTACT',        'お問い合わせ',       home_url('/contact/')],
  ['05', 'PRIVACY POLICY', 'プライバシーポリシー', home_url('/privacy/')],
];
$marquee = str_repeat("CLOSE UP AICHI ✦ DRIVING THE FUTURE WITH AICHI'S PASSION ✦ ", 4); // 4回分：広い画面でも途切れない
?>
<header class="header" id="header">
  <div class="header-wrap">
    <div class="header-wrap__left">
      <a href="<?php echo esc_url($home); ?>" class="header-wrap__left__logo">
        <p class="header-wrap__logo__small">愛知の夢と希望を育む未来のカギ</p>
        <p class="header-wrap__logo__big">CLOSE UP <span>AICHI</span></p>
      </a>
    </div>

    <div class="header-wrap__right">
      <a href="https://heartfm.jp/" class="header-wrap__right__heart">
        <img src="<?php echo esc_url( get_template_directory_uri() . '/img/logo.png' ); ?>" alt="" />
      </a>

      <button class="gnav-btn" type="button" aria-expanded="false" aria-controls="gnav" aria-label="メニューを開く">
        <span class="gnav-btn__lines"><i></i><i></i></span>
        <span class="gnav-btn__label"><span>MENU</span><span>CLOSE</span></span>
      </button>
      <nav class="gnav" id="gnav" aria-hidden="true">
        <div class="gnav__bg" aria-hidden="true"><span class="gnav__bg-num en">AICHI</span></div>
        <div class="gnav__inner">
          <p class="gnav__tag">愛知の夢と希望を育む未来のカギ</p>
          <ul class="gnav__list">
            <?php foreach ($nav as [$num, $en, $ja, $url]): ?>
              <li><a href="<?php echo esc_url($url); ?>"><span class="gnav__num"><?php echo esc_html($num); ?></span><span class="gnav__en en"><?php echo esc_html($en); ?></span><span class="gnav__ja"><?php echo esc_html($ja); ?></span></a></li>
            <?php endforeach; ?>
          </ul>
          <div class="gnav__foot">
            <a class="gnav__heart" href="https://heartfm.jp/" target="_blank" rel="noopener"><img src="<?php echo esc_url( get_template_directory_uri() . '/img/logo.png' ); ?>" alt="Heart FM 公式サイト"></a>
          </div>
        </div>
        <div class="gnav__marquee en" aria-hidden="true"><div><span><?php echo esc_html($marquee); ?></span><span><?php echo esc_html($marquee); ?></span></div></div>
      </nav>
    </div>
  </div>
</header>
