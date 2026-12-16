<?php get_header(); ?>
<main id="main-content">
<?php while ( have_posts() ) : the_post(); ?>
  <?php if ( is_front_page() ) : ?>
    <section class="hero">
      <div class="shell intro">
        <div>
          <h1><?php the_title(); ?></h1>
          <div class="actions">
            <a class="button" href="<?php echo esc_url( hart_invite_url() ); ?>">Invite Steve to Speak <span aria-hidden="true">→</span></a>
            <a class="call" href="tel:8122012286">
              <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 3h4l2 5-3 2q2 4 6 6l2-3 5 2v4q0 3-4 2C9 19 5 15 3 7Q2 3 5 3Z"/></svg>
              812-201-2286
            </a>
          </div>
        </div>
        <figure>
          <img src="<?php echo esc_url( hart_portrait_url() ); ?>" alt="The Hart family" fetchpriority="high">
          <figcaption>Steve, Johna &amp; Andrew Hart</figcaption>
        </figure>
      </div>
    </section>
    <div class="verse">
      <div class="reference">Luke 24:47</div>
      <blockquote>“And that repentance and remission of sins should be preached in his name among all nations, beginning at Jer<span>U</span><span>S</span><span>A</span>lem.”</blockquote>
    </div>
  <?php endif; ?>
  <article class="entry shell">
    <?php if ( ! is_front_page() ) : ?>
      <h1><?php the_title(); ?></h1>
    <?php endif; ?>
    <?php the_content(); ?>
    <?php wp_link_pages(); ?>
  </article>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
