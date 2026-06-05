<?php get_header(); ?>
<section class="page-hero"><div class="container"><h1>Demande de devis</h1><p>Décrivez votre projet et recevez une proposition adaptée.</p></div></section>
<section class="section"><div class="container"><div class="form-box">
<h2>Votre projet</h2>
<?php echo do_shortcode('[contact-form-7 id="DEVIS_ID" title="Demande de devis"]'); ?>
<p><em>Remplace DEVIS_ID par l’identifiant réel du formulaire Contact Form 7.</em></p>
</div></div></section>
<?php get_footer(); ?>
