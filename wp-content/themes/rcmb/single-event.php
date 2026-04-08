<?php get_header(); ?>

<?php if (have_posts()) : ?>
  <?php while (have_posts()) : the_post(); ?>
    <main class="event-wrapper">
      <?php if (has_post_thumbnail()) : ?>
        <div class="event-banner">
          <?php the_post_thumbnail('full'); ?>
        </div>
      <?php endif; ?>

      <div class="event-meta">
        <div class="event-author">
          <?php echo get_avatar(get_the_author_meta('ID'), 40); ?>
          <span>By <?php the_author(); ?></span>
        </div>
        <span>|</span>
        <span class="date"><?php echo esc_html(get_the_date()); ?></span>
      </div>

      <h1 class="event-title"><?php the_title(); ?></h1>

      <div class="event-content">
        <?php the_content(); ?>
      </div>

      <div class="event-navigation">
        <div class="prev"><?php previous_post_link('%link', '← %title'); ?></div>
        <div class="next"><?php next_post_link('%link', '%title →'); ?></div>
      </div>

      <?php
      $related = new WP_Query([
        'post_type'      => 'event',
        'posts_per_page' => 3,
        'post__not_in'   => [get_the_ID()],
      ]);
      ?>

      <?php if ($related->have_posts()) : ?>
        <section class="related-events">
          <h3>Related Events</h3>

          <div class="related-grid">
            <?php while ($related->have_posts()) : $related->the_post(); ?>
              <article class="card">
                <a href="<?php the_permalink(); ?>" class="card-link">
                <?php if (has_post_thumbnail()) : ?>
                  <div class="card-thumb">
                  <?php the_post_thumbnail('medium'); ?>
                </div>
                <?php endif; ?>
                <p><?php the_title(); ?></p>
                </a>
              </article>
            <?php endwhile; ?>
          </div>
        </section>
      <?php endif; ?>

      <?php wp_reset_postdata(); ?>
    </main>
  <?php endwhile; ?>
<?php endif; ?>

<?php get_footer(); ?>