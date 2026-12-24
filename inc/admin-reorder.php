<?php
/**
 * 管理画面「投稿 > 並び替え」
 * トップのカードの並びを、ドラッグで並べ替えてその場で保存する。
 * 保存すると各投稿の「並び順（sort_order）」に 1, 2, 3… を入れ、
 * 固定ページ「トップ」の「先頭に出す投稿（top_picks）」は空にする（この画面の並びをそのまま使うため）。
 * 並び順が空の新しい投稿は一番下に入る。
 */
if ( ! defined('ABSPATH') ) exit;

const AICHI_REORDER_SLUG = 'aichi-reorder';

add_action('admin_menu', function () {
  add_submenu_page('edit.php', 'トップの並び替え', '並び替え', 'edit_others_posts', AICHI_REORDER_SLUG, 'aichi_reorder_page');
});

add_action('admin_enqueue_scripts', function ($hook) {
  if ($hook !== 'posts_page_' . AICHI_REORDER_SLUG) return;
  wp_enqueue_script('jquery-ui-sortable');
});

function aichi_reorder_page(){
  $ids = aichi_top_post_ids();
  ?>
  <div class="wrap aichi-reorder">
    <h1>トップの並び替え</h1>
    <p class="aichi-reorder__lead">
      カードをドラッグして並べ替えると、その場で保存されます。<br>
      トップページの <b>GROUP 1〜</b> は、この並び順の <b>5人ずつ</b> で自動的に区切られます。<br>
      「予約」は公開日時まで COMING SOON のカードになる投稿です。新しく追加した投稿は一番下に入ります。
    </p>
    <p class="aichi-reorder__status" aria-live="polite"></p>

    <?php if (!$ids): ?>
      <p>公開中・予約中の投稿がありません。</p>
    <?php else: ?>
      <ol class="aichi-reorder__list">
        <?php foreach ($ids as $i => $id):
          $c    = aichi_person_card($id);
          $soon = get_post_status($id) === 'future';
          $logo = aichi_img_url_from_any(get_field('logo', $id), 'medium') ?: $c['img']; // 横長の企業ロゴ、なければカード画像
        ?>
          <li class="aichi-reorder__item<?php echo $i % 5 === 0 ? ' is-group-head' : ''; ?>" data-id="<?php echo (int)$id; ?>">
            <span class="aichi-reorder__handle" aria-hidden="true">⋮⋮</span>
            <span class="aichi-reorder__num"><?php printf('%02d / GROUP %02d', $i + 1, intdiv($i, 5) + 1); ?></span>
            <img class="aichi-reorder__img" src="<?php echo esc_url($logo); ?>" alt="" loading="lazy">
            <span class="aichi-reorder__name">
              <b><?php echo esc_html($c['jp']); ?></b>
              <?php if ($soon): ?>
                <em class="aichi-reorder__soon">予約 <?php echo esc_html(get_the_date('Y.m.d H:i', $id)); ?></em>
              <?php endif; ?>
              <small><?php echo esc_html($c['job']); ?></small>
            </span>
            <a class="aichi-reorder__edit" href="<?php echo esc_url(get_edit_post_link($id)); ?>">編集</a>
          </li>
        <?php endforeach; ?>
      </ol>
    <?php endif; ?>
  </div>

  <style>
    .aichi-reorder__lead { color:#50575e; line-height:1.9; margin:8px 0 16px; }
    .aichi-reorder__status { min-height:1.5em; margin:0 0 8px; font-weight:600; }
    .aichi-reorder__status.is-ok { color:#007a3d; }
    .aichi-reorder__status.is-ng { color:#d63638; }
    .aichi-reorder__list { max-width:1000px; margin:0; padding:0; list-style:none; }
    .aichi-reorder__item {
      display:flex; align-items:center; gap:24px; margin:0 0 10px; padding:16px 22px;
      background:#fff; border:1px solid #dcdcde; border-radius:4px; cursor:grab;
    }
    .aichi-reorder__item.is-group-head { margin-top:22px; border-top:4px solid #2271b1; }
    .aichi-reorder__item:first-child { margin-top:0; }
    .aichi-reorder__item.ui-sortable-helper { cursor:grabbing; box-shadow:0 8px 24px rgba(0,0,0,.15); }
    .aichi-reorder__placeholder { height:76px; margin:0 0 10px; border:2px dashed #2271b1; border-radius:4px; background:#f0f6fc; }
    .aichi-reorder__handle { color:#a7aaad; font-size:16px; letter-spacing:-3px; }
    .aichi-reorder__num { width:130px; flex:none; font:600 14px/1 Menlo, Consolas, monospace; color:#50575e; letter-spacing:.06em; }
    .aichi-reorder__img { width:96px; height:52px; flex:none; object-fit:contain; }
    .aichi-reorder__name { flex:1; display:grid; gap:4px; }
    .aichi-reorder__name b { font-size:16px; }
    .aichi-reorder__name small { color:#50575e; font-size:13px; }
    .aichi-reorder__soon { justify-self:start; padding:1px 8px; border-radius:3px; background:#e6002d; color:#fff; font-style:normal; font-size:11px; }
    .aichi-reorder__edit { flex:none; }
  </style>

  <script>
  jQuery(function ($) {
    var $list = $('.aichi-reorder__list'), $status = $('.aichi-reorder__status'), timer;
    function pad(n){ return (n < 10 ? '0' : '') + n; }
    function renumber(){
      $list.children('.aichi-reorder__item').each(function (i) {
        $(this).toggleClass('is-group-head', i % 5 === 0)
          .find('.aichi-reorder__num').text(pad(i + 1) + ' / GROUP ' + pad(Math.floor(i / 5) + 1));
      });
    }
    function say(text, cls){
      clearTimeout(timer);
      $status.removeClass('is-ok is-ng').addClass(cls || '').text(text);
      if (cls === 'is-ok') timer = setTimeout(function(){ $status.text(''); }, 2500);
    }
    $list.sortable({
      placeholder: 'aichi-reorder__placeholder',
      cancel: 'a',
      update: function () {
        renumber();
        say('保存しています…');
        $.post(ajaxurl, {
          action: 'aichi_reorder_save',
          nonce: <?php echo wp_json_encode(wp_create_nonce('aichi_reorder')); ?>,
          ids: $list.sortable('toArray', { attribute: 'data-id' })
        }).done(function (r) {
          r && r.success ? say('保存しました', 'is-ok') : say('保存できませんでした。ページを再読み込みしてやり直してください', 'is-ng');
        }).fail(function () {
          say('保存できませんでした。ページを再読み込みしてやり直してください', 'is-ng');
        });
      }
    });
  });
  </script>
  <?php
}

add_action('wp_ajax_aichi_reorder_save', function () {
  check_ajax_referer('aichi_reorder', 'nonce');
  if ( ! current_user_can('edit_others_posts') ) wp_send_json_error('forbidden', 403);

  $ids = array_values(array_filter(array_map('intval', (array) ($_POST['ids'] ?? []))));
  foreach ($ids as $i => $id) {
    if (get_post_type($id) !== 'post') continue;
    if (function_exists('update_field')) update_field('sort_order', $i + 1, $id);
    else update_post_meta($id, 'sort_order', $i + 1);
  }

  // この画面の並びをそのまま使うため、「先頭に出す投稿」は空にする
  $front = (int) get_option('page_on_front');
  if ($front && get_field('top_picks', $front)) {
    if (function_exists('update_field')) update_field('top_picks', [], $front);
    else update_post_meta($front, 'top_picks', []);
  }

  wp_send_json_success(['count' => count($ids)]);
});
