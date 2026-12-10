<?php
/*
Template Name: policy Page
*/
get_header();
?>
<main>
  <section class="privacy" id="privacy">
    <div class="privacy-wrap">
      <div class="privacy-wrap__title">
        <h2><?php echo esc_html( get_the_title() ); ?></h2>
      </div>
      <hr>
      <div class="privacy-wrap__body">

        <?php
        // --- ACFが使える場合はACF優先 ---
        if ( function_exists('get_field') ):

          $intro         = get_field('intro');
          $sections      = get_field('sections');
          $contact_link  = get_field('contact_link');
          $contact_label = get_field('contact_label');

          if ( $intro ) : ?>
            <div class="privacy-wrap__con">
              <?php echo wp_kses_post( wpautop( $intro ) ); ?>
            </div>
          <?php endif;

          if ( is_array($sections) && !empty($sections) ):
            foreach ( $sections as $row ):
              $heading = $row['heading'] ?? '';
              $body    = $row['body'] ?? '';
              if ( $heading || $body ): ?>
                <div class="privacy-wrap__con">
                  <?php if ( $heading ): ?>
                    <h3 class="privacy__head"><?php echo esc_html( $heading ); ?></h3>
                  <?php endif; ?>
                  <?php if ( $body ): ?>
                    <?php echo wp_kses_post( wpautop( $body ) ); ?>
                  <?php endif; ?>
                </div>
              <?php endif;
            endforeach;
          endif;

          if ( $contact_link && $contact_label ): ?>
            <div class="privacy-wrap__link">
              <a href="<?php echo esc_url( $contact_link ); ?>">
                <?php echo esc_html( $contact_label ); ?>
              </a>
            </div>
          <?php endif;

          // --- ACFに何も入っていない場合は本文フォールバック ---
          if ( empty($intro) && empty($sections) ):
            while ( have_posts() ) : the_post(); the_content(); endwhile;
          endif;

        // --- ACFが無い環境は本文のみ ---
        else:
          while ( have_posts() ) : the_post(); the_content(); endwhile;
        endif;
        ?>

      </div>
    </div>
  </section>
</main>
<?php get_footer(); ?>
