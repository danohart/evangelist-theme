<?php get_header(); ?>
<main id="main-content" class="shell entry">
  <?php while ( have_posts() ) : the_post(); ?>
    <article>
      <?php the_post_thumbnail( 'pages' ); ?>
      <h1><?php the_title(); ?></h1>
      <p><?php the_date(); ?> · <?php the_category( ', ' ); ?></p>
      <?php the_content(); ?>
      <?php wp_link_pages(); ?>
    </article>
    <?php the_post_navigation(); ?>
  <?php endwhile; ?>
</main>
<?php get_footer(); ?>
