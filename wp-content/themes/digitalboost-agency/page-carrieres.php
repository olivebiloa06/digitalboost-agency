<?php
/* Template Name: Carrières */
get_header();
?>
 
<section class="page-hero">
  <div class="container">
    <span class="tag">Carrières</span>
    <h1>Rejoignez l'équipe DigitalBoost</h1>
    <p>Nous recherchons régulièrement des talents passionnés par le digital pour accompagner notre croissance.</p>
  </div>
</section>
 
<section class="section">
  <div class="container">
    <div class="section-title">
      <h2>Pourquoi nous rejoindre ?</h2>
      <p>Une agence à taille humaine où chaque collaborateur a un impact réel.</p>
    </div>
 
    <div class="grid grid-4">
      <div class="card card-hover">
        <div class="card-icon">🚀</div>
        <h3>Projets variés</h3>
        <p>Travaillez sur des projets diversifiés : sites vitrines, e-commerce, SEO et stratégie digitale.</p>
      </div>
      <div class="card card-hover">
        <div class="card-icon">🎯</div>
        <h3>Autonomie</h3>
        <p>Une grande liberté dans l'organisation de votre travail et la gestion de vos missions.</p>
      </div>
      <div class="card card-hover">
        <div class="card-icon">📚</div>
        <h3>Formation continue</h3>
        <p>Accès à des formations régulières pour rester à jour sur les outils et tendances du digital.</p>
      </div>
      <div class="card card-hover">
        <div class="card-icon">🏡</div>
        <h3>Télétravail</h3>
        <p>Organisation flexible avec possibilité de travailler à distance selon les missions.</p>
      </div>
    </div>
  </div>
</section>
 
<section class="section section-light">
  <div class="container">
    <div class="section-title">
      <h2>Postes ouverts</h2>
      <p>Découvrez nos opportunités actuelles.</p>
    </div>
 
    <div class="job-list">
 
      <div class="job-item">
        <div class="job-info">
          <h3>Développeur WordPress</h3>
          <div class="job-tags">
            <span class="job-tag">CDI</span>
            <span class="job-tag">Télétravail partiel</span>
            <span class="job-tag">Paris</span>
          </div>
          <p>Vous interviendrez sur la conception et le développement de sites WordPress sur-mesure pour nos clients PME et indépendants.</p>
        </div>
        <a href="<?php echo site_url('/contact'); ?>" class="btn btn-outline">Postuler</a>
      </div>
 
      <div class="job-item">
        <div class="job-info">
          <h3>Chargé(e) de projet digital</h3>
          <div class="job-tags">
            <span class="job-tag">Alternance</span>
            <span class="job-tag">Hybride</span>
            <span class="job-tag">Paris</span>
          </div>
          <p>Vous accompagnez les clients de la prise de besoin jusqu'à la livraison du projet, en lien avec les équipes techniques.</p>
        </div>
        <a href="<?php echo site_url('/contact'); ?>" class="btn btn-outline">Postuler</a>
      </div>
 
      <div class="job-item">
        <div class="job-info">
          <h3>Consultant SEO</h3>
          <div class="job-tags">
            <span class="job-tag">Freelance</span>
            <span class="job-tag">Télétravail</span>
          </div>
          <p>Vous réalisez des audits SEO et mettez en place des stratégies de référencement pour nos clients.</p>
        </div>
        <a href="<?php echo site_url('/contact'); ?>" class="btn btn-outline">Postuler</a>
      </div>
 
    </div>
  </div>
</section>
 
<section class="section">
  <div class="container">
    <div class="cta">
      <h2>Aucune offre ne correspond à votre profil ?</h2>
      <p>Envoyez-nous une candidature spontanée, nous étudions chaque profil avec attention.</p>
      <a href="<?php echo site_url('/contact'); ?>" class="btn btn-glow">Envoyer ma candidature</a>
    </div>
  </div>
</section>
 
<?php get_footer(); ?>