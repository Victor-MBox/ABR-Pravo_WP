<?php
/**
 * страница не найдена
 */

get_header();
?>

<main id="main">
  <section class="section">
    <div class="container">
      <span class="eyebrow">Ошибка 404</span>
      <h1 class="h2">Такой страницы нет</h1>
      <p class="lead">Возможно, ссылка устарела. Всё, что нужно, есть на главной.</p>
      <p><a class="btn btn_primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">На главную</a></p>
    </div>
  </section>
</main>

<?php
get_footer();
