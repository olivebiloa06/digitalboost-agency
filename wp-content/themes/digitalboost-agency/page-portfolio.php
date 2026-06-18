<?php get_header(); ?>

<section class="page-hero">
  <div class="container">
    <span class="tag">Nos réalisations</span>
    <h1>Découvrez nos projets digitaux</h1>
    <p>
      Chaque projet est conçu pour répondre à des objectifs précis :
      visibilité, acquisition de clients, prise de rendez-vous et croissance.
    </p>
  </div>
</section>

<section class="section">
  <div class="container">

    <div class="section-title">
      <h2>Projets récents</h2>
      <p>
        Une sélection de réalisations illustrant notre expertise en création
        de sites web, SEO et marketing digital.
      </p>
    </div>

    <div class="grid grid-2">

      <div class="card portfolio-card">
        <div class="portfolio-img">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/portfolio/restaurant.png" alt="Site vitrine du restaurant Le Gourmet Parisien">
        </div>

        <div class="content">
          <span class="tag">Restaurant</span>

          <h3>Le Gourmet Parisien</h3>

          <p>
            Création d'un site vitrine moderne permettant aux clients de consulter
            le menu, réserver une table et contacter rapidement le restaurant.
          </p>

          <p><strong>Objectif :</strong> augmenter les réservations en ligne.</p>

          <p><strong>Résultat :</strong> +35% de demandes de réservation.</p>

          <p><strong>Technologies :</strong> WordPress, Elementor, Contact Form 7.</p>

          <a href="#" class="btn">Voir le projet</a>
        </div>
      </div>

      <div class="card portfolio-card">
        <div class="portfolio-img">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/portfolio/coaching.png" alt="Site de coaching sportif FitLife Coaching">
        </div>

        <div class="content">
          <span class="tag">Coaching sportif</span>

          <h3>FitLife Coaching</h3>

          <p>
            Développement d'un site permettant aux clients de réserver des séances
            et découvrir les programmes sportifs.
          </p>

          <p><strong>Objectif :</strong> générer des rendez-vous qualifiés.</p>

          <p><strong>Résultat :</strong> +50% de prises de rendez-vous.</p>

          <p><strong>Technologies :</strong> WordPress, SEO, Simply Schedule Appointments.</p>

          <a href="#" class="btn">Voir le projet</a>
        </div>
      </div>

      <div class="card portfolio-card">
        <div class="portfolio-img">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/portfolio/medical.png" alt="Site du Cabinet Médical Horizon">
        </div>

        <div class="content">
          <span class="tag">Santé</span>

          <h3>Cabinet Médical Horizon</h3>

          <p>
            Site informatif présentant les spécialités médicales,
            les praticiens et les coordonnées du cabinet.
          </p>

          <p><strong>Objectif :</strong> rassurer les patients.</p>

          <p><strong>Résultat :</strong> meilleure visibilité locale.</p>

          <p><strong>Technologies :</strong> WordPress, Yoast SEO.</p>

          <a href="#" class="btn">Voir le projet</a>
        </div>
      </div>

      <div class="card portfolio-card">
        <div class="portfolio-img">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/portfolio/ecommerce.png" alt="Boutique e-commerce Urban Fashion">
        </div>

        <div class="content">
          <span class="tag">E-commerce</span>

          <h3>Urban Fashion</h3>

          <p>
            Création d'une boutique en ligne permettant la vente de vêtements
            et la gestion des commandes.
          </p>

          <p><strong>Objectif :</strong> développer les ventes en ligne.</p>

          <p><strong>Résultat :</strong> augmentation du chiffre d'affaires digital.</p>

          <p><strong>Technologies :</strong> WooCommerce, WordPress, SEO.</p>

          <a href="#" class="btn">Voir le projet</a>
        </div>
      </div>

    </div>

  </div>
</section>

<section class="section section-light">

  <div class="container">

    <div class="section-title">
      <h2>Nos chiffres</h2>
      <p>Des résultats qui reflètent notre engagement.</p>
    </div>

    <div class="stats">

      <div class="stat">
        <strong>50+</strong>
        Projets réalisés
      </div>

      <div class="stat">
        <strong>95%</strong>
        Clients satisfaits
      </div>

      <div class="stat">
        <strong>120%</strong>
        Croissance moyenne du trafic
      </div>

    </div>

  </div>

</section>

<section class="section">

  <div class="container">

    <div class="cta">
      <h2>Vous avez un projet ?</h2>

      <p>
        Parlons de vos objectifs et construisons ensemble une présence digitale performante.
      </p>

      <a href="<?php echo site_url('/demande-de-devis'); ?>" class="btn">
        Demander un devis
      </a>

    </div>

  </div>

</section>

<?php get_footer(); ?>
