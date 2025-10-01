<?php
/* Template Name: Our stores */
get_header();

// Retrieve stores from the CPT
$magasins = get_posts(['post_type' => 'magasin', 'posts_per_page' => -1]);
$store_data = [];

foreach ($magasins as $magasin) {
  $store_data[] = [
    'title' => get_the_title($magasin),
    'slug' => $magasin->post_name,
    'adresse' => get_field('adresse', $magasin->ID),
    'lat' => get_field('latitude', $magasin->ID),
    'lng' => get_field('longitude', $magasin->ID),
  ];
}

// Fonction traduction FR → EN pour les jours
function translate_days_to_en($text) {
  $days = [
    'Lundi' => 'Monday',
    'Mardi' => 'Tuesday',
    'Mercredi' => 'Wednesday',
    'Jeudi' => 'Thursday',
    'Vendredi' => 'Friday',
    'Samedi' => 'Saturday',
    'Dimanche' => 'Sunday',
  ];
  return strtr($text, $days);
}
?>

<script>window.emovingStores = <?php echo json_encode($store_data); ?>;</script>

<main class="store-page">
  <h1>Our stores</h1>

  <div class="store-container">
    <aside class="store-list">
      <div class="search-bar">
        <input type="text" placeholder="city, postcode, ..." id="search-store">
        <button>🔍</button>
      </div>
      <ul>
        <?php foreach ($magasins as $magasin) : ?>
          <li>
            <strong><?php echo esc_html(get_the_title($magasin)); ?></strong><br>
            <?php echo esc_html(get_field('adresse', $magasin->ID)); ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </aside>

    <section class="map">
      <div id="map" style="height: 600px;"></div>
    </section>
  </div>

  <?php foreach ($magasins as $magasin) :
    $slug = $magasin->post_name;
    $titre = get_the_title($magasin);
    $adresse = get_field('adresse', $magasin->ID);
    $telephone = get_field('telephone', $magasin->ID);
    $horaires = get_field('horaires', $magasin->ID);
    $status = get_field('status_ouverture', $magasin->ID);

    // Traduction FR → EN (statut)
    if ($status === 'Ouvert') $status_en = 'Open';
    elseif ($status === 'Fermé') $status_en = 'Closed';
    else $status_en = $status;

    // Traduction FR → EN (jours)
    $horaires_en = translate_days_to_en($horaires);
    ?>
    <div class="store-overlay" id="overlay-<?php echo esc_attr($slug); ?>">
      <div class="overlay-content">
        <button class="close-overlay">✖</button>
        <h2><span>Emoving</span><br><strong><?php echo esc_html($titre); ?></strong></h2>
        <p class="status <?php echo $status_en === 'Open' ? 'open' : 'closed'; ?>">
          ● <?php echo esc_html(strtolower($status_en)); ?>
        </p>
        <p><?php echo nl2br(esc_html($adresse)); ?></p>
        <a href="<?php echo esc_url('https://www.google.com/maps?q=' . urlencode($adresse)); ?>" class="btn-itineraire" target="_blank">Directions</a>
        <p class="phone"><?php echo esc_html($telephone); ?></p>
        <p class="hours"><?php echo nl2br(esc_html($horaires_en)); ?></p>
      </div>
    </div>
  <?php endforeach; ?>
</main>

<?php get_footer(); ?>
