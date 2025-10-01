<?php
// Ajouter le widget Tawk.to en fonction de la langue
add_action('wp_footer', function () {
    // Récupérer la langue courante (ex: 'fr' ou 'en')
    $lang = function_exists('pll_current_language') ? pll_current_language() : 'fr';

    if ($lang === 'fr') {
        // Script du widget FR
        ?>
        <!-- Start of Tawk.to Script FR -->
        <script type="text/javascript">
        var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
        (function(){
            var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
            s1.async=true;
            s1.src='https://embed.tawk.to/TON_ID_WIDGET_FR/1xxxxx';
            s1.charset='UTF-8';
            s1.setAttribute('crossorigin','*');
            s0.parentNode.insertBefore(s1,s0);
        })();
        </script>
        <!-- End of Tawk.to Script FR -->
        <?php
    } elseif ($lang === 'en') {
        // Script du widget EN
        ?>
        <!-- Start of Tawk.to Script EN -->
        <script type="text/javascript">
        var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
        (function(){
            var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
            s1.async=true;
            s1.src='https://embed.tawk.to/TON_ID_WIDGET_EN/1yyyyy';
            s1.charset='UTF-8';
            s1.setAttribute('crossorigin','*');
            s0.parentNode.insertBefore(s1,s0);
        })();
        </script>
        <!-- End of Tawk.to Script EN -->
        <?php
    }
});
