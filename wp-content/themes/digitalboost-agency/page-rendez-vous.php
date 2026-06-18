<?php get_header(); ?>

<section class="page-hero">
  <div class="container">
    <span class="tag">Rendez-vous</span>
    <h1>Réservez un appel découverte gratuit</h1>
    <p>
      Échangez avec DigitalBoost Agency pendant 30 minutes pour clarifier votre besoin,
      définir vos objectifs et identifier la meilleure solution digitale.
    </p>
  </div>
</section>

<section class="section">
  <div class="container grid grid-2">

    <div>
      <h2>Un premier échange pour cadrer votre projet</h2>
      <p>
        Cet appel permet de mieux comprendre votre activité, vos objectifs,
        votre budget et les fonctionnalités dont vous avez besoin.
      </p>

      <div class="card">
        <h3>⏱ Durée</h3>
        <p>30 minutes, en visio ou par téléphone.</p>
      </div>

      <div class="card">
        <h3>🎯 Objectif</h3>
        <p>Identifier vos priorités : site vitrine, SEO, marketing digital, maintenance ou prise de rendez-vous en ligne.</p>
      </div>

      <div class="card">
        <h3>👥 Pour qui ?</h3>
        <p>PME, commerçants, indépendants, freelances et entrepreneurs souhaitant développer leur présence en ligne.</p>
      </div>

      <div class="card">
        <h3>📌 Après l’appel</h3>
        <p>Vous recevez une proposition claire avec les prochaines étapes, les délais et une estimation adaptée.</p>
      </div>
    </div>

    <div class="form-box">
      <h2>Choisissez un créneau</h2>
      <p>
        Sélectionnez une disponibilité pour planifier votre appel découverte.
      </p>

      <?php echo do_shortcode('[ssa_booking]'); ?>

      <p style="margin-top:20px;font-size:14px;color:#64748b;">
        Vos informations sont utilisées uniquement pour organiser le rendez-vous.
      </p>
    </div>

  </div>
</section>

<section class="section section-light">
  <div class="container">

    <div class="section-title">
      <h2>Comment se déroule l’échange ?</h2>
      <p>Un processus simple pour comprendre votre besoin rapidement.</p>
    </div>

    <div class="grid grid-3">
      <div class="card">
        <h3>1. Présentation</h3>
        <p>Vous présentez votre activité, votre cible et votre situation actuelle.</p>
      </div>

      <div class="card">
        <h3>2. Analyse du besoin</h3>
        <p>Nous identifions les fonctionnalités utiles : site, formulaire, SEO, blog, espace client ou devis.</p>
      </div>

      <div class="card">
        <h3>3. Proposition</h3>
        <p>Nous définissons une solution adaptée à vos objectifs et à votre budget.</p>
      </div>
    </div>

  </div>
</section>

<?php get_footer(); ?>