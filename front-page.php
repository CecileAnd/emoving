<?php
get_header();

/**
 * Détection de langue robuste :
 * - Si Polylang est actif, on prend la langue courante du slug (/en/ -> "en")
 * - Sinon, on accepte ?lang=en dans l’URL
 * - Par défaut : "fr"
 */
$lang = 'fr_fr';
if (function_exists('pll_current_language')) {
    $pll = pll_current_language('slug');
    if ($pll) { $lang = $pll; }
} elseif (isset($_GET['lang']) && $_GET['lang'] === 'en') {
    $lang = 'en';
}
$is_en = ($lang === 'en');

/**
 * Tous les contenus ACF sont stockés sur le post 111.
 * FR = champs sans suffixe
 * EN = champs suffixés _en
 */
$post_id = 111;

/**
 * Helpers langue pour ACF
 * - acf_lang()      : retourne le champ _en si on est en EN et qu’il existe/est rempli, sinon fallback FR
 * - acf_img_lang()  : idem pour les images (array ACF), fallback FR si vide
 */
function acf_lang($base, $post_id, $is_en) {
    if ($is_en) {
        $val_en = get_field($base . '_en', $post_id);
        // on considère vide: null/false/''/array vide
        if (! (is_null($val_en) || $val_en === false || $val_en === '' || (is_array($val_en) && empty($val_en))) ) {
            return $val_en;
        }
    }
    return get_field($base, $post_id);
}
function acf_img_lang($base, $post_id, $is_en) {
    $img = acf_lang($base, $post_id, $is_en);
    if (is_array($img) && !empty($img['url'])) return $img;
    // ultime fallback FR explicite
    $img_fr = get_field($base, $post_id);
    return (is_array($img_fr) && !empty($img_fr['url'])) ? $img_fr : null;
}

/* ------------------------------------------------------------------
   Bloc "autonomie urbaine" (titres, textes, images colonnes)
-------------------------------------------------------------------*/
$titre_principal       = acf_lang('titre_principal', $post_id, $is_en);
$sous_titre            = acf_lang('sous_titre', $post_id, $is_en);
$titre_colonne_gauche  = acf_lang('titre_colonne_gauche', $post_id, $is_en);
$texte_colonne_gauche  = acf_lang('texte_colonne_gauche', $post_id, $is_en);
$image_colonne_gauche  = acf_img_lang('image_colonne_gauche', $post_id, $is_en);
$titre_colonne_droite  = acf_lang('titre_colonne_droite', $post_id, $is_en);
$texte_colonne_droite  = acf_lang('texte_colonne_droite', $post_id, $is_en);
$image_colonne_droite  = acf_img_lang('image_colonne_droite', $post_id, $is_en);

/* ------------------------------------------------------------------
   Blocs dynamiques 1 & 2 (titre_X, texte_X, image_X, inverser_X)
   => pris sur le post 111 en FR / EN (_en)
-------------------------------------------------------------------*/
$blocs = [];
for ($i = 1; $i <= 2; $i++) {
    $blocs[$i] = [
        'titre'   => acf_lang("titre_$i",  $post_id, $is_en),
        'texte'   => acf_lang("texte_$i",  $post_id, $is_en),
        'image'   => acf_img_lang("image_$i", $post_id, $is_en),
        // inverser_X est généralement commun ; on accepte aussi une variante _en si tu l’as créée
        'inverse' => (function() use ($i, $post_id, $is_en) {
            $val = get_field("inverser_$i", $post_id);
            if ($is_en) {
                $val_en = get_field("inverser_{$i}_en", $post_id);
                if (!is_null($val_en)) return (bool)$val_en;
            }
            return (bool)$val;
        })(),
    ];
}

/* ------------------------------------------------------------------
   Slider : tu utilises une galerie avec l’ID 91 (Real Media Library ?)
   On garde comme avant, avec fallback simple.
   Si tu as des métas ACF "title_en" / "caption_en" sur les pièces jointes,
   dé-commente acf_lang_media() ci-dessous et utilise-le.
-------------------------------------------------------------------*/

$gallery_id = 91;
$serialized = get_post_meta($gallery_id, '_rl_images', true);
$data = maybe_unserialize($serialized);
$images_ids = [];
if (!empty($data['media']['attachments']['ids']) && is_array($data['media']['attachments']['ids'])) {
    $images_ids = $data['media']['attachments']['ids'];
}

// (Optionnel) Tenter des titres/légendes traduits via ACF sur la PJ
function acf_lang_media($base, $attachment_id, $is_en) {
    if ($is_en) {
        $v = get_field($base . '_en', $attachment_id);
        if (!empty($v)) return $v;
    }
    return get_field($base, $attachment_id);
}

?>

<!-- <?php if ($images_ids): ?>
  <div class="custom-slider swiper">
    <div class="swiper-wrapper">
      <?php foreach ($images_ids as $image_id):
        $img_url = wp_get_attachment_image_url($image_id, 'full');
        $img_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);
        // Basique : on garde le titre/légende WP (non multilingue)
        $title   = get_the_title($image_id);
        $caption = wp_get_attachment_caption($image_id);

        // (Optionnel) si tu as ACF sur médias : dé-commente
        // $title   = acf_lang_media('title',   $image_id, $is_en) ?: $title;
        // $caption = acf_lang_media('caption', $image_id, $is_en) ?: $caption;
      ?>
        <div class="swiper-slide">
          <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($img_alt); ?>">
          <div class="slide-caption">
            <?php if ($title):   ?><h2><?php echo esc_html($title); ?></h2><?php endif; ?>
            <?php if ($caption): ?><p><?php echo esc_html($caption); ?></p><?php endif; ?>
            <a href="#" class="btn"><?php echo $is_en ? 'Discover' : 'Découvrir'; ?></a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="swiper-button-prev"></div>
    <div class="swiper-button-next"></div>
    <div class="swiper-pagination"></div>
  </div>
<?php endif; ?> -->

<?php if ($images_ids): ?>
  <div class="custom-slider swiper">
    <div class="swiper-wrapper">
      <?php foreach ($images_ids as $image_id):
        $img_url    = wp_get_attachment_image_url($image_id, 'full');
        $img_alt    = get_post_meta($image_id, '_wp_attachment_image_alt', true);
        $title      = get_the_title($image_id);
        $caption    = wp_get_attachment_caption($image_id); // FR
        $desc       = get_post_field('post_content', $image_id); // EN dans Description
        $text_slide = ($lang === 'en') ? $desc : $caption;
      ?>
        <div class="swiper-slide">
          <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($img_alt); ?>">
          <div class="slide-caption">
            <h2><?php echo esc_html($title); ?></h2>
            <p><?php echo esc_html($text_slide); ?></p>
            <a href="#" class="btn"><?php echo $lang === 'en' ? 'Discover' : 'Découvrir'; ?></a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="swiper-button-prev"></div>
    <div class="swiper-button-next"></div>
    <div class="swiper-pagination"></div>
  </div>
<?php endif; ?>


<?php foreach ($blocs as $bloc): ?>
  <?php if ($bloc['titre'] || $bloc['texte'] || $bloc['image']): ?>
    <section class="section">
      <div class="container row <?php echo $bloc['inverse'] ? 'reverse' : ''; ?>">
        <div class="text">
          <?php if ($bloc['titre']) echo '<h2>' . esc_html($bloc['titre']) . '</h2>'; ?>
          <?php if ($bloc['texte']) echo '<p>'  . esc_html($bloc['texte']) . '</p>'; ?>
        </div>
        <div class="image">
          <?php if ($bloc['image']): ?>
            <img src="<?php echo esc_url($bloc['image']['url']); ?>" alt="<?php echo esc_attr($bloc['image']['alt'] ?? ''); ?>">
          <?php endif; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>
<?php endforeach; ?>

<!-- Bloc autonomie urbaine -->
<?php if ($titre_principal || $sous_titre || $titre_colonne_gauche || $titre_colonne_droite || $image_colonne_gauche || $image_colonne_droite): ?>
<section class="autonomie-urbaine">
  <div class="container">
    <?php if ($titre_principal): ?>
      <h2 style="text-align: center; color: #0AA100;"><?php echo esc_html($titre_principal); ?></h2>
    <?php endif; ?>
    <?php if ($sous_titre): ?>
      <p style="text-align: center;"><?php echo esc_html($sous_titre); ?></p>
    <?php endif; ?>

    <div class="flex-container" style="display:flex; gap:40px; margin-top:40px;">
      <div class="col" style="flex:1;">
        <?php if ($titre_colonne_gauche): ?><h3><?php echo esc_html($titre_colonne_gauche); ?></h3><?php endif; ?>
        <?php if ($texte_colonne_gauche): ?><p><?php echo esc_html($texte_colonne_gauche); ?></p><?php endif; ?>
        <?php if ($image_colonne_gauche): ?>
          <img src="<?php echo esc_url($image_colonne_gauche['url']); ?>" alt="<?php echo esc_attr($image_colonne_gauche['alt'] ?? ''); ?>" style="width:100%; height:auto;" />
        <?php endif; ?>
      </div>
      <div class="col" style="flex:1;">
        <?php if ($titre_colonne_droite): ?><h3><?php echo esc_html($titre_colonne_droite); ?></h3><?php endif; ?>
        <?php if ($texte_colonne_droite): ?><p><?php echo esc_html($texte_colonne_droite); ?></p><?php endif; ?>
        <?php if ($image_colonne_droite): ?>
          <img src="<?php echo esc_url($image_colonne_droite['url']); ?>" alt="<?php echo esc_attr($image_colonne_droite['alt'] ?? ''); ?>" style="width:100%; height:auto;" />
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- CTA vélo -->
<section class="cta-velo">
  <div class="container">
    <p class="cta-velo__texte">
      <?php echo $is_en
        ? 'Buy your Emoving electric bike: choose reliability, comfort and a strong in-store after-sales warranty!'
        : 'Achetez votre vélo électrique Emoving&nbsp;: choisissez la fiabilité, le confort et une garantie SAV performante en <em>magasin</em>&nbsp;!'; ?>
    </p>
    <a href="http://emoving.local/produit/himiway/" class="cta-velo__bouton">
      <?php echo $is_en ? 'Discover our bike' : 'Découvrir notre vélo'; ?>
    </a>
  </div>
</section>

<!-- Bannière avis -->
<?php $background_url = get_template_directory_uri() . '/assets/images/homme-sur-velo-vers-droite.jpg'; ?>
<section class="banner-avis">
  <div class="banner-avis__background" style="background-image:url('<?php echo esc_url($background_url); ?>');">
    <div class="banner-avis__content">
      <h2 class="banner-avis__title">
        <?php echo $is_en
          ? 'The ideal all-terrain bike for riders who want to let loose anywhere'
          : 'Le vélo tout-terrain idéal pour les rideurs cherchant à se défouler partout'; ?>
      </h2>
      <div class="banner-avis__review">
        <div class="stars">★★★★</div>
        <div class="review-source">- vélomag -</div>
      </div>
    </div>
  </div>
</section>

<!-- CTA trottinette -->
<section class="cta-trottinette">
  <div class="container">
    <h3><?php echo $is_en ? 'Afraid of commitment?' : 'Peur de l\'engagement ?'; ?></h3>
    <p class="cta-trottinette__texte">
      <?php echo $is_en
        ? 'If after 30 days you love it and can’t live without it, great — the streets are yours. Otherwise, return it with no hassle. No judgment. No worries. Simple.'
        : 'Si après 30 jours, vous l\'aimez et ne pouvez vivre sans elle, bravo, les rues sont à vous. Sinon, retournez-la sans problème. Pas de jugement. Pas de soucis. Tout simplement.'; ?>
    </p>
    <a href="#" class="cta-trottinette__bouton">
      <?php echo $is_en ? 'Discover our scooter' : 'Découvrir notre trottinette'; ?>
    </a>
  </div>
</section>

<!-- Image fullwidth -->
<section class="image-fullwidth">
  <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/trottinette.jpg" alt="<?php echo $is_en ? 'Electric scooter' : 'Trottinette électrique'; ?>" />
</section>

<?php get_footer(); ?>
