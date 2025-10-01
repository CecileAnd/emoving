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

    <!-- Configuration -->
    <form class="product-config">
      <h3>Configurez votre vélo</h3>

      <div class="option">
        <label>Couleur du cadre</label>
        <div class="swatches frame-colors">
          <input type="radio" id="frame-black" name="frame_color" checked>
          <label for="frame-black" class="swatch black"></label>

          <input type="radio" id="frame-white" name="frame_color">
          <label for="frame-white" class="swatch white"></label>

          <input type="radio" id="frame-red" name="frame_color">
          <label for="frame-red" class="swatch red"></label>

          <input type="radio" id="frame-blue" name="frame_color">
          <label for="frame-blue" class="swatch blue"></label>
        </div>
      </div>

      <div class="option">
        <label>Couleur des roues</label>
        <div class="swatches wheel-colors">
          <input type="radio" id="wheel-black" name="wheel_color" checked>
          <label for="wheel-black" class="swatch black"></label>

          <input type="radio" id="wheel-white" name="wheel_color">
          <label for="wheel-white" class="swatch white"></label>

          <input type="radio" id="wheel-red" name="wheel_color">
          <label for="wheel-red" class="swatch red"></label>

          <input type="radio" id="wheel-blue" name="wheel_color">
          <label for="wheel-blue" class="swatch blue"></label>
        </div>
      </div>

      <div class="option">
        <label>Guidon</label>
        <div class="handlebar-options">
          <input type="radio" id="handlebar-classic" name="handlebar" checked>
          <label for="handlebar-classic" class="option-box">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/guidon-classique.svg" alt="">
            <span>classique</span>
          </label>

          <input type="radio" id="handlebar-large" name="handlebar">
          <label for="handlebar-large" class="option-box">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/guidon-large.svg" alt="">
            <span>large</span>
          </label>
        </div>
      </div>

      <div class="option">
        <label>Motorisation</label>
        <div class="motor-options">
          <input type="radio" id="motor-classic" name="motor" checked>
          <label for="motor-classic" class="option-box">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/motor-classique.svg" alt="">
            <span>classique</span>
          </label>

          <input type="radio" id="motor-power" name="motor">
          <label for="motor-power" class="option-box">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/motor-puissante.svg" alt="">
            <span>puissante (+120€)</span>
          </label>
        </div>
      </div>

      <!-- Formulaire natif pour produit variable -->
<?php
if ( $product->is_type( 'variable' ) ) {
    woocommerce_template_single_add_to_cart();
}
?>

    </form>
  </div>
</div>
