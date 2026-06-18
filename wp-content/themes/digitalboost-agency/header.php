<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-8RYR2JP3HM"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-8RYR2JP3HM');
  </script>

  <?php wp_head(); ?>

  <!-- Particules animées pour les page-hero (services, portfolio, contact, etc.) -->
  <script src="<?php echo get_template_directory_uri(); ?>/assets/particles-bg.js" defer></script>
</head>

<body <?php body_class(); ?>>

<!-- Arrière-plan vidéo global du site -->
<div class="site-bg-video" aria-hidden="true">
  <video autoplay muted loop playsinline preload="auto"
    poster="<?php echo get_template_directory_uri(); ?>/wp-content/uploads/0_Abstract_Background_Technology_3840x2160.jpg">
    <source src="<?php echo get_template_directory_uri(); ?>/wp-content/uploads/0_Abstract_Background_Technology_3840x2160.mp4" type="video/mp4">
  </video>
  <div class="site-bg-overlay"></div>
</div>

<header class="site-header">
  <div class="container nav">

    <a href="<?php echo home_url(); ?>" class="logo">
      Digital<span>Boost</span>
    </a>

    <nav class="main-nav">
      <a href="<?php echo site_url('/'); ?>">Accueil</a>
      <a href="<?php echo site_url('/a-propos'); ?>">À propos</a>
      <a href="<?php echo site_url('/services'); ?>">Services</a>
      <a href="<?php echo site_url('/portfolio'); ?>">Portfolio</a>
      <a href="<?php echo site_url('/contact'); ?>">Contact</a>

     <a href="<?php echo site_url('/mon-compte'); ?>" class="account-link">
    <i class="fa-solid fa-user"></i>

    <?php if (is_user_logged_in()) : ?>
        Mon compte
    <?php else : ?>
        Connexion
    <?php endif; ?>
</a>
    </nav>

    <?php if (is_user_logged_in()) : ?>
    <a href="<?php echo site_url('/demande-de-devis'); ?>" class="header-btn">
        Demander un devis
    </a>
<?php endif; ?>

  </div>
</header>