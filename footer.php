<footer class="pied-de-page">
    <?php 
    wp_nav_menu([
        'theme_location' => 'footer',
        'container' => false,
        'menu_class' => 'ul-pied-de-page',
        'menu_id' => 'pied-de-page',
    ]); 

    // Ajout du sélecteur de langue
    echo do_shortcode('[language-switcher]');
    ?>
</footer>

<?php 
get_template_part('template-parts/modal-contact'); 
do_action('woocommerce_after_main_content'); 
?>

<?php wp_footer(); ?>
