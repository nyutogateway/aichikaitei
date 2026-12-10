<?php
/*
Template Name: index Page
*/
get_header(); ?>
        <main>
        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        
  <?php the_content(); ?>  <!-- ← 固定ページ「top」の本文がここに出る -->
<?php endwhile; endif; ?>
        <section class="top" id="top">
  <div class="top-grid">
    <?php
    // =========================
    //  1) スロット定義（クラス名維持）
    // =========================
    $slots_left  = ['left1','left2','left3'];
    $slots_top   = ['top1','top2','top3','top4'];
    $slots_right = ['right1','right2','right3'];
    $slots_all   = array_merge($slots_left, $slots_top, $slots_right);

    // =========================
    //  2) 画像URL取得ヘルパ
    // =========================
    if (!function_exists('aichi_img_url_from_any')) {
      function aichi_img_url_from_any($img, $size = 'large'){
        if (empty($img)) return '';
        if (is_array($img) && !empty($img['ID'])) return wp_get_attachment_image_url((int)$img['ID'], $size);
        if (is_numeric($img))                      return wp_get_attachment_image_url((int)$img, $size);
        if (is_string($img))                       return $img; // 直接URL
        return '';
      }
    }

    // =========================
    //  3) 投稿から ACF:logo_card を収集
    // =========================
    $images = [];
    $q = new WP_Query([
      'post_type'      => 'post',     // 必要なら CPT に変更
      'post_status'    => 'publish',
      'posts_per_page' => 300,        // 多めに確保
      'fields'         => 'ids',
      'no_found_rows'  => true,
      'ignore_sticky_posts' => true,
    ]);
    if ($q->have_posts()){
      foreach ($q->posts as $pid){
        $img = get_field('logo_card', $pid); // ← ACF 画像（単一画像想定）
        $url = aichi_img_url_from_any($img, 'large');
        if ($url) $images[] = $url;
      }
      wp_reset_postdata();
    }

    // =========================
    //  4) ランダム選抜（10枚）
    // =========================
    shuffle($images);
    $need       = count($slots_all); // 10
    $selected   = array_slice($images, 0, $need);
    $placeholder = get_template_directory_uri().'/img/AdobeStock_1524475837_Preview.jpeg';

    while (count($selected) < $need) {
      $selected[] = $placeholder;
    }

    // スロットへ割当（クラス名 → 画像URL）
    $slot_map = [];
    foreach ($slots_all as $i => $cls) {
      $slot_map[$cls] = esc_url($selected[$i] ?? $placeholder);
    }

    // =========================
    //  5) 出力（順序は既存レイアウトに合わせる）
    // =========================
    // 左列 3枚
    foreach ($slots_left as $cls) {
      echo '<img class="top-grid__tile '.esc_attr($cls).'" src="'.$slot_map[$cls].'" alt="" loading="lazy" decoding="async" fetchpriority="low">';
    }

    // 上段4枚
    foreach ($slots_top as $cls) {
      echo '<img class="top-grid__tile '.esc_attr($cls).'" src="'.$slot_map[$cls].'" alt="" loading="lazy" decoding="async" fetchpriority="low">';
    }
    ?>

    <!-- 中央 左：赤面、右：黒面（そのまま残します） -->
    <div class="top-grid__tile red focus-target">
      <p class="jp">愛知の夢と希望を</p>
      <span class="divider" aria-hidden="true"></span>
      <div class="content">
        <h2 class="en">CLOSE UP<br><span class="big">AICHI</span></h2>
        <small class="en sub">DRIVING THE FUTURE WITH AICHI’S PASSION</small>
      </div>
    </div>
    <div class="top-grid__tile black focus-target">
      <p class="jp">育む未来のカギ</p>
      <span class="divider" aria-hidden="true"></span>
      <div class="content">
        <span class="num en">30</span>
      </div>
    </div>

    <?php
    // 右列 3枚
    foreach ($slots_right as $cls) {
      echo '<img class="top-grid__tile '.esc_attr($cls).'" src="'.$slot_map[$cls].'" alt="" loading="lazy" decoding="async" fetchpriority="low">';
    }
    ?>
  </div>
</section>

        <section id="slider" class="slider">
<?php
// ACF画像の返り値（配列/ID/URL）をすべてURLに揃える
function aichi_img_url_from_any($img, $size='medium'){
  if (empty($img)) return '';
  if (is_array($img) && !empty($img['ID'])) return wp_get_attachment_image_url((int)$img['ID'], $size);
  if (is_numeric($img))                      return wp_get_attachment_image_url((int)$img, $size);
  if (is_string($img))                       return $img;
  return '';
}

// ▼ 投稿（必要なら post_type を 'post'→'company' などに変更）
$items = [];
$q = new WP_Query([
  'post_type'           => 'post',   // ← 運用に合わせて変更可
  'posts_per_page'      => -1,
  'no_found_rows'       => true,
  'ignore_sticky_posts' => true,
  'orderby'             => 'date',
  'order'               => 'DESC',
]);

if ($q->have_posts()) {
  $seen = [];
  while ($q->have_posts()) { $q->the_post();
    // ACF フィールド名はスクショ通り：画像= logo / 番号= logo_order
    $img   = get_field('logo', get_the_ID());
    $order = (int) get_field('logo_order', get_the_ID()); // 空/0は非表示
    if ($order <= 0) continue;

    $url = aichi_img_url_from_any($img, 'medium');
    if (!$url) continue;

    // 同じ画像の重複を除外（ID優先→URL）
    $key = '';
    if (is_array($img) && !empty($img['ID']))      $key = 'id:'.(int)$img['ID'];
    elseif (is_numeric($img))                      $key = 'id:'.(int)$img;
    else                                           $key = 'url:'.$url;
    if (isset($seen[$key])) continue;
    $seen[$key] = true;

    $items[] = ['url'=>$url, 'order'=>$order];
  }
  wp_reset_postdata();
}

// logo_order 昇順で並べる（小さいほど先頭）
usort($items, fn($a,$b) => $a['order'] <=> $b['order']);

$count = count($items);
?>
  <div class="slider-wrap<?php echo ($count >= 2) ? '' : ' is-static'; ?>"
       data-pad="off"
       data-start-index="0"
       data-slide-count="<?php echo (int)$count; ?>">
    <?php if ($count > 0): ?>
      <?php foreach ($items as $it): ?>
        <div class="slider-wrap__img" data-order="<?php echo esc_attr($it['order']); ?>">
          <img src="<?php echo esc_url($it['url']); ?>" alt="" loading="lazy" decoding="async">
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="slider-wrap__img is-dummy">
        <img src="<?php echo get_template_directory_uri(); ?>/img/comlogo.png" alt="" loading="lazy" decoding="async">
      </div>
    <?php endif; ?>
  </div>
</section>
<section class="about" id="about">
            <div class="about-wrap __inner">
                <div class="about-wrap__title">
                    <p class="about-wrap__title__30">30</p>
                    <p class="about-wrap__title__stories">STORIES</p>
                </div>
                <div class="about-wrap__item">
                    <p>
                        愛知には、<span class="br-sp"><br></span><span class="cred">未来を創造するリーダー</span>がいる。<br>
                        世界と戦うモノづくり企業、<br>
                        新たな価値を生み出す起業家、<br>
                        <span class="cred">地域に変革</span>をもたらす<span class="br-sp"><br></span>プロフェッショナルたち、<br>
                        愛知から広がる無限の可能性。<br>
                        その最前線に迫る<span class="cred">30のストーリー</span>。
                    </p>
                </div>
            </div>
</section>
<section class="voice" id="voice">
  <div class="voice-wrap">
    <div class="voice-wrap__title">
      <h1>CLOSE UP AICHI 30</h1>
    </div>

    <?php
    // ① トップで選ばれた投稿（任意）
    $picked = get_field('top_picks'); // Relationship

    // ② 未設定なら自動（表示順→日付）
    if ( empty($picked) ) {
      $q = new WP_Query([
        'post_type'           => 'post',
        'posts_per_page'      => 30,
        'no_found_rows'       => true,
        'ignore_sticky_posts' => true,
        'meta_key'            => 'sort_order',
        'orderby'             => [
          'meta_value_num' => 'ASC',
          'date'           => 'DESC',
        ],
      ]);
      $picked = $q->have_posts() ? $q->posts : [];
      wp_reset_postdata();
    }

    // 投稿ID配列に統一
    $post_ids = array_map(function($p){ return is_object($p) ? $p->ID : (int)$p; }, $picked);

    // 便利関数：投稿→表示用データ（最初=logo_card、ホバー=profile_image）
if ( ! function_exists('aichi_person_card') ) {
  function aichi_person_card($post_id){
    // profile_image → アイキャッチ → ダミー
    $profile = get_field('profile_image', $post_id);
    $profile_url = '';
    if ($profile) {
      if (is_array($profile) && !empty($profile['ID'])) $profile_url = wp_get_attachment_image_url((int)$profile['ID'], 'large');
      elseif (is_numeric($profile))                      $profile_url = wp_get_attachment_image_url((int)$profile, 'large');
      elseif (is_string($profile))                       $profile_url = $profile;
    }
    if (!$profile_url && has_post_thumbnail($post_id)) $profile_url = get_the_post_thumbnail_url($post_id, 'large');
    if (!$profile_url) $profile_url = get_template_directory_uri().'/img/top.png';

    // ロゴ（最初に見せたい画像）
    $logo = get_field('logo_card', $post_id);
    $logo_url = '';
    if ($logo) {
      if (is_array($logo) && !empty($logo['ID'])) $logo_url = wp_get_attachment_image_url((int)$logo['ID'], 'large');
      elseif (is_numeric($logo))                  $logo_url = wp_get_attachment_image_url((int)$logo, 'large');
      elseif (is_string($logo))                   $logo_url = $logo;
    }

    // 最初=ロゴ、ホバー=プロフィール（フォールバックも自然に）
    $base_url  = $logo_url ?: $profile_url;            // まずロゴ、なければプロフィール
    $hover_url = $profile_url ?: $logo_url;            // まずプロフィール、なければロゴ

    return [
      'img'       => $base_url,     // ← 既存 img（最初に表示）
      'img_hover' => $hover_url,    // ← 追加 is-hover（ホバー時に表示）
      'en'        => (string) get_field('top_name_en', $post_id) ?: '',
      'jp'        => (string) get_field('name', $post_id) ?: get_the_title($post_id),
      'job'       => (string) get_field('top_company', $post_id) ?: '',
      'link'      => get_permalink($post_id),
    ];
  }
}


    // 5件ずつ（[大1, 小4]）
    $chunks   = array_chunk($post_ids, 5);
    $group_no = 1;

    foreach ($chunks as $chunk):
      $align_right = ($group_no % 2 === 1);
      $wrap_class  = $align_right ? 'voice-wrap__groupright' : 'voice-wrap__groupleft';

      $big_id    = $chunk[0] ?? null;
      $small_ids = array_slice($chunk, 1, 4);
      if (!$big_id) continue;

      $big    = aichi_person_card($big_id);
      $smalls = array_map('aichi_person_card', $small_ids);
    ?>
      <div class="<?php echo esc_attr($wrap_class); ?>">
        <div class="<?php echo $align_right ? 'voice-wrap__groupright__left' : 'voice-wrap__groupleft__left'; ?>">
          <div class="<?php echo $align_right ? 'voice-wrap__groupright__left__item' : 'voice-wrap__groupleft__left__item'; ?>">
            <div class="<?php echo $align_right ? 'voice-wrap__groupright__left__item__group' : 'voice-wrap__groupleft__left__item__group'; ?>"><p>GROUP</p></div>
            <span class="<?php echo $align_right ? 'voice-wrap__groupright__left__item__num' : 'voice-wrap__groupleft__left__item__num'; ?>"><b><?php echo esc_html($group_no); ?></b></span>
          </div>
        </div>

        <div class="<?php echo $align_right ? 'voice-wrap__groupright__right' : 'voice-wrap__groupleft__right'; ?>">
          <div class="<?php echo $align_right ? 'voice-wrap__groupright__right__head' : 'voice-wrap__groupleft__right__head'; ?>">
            <h2>SPECIAL VOICE</h2>
          </div>

          <div class="<?php echo $align_right ? 'voice-wrap__groupright__right__grid' : 'voice-wrap__groupleft__right__grid'; ?>">

            <!-- 大カード -->
            <div class="<?php echo $align_right ? 'voice-wrap__groupright__right__grid__card-big' : 'voice-wrap__groupleft__right__grid__card-big'; ?> card">
              <div class="card__imgwrap card__imgwrap--big">
                <!-- 既存 img はそのまま（ベース） -->
                <img src="<?php echo esc_url($big['img']); ?>" alt="" loading="lazy" decoding="async">
                <!-- 追加：ホバー用のみクラス付与 -->
                <img class="is-hover" src="<?php echo esc_url($big['img_hover']); ?>" alt="" loading="lazy" decoding="async">
              </div>

              <div class="voice-wrap__groupright__right__grid__card__name">
                <div class="voice-wrap__groupright__right__grid__card__name-enbig">
                  <p><?php echo nl2br(esc_html($big['en'] ?: '')); ?></p>
                </div>
                <div class="voice-wrap__groupright__right__grid__card__name-jpbig">
                  <?php echo esc_html($big['jp']); ?>
                </div>
                <div class="voice-wrap__groupright__right__grid__card__jobbig">
                  <?php echo esc_html($big['job']); ?>
                </div>
              </div>

              <a class="card__allow" href="<?php echo esc_url($big['link']); ?>" aria-label="詳細">
                <span class="dli-arrow-rightbig"></span>
              </a>
            </div>

            <!-- 小カード 最大4 -->
            <?php $i=1; foreach ($smalls as $s): ?>
              <div class="<?php echo ($align_right ? 'voice-wrap__groupright__right__grid__card-small' : 'voice-wrap__groupleft__right__grid__card-small') . $i; ?> card">
                <div class="card__imgwrap card__imgwrap--small">
                  <!-- 既存 img はそのまま（ベース） -->
                  <img src="<?php echo esc_url($s['img']); ?>" alt="" loading="lazy" decoding="async">
                  <!-- 追加：ホバー用のみクラス付与 -->
                  <img class="is-hover" src="<?php echo esc_url($s['img_hover']); ?>" alt="" loading="lazy" decoding="async">
                </div>

                <div class="voice-wrap__groupright__right__grid__card__name-en">
                  <p><?php echo nl2br(esc_html($s['en'] ?: '')); ?></p>
                </div>
                <div class="voice-wrap__groupright__right__grid__card__name-jp">
                  <?php echo esc_html($s['jp']); ?>
                </div>
                <div class="voice-wrap__groupright__right__grid__card__job">
                  <?php echo esc_html($s['job']); ?>
                </div>

                <a class="card__allow" href="<?php echo esc_url($s['link']); ?>" aria-label="詳細">
                  <span class="dli-arrow-right"></span>
                </a>
              </div>
            <?php $i++; endforeach; ?>

          </div><!-- /.grid -->
        </div><!-- /.right/left -->
      </div><!-- /.group -->
    <?php
      $group_no++;
    endforeach;
    ?>
  </div>
</section>

        <section class="movie" id="movie">
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
            <video autoplay loop muted playsinline id="bg-video">
                <source src="<?php echo get_template_directory_uri(); ?>/img/topmovie.mp4" type="video/mp4" >
                お使いのブラウザは動画タグをサポートしていません。
            </video>    
            <div class="sound">
              <div class="sound-icon fa fa-volume-off"></div>
            </div>
        </section>
        <section class="heart" id="heart">
            <div class="heart-wrap __inner">
                <div class="heart-wrap__title">
                    <h3>ABOUT HEART FM</h3>
                </div>
                <div class="heart-wrap__subtitle">
                    <p>ハートエフエムについて</p>
                </div>
                <div class="heart-wrap__body">
                <div class="heart-wrap____body__left">
                    <div class="heart-wrap__left__txt">
                        <p>
                        名古屋Heart FMは、『リスナーみんなで作るラジオ局』をテーマに名古屋から発信するラジオ局です。音楽やトーク番組を通じて、地域で生きる人々の想いやストーリーを伝え、日常に小さな感動と発見を届けています。放送だけでなく、Webやイベントでも地元企業やアーティスト、学生など多様な世代と連携し、名古屋の“いま”を共有するプラットフォームとして展開しています。
                        </p>
                    </div>
                    <div class="heart-wrap__left__banar">
                        <div class="heart-wrap__left__banar__head">
                            <h5>
                                \  radimoにてリアルタイム聴取可能!  /
                            </h5>
                        </div>
                        <a  href="https://musicbird.jp/cfm/radimo/" class="heart-wrap__left__banar__img">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/banar.jpg" alt="バナー">
                        </a>
                    </div>
                </div>
                <div class="heart-wrap__right__img">
                <img src="<?php echo get_template_directory_uri(); ?>/img/logoarea.png" alt="heartfm">
                </div>
                </div>
				<div class="heart-wrap__fre">
                    <div class="heart-wrap__fre__txt">
						<h4>周波数は<span>「86.4MHz」</span></h4>
                    </div>
                    <a href="https://heartfm.jp/" class="heart-wrap__fre__logo">
						<img src="<?php echo get_template_directory_uri(); ?>/img/logo.png" alt="詳しくはこちら">
                    </a>
                </div>
            </div>
        </section>
        </main>
        <?php get_footer(); ?>