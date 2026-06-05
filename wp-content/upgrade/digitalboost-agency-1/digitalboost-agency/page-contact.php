<?php get_header(); ?>
<section class="page-hero"><div class="container"><h1>Contact</h1><p>Une question ? Envoyez-nous un message.</p></div></section>
<section class="section"><div class="container grid grid-2">
<div class="form-box">
<h2>Envoyer un message</h2>
<?php echo do_shortcode('[contact-form-7 id="CONTACT_ID" title="Formulaire de contact"]'); ?>
<p><em>Remplace CONTACT_ID par l’identifiant réel du formulaire Contact Form 7.</em></p>
</div>
<div class="card"><h2>Coordonnées</h2><p><strong>Email :</strong> contact@digitalboost.local</p><p><strong>Téléphone :</strong> 01 00 00 00 00</p><p><strong>Adresse :</strong> Paris, France</p></div>
</div></section>
<?php get_footer(); ?>
