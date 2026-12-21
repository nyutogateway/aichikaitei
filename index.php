<?php
/*
Template Name: index Page
*/
get_header(); ?>
<main>
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
  <?php the_content(); ?>  <!-- 固定ページ「top」の本文がここに出る -->
<?php endwhile; endif; ?>

<?php
/* =========================================================
 * ヒーロー：流れる英字＋企業ロゴ、マウスに追従する “CLOSE UP” レンズ
 * ロゴは投稿の ACF「logo」（logo_order が 1 以上のものを昇順）
 * ========================================================= */
$hero_logos = aichi_hero_logo_urls();
$hero_rows  = [
  ['LEADERS', 'AICHI', 'PASSION'],
  ['FUTURE', 'CHALLENGE', 'STORIES'],
  ['INNOVATION', 'NAGOYA', 'DREAM'],
  ['CRAFT', 'HOPE', 'PROFESSIONALS'],
  ['AICHI', 'CLOSE UP', 'NEXT'],
  ['PASSION', 'VISION', 'LOCAL'],
  ['TOMORROW', 'SPIRIT', 'CREATIVE'],
];
$hero_rows_html = '';
foreach ($hero_rows as $i => $words) {
  $seq = '';
  foreach ($words as $j => $w) {
    $seq .= '<span>' . esc_html($w) . '</span><b>✦</b>';
    if ($hero_logos) {
      $logo = $hero_logos[($i * count($words) + $j) % count($hero_logos)];
      $seq .= '<i class="hero__logo"><img src="' . esc_url($logo) . '" alt="" decoding="async"></i><b>✦</b>';
    }
  }
  $hero_rows_html .= sprintf(
    '<div class="hero__row%s" style="--dur:%ds"><div class="hero__row-track">%s</div></div>',
    $i % 2 ? ' hero__row--rev' : '',
    38 + $i * 7,
    str_repeat($seq, 4) // 4回分つなげて、横に流しても途切れない
  );
}
?>
<section class="hero" id="top">
  <div class="hero__type" aria-hidden="true">
    <div class="hero__rows hero__rows--base"><?php echo $hero_rows_html; ?></div>
    <div class="hero__shade"></div>
    <div class="hero__lensclip"><div class="hero__rows hero__rows--lens"><?php echo $hero_rows_html; ?></div></div>
    <div class="hero__lens"><span class="en">CLOSE UP</span></div>
  </div>
  <div class="hero__body">
    <div class="hero__head">
      <h1 class="hero__title en" aria-label="CLOSE UP AICHI">
        <span class="hero__line"><span>CLOSE UP</span></span>
        <span class="hero__line"><span>AICHI</span></span>
      </h1>
      <p class="hero__tag"><span>愛知の夢と希望を</span><strong>育む<em>未来</em>のカギ</strong></p>
    </div>
    <p class="hero__en en">DRIVING THE FUTURE WITH AICHI'S PASSION</p>
    <a class="hero__cta en" href="<?php echo esc_url( home_url('/#voice') ); ?>"><span>VIEW STORIES</span><i aria-hidden="true"></i></a>
  </div>
  <div class="hero__scroll en" aria-hidden="true"><span>SCROLL</span></div>
</section>

<section class="about" id="about">
  <div class="about-wrap __inner">
    <div class="about-wrap__title">
      <p class="about-wrap__title__30">AICHI</p>
      <p class="about-wrap__title__stories">STORIES</p>
    </div>
    <div class="about-wrap__item">
      <p>
        愛知には、<span class="br-sp"><br></span><span class="cred">未来を創造するリーダー</span>がいる。<br>
        世界と戦うモノづくり企業、<br>
        新たな価値を生み出す起業家、<br>
        <span class="cred">地域に変革</span>をもたらす<span class="br-sp"><br></span>プロフェッショナルたち、<br>
        愛知から広がる無限の可能性。<br>
        その最前線に迫る<span class="cred">ストーリー</span>。
      </p>
    </div>
  </div>
</section>

<section class="voice" id="voice">
  <div class="voice-wrap">
    <div class="voice-wrap__title">
      <h1>CLOSE UP AICHI</h1>
    </div>

    <?php
    // 公開中の投稿と予約投稿をすべて（「先頭に出す投稿」→ 並び順 → 新しい順）。functions.php の aichi_top_post_ids()
    $post_ids = aichi_top_post_ids();

    // 5件ずつ（[大1, 小4]）。奇数グループは旗が左、偶数は右
    $group_no = 1;
    foreach ( array_chunk($post_ids, 5) as $chunk ):
      $big_id = $chunk[0] ?? null;
      if (!$big_id) continue;
      $side   = ($group_no % 2 === 1) ? 'groupright' : 'groupleft';
      $p      = 'voice-wrap__' . $side;
      $big    = aichi_person_card($big_id);
      $smalls = array_map('aichi_person_card', array_slice($chunk, 1, 4));
    ?>
      <div class="<?php echo esc_attr($p); ?>">
        <div class="<?php echo esc_attr($p); ?>__left">
          <div class="<?php echo esc_attr($p); ?>__left__item">
            <div class="<?php echo esc_attr($p); ?>__left__item__group"><p>GROUP</p></div>
            <span class="<?php echo esc_attr($p); ?>__left__item__num"><b><?php echo esc_html($group_no); ?></b></span>
          </div>
        </div>

        <div class="<?php echo esc_attr($p); ?>__right">
          <div class="<?php echo esc_attr($p); ?>__right__head">
            <h2>SPECIAL VOICE</h2>
          </div>

          <div class="<?php echo esc_attr($p); ?>__right__grid">

            <!-- 大カード -->
            <div class="<?php echo esc_attr($p); ?>__right__grid__card-big card<?php echo $big['soon'] ? ' is-soon' : ''; ?>">
              <div class="card__imgwrap card__imgwrap--big">
                <?php if ($big['soon']): // 誰が出るかは公開まで出さない（名前・写真は HTML にも入れない） ?>
                  <span class="card__soon en">COMING SOON</span>
                <?php else: ?>
                  <img src="<?php echo esc_url($big['img']); ?>"<?php aichi_srcset_attr($big['img_srcset']); ?> alt="" loading="lazy" decoding="async">
                  <img class="is-hover" src="<?php echo esc_url($big['img_hover']); ?>"<?php aichi_srcset_attr($big['hover_srcset']); ?> alt="" loading="lazy" decoding="async">
                <?php endif; ?>
                <?php if ($big['scheduled']): // ログイン中だけ見える：予約投稿の公開日時 ?>
                  <span class="card__sched">予約 <?php echo esc_html($big['scheduled']); ?> 公開</span>
                <?php endif; ?>
              </div>
              <div class="voice-wrap__groupright__right__grid__card__name">
                <div class="voice-wrap__groupright__right__grid__card__name-enbig">
                  <p><?php echo nl2br(esc_html($big['en'])); ?></p>
                </div>
                <div class="voice-wrap__groupright__right__grid__card__name-jpbig"><?php echo esc_html($big['jp']); ?></div>
                <div class="voice-wrap__groupright__right__grid__card__jobbig"><?php echo esc_html($big['job']); ?></div>
              </div>
              <?php if ($big['open']): ?>
                <a class="card__allow" href="<?php echo esc_url($big['link']); ?>" aria-label="詳細">
                  <span class="dli-arrow-rightbig"></span>
                </a>
              <?php endif; ?>
            </div>

            <!-- 小カード 最大4 -->
            <?php foreach ($smalls as $i => $s): ?>
              <div class="<?php echo esc_attr($p . '__right__grid__card-small' . ($i + 1)); ?> card<?php echo $s['soon'] ? ' is-soon' : ''; ?>">
                <div class="card__imgwrap card__imgwrap--small">
                  <?php if ($s['soon']): // 誰が出るかは公開まで出さない（名前・写真は HTML にも入れない） ?>
                    <span class="card__soon en">COMING SOON</span>
                  <?php else: ?>
                    <img src="<?php echo esc_url($s['img']); ?>"<?php aichi_srcset_attr($s['img_srcset']); ?> alt="" loading="lazy" decoding="async">
                    <img class="is-hover" src="<?php echo esc_url($s['img_hover']); ?>"<?php aichi_srcset_attr($s['hover_srcset']); ?> alt="" loading="lazy" decoding="async">
                  <?php endif; ?>
                  <?php if ($s['scheduled']): // ログイン中だけ見える：予約投稿の公開日時 ?>
                    <span class="card__sched">予約 <?php echo esc_html($s['scheduled']); ?> 公開</span>
                  <?php endif; ?>
                </div>
                <div class="voice-wrap__groupright__right__grid__card__name-en">
                  <p><?php echo nl2br(esc_html($s['en'])); ?></p>
                </div>
                <div class="voice-wrap__groupright__right__grid__card__name-jp"><?php echo esc_html($s['jp']); ?></div>
                <div class="voice-wrap__groupright__right__grid__card__job"><?php echo esc_html($s['job']); ?></div>
                <?php if ($s['open']): ?>
                  <a class="card__allow" href="<?php echo esc_url($s['link']); ?>" aria-label="詳細">
                    <span class="dli-arrow-right"></span>
                  </a>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>

          </div>
        </div>
      </div>
    <?php
      $group_no++;
    endforeach;
    ?>
  </div>
</section>

<section class="movie" id="movie">
  <?php /* 動画は画面に入ってから読み込んで再生（motion.js）。それまでは静止画 */ ?>
  <video loop muted playsinline preload="none" poster="<?php echo esc_url( get_template_directory_uri() . '/img/topmovie.jpg' ); ?>" id="bg-video">
    <source src="<?php echo esc_url( get_template_directory_uri() . '/img/topmovie.mp4' ); ?>" type="video/mp4">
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
          <a href="https://musicbird.jp/cfm/radimo/" class="heart-wrap__left__banar__img">
            <img src="<?php echo esc_url( get_template_directory_uri() . '/img/banar.jpg' ); ?>" alt="バナー">
          </a>
        </div>
      </div>
      <div class="heart-wrap__right__img">
        <img src="<?php echo esc_url( get_template_directory_uri() . '/img/logoarea.jpg' ); ?>" alt="heartfm" loading="lazy" decoding="async">
      </div>
    </div>
  </div>
</section>
</main>
<?php get_footer(); ?>
