<?php
/**
 * enqueue: /css と /js を自動＆ページ別で読み込み
 * + テーマの基本サポート
 * + プライバシーポリシーはページIDで厳密判定（bodyに is-privacy 付与）
 */

if ( ! defined('THEME_VER') ) {
  define('THEME_VER', wp_get_environment_type()==='production' ? '1.0.0' : time());
}

/** ファイル更新時刻をバージョンに（キャッシュバスター） */
function theme_asset_ver($rel_path){
  $abs = get_stylesheet_directory() . $rel_path;
  return file_exists($abs) ? filemtime($abs) : THEME_VER;
}

/** テーマ機能 */
add_action('after_setup_theme', function () {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('html5', ['search-form','comment-form','comment-list','gallery','caption','style','script']);
  register_nav_menus([
    'global' => 'グローバルナビ',
    'footer' => 'フッターナビ',
  ]);
});

/** ウィジェット */
add_action('widgets_init', function () {
  register_sidebar([
    'name'          => 'サイドバー',
    'id'            => 'sidebar-1',
    'before_widget' => '<section id="%1$s" class="widget %2$s">',
    'after_widget'  => '</section>',
    'before_title'  => '<h3 class="widget__title">',
    'after_title'   => '</h3>',
  ]);
});

/** CSS/JS 読み込み（ここを1つのフックに統一） */
add_action('wp_enqueue_scripts', function () {
  $uri = get_stylesheet_directory_uri();
  $dir = get_stylesheet_directory();

  /* --- CSS: reset → main → style.css --- */
  if ( file_exists($dir.'/css/reset.css') ) {
    wp_enqueue_style('theme-reset', $uri.'/css/reset.css', [], theme_asset_ver('/css/reset.css'));
  }
  if ( file_exists($dir.'/css/main.css') ) {
    wp_enqueue_style('theme-main', $uri.'/css/main.css', ['theme-reset'], theme_asset_ver('/css/main.css'));
  }
  if ( file_exists($dir.'/style.css') ) {
    wp_enqueue_style('theme-style', get_stylesheet_uri(), ['theme-main'], theme_asset_ver('/style.css'));
  }

  /* --- ページ別CSS（TOP / 固定ページスラッグ）--- */
  if ( is_front_page() || is_home() ) {
    if ( file_exists($dir.'/css/top.css') ) {
      wp_enqueue_style('page-front', $uri.'/css/top.css', ['theme-style'], theme_asset_ver('/css/top.css'));
    }
  }
  if ( is_page() ) {
    $slug = get_post_field('post_name', get_queried_object_id());
    if ( $slug === 'contact' && file_exists($dir.'/css/contact.css') ) {
      wp_enqueue_style('page-contact', $uri.'/css/contact.css', ['theme-style'], theme_asset_ver('/css/contact.css'));
    }
    if ( $slug === 'person' && file_exists($dir.'/css/person.css') ) {
      wp_enqueue_style('page-person', $uri.'/css/person.css', ['theme-style'], theme_asset_ver('/css/person.css'));
    }
  }

  /* --- 投稿テンプレ用CSS（Template Post Type: post）--- */
  // 現在の投稿/固定ページに紐づくテンプレファイル名（例: 'post-page-template.php'）
  $current_tpl = get_page_template_slug( get_queried_object_id() );

  // あなたの投稿テンプレ名に合わせて判定（typo対策で2候補）
  $is_post_custom_tpl = in_array($current_tpl, [
    'post-page-template.php',
    'post-page-templat.php', // もしこのファイル名で運用中なら拾う
  ], true);

  if ( is_singular('post') && $is_post_custom_tpl ) {
    // テンプレ専用CSS（/css/post-template.css）を読み込む
    if ( file_exists($dir.'/css/person.css') ) {
      wp_enqueue_style('post-template', $uri.'/css/person.css', ['theme-style'], theme_asset_ver('/css/person.css'));
    }
  }

  // もし「投稿すべて」で共通CSSを当てたいなら、上の if とは別にこちらを使う
  /*
  if ( is_singular('post') && file_exists($dir.'/css/single.css') ) {
    wp_enqueue_style('single-post', $uri.'/css/single.css', ['theme-style'], theme_asset_ver('/css/single.css'));
  }
  */

  /* --- プライバシーポリシー（ページIDで厳密判定） --- */
  $privacy_id = (int) get_option('wp_page_for_privacy_policy');
  if ( $privacy_id && is_page($privacy_id) && file_exists($dir.'/css/privacy.css') ) {
    wp_enqueue_style('page-privacy', $uri.'/css/privacy.css', ['theme-style'], theme_asset_ver('/css/privacy.css'));
  }

  /* --- JS --- */
  // jQuery（WP同梱）
  wp_enqueue_script('jquery');

  // Slick（CDN） → 必要ならローカルに差し替えOK
  wp_enqueue_style(
    'slick-css',
    'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css',
    [],
    '1.8.1'
  );
  wp_enqueue_script(
    'slick-js',
    'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js',
    ['jquery'],
    '1.8.1',
    true
  );

  // top.js（Slickの後に実行）
  if ( file_exists($dir.'/js/top.js') ) {
    wp_enqueue_script('theme-top', $uri.'/js/top.js', ['jquery','slick-js'], theme_asset_ver('/js/top.js'), true);
    wp_localize_script('theme-top', 'THEME_VARS', [
      'siteUrl'  => home_url('/'),
      'ajaxUrl'  => admin_url('admin-ajax.php'),
      'themeUri' => $uri,
      'env'      => wp_get_environment_type(),
    ]);
  }
}, 20);

/** プライバシーページ用の body クラス */
add_filter('body_class', function($classes){
  $privacy_id = (int) get_option('wp_page_for_privacy_policy');
  if ( $privacy_id && is_page($privacy_id) ) $classes[] = 'is-privacy';
  return $classes;
});

/** 便利：絵文字無効・ジェネレータ隠し・SVG許可 */
add_action('init', function () {
  remove_action('wp_head','print_emoji_detection_script',7);
  remove_action('wp_print_styles','print_emoji_styles');
  add_filter('the_generator','__return_empty_string');
});
add_filter('upload_mimes', function($m){ $m['svg']='image/svg+xml'; return $m; });

add_action('wp_enqueue_scripts', function () {
  $uri = get_stylesheet_directory_uri();
  $dir = get_stylesheet_directory();
  if ( file_exists($dir.'/css/privacy.css') ) {
    wp_enqueue_style('debug-privacy', $uri.'/css/privacy.css', [], theme_asset_ver('/css/privacy.css'));
  }
}, 999);
function get_gallery_image_urls_from_post($post_id, $size='medium'){
  $post = get_post($post_id);
  if (!$post) return [];
  $blocks = parse_blocks($post->post_content);
  $ids = [];
  foreach ($blocks as $b) {
    if ($b['blockName'] === 'core/gallery' && !empty($b['attrs']['ids'])) {
      $ids = $b['attrs']['ids']; // ブロック上の並び順がそのまま入る
      break;
    }
  }
  $urls = [];
  foreach ($ids as $id) {
    $u = wp_get_attachment_image_url((int)$id, $size);
    if ($u) $urls[] = $u;
  }
  return array_values(array_unique($urls));
}

add_filter('wpcf7_autop_or_not', '__return_false');