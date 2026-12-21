<?php
/**
 * обычная страница: политика, согласие
 */

get_header();
?>

<main id="main">
  <section class="section">
    <div class="container article">
      <?php
      while ( have_posts() ) :
        the_post();
        ?>
        <h1 class="h2"><?php the_title(); ?></h1>
        <div class="doc article__text">
          <?php the_content(); ?>
        </div>
      <?php endwhile; ?>
    </div>
  </section>
</main>

<?php
get_footer();
