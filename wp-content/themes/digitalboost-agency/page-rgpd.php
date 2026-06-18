<?php get_header(); ?>

<section class="page-hero">
  <div class="container">
    <span class="tag">RGPD</span>
    <h1>RGPD et données personnelles</h1>
    <p>
      DigitalBoost Agency applique une démarche transparente concernant la collecte,
      l’utilisation et la protection des données personnelles.
    </p>
  </div>
</section>

<section class="section">
  <div class="container legal-content">

    <div class="card">
      <h2>1. Objectif de cette page</h2>
      <p>
        Cette page explique comment DigitalBoost Agency collecte, utilise, conserve
        et protège les données personnelles transmises via le site.
      </p>
      <p>
        Elle s’inscrit dans une démarche de conformité au Règlement Général sur la Protection
        des Données, aussi appelé RGPD.
      </p>
    </div>

    <div class="card">
      <h2>2. Données collectées</h2>
      <p>Le site peut collecter les informations suivantes :</p>
      <ul>
        <li>Nom et prénom</li>
        <li>Adresse e-mail</li>
        <li>Numéro de téléphone</li>
        <li>Nom de l’entreprise</li>
        <li>Type de projet demandé</li>
        <li>Budget estimé</li>
        <li>Message envoyé via les formulaires</li>
        <li>Données liées à la création de compte utilisateur</li>
      </ul>
    </div>

    <div class="card">
      <h2>3. Moyens de collecte</h2>
      <p>Les données peuvent être collectées via :</p>
      <ul>
        <li>Le formulaire de contact</li>
        <li>Le formulaire de demande de devis</li>
        <li>La page de prise de rendez-vous</li>
        <li>La création d’un compte client</li>
        <li>La connexion à l’espace client</li>
      </ul>
    </div>

    <div class="card">
      <h2>4. Finalités du traitement</h2>
      <p>Les données collectées sont utilisées uniquement pour :</p>
      <ul>
        <li>Répondre aux demandes des visiteurs</li>
        <li>Préparer une proposition commerciale ou un devis</li>
        <li>Organiser un rendez-vous</li>
        <li>Assurer le suivi des projets clients</li>
        <li>Gérer les comptes utilisateurs</li>
        <li>Améliorer l’expérience utilisateur sur le site</li>
      </ul>
    </div>

    <div class="card">
      <h2>5. Base légale du traitement</h2>
      <p>
        Le traitement des données repose sur l’intérêt légitime de DigitalBoost Agency
        à répondre aux demandes reçues, ainsi que sur le consentement de l’utilisateur
        lorsqu’il remplit volontairement un formulaire.
      </p>
    </div>

    <div class="card">
      <h2>6. Conservation des données</h2>
      <p>
        Les données sont conservées uniquement pendant la durée nécessaire au traitement
        des demandes et au suivi de la relation client.
      </p>
      <p>
        Dans le cadre de ce projet local, les données peuvent être stockées dans une base
        MySQL locale afin de simuler le fonctionnement d’un site professionnel.
      </p>
    </div>

    <div class="card">
      <h2>7. Stockage et sécurité</h2>
      <p>
        Les données collectées sont stockées dans la base de données WordPress locale
        et peuvent être utilisées pour alimenter un espace client ou un tableau de suivi.
      </p>
      <p>
        DigitalBoost Agency met en place des mesures de sécurité raisonnables :
      </p>
      <ul>
        <li>Authentification des utilisateurs</li>
        <li>Gestion des rôles WordPress</li>
        <li>Accès administrateur limité</li>
        <li>Sauvegardes du site</li>
        <li>Mises à jour régulières du thème et des plugins</li>
      </ul>
    </div>

    <div class="card">
      <h2>8. Partage des données</h2>
      <p>
        Les données collectées ne sont pas vendues, louées ou transmises à des tiers
        à des fins commerciales.
      </p>
      <p>
        Elles sont utilisées uniquement dans le cadre de la gestion des demandes envoyées
        via le site.
      </p>
    </div>

    <div class="card">
      <h2>9. Droits des utilisateurs</h2>
      <p>
        Conformément au RGPD, chaque utilisateur dispose des droits suivants :
      </p>
      <ul>
        <li>Droit d’accès à ses données</li>
        <li>Droit de rectification</li>
        <li>Droit de suppression</li>
        <li>Droit d’opposition au traitement</li>
        <li>Droit à la limitation du traitement</li>
        <li>Droit à la portabilité des données</li>
      </ul>
      <p>
        Pour exercer ces droits, l’utilisateur peut contacter DigitalBoost Agency à l’adresse :
        <strong>contact@digitalboost.fr</strong>
      </p>
    </div>

    <div class="card">
      <h2>10. Cookies</h2>
      <p>
        Le site peut utiliser des cookies techniques nécessaires au fonctionnement de WordPress,
        ainsi que des cookies de confort liés à l’expérience utilisateur.
      </p>
      <p>
        Une page dédiée explique l’utilisation des cookies.
      </p>
      <a href="<?php echo site_url('/cookies'); ?>" class="btn btn-outline">
        Voir la politique de cookies
      </a>
    </div>

    <div class="card">
      <h2>11. Contact</h2>
      <p>
        Pour toute question concernant les données personnelles ou la conformité RGPD,
        vous pouvez contacter DigitalBoost Agency.
      </p>
      <p><strong>Email :</strong> contact@digitalboost.fr</p>
      <p><strong>Adresse :</strong> Paris, France</p>
    </div>

  </div>
</section>

<?php get_footer(); ?>