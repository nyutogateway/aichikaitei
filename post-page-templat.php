<?php
/*
Template Name: 投稿ページテンプレート
Template Post Type: post
*/
get_header();
?>
<main>
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

<?php
/* =========================
 * 画像ヘルパー
 * ========================= */
// <img>で出す（ACF配列/ID/URL/<img>許容）
if ( ! function_exists('aichi_img') ) {
  function aichi_img($img, $size='large', $attrs=['loading'=>'lazy','decoding'=>'async']){
    if (empty($img)) return '';
    if (is_array($img) && !empty($img['ID']))  return wp_get_attachment_image((int)$img['ID'], $size, false, $attrs);
    if (is_numeric($img))                      return wp_get_attachment_image((int)$img, $size, false, $attrs);
    if (is_string($img)) {
      $trim = trim($img);
      if (strpos($trim, '<') !== false) return wp_kses_post($trim); // すでに<img>なら通す
      if (filter_var($trim, FILTER_VALIDATE_URL)) {
        $ah=''; foreach($attrs as $k=>$v){ $ah .= ' '.esc_attr($k).'="'.esc_attr($v).'"'; }
        return '<img src="'.esc_url($trim).'"'.$ah.' />';
      }
    }
    return '';
  }
}
// URLを取り出す（背景指定用）
if ( ! function_exists('aichi_img_url') ) {
  function aichi_img_url($img){
    if (empty($img)) return '';
    if (is_array($img) && !empty($img['ID'])) return wp_get_attachment_url((int)$img['ID']) ?: '';
    if (is_numeric($img))                    return wp_get_attachment_url((int)$img) ?: '';
    if (is_string($img))                     return esc_url_raw($img);
    return '';
  }
}

/* =========================
 * TOP（プロフィール）
 * ========================= */
$top_title1   = get_field('article_title');   // 左1行目
$top_title2   = get_field('article_title2');  // 左2行目
$profile_img  = get_field('profile_image');   // 背景画像（左）
$top_bg_url   = aichi_img_url($profile_img);  // 背景URL化

$name_jp      = get_field('name');            // 氏名（和）
$name_en      = get_field('name_en');         // 氏名（英）
$company      = get_field('company');         // 企業名
$url     = get_field('url');        // 役職名
$profile_text = get_field('profile_text');    // 右説明テキスト

/* =========================
 * 本文エリア（Section A〜D）
 * ========================= */
// A
$head1 = get_field('article_head1');
$txt1  = get_field('article_txt1');
$img1  = get_field('article_img1');           // 単独画像1（背景で表示）
// B
$head2     = get_field('article_head2');
$txt2      = get_field('article_txt2');
$img_right = get_field('article_img_right');  // 右寄せ画像（<img>で表示）
$img2      = get_field('article_img2');       // 単独画像2（背景）
// C
$head3    = get_field('article_head3');
$txt3     = get_field('article_txt3');
$img_left = get_field('article_img_left');    // 左寄せ画像（<img>で表示）
$img3     = get_field('article_img3');        // 単独画像3（背景）
// D
$head4 = get_field('article_head4');
$txt4  = get_field('article_txt4');
?>

<!-- ========== TOP ========== -->
<section class="top" id="top">
  <div class="top-wrap">
    <div class="top-wrap__left"<?php echo $top_bg_url ? ' style="background-image:url('.esc_url($top_bg_url).')"' : ''; ?>>
      <?php if ($top_title1): ?>
        <div class="top-wrap__left__title"><p><?php echo nl2br(esc_html($top_title1)); ?></p></div>
      <?php endif; ?>
    </div>

    <div class="top-wrap__right">
      <div class="top-wrap__right__txt">
        <?php if ($name_en): ?>
          <div class="top-wrap__right__txt__enname"><h4><?php echo esc_html($name_en); ?></h4></div>
        <?php endif; ?>

        <?php if ($name_jp): ?>
          <div class="top-wrap__right__txt__jpname"><p><?php echo esc_html($name_jp); ?></p></div>
        <?php endif; ?>
        <?php if ($company): ?>
          <div class="top-wrap__right__txt__company"><p><?php echo esc_html($company); ?></p></div>
        <?php endif; ?>
        <?php if ($profile_text): ?>
          <div class="top-wrap__right__txt__writing">
            <?php echo wpautop( wp_kses_post($profile_text) ); ?>
          </div>
        <?php endif; ?>
        <?php if(get_field('url')): ?>
          <div class="about-wrap__body__section__profile__url">
            <ul>
              <li><a href="<?php echo esc_url(get_field('url')); ?>" target="_blank" rel="noopener">
                <?php the_field('url'); ?>
              </a></li>
            </ul>
          </div>
        <?php endif; ?>
      </div>

      <div class="top-wrap__right__flag">
        <p class="top-wrap__right__flag__top">CLOSE UP</p>
        <p class="top-wrap__right__flag__middle">AICHI</p>
      </div>
    </div>
  </div>
</section>

<!-- ========== ABOUT（A〜D） ========== -->
<section class="about" id="about">
  <div class="about-wrap __inner">

    <!-- A：見出し1 + 本文1 -->
    <?php if ($head1 || $txt1): ?>
  <div class="about-wrap__body1">
    <?php if ($head1): ?>
      <div class="about-wrap__body__title"><h2><?php echo esc_html($head1); ?></h2></div>
    <?php endif; ?>

    <?php if (!empty($txt1)): ?>
      <div class="about-wrap__body__txtonly">
        <div class="about-wrap__body__txtonly__txt">
        <?php echo wp_kses_post( $txt1 ); ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
<?php endif; ?>

    <!-- A：単独画像1（背景ブロック） -->
    <?php if ($img1): $u = aichi_img_url($img1); ?>
      <div class="about-wrap__img"<?php echo $u ? ' style="background-image:url('.esc_url($u).')' . (($r = aichi_img_ratio_from_any($img1)) ? ';--ar:' . esc_attr($r) : '') . '"' : ''; ?>></div>
    <?php endif; ?>

    <!-- B：見出し2 + 本文2 + 右寄せ画像 -->
    <?php if ($head2 || $txt2 || $img_right): ?>
      <div class="about-wrap__body">
        <?php if ($head2): ?>
          <div class="about-wrap__body__title"><h2><?php echo esc_html($head2); ?></h2></div>
        <?php endif; ?>
        <div class="about-wrap__body__block">
          <div class="about-wrap__body__block__left">
            <?php echo aichi_img($img_right, 'large'); ?>
          </div>
          <div class="about-wrap__body__right">
            <?php if ($txt2): ?>
              <div class="about-wrap__body__block__right__txt">
              <?php echo wp_kses_post( $txt2 ); ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <!-- B：単独画像2（背景ブロック） -->
    <?php if ($img2): $u = aichi_img_url($img2); ?>
      <div class="about-wrap__img"<?php echo $u ? ' style="background-image:url('.esc_url($u).')' . (($r = aichi_img_ratio_from_any($img2)) ? ';--ar:' . esc_attr($r) : '') . '"' : ''; ?>></div>
    <?php endif; ?>

    <!-- C：見出し3 + 左画像 + 本文3 -->
    <?php if ($head3 || $img_left || $txt3): ?>
      <div class="about-wrap__body">
        <?php if ($head3): ?>
          <div class="about-wrap__body__title2"><h2><?php echo esc_html($head3); ?></h2></div>
        <?php endif; ?>
        <div class="about-wrap__body__block2">
          <div class="about-wrap__body__block2__left">
            <?php echo aichi_img($img_left, 'large'); ?>
          </div>
          <div class="about-wrap__body__right">
            <?php if ($txt3): ?>
              <div class="about-wrap__body__block__right__txt">
              <?php echo wp_kses_post( $txt3 ); ?>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <!-- C：単独画像3（背景ブロック） -->
    <?php if ($img3): $u = aichi_img_url($img3); ?>
      <div class="about-wrap__img"<?php echo $u ? ' style="background-image:url('.esc_url($u).')' . (($r = aichi_img_ratio_from_any($img3)) ? ';--ar:' . esc_attr($r) : '') . '"' : ''; ?>></div>
    <?php endif; ?>

    <!-- D：見出し4 + 本文4 -->
    <?php if ($head4 || $txt4): ?>
      <div class="about-wrap__body1">
        <?php if ($head4): ?>
          <div class="about-wrap__body__title"><h2><?php echo esc_html($head4); ?></h2></div>
        <?php endif; ?>
        <?php if ($txt4): ?>
          <div class="about-wrap__body__txtonly">
            <div class="about-wrap__body__txtonly__txt">
            <?php echo wp_kses_post( $txt4 ); ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

   <?php
/* ===== Dのあとに差し込み（自前MP4がある時だけ表示） ===== */
$val    = get_field('video_file');     // ACF: File（mp4）
$poster = get_field('video_poster');   // ACF: Image（任意）
$src = $poster_url = '';

if ($val) {
  if (is_numeric($val))                           $src = wp_get_attachment_url((int)$val);
  elseif (is_array($val) && !empty($val['ID']))   $src = wp_get_attachment_url((int)$val['ID']);
  elseif (is_string($val))                        $src = $val;
}
if ($poster) {
  if (is_array($poster) && !empty($poster['ID'])) $poster_url = wp_get_attachment_image_url((int)$poster['ID'], 'large');
  elseif (is_string($poster))                     $poster_url = $poster;
}

$pid    = get_the_ID();
$vid_id = 'acfVideo_' . $pid;
$btn_id = 'acfSoundBtn_' . $pid;

if ($src && strtolower(pathinfo(parse_url($src, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION)) === 'mp4'): ?>
  <div class="about-wrap__video ratio-16x9">
    <video
      id="<?php echo esc_attr($vid_id); ?>"
      class="acf-video"
      src="<?php echo esc_url($src); ?>"
      <?php if ($poster_url): ?>poster="<?php echo esc_url($poster_url); ?>"<?php endif; ?>
      autoplay muted playsinline loop preload="auto" controls>
    </video>
  </div>

<?php endif; ?>


  </div>
</section>

<?php endwhile; endif; ?>
</main>
<?php get_footer(); ?>
