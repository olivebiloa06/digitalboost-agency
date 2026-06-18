<?php get_header(); ?>

<section class="page-hero">
  <div class="container">
    <span class="tag">Blog</span>
    <h1>Conseils WordPress, SEO et marketing digital</h1>
    <p>Des articles pour aider les PME à mieux comprendre le digital.</p>
  </div>
</section>

<section class="section">
  <div class="container post-list">

    <?php if (have_posts()) : ?>
      <?php while (have_posts()) : the_post(); ?>
        <article>
          <h2>
            <a href="<?php the_permalink(); ?>">
              <?php the_title(); ?>
            </a>
          </h2>
          <p><?php the_excerpt(); ?></p>
          <a class="btn" href="<?php the_permalink(); ?>">Lire l’article</a>
        </article>
      <?php endwhile; ?>
    <?php else : ?>
      <p>Aucun article publié pour le moment.</p>
    <?php endif; ?>

  </div>
</section>

<?php get_footer(); ?>