<?php get_header(); ?>
<section class="page-hero"><div class="container"><h1>Blog</h1><p>Conseils WordPress, SEO, marketing digital et UX/UI.</p></div></section>
<section class="section"><div class="container post-list">
<?php if(have_posts()): while(have_posts()): the_post(); ?>
<article><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p><?php the_excerpt(); ?></p><a class="btn btn-outline" href="<?php the_permalink(); ?>">Lire l’article</a></article>
<?php endwhile; else: ?><p>Aucun article pour le moment.</p><?php endif; ?>
</div></section>
<?php get_footer(); ?>
