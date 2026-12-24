<?php
/**
 * CLOSE UP AICHI テーマ
 * - CSS/JS の読み込み（旧テーマCSS → hero → motion → theme の順で重ねる）
 * - トップのヒーロー・カード用のデータ取得
 */

if ( ! defined('THEME_VER') ) {
  define('THEME_VER', wp_get_environment_type()==='production' ? '1.0.0' : time());
}

/** ファイル更新時刻をバージョンに（キャッシュバスター） */
function theme_asset_ver($rel_path){
  $abs = get_stylesheet_directory() . $rel_path;
  return file_exists($abs) ? filemtime($abs) : THEME_VER;
}

/** ACF のフィールド定義（管理画面に同じフィールドがあればそちらを優先） */
require_once get_template_directory() . '/inc/acf-fields.php';
require_once get_template_directory() . '/inc/admin-reorder.php'; // 投稿 > 並び替え

/** ACF が無効でも画面が真っ白にならないように（値は空として扱う） */
if ( ! function_exists('get_field') ) {
  function get_field($selector, $post_id = false) { return null; }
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

/** 記事テンプレート（ファイル名の表記ゆれ2候補）を使っている投稿か */
function aichi_is_article(){
  $tpl = get_page_template_slug( get_queried_object_id() );
  return is_singular('post') && in_array($tpl, ['post-page-template.php', 'post-page-templat.php'], true);
}

/** プライバシーポリシーのページか（ページIDで厳密判定） */
function aichi_is_privacy(){
  $privacy_id = (int) get_option('wp_page_for_privacy_policy');
  return $privacy_id && is_page($privacy_id);
}

/** CSS/JS 読み込み */
add_action('wp_enqueue_scripts', function () {
  $uri = get_stylesheet_directory_uri();
  $css = function ($handle, $file, $deps) use ($uri) {
    wp_enqueue_style($handle, $uri . '/css/' . $file, $deps, theme_asset_ver('/css/' . $file));
  };

  /* プライバシーだけは privacy.css を一番先に（後の main / theme が上書きする前提で作られている） */
  if ( aichi_is_privacy() ) $css('page-privacy', 'privacy.css', []);

  /* 土台：reset → main（全ページ共通・ヘッダー） */
  $css('theme-reset', 'reset.css', []);
  $css('theme-main',  'main.css',  ['theme-reset']);
  $base = ['theme-main'];

  /* ページ別の旧テーマCSS */
  if ( is_front_page() || is_home() ) { $css('page-front', 'top.css', $base); $base[] = 'page-front'; }
  if ( aichi_is_article() )            { $css('page-post', 'person.css', $base); $base[] = 'page-post'; }
  if ( is_page('contact') )            { $css('page-contact', 'contact.css', $base); $base[] = 'page-contact'; }

  /* 新デザイン：hero（トップのみ）→ motion（動き・メニュー）→ theme（全体のトーン。最後に重ねる） */
  if ( is_front_page() || is_home() ) { $css('theme-hero', 'hero.css', $base); $base[] = 'theme-hero'; }
  $css('theme-motion', 'motion.css', $base);
  $css('theme-tone',   'theme.css',  array_merge($base, ['theme-motion']));

  /* 動き（依存なし・フッターで読み込み） */
  wp_enqueue_script('theme-motion', $uri . '/js/motion.js', [], theme_asset_ver('/js/motion.js'), true);
}, 20);

/**
 * WordPress 6.7 以降は遅延読み込みの画像に sizes="auto, …" を付ける。
 * Chrome はこの画像の大きさを中身と無関係に決める（contain: size）ため、
 * 高さを写真の比率まかせ（height:auto）にした新しい投稿で、写真の枠が 1500px の高さになり
 * 正方形の写真が枠の中央＝本文より下に出ていた。auto を付けないようにする。
 */
add_filter('wp_img_tag_add_auto_sizes', '__return_false');

/**
 * 新しい投稿か（写真を切り抜かずに比率のまま出す投稿）。
 * 既存の30件はこれまでの見た目のまま残すため、ID で分ける。
 * 698 は既存の記事より後に作った固定ページ「トップ」の ID。これより後に作った投稿＝新しい投稿。
 */
const AICHI_LEGACY_MAX_POST_ID = 698;
function aichi_is_new_style_post($post_id = null){
  $post_id = $post_id ?: get_the_ID();
  return (int) $post_id > AICHI_LEGACY_MAX_POST_ID;
}

/** プライバシーページ用の body クラス */
add_filter('body_class', function($classes){
  if ( aichi_is_privacy() ) $classes[] = 'is-privacy';
  if ( is_singular('post') && aichi_is_new_style_post(get_queried_object_id()) ) $classes[] = 'is-photo-natural'; // 写真を比率のまま
  return $classes;
});

/** 便利：絵文字無効・ジェネレータ隠し・SVG許可 */
add_action('init', function () {
  remove_action('wp_head','print_emoji_detection_script',7);
  remove_action('wp_print_styles','print_emoji_styles');
  add_filter('the_generator','__return_empty_string');
});
add_filter('upload_mimes', function($m){ $m['svg']='image/svg+xml'; return $m; });

add_filter('wpcf7_autop_or_not', '__return_false');

/* =========================================================
 * メンテナンス中の画面
 * 「設定 > 表示設定 > メンテナンス中にする」にチェックを入れると、
 * ログインしていない人には maintenance.php を出す（503＝一時停止として検索エンジンに伝わる）。
 * ログイン中の人は普段どおり見られる。管理画面・ログイン画面は影響なし。
 * ========================================================= */
function aichi_is_maintenance(){
  return (bool) get_option('aichi_maintenance');
}

add_action('admin_init', function () {
  register_setting('reading', 'aichi_maintenance', [
    'type'              => 'boolean',
    'sanitize_callback' => fn($v) => $v ? 1 : 0,
    'default'           => 0,
  ]);
  add_settings_field('aichi_maintenance', 'メンテナンス中にする', function () {
    printf(
      '<label><input type="checkbox" name="aichi_maintenance" value="1" %s> ログインしていない人にはメンテナンス中の画面を出す</label>
       <p class="description">ログイン中の人は普段どおりサイトを見られます。確認はログアウトするか、シークレットウィンドウで。キャッシュ系のプラグインを使っている場合は、切り替えたあとキャッシュを消してください。</p>',
      checked(aichi_is_maintenance(), true, false)
    );
  }, 'reading');
});

add_action('template_redirect', function () {
  if ( ! aichi_is_maintenance() || is_user_logged_in() ) return;
  status_header(503);
  header('Retry-After: 3600');
  nocache_headers();
  include get_template_directory() . '/maintenance.php';
  exit;
}, 0);

/**
 * 予約投稿があるあいだはトップをサーバーキャッシュ（Xserver など）に残さない。
 * 残すと公開日時を過ぎても COMING SOON のままのページが配られるうえ、
 * アクセスが PHP まで届かず WordPress の予約公開（WP-Cron）も遅れるため。
 */
add_action('template_redirect', function () {
  if ( ! is_front_page() ) return;
  $future = get_posts(['post_type' => 'post', 'post_status' => 'future', 'posts_per_page' => 1, 'fields' => 'ids']);
  if ($future) nocache_headers();
});

/**
 * 非公開・予約中・下書き・承認待ちの投稿の URL を開かれたら、トップへ一時転送（302）する。
 * 編集できる人（ログイン中）は WordPress の標準どおり記事を見られる。
 * 公開されたら普通に開けるようになるので、恒久転送（301）にはしない。キャッシュにも残さない。
 */
add_action('template_redirect', function () {
  if ( ! is_404() ) return;
  $post = null;
  if ($p = (int) get_query_var('p'))      $post = get_post($p);
  elseif ($name = get_query_var('name'))  $post = get_page_by_path($name, OBJECT, 'post');
  if ( ! $post || $post->post_type !== 'post' ) return;
  if ( ! in_array($post->post_status, ['private', 'future', 'draft', 'pending'], true) ) return;
  if ( current_user_can('edit_post', $post->ID) ) return;
  nocache_headers();
  wp_safe_redirect(home_url('/'), 302);
  exit;
}, 1);

/** メンテナンス中は管理バーに赤い印を出す（切り忘れ防止）。押すと設定画面へ */
add_action('admin_bar_menu', function ($bar) {
  if ( ! aichi_is_maintenance() || ! current_user_can('manage_options') ) return;
  $bar->add_node([
    'id'    => 'aichi-maintenance',
    'title' => '● メンテナンス中',
    'href'  => admin_url('options-reading.php'),
    'meta'  => ['title' => 'ログインしていない人にはメンテナンス画面が出ています'],
  ]);
}, 100);
add_action('wp_before_admin_bar_render', function () {
  if ( aichi_is_maintenance() ) echo '<style>#wpadminbar #wp-admin-bar-aichi-maintenance>.ab-item{background:#e6002d;color:#fff}</style>';
});

/* =========================================================
 * データ取得
 * ========================================================= */

/** ACF の画像（配列 / ID / URL）を URL にそろえる */
/** ACF の画像（配列・ID・URL のどれでも）→ 添付ファイル ID。分からなければ 0 */
function aichi_img_id_from_any($img){
  if (empty($img)) return 0;
  if (is_array($img) && !empty($img['ID'])) return (int) $img['ID'];
  if (is_numeric($img))                      return (int) $img;
  if (is_string($img))                       return (int) attachment_url_to_postid($img); // URL で返す設定でも縮小版を使えるように
  return 0;
}

/** ACF の画像 → 指定サイズの URL（元の大きな画像をそのまま読ませない） */
function aichi_img_url_from_any($img, $size = 'large'){
  if (empty($img)) return '';
  $id = aichi_img_id_from_any($img);
  if ($id && ($u = wp_get_attachment_image_url($id, $size))) return $u;
  return is_string($img) ? $img : '';
}

/** ACF の画像 → srcset（画面に合った大きさを選ばせる）。作れなければ空 */
function aichi_img_srcset_from_any($img, $size = 'medium_large'){
  $id = aichi_img_id_from_any($img);
  return $id ? (string) wp_get_attachment_image_srcset($id, $size) : '';
}

/**
 * ヒーローに流す企業ロゴ：公開中の投稿の ACF「logo」を logo_order の小さい順に
 * （logo_order が 0 のものは出さない。空のものは番号付きの後ろ・新しい順）
 */
function aichi_hero_logo_urls(){
  $items = [];
  $seen  = [];
  $q = new WP_Query([
    'post_type'           => 'post',
    'post_status'         => 'publish',
    'posts_per_page'      => -1,
    'fields'              => 'ids',
    'no_found_rows'       => true,
    'ignore_sticky_posts' => true,
  ]);
  foreach ($q->posts as $pid) {
    $raw = get_field('logo_order', $pid);  // 0 は出さない。空は番号付きの後ろに並べる
    if ($raw !== null && $raw !== '' && (int)$raw <= 0) continue;
    $order = ($raw === null || $raw === '') ? PHP_INT_MAX : (int)$raw;
    $img = get_field('logo', $pid);
    $url = aichi_img_url_from_any($img, 'medium');
    if (!$url) continue;
    $key = (is_array($img) && !empty($img['ID'])) ? 'id:'.(int)$img['ID'] : (is_numeric($img) ? 'id:'.(int)$img : 'url:'.$url);
    if (isset($seen[$key])) continue; // 同じ画像は1回だけ
    $seen[$key] = true;
    $items[] = ['url' => aichi_hero_logo_fix($url), 'order' => $order, 'i' => count($items)];
  }
  wp_reset_postdata();
  usort($items, fn($a, $b) => [$a['order'], $a['i']] <=> [$b['order'], $b['i']]);
  return array_column($items, 'url');
}

/**
 * 峰商店のロゴだけ元画像が黄色い正方形（名称未設定のデザイン-2）で、横長のロゴと並ぶと浮くため、
 * ロゴ部分を横長に切り出したテーマ同梱の画像に差し替える。
 * 管理画面で横長のロゴ画像に差し替えたら、この関数は不要。
 */
function aichi_hero_logo_fix($url){
  $file = rawurldecode(basename(parse_url($url, PHP_URL_PATH)));
  if (preg_match('/^名称未設定のデザイン-2(-\d+x\d+)?\.png$/u', $file)) {
    return get_template_directory_uri() . '/img/mine-shoten-wide.png';
  }
  return $url;
}

/**
 * トップのカードに並べる投稿 ID：公開中の投稿と予約投稿をすべて
 * （予約投稿は「COMING SOON」のカードになり、公開日時が来て WordPress が公開すると普通のカードになる）
 * 1. 固定ページ「トップ」の ACF「top_picks」に入れた投稿（その順番）
 * 2. 残りを sort_order の小さい順 → 新しい順（sort_order が空のものは後ろ）
 */
function aichi_top_post_ids(){
  $q = new WP_Query([
    'post_type'           => 'post',
    'post_status' => ['publish', 'future', 'private', 'draft'], // 非公開・下書き（仮）も枠を確保して COMING SOON にする
    'posts_per_page'      => -1,
    'fields'              => 'ids',
    'orderby'             => 'date',
    'order'               => 'DESC',
    'no_found_rows'       => true,
    'ignore_sticky_posts' => true,
  ]);
  $all = $q->posts;
  wp_reset_postdata();

  $rank = [];
  foreach ($all as $i => $id) {
    $o = get_field('sort_order', $id);
    $empty = ($o === null || $o === '');
    // 非公開・下書きで順番が空のものはトップに出さない（枠を取るのは順番を入れたものだけ）
    if ($empty && in_array(get_post_status($id), ['private', 'draft'], true)) { unset($all[$i]); continue; }
    $rank[$id] = [$empty ? PHP_INT_MAX : (int)$o, $i]; // 同じ順位なら新しい順
  }
  $all = array_values($all);
  usort($all, fn($a, $b) => $rank[$a] <=> $rank[$b]);

  $front  = (int) get_option('page_on_front') ?: (is_page() ? get_queried_object_id() : 0); // 表示設定でトップに指定した固定ページ
  $picked = $front ? (array) get_field('top_picks', $front) : [];
  $picked = array_map(fn($p) => is_object($p) ? (int)$p->ID : (int)$p, $picked);
  $picked = array_values(array_intersect($picked, $all)); // 下書き・非公開・削除済みは除く

  return array_values(array_unique(array_merge($picked, $all)));
}

/** 投稿 → カード表示用データ（最初＝logo_card、ホバー＝profile_image） */
function aichi_person_card($post_id){
  // カードの表示は 300px 前後なので、元の 1024px ではなく medium_large（768px）＋ srcset で軽くする
  // profile_image → アイキャッチ → ダミー
  $profile_raw = get_field('profile_image', $post_id);
  if (!$profile_raw && has_post_thumbnail($post_id)) $profile_raw = get_post_thumbnail_id($post_id);
  $profile_url = aichi_img_url_from_any($profile_raw, 'medium_large');
  $profile_set = aichi_img_srcset_from_any($profile_raw);
  if (!$profile_url) { $profile_url = get_template_directory_uri() . '/img/top.png'; $profile_set = ''; }

  $logo_raw = get_field('logo_card', $post_id);
  $logo_url = aichi_img_url_from_any($logo_raw, 'medium_large');
  $logo_set = $logo_url ? aichi_img_srcset_from_any($logo_raw) : '';
  $future   = get_post_status($post_id) === 'future'; // 予約投稿
  $hidden = in_array(get_post_status($post_id), ['future', 'private', 'draft'], true); // 予約・非公開・下書き（仮）

  // 予約投稿：ログインしていない人（編集できない人）には誰が出るか分からないように、
  // 名前・会社・写真・リンクを渡さない → COMING SOON のカード（押せない・矢印なし）
  // 非公開・下書き（仮）はログイン中でも COMING SOON。予約投稿だけはログイン中に中身が見える
  if (in_array(get_post_status($post_id), ['private', 'draft'], true) || ($hidden && ! current_user_can('edit_post', $post_id))) {
    return ['soon' => true, 'scheduled' => '', 'open' => false, 'img' => '', 'img_srcset' => '', 'img_hover' => '', 'hover_srcset' => '', 'en' => '', 'jp' => '', 'job' => '', 'link' => ''];
  }

  return [
    'soon'      => false,
    'scheduled' => $future ? get_the_date('Y.n.j H:i', $post_id) : '', // ログイン中に見える予約投稿＝公開日時の札を付ける
    'open'      => true,
    'img'         => $logo_url ?: $profile_url,   // まずロゴ、なければプロフィール
    'img_srcset'  => $logo_url ? $logo_set : $profile_set,
    'img_hover'   => $profile_url ?: $logo_url,   // まずプロフィール、なければロゴ
    'hover_srcset'=> $profile_set,
    // トップ用の欄が空なら記事側の欄で埋める（新しい投稿もそのままカードになる）
    'en'        => (string) (get_field('top_name_en', $post_id) ?: get_field('name_en', $post_id) ?: ''),
    'jp'        => (string) (get_field('name', $post_id) ?: get_the_title($post_id)),
    'job'       => (string) (get_field('top_company', $post_id) ?: get_field('company', $post_id) ?: ''),
    'link'      => get_permalink($post_id),
  ];
}

/** ACF の画像 → 縦横比「幅 / 高さ」（記事の写真を切り抜かずに出すため）。分からなければ空 */
function aichi_img_ratio_from_any($img){
  $id = aichi_img_id_from_any($img);
  if ($id) {
    $m = wp_get_attachment_metadata($id);
    if (!empty($m['width']) && !empty($m['height'])) return (int)$m['width'] . ' / ' . (int)$m['height'];
  }
  return '';
}

/** カード画像の srcset と sizes を出す（カードは PC で 300px 前後、スマホで画面の半分弱） */
function aichi_srcset_attr($srcset){
  if (!$srcset) return;
  echo ' srcset="' . esc_attr($srcset) . '" sizes="(max-width: 760px) 50vw, 320px"';
}

/** ブロックのギャラリー画像 URL（記事テンプレート用） */
function get_gallery_image_urls_from_post($post_id, $size='medium'){
  $post = get_post($post_id);
  if (!$post) return [];
  $ids = [];
  foreach (parse_blocks($post->post_content) as $b) {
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
