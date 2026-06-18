
<?php
/* Template Name: Tarifs */
get_header();
?>
 
<section class="page-hero">
  <div class="container">
    <span class="tag">Nos tarifs</span>
    <h1>Des tarifs clairs, sans surprise</h1>
    <p>Choisissez la formule adaptée à votre activité. Tous nos prix sont fixes et détaillés dans un devis avant tout engagement.</p>
  </div>
</section>
 
<section class="section">
  <div class="container">
 
    <div class="grid grid-4 pricing-grid">
 
      <div class="card pricing-card">
        <span class="tag">Essentiel</span>
        <h3>Site vitrine</h3>
        <p class="pricing-amount">690€</p>
        <p class="pricing-sub">Paiement unique</p>
        <ul class="pricing-list">
          <li>✔ Jusqu'à 5 pages</li>
          <li>✔ Design responsive</li>
          <li>✔ Formulaire de contact</li>
          <li>✔ Optimisation mobile</li>
          <li>✔ 1 révision incluse</li>
        </ul>
        <a href="<?php echo site_url('/demande-de-devis'); ?>" class="btn btn-outline">Demander un devis</a>
      </div>
 
      <div class="card pricing-card pricing-popular">
        <span class="pricing-badge">Le plus demandé</span>
        <span class="tag">Pro</span>
        <h3>Site vitrine + SEO</h3>
        <p class="pricing-amount">980€</p>
        <p class="pricing-sub">Paiement unique</p>
        <ul class="pricing-list">
          <li>✔ Jusqu'à 8 pages</li>
          <li>✔ Référencement Yoast inclus</li>
          <li>✔ Design responsive premium</li>
          <li>✔ Formulaires avancés</li>
          <li>✔ Google Analytics installé</li>
          <li>✔ 2 révisions incluses</li>
        </ul>
        <a href="<?php echo site_url('/demande-de-devis'); ?>" class="btn btn-glow-blue">Demander un devis</a>
      </div>
 
      <div class="card pricing-card">
        <span class="tag">E-commerce</span>
        <h3>Boutique en ligne</h3>
        <p class="pricing-amount">1 490€</p>
        <p class="pricing-sub">Paiement unique</p>
        <ul class="pricing-list">
          <li>✔ Catalogue produits illimité</li>
          <li>✔ WooCommerce configuré</li>
          <li>✔ Paiement sécurisé en ligne</li>
          <li>✔ Gestion des commandes</li>
          <li>✔ Formation à l'administration</li>
        </ul>
        <a href="<?php echo site_url('/demande-de-devis'); ?>" class="btn btn-outline">Demander un devis</a>
      </div>
 
      <div class="card pricing-card">
        <span class="tag">Récurrent</span>
        <h3>Maintenance</h3>
        <p class="pricing-amount">79€<span class="pricing-period">/mois</span></p>
        <p class="pricing-sub">Sans engagement</p>
        <ul class="pricing-list">
          <li>✔ Sauvegardes hebdomadaires</li>
          <li>✔ Mises à jour WordPress</li>
          <li>✔ Surveillance sécurité</li>
          <li>✔ Support technique réactif</li>
          <li>✔ Rapport mensuel</li>
        </ul>
        <a href="<?php echo site_url('/demande-de-devis'); ?>" class="btn btn-outline">Demander un devis</a>
      </div>
 
    </div>
 
  </div>
</section>
 
<!-- ===== SERVICES À LA CARTE ===== -->
<section class="section section-light">
  <div class="container">
    <div class="section-title">
      <h2>Services complémentaires</h2>
      <p>À ajouter selon vos besoins spécifiques.</p>
    </div>
 
    <div class="grid grid-3">
      <div class="card pricing-addon">
        <h4>Référencement SEO seul</h4>
        <p>Optimisation complète d'un site déjà existant.</p>
        <p class="price">À partir de 290€</p>
      </div>
      <div class="card pricing-addon">
        <h4>Marketing digital</h4>
        <p>Stratégie réseaux sociaux et campagnes publicitaires.</p>
        <p class="price">À partir de 390€</p>
      </div>
      <div class="card pricing-addon">
        <h4>Refonte graphique</h4>
        <p>Modernisation d'un site existant, nouvelle interface.</p>
        <p class="price">À partir de 590€</p>
      </div>
    </div>
  </div>
</section>
 
<!-- ===== GARANTIES ===== -->
<section class="section">
  <div class="container">
    <div class="pricing-guarantees">
      <div class="guarantee-item">
        <div class="guarantee-icon">📄</div>
        <h4>Devis gratuit</h4>
        <p>Sans engagement, sous 48h</p>
      </div>
      <div class="guarantee-item">
        <div class="guarantee-icon">🔒</div>
        <h4>Tarifs fixes</h4>
        <p>Aucun coût caché en cours de projet</p>
      </div>
      <div class="guarantee-item">
        <div class="guarantee-icon">💳</div>
        <h4>Paiement échelonné</h4>
        <p>Possibilité de payer en plusieurs fois</p>
      </div>
      <div class="guarantee-item">
        <div class="guarantee-icon">🤝</div>
        <h4>Satisfait ou révisé</h4>
        <p>Révisions incluses selon la formule</p>
      </div>
    </div>
  </div>
</section>
 
<!-- ===== CTA ===== -->
<section class="section">
  <div class="container">
    <div class="cta">
      <h2>Une question sur nos tarifs ?</h2>
      <p>Contactez-nous pour discuter de votre projet et obtenir un devis personnalisé et gratuit.</p>
      <a href="<?php echo site_url('/demande-de-devis'); ?>" class="btn btn-glow">Obtenir mon devis gratuit</a>
    </div>
  </div>
</section>
 
<?php get_footer(); ?>
 