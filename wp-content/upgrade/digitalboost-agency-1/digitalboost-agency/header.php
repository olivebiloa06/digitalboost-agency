<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
  <div class="container nav">
    <a class="logo" href="<?php echo esc_url(home_url('/')); ?>">Digital<span>Boost</span></a>
    <nav>
      <?php wp_nav_menu(array('theme_location'=>'primary','container'=>false,'menu_class'=>'menu','fallback_cb'=>false)); ?>
    </nav>
    <a class="btn" href="<?php echo esc_url(home_url('/demande-de-devis')); ?>">Demander un devis</a>
  </div>
</header>
