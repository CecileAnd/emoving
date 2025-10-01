<?php
defined( 'ABSPATH' ) || exit;

get_header(); // ou get_header('shop') si tu veux un header spécifique

?>

<main class="product-single">
  <?php
  do_action( 'woocommerce_before_main_content' );

  while ( have_posts() ) :
    the_post();

    wc_get_template_part( 'content', 'single-product' );

  endwhile;

  do_action( 'woocommerce_after_main_content' );
  ?>
</main>

<?php
get_footer(); // ou get_footer('shop')