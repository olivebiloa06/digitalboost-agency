<?php
get_header();

global $wpdb;

$table = $wpdb->prefix . 'digitalboost_leads';

$wpdb->query("CREATE TABLE IF NOT EXISTS $table (
  id INT NOT NULL AUTO_INCREMENT,
  entreprise VARCHAR(255) NOT NULL,
  nom VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  telephone VARCHAR(50),
  service_demande VARCHAR(150),
  budget VARCHAR(100),
  delai VARCHAR(100),
  message TEXT,
  statut VARCHAR(100) DEFAULT 'Nouveau',
  date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
)");

$success = '';
$error = '';
$debug = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['digitalboost_quote_submit'])) {

    $insert = $wpdb->insert(
        $table,
        [
            'entreprise'      => sanitize_text_field($_POST['entreprise'] ?? ''),
            'nom'             => sanitize_text_field($_POST['nom'] ?? ''),
            'email'           => sanitize_email($_POST['email'] ?? ''),
            'telephone'       => sanitize_text_field($_POST['telephone'] ?? ''),
            'service_demande' => sanitize_text_field($_POST['service_demande'] ?? ''),
            'budget'          => sanitize_text_field($_POST['budget'] ?? ''),
            'delai'           => sanitize_text_field($_POST['delai'] ?? ''),
            'message'         => sanitize_textarea_field($_POST['message'] ?? ''),
            'statut'          => 'Nouveau'
        ],
        ['%s','%s','%s','%s','%s','%s','%s','%s','%s']
    );

    $debug = 'Base utilisée : ' . $wpdb->dbname . '<br>' .
             'Table utilisée : ' . $table . '<br>' .
             'Dernier ID inséré : ' . $wpdb->insert_id . '<br>' .
             'Erreur SQL : ' . $wpdb->last_error;

    if ($insert !== false) {
        $success = 'Votre demande de devis a bien été enregistrée.';
    } else {
        $error = 'Erreur SQL : ' . $wpdb->last_error;
    }
}
?>

<section class="section">
  <div class="container grid grid-2">

    <div>
      <h1>Demande de devis</h1>
      <p>Remplissez ce formulaire pour envoyer votre demande.</p>

      <div class="card">
        <h3>Après l’envoi</h3>
        <ul>
          <li>Votre demande est enregistrée.</li>
          <li>L’administrateur peut la consulter.</li>
          <li>Un devis peut être préparé.</li>
          <li>Un contrat pourra ensuite être généré.</li>
        </ul>
      </div>
    </div>

    <div class="form-box">

      <?php if ($success) : ?>
        <div class="alert-success"><?php echo esc_html($success); ?></div>
      <?php endif; ?>

      <?php if ($error) : ?>
        <div class="alert-error"><?php echo esc_html($error); ?></div>
      <?php endif; ?>

      <?php if ($debug) : ?>
        <div style="background:#eef2ff;padding:15px;margin-bottom:20px;border-radius:12px;">
          <?php echo wp_kses_post($debug); ?>
        </div>
      <?php endif; ?>

      <form method="post">

        <label>Nom de l'entreprise</label>
        <input type="text" name="entreprise" required>

        <label>Nom du contact</label>
        <input type="text" name="nom" required>

        <label>E-mail</label>
        <input type="email" name="email" required>

        <label>Téléphone</label>
        <input type="text" name="telephone">

        <label>Service souhaité</label>
        <select name="service_demande" required>
          <option value="">Choisir un service</option>
          <option value="Création de site vitrine">Création de site vitrine</option>
          <option value="Boutique e-commerce">Boutique e-commerce</option>
          <option value="SEO">SEO</option>
          <option value="Marketing digital">Marketing digital</option>
          <option value="Maintenance WordPress">Maintenance WordPress</option>
          <option value="Refonte graphique">Refonte graphique</option>
        </select>

        <label>Budget estimé</label>
        <select name="budget" required>
          <option value="">Choisir un budget</option>
          <option value="Moins de 1000€">Moins de 1000€</option>
          <option value="1000€ - 3000€">1000€ - 3000€</option>
          <option value="3000€ - 5000€">3000€ - 5000€</option>
          <option value="Plus de 5000€">Plus de 5000€</option>
        </select>

        <label>Délai souhaité</label>
        <select name="delai" required>
          <option value="">Choisir un délai</option>
          <option value="Urgent">Urgent</option>
          <option value="1 mois">1 mois</option>
          <option value="2 à 3 mois">2 à 3 mois</option>
          <option value="Flexible">Flexible</option>
        </select>

        <label>Description du projet</label>
        <textarea name="message" required></textarea>

        <button type="submit" name="digitalboost_quote_submit" value="1" class="btn">
          Envoyer ma demande
        </button>

      </form>

    </div>
  </div>
</section>

<?php get_footer(); ?>