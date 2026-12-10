<!DOCTYPE html>
<html lang="en">

<head>
    <title>THE YAMANASHI INTERVIEW</title>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script>
        // 次ページ側：描画前に本文を隠す（ふわっの準備）
        if (sessionStorage.getItem("PAGE_WIPE_NEXT") === "1") {
            document.documentElement.classList.add("is-entering");
        }
    </script>
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Zen+Maru+Gothic&display=swap"
        rel="stylesheet" />
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <div id="pageWipe" aria-hidden="true"></div>
    <main>
        <header class="header" id="header">
            <div class="header-wrap">
                <nav class="header-wrap__nav">
                    <div class="header-wrap__nav__logo">
                        <a href="<?php echo esc_url(home_url('/')); ?>">
                            <img src="<?php echo get_template_directory_uri(); ?>/img/logo.svg" alt="THE YAMANASHI INTERVIEW" />
                        </a>
                    </div>
                    <div class="header-wrap__nav__right">
                        <ul class="header-wrap__nav__right__menu">
                            <li class="header-wrap__nav__right__menu__item">
                                <a href="<?php echo esc_url(home_url('/policy/')); ?>" class="header-wrap__nav__right__menu__item__link">
                                    policy
                                </a>
                            </li>
                            <li class="header-wrap__nav__right__menu__item">
                                <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="header-wrap__nav__right__menu__item__link">
                                    contact
                                </a>
                            </li>
                        </ul>
                        <div class="header-wrap__nav__right__fmlogo">
                            <a
                                href="https://www.fm-kofu.co.jp/"
                                target="_blank"
                                rel="noopener noreferrer">
                                <img src="<?php echo get_template_directory_uri(); ?>/img/footerlogo.svg" alt="FM.甲府" />
                                <span class="fmlogo-deco"></span>
                            </a>
                        </div>
                    </div>
                </nav>
            </div>
            <div class="menu-wrapper">
                <input type="checkbox" id="menu-toggle" class="menu-toggle" />

                <label class="menu-icon" for="menu-toggle" aria-label="menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </label>

                <label class="overlay" for="menu-toggle" aria-hidden="true"></label>

                <nav class="menu">
                    <ul>
                        <li><a href="https://the-yamanashi-interview.com/">TOP</a></li>
                        <li><a href="<?php echo esc_url(home_url('/#voice')); ?>">VOICE</a></li>
                        <li><a href="<?php echo esc_url(home_url('/#about')); ?>">ABOUT</a></li>
                        <li><a href="https://the-yamanashi-interview.com/policy/">POLICY</a></li>
                        <li><a href="https://the-yamanashi-interview.com/contact/">CONTACT</a></li>
                    </ul>
                </nav>
            </div>
            <div class="menu-wrapper">
                <input type="checkbox" id="menu-toggle" class="menu-toggle" />

                <label class="menu-icon" for="menu-toggle" aria-label="menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </label>

                <label class="overlay" for="menu-toggle" aria-hidden="true"></label>

                <nav class="menu">
                    <ul>
                        <li><a href="https://the-yamanashi-interview.com/">TOP</a></li>
                        <li><a href="<?php echo esc_url(home_url('/#voice')); ?>">VOICE</a></li>
                        <li><a href="<?php echo esc_url(home_url('/#about')); ?>">ABOUT</a></li>
                        <li><a href="https://the-yamanashi-interview.com/policy/">POLICY</a></li>
                        <li><a href="https://the-yamanashi-interview.com/contact/">CONTACT</a></li>
                    </ul>
                </nav>
            </div>
        </header>