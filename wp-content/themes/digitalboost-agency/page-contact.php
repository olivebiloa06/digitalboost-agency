<?php get_header(); ?>

<section class="page-hero">
  <div class="container">
    <span class="tag">Contact</span>
    <h1>Contactez DigitalBoost Agency</h1>
    <p>Une question, un projet ou besoin d’un accompagnement ? Envoyez-nous un message.</p>
  </div>
</section>

<section class="section">
  <div class="container grid grid-2">

    <div>
      <h2>Parlons de votre projet</h2>
      <p>
        Nous accompagnons les PME, commerçants et indépendants dans la création
        de sites web, le référencement naturel et la stratégie digitale.
      </p>

      <div class="card">
        <h3>Informations</h3>
        <p><strong>Email :</strong> contact@digitalboost.fr</p>
        <p><strong>Téléphone :</strong> 01 23 45 67 89</p>
        <p><strong>Adresse :</strong> Paris, France</p>
      </div>

      <div class="card">
        <h3>Nos horaires</h3>
        <p>Lundi - Vendredi : 9h00 - 18h00</p>
        <p>Samedi : sur rendez-vous</p>
      </div>
    </div>

    <div class="form-box">
      <?php echo do_shortcode('[contact-form-7 id="bb3ac39" title="Formulaire de contact 1"]'); ?>
    </div>

  </div>
</section>

<?php get_footer(); ?>