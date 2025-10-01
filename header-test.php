<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="site-header">
    <div class="header-container">
        <div class="logo">
            <a href="<?php echo esc_url(home_url('/')); ?>">
                <?php bloginfo('name'); ?>
            </a>
        </div>

        <button class="menu-toggle" aria-label="Toggle menu">
            &#9776;
        </button>

        <div class="nav-and-cart">
            <nav class="main-navigation">
                <?php
                wp_nav_menu([
                    'theme_location' => 'header',
                    'container'      => false,
                    'menu_class'     => 'ul-header-menu',
                ]);
                ?>
            </nav>

            <div class="header-cart">
                <a class="cart-contents" href="<?php echo wc_get_cart_url(); ?>" title="<?php _e( 'Voir le panier', 'emoving' ); ?>">
                    <span class="cart-icon">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/panier.png" alt="Panier">
                    </span>
                    <span class="cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
                </a>
            </div>
        </div>
    </div>
</header>
