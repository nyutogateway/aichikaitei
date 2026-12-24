<?php
/**
 * ACF フィールド定義（テンプレートが使うフィールドをテーマ側で持っておく）
 *
 * - 本番のように管理画面で同じフィールドが作成済みなら、そちらを優先して何もしない
 *   （フィールド名で存在を確認。二重表示や値の取り違えを防ぐ）
 * - 新しい環境（ステージング・作り直し）では、ACF を入れるだけで同じ入力欄が出る
 * - 値はフィールド名で保存されるので、本番から投稿を移しても同じ名前でそのまま読める
 */

add_action('acf/init', function () {
  if ( ! function_exists('acf_add_local_field_group') ) return;

  /** グループ内の最初のフィールドが既に（管理画面側で）存在すれば、そのグループは登録しない */
  $register = function (array $group) {
    $first = $group['fields'][0]['name'] ?? '';
    if ( $first && function_exists('acf_get_field') && acf_get_field($first) ) return;
    acf_add_local_field_group($group);
  };

  $image = function ($key, $name, $label, $extra = []) {
    return array_merge(['key' => $key, 'name' => $name, 'label' => $label, 'type' => 'image', 'return_format' => 'array', 'preview_size' => 'medium'], $extra);
  };

  /* ---------- 投稿：トップページでの見え方 ---------- */
  $register([
    'key'      => 'group_cua_top_card',
    'title'    => 'トップページでの表示',
    'position' => 'side',
    'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'post']]],
    'fields'   => [
      ['key' => 'field_cua_top_name_en', 'name' => 'top_name_en', 'label' => 'カードのローマ字名', 'type' => 'textarea', 'rows' => 2, 'new_lines' => '',
       'instructions' => '改行した位置で行が分かれます（例：BAN↵TAISUKE）。空なら記事の「氏名（英）」を使います'],
      ['key' => 'field_cua_top_company', 'name' => 'top_company', 'label' => 'カードの会社名', 'type' => 'text',
       'instructions' => '空なら記事の「企業名」を使います'],
      $image('field_cua_logo_card', 'logo_card', 'カードの画像（ロゴ）', ['instructions' => 'カードに最初に出る画像。ホバーで「プロフィール画像」に切り替わります']),
      ['key' => 'field_cua_sort_order', 'name' => 'sort_order', 'label' => 'カードの並び順', 'type' => 'number',
       'instructions' => '小さい順に並びます。空なら新しい投稿から順に後ろへ'],
      $image('field_cua_logo', 'logo', 'ヒーローに流すロゴ', ['instructions' => '横長のロゴ推奨（白い角丸の上に載ります）']),
      ['key' => 'field_cua_logo_order', 'name' => 'logo_order', 'label' => 'ロゴの並び順', 'type' => 'number',
       'instructions' => '小さい順に流れます。0 でヒーローに出さない。空なら後ろに並びます'],
    ],
  ]);

  /* ---------- 投稿：記事ページ（投稿ページテンプレート） ---------- */
  $article = [
    ['key' => 'field_cua_name', 'name' => 'name', 'label' => '氏名', 'type' => 'text'],
    ['key' => 'field_cua_name_en', 'name' => 'name_en', 'label' => '氏名（英）', 'type' => 'text'],
    ['key' => 'field_cua_company', 'name' => 'company', 'label' => '企業名', 'type' => 'text'],
    ['key' => 'field_cua_url', 'name' => 'url', 'label' => '企業サイトの URL', 'type' => 'url'],
    $image('field_cua_profile_image', 'profile_image', 'プロフィール画像', ['instructions' => '記事トップの写真。トップページのカードのホバー画像にもなります']),
    ['key' => 'field_cua_article_title', 'name' => 'article_title', 'label' => '記事トップのキャッチコピー', 'type' => 'textarea', 'rows' => 3, 'new_lines' => ''],
    ['key' => 'field_cua_article_title2', 'name' => 'article_title2', 'label' => 'キャッチコピー2行目（未使用）', 'type' => 'text'],
    ['key' => 'field_cua_profile_text', 'name' => 'profile_text', 'label' => 'プロフィール文', 'type' => 'wysiwyg', 'media_upload' => 0],
  ];
  foreach ([1, 2, 3, 4] as $n) {
    $article[] = ['key' => "field_cua_article_head$n", 'name' => "article_head$n", 'label' => "見出し$n", 'type' => 'text'];
    $article[] = ['key' => "field_cua_article_txt$n", 'name' => "article_txt$n", 'label' => "本文$n", 'type' => 'wysiwyg', 'media_upload' => 0];
    if ($n === 1) $article[] = $image('field_cua_article_img1', 'article_img1', '写真（本文1の後・横長）', ['instructions' => '1枚目は記事冒頭の背景にも使われます']);
    if ($n === 2) { $article[] = $image('field_cua_article_img_right', 'article_img_right', '本文2の横の写真'); $article[] = $image('field_cua_article_img2', 'article_img2', '写真（本文2の後・横長）'); }
    if ($n === 3) { $article[] = $image('field_cua_article_img_left', 'article_img_left', '本文3の横の写真'); $article[] = $image('field_cua_article_img3', 'article_img3', '写真（本文3の後・横長）'); }
  }
  $article[] = ['key' => 'field_cua_video_file', 'name' => 'video_file', 'label' => '動画（mp4・任意）', 'type' => 'file', 'return_format' => 'array', 'mime_types' => 'mp4'];
  $article[] = $image('field_cua_video_poster', 'video_poster', '動画のポスター画像（任意）');
  $register([
    'key'      => 'group_cua_article',
    'title'    => '記事ページ',
    'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'post']]],
    'fields'   => $article,
  ]);

  /* ---------- 固定ページ：トップ ---------- */
  $register([
    'key'      => 'group_cua_top_page',
    'title'    => 'トップページ',
    'location' => [[['param' => 'page_type', 'operator' => '==', 'value' => 'front_page']],
                   [['param' => 'page_template', 'operator' => '==', 'value' => 'index.php']]],
    'fields'   => [
      ['key' => 'field_cua_top_picks', 'name' => 'top_picks', 'label' => '先頭に出す投稿', 'type' => 'relationship',
       'post_type' => ['post'], 'return_format' => 'id', 'filters' => ['search'],
       'instructions' => 'ここに入れた投稿を、この順番でカードの先頭に並べます。入れていない投稿もその後ろにすべて出ます'],
    ],
  ]);

  /* ---------- 固定ページ：プライバシーポリシー ---------- */
  $policy = [
    ['key' => 'field_cua_intro', 'name' => 'intro', 'label' => '前文', 'type' => 'textarea', 'rows' => 4],
  ];
  if ( function_exists('acf_get_field_type') && acf_get_field_type('repeater') ) { // 繰り返しフィールドは ACF PRO のみ
    $policy[] = ['key' => 'field_cua_sections', 'name' => 'sections', 'label' => '項目', 'type' => 'repeater', 'layout' => 'block', 'button_label' => '項目を追加',
      'sub_fields' => [
        ['key' => 'field_cua_sections_heading', 'name' => 'heading', 'label' => '見出し', 'type' => 'text'],
        ['key' => 'field_cua_sections_body', 'name' => 'body', 'label' => '本文', 'type' => 'textarea', 'rows' => 4],
      ]];
  }
  $policy[] = ['key' => 'field_cua_contact_link', 'name' => 'contact_link', 'label' => 'お問い合わせリンク先', 'type' => 'url'];
  $policy[] = ['key' => 'field_cua_contact_label', 'name' => 'contact_label', 'label' => 'お問い合わせリンクの文言', 'type' => 'text'];
  $register([
    'key'      => 'group_cua_policy',
    'title'    => 'プライバシーポリシー',
    'location' => [[['param' => 'page_template', 'operator' => '==', 'value' => 'policy.php']]],
    'fields'   => $policy,
  ]);
});
