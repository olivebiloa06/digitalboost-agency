<?php get_header(); ?>
<section class="page-hero"><div class="container"><h1>Portfolio</h1><p>Quelques exemples de projets réalisés pour différents secteurs.</p></div></section>
<section class="section"><div class="container grid grid-4">
<?php $projects=[['Restaurant local','Créer un site vitrine avec menu et contact.','Améliorer la visibilité locale.','Meilleure présentation des offres.'],['Coach sportif','Construire une page de conversion.','Générer des demandes de coaching.','Formulaire et CTA visibles.'],['Cabinet médical','Présenter les services clairement.','Rassurer les patients.','Navigation simple et contenu structuré.'],['Boutique e-commerce','Valoriser les produits.','Préparer une stratégie d’acquisition.','Parcours utilisateur plus clair.']]; foreach($projects as $p): ?>
<div class="card portfolio-card"><div class="portfolio-img"></div><div class="content"><h3><?php echo $p[0]; ?></h3><p><strong>Description :</strong> <?php echo $p[1]; ?></p><p><strong>Objectif :</strong> <?php echo $p[2]; ?></p><p><strong>Résultat :</strong> <?php echo $p[3]; ?></p></div></div>
<?php endforeach; ?>
</div></section>
<?php get_footer(); ?>
