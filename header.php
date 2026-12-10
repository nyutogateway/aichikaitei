<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- OGP（必要に応じて固定→動的化も可） -->
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="CLOSE UP AICHI -30-" />
  <meta property="og:title" content="CLOSE UP AICHI 30" />
  <meta property="og:description" content="地域に変革をもたらすプロフェッショナルたち——愛知から広がる無限の可能性。その最前線に迫る30のストーリー。" />
  <meta property="og:url" content="<?php echo esc_url( home_url( add_query_arg( null, null ) ) ); ?>" />
  <meta property="og:image" content="<?php echo esc_url( get_template_directory_uri() . '/img/logo30.png' ); ?>" />

  <!-- Favicon -->
  <link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/img/logo30.png' ); ?>">

  <!-- Google Fonts（必要ならfunctions.phpでenqueue推奨） -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Hina+Mincho&family=Noto+Sans+JP:wght@100..900&family=PT+Sans:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- OGP（必要に応じて固定→動的化も可） -->
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="CLOSE UP AICHI -30-" />
  <meta property="og:title" content="CLOSE UP AICHI 30" />
  <meta property="og:description" content="地域に変革をもたらすプロフェッショナルたち——愛知から広がる無限の可能性。その最前線に迫る30のストーリー。" />
  <meta property="og:url" content="<?php echo esc_url( home_url( add_query_arg( null, null ) ) ); ?>" />
  <meta property="og:image" content="<?php echo esc_url( get_template_directory_uri() . '/img/logo30.png' ); ?>" />

  <!-- Favicon -->
  <link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/img/logo30.png' ); ?>">

  <!-- Google Fonts（必要ならfunctions.phpでenqueue推奨） -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Hina+Mincho&family=Noto+Sans+JP:wght@100..900&family=PT+Sans:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">

  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="header" id="header">
  <div class="header-wrap">
    <div class="header-wrap__left">
    <a  href="<?php echo esc_url( home_url('/') ); ?>" class="header-wrap__left__logo">
      <p class="header-wrap__logo__small">愛知の夢と希望を育む未来のカギ</p>
      <p class="header-wrap__logo__big">CLOSE UP AICHI <span>30</span></p>
    </a>
    </div>

    <div class="header-wrap__right">
    <a   href="https://heartfm.jp/" class="header-wrap__right__heart">
      <img src="<?php echo get_template_directory_uri(); ?>/img/logo.png" alt="" />
    </a>

      <input id="toggle" type="checkbox">
      <label for="toggle" class="hamburger">
        <div class="top-bun"></div>
        <div class="meat"></div>
        <div class="bottom-bun"></div>
      </label>

      <!-- ナビ：メニューを使う or 個別リンクにする -->
      <?php
      // 推奨：管理画面の「外観>メニュー」で 'global' を割り当て
      if ( has_nav_menu('global') ) {
        wp_nav_menu([
          'theme_location' => 'global',
          'container'      => 'nav',
          'container_class'=> 'header-wrap__nav',
          'menu_class'     => 'header-wrap__nav__list',
          'fallback_cb'    => false,
        ]);
      } else {
        // 暫定：固定リンク（必要ならスラッグを合わせてください）
        ?>
        <nav class="header-wrap__nav">
          <ul class="header-wrap__nav__list">
            <li class="header-wrap__nav__list__item"><a href="<?php echo esc_url( home_url('/') ); ?>">TOP</a></li>
            <li class="header-wrap__nav__list__item"><a href="<?php echo esc_url( home_url('/privacy/') ); ?>">プライバシーポリシー</a></li>
            <li class="header-wrap__nav__list__item"><a href="<?php echo esc_url( home_url('/contact/') ); ?>">問い合わせ</a></li>
          </ul>
        </nav>
        <?php
      }
      ?>
    </div>
  </div>
</header>

  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="header" id="header">
  <div class="header-wrap">
    <div class="header-wrap__left">
    <a  href="<?php echo esc_url( home_url('/') ); ?>" class="header-wrap__left__logo">
      <p class="header-wrap__logo__small">愛知の夢と希望を育む未来のカギ</p>
      <p class="header-wrap__logo__big">CLOSE UP AICHI <span>30</span></p>
    </a>
    </div>

    <div class="header-wrap__right">
    <a   href="https://heartfm.jp/" class="header-wrap__right__heart">
      <img src="<?php echo get_template_directory_uri(); ?>/img/logo.png" alt="" />
    </a>

      <input id="toggle" type="checkbox">
      <label for="toggle" class="hamburger">
        <div class="top-bun"></div>
        <div class="meat"></div>
        <div class="bottom-bun"></div>
      </label>

      <!-- ナビ：メニューを使う or 個別リンクにする -->
      <?php
      // 推奨：管理画面の「外観>メニュー」で 'global' を割り当て
      if ( has_nav_menu('global') ) {
        wp_nav_menu([
          'theme_location' => 'global',
          'container'      => 'nav',
          'container_class'=> 'header-wrap__nav',
          'menu_class'     => 'header-wrap__nav__list',
          'fallback_cb'    => false,
        ]);
      } else {
        // 暫定：固定リンク（必要ならスラッグを合わせてください）
        ?>
        <nav class="header-wrap__nav">
          <ul class="header-wrap__nav__list">
            <li class="header-wrap__nav__list__item"><a href="<?php echo esc_url( home_url('/') ); ?>">TOP</a></li>
            <li class="header-wrap__nav__list__item"><a href="<?php echo esc_url( home_url('/privacy/') ); ?>">プライバシーポリシー</a></li>
            <li class="header-wrap__nav__list__item"><a href="<?php echo esc_url( home_url('/contact/') ); ?>">問い合わせ</a></li>
          </ul>
        </nav>
        <?php
      }
      ?>
    </div>
  </div>
</header>
