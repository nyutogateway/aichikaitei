<?php
/*
Template Name: Contact Page
*/
get_header(); ?>
<main>
  <section class="contact" id="contact">
    <div class="contact-wrap">
      <div class="contact-wrap__title"><h2>お問い合わせ</h2></div>
      <hr>
      <div class="contact-wrap__form">
        <?php
          // ← そのまま使う場合（表示されなければ数値IDに変更する or titleのみで呼ぶ）
          echo do_shortcode('[contact-form-7 id="8b551b4" title="コンタクトフォーム 1"]');

          // もし表示されない場合の代替（数値IDに差し替え）:
          // echo do_shortcode('[contact-form-7 id="123" title="コンタクトフォーム 1"]');

          // もしくは title のみで呼ぶ（タイトルが一意ならOK）:
          // echo do_shortcode('[contact-form-7 title="コンタクトフォーム 1"]');
        ?>
      </div>
    </div>
  </section>
</main>
<?php get_footer(); ?>
