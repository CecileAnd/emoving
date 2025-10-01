<?php
defined( 'ABSPATH' ) || exit;
global $product;
?>

<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'product-container', $product ); ?>>

  <!-- COLONNE GAUCHE : Galerie -->
  <div class="product-images">
    <?php woocommerce_show_product_images(); ?>

    <div class="product-thumbnails">
      <?php do_action( 'woocommerce_product_thumbnails' ); ?>
    </div>
  </div>

  <!-- COLONNE DROITE : Infos + Configuration -->
  <div class="product-info">

    <h1 class="product-title"><?php the_title(); ?></h1>

    <p class="product-price"><?php echo $product->get_price_html(); ?></p>

    <div class="product-description">
      <?php echo apply_filters( 'woocommerce_short_description', $post->post_excerpt ); ?>
    </div>

    <!-- Détails techniques (ACF) -->
    <?php if ( get_field('autonomie') || get_field('temps_de_charge') ) : ?>
      <div class="bike-details">
        <?php if ( get_field('autonomie') ) : ?>
          <p>🔋 Autonomie : <?php the_field('autonomie'); ?> km</p>
        <?php endif; ?>
        <?php if ( get_field('temps_de_charge') ) : ?>
          <p>⚡ Temps de charge : <?php the_field('temps_de_charge'); ?> h</p>
        <?php endif; ?>
      </div>
    <?php endif; ?>


    <?php woocommerce_template_single_add_to_cart(); ?>

  </div>
</div>
