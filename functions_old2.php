<?php
// ------------------------
// 1. Enqueue Scripts et Styles
// ------------------------
function himiway_enqueue_scripts() {
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css', [], '10');
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js', [], '10', true);
    wp_enqueue_script('swiper-init', get_template_directory_uri() . '/assets/js/swiper-init.js', ['swiper-js'], '1.0', true);
    wp_enqueue_style('himiway-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'himiway_enqueue_scripts');

// ------------------------
// 2. Support WooCommerce
// ------------------------
function mon_theme_add_woocommerce_support() {
    add_theme_support('woocommerce', [
        'thumbnail_image_width' => 400,
        'single_image_width'    => 800,
        'product_grid' => [
            'default_rows'    => 4,
            'min_rows'        => 1,
            'max_rows'        => 6,
            'default_columns' => 4,
            'min_columns'     => 1,
            'max_columns'     => 6,
        ],
    ]);
}
add_action('after_setup_theme', 'mon_theme_add_woocommerce_support');

// ------------------------
// 3. Menus
// ------------------------
function emoving_register_menus() {
    register_nav_menus([
        'header' => __('Menu principal', 'emoving'),
        'footer' => __('Footer', 'emoving'),
    ]);
}
add_action('after_setup_theme', 'emoving_register_menus');

// ------------------------
// 4. Variation Placeholder WooCommerce
// ------------------------
add_filter('woocommerce_dropdown_variation_attribute_options_args', 'emoving_custom_variation_placeholder', 10, 1);
function emoving_custom_variation_placeholder($args) {
    if (isset($args['show_option_none']) && $args['show_option_none'] !== false) {
        $attribute_label = wc_attribute_label($args['attribute']);
        $args['show_option_none'] = 'Choisissez votre ' . strtolower($attribute_label);
    }
    return $args;
}

// ------------------------
// 5. Enqueue WooCommerce JS sur produit
// ------------------------
add_action('wp_enqueue_scripts', 'emoving_add_woocommerce_assets');
function emoving_add_woocommerce_assets() {
    if (is_product()) {
        wp_enqueue_script('wc-add-to-cart-variation');
    }
}

// ------------------------
// 6. Ajouter bouton EN/FR dans le menu
// ------------------------
function emoving_add_lang_switcher($items, $args) {
    if ($args->theme_location == 'header' && function_exists('pll_current_language')) {
        $current_lang = pll_current_language();
        $other_lang = ($current_lang === 'fr') ? 'en' : 'fr';

        if (is_singular()) {
            $other_lang_url = pll_get_post(get_the_ID(), $other_lang);
        } else {
            $other_lang_url = pll_home_url($other_lang);
        }

        if (!$other_lang_url) {
            $other_lang_url = home_url('/');
        }

        $items .= '<li class="menu-langue"><a href="' . esc_url($other_lang_url) . '?lang=' . $other_lang . '">' . strtoupper($other_lang) . '</a></li>';
    }
    return $items;
}
add_filter('wp_nav_menu_items', 'emoving_add_lang_switcher', 10, 2);

// ------------------------
// 7. Tawk.to FR/EN dynamique
// ------------------------
add_action('wp_footer', function() {
    $tawk_widgets = [
        'fr' => '68a343f77144d41921f0e58e/1j33985sc', // Widget FR
        'en' => '68a343f77144d41921f0e58e/1j3libiou', // Widget EN
    ];

    // Langue par défaut
    $lang = 'fr';

    // Détection via URL (?lang=fr|en)
    if (isset($_GET['lang']) && isset($tawk_widgets[$_GET['lang']])) {
        $lang = $_GET['lang'];
    }
    // Détection via Polylang si disponible
    elseif (function_exists('pll_current_language')) {
        $current = pll_current_language();
        $lang = ($current === 'en') ? 'en' : 'fr';
    }

    // Widget ID correspondant
    $widget_id = $tawk_widgets[$lang];
    ?>
    <!-- Tawk.to Chat -->
    <script type="text/javascript">
    var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
    (function(){
        var s1=document.createElement("script"),
            s0=document.getElementsByTagName("script")[0];
        s1.async=true;
        s1.src='https://embed.tawk.to/<?php echo $widget_id; ?>/default';
        s1.charset='UTF-8';
        s1.setAttribute('crossorigin','*');
        s0.parentNode.insertBefore(s1,s0);
    })();
    </script>

    <!-- Forcer z-index élevé -->
    <style>
    #tawkchat-container, 
    #tawkchat-minified-wrapper, 
    .tawk-min-container {
        z-index: 999999 !important;
    }
    </style>
    <?php
});

// ------------------------
// 8. Mise à jour dynamique du panier dans le header
// ------------------------
add_filter('woocommerce_add_to_cart_fragments', 'emoving_header_cart_fragment');
function emoving_header_cart_fragment($fragments) {
    ob_start(); ?>
    
    <a class="cart-contents" href="<?php echo wc_get_cart_url(); ?>" title="<?php _e( 'Voir le panier', 'emoving' ); ?>">
        <span class="cart-icon">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/cart.svg" alt="Panier">
        </span>
        <span class="cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
    </a>
    
    <?php
    $fragments['a.cart-contents'] = ob_get_clean();
    return $fragments;
}
