<?php get_header(); ?>

<?php if (have_posts()) : ?>
  <?php while (have_posts()) : the_post(); ?>
    <main class="post-wrapper">

      <?php if (has_post_thumbnail()) : ?>
        <div class="post-banner">
          <?php the_post_thumbnail('full'); ?>
        </div>
      <?php endif; ?>

      <div class="post-meta">
        <div class="post-author">
          <?php echo get_avatar(get_the_author_meta('ID'), 40); ?>
          <span>By <?php the_author(); ?></span>
        </div>
        <span>|</span>
        <span class="date">Updated: <?php echo esc_html(get_the_modified_date()); ?></span>
      </div>

      <h1 class="post-title"><?php the_title(); ?></h1>

      <div class="post-content">
        <?php the_content(); ?>
      </div>

      <div class="post-navigation">
        <div class="prev"><?php previous_post_link('%link', '← %title'); ?></div>
        <div class="next"><?php next_post_link('%link', '%title →'); ?></div>
      </div>

      <?php
      $faqs = get_field('faq_list'); // ACF Repeater Field
      ?>

      <?php if ($faqs) : ?>
        <section class="blog-faq-section">
          <h2>FAQs</h2>

          <div class="blog-faq-wrapper">

            <?php foreach ($faqs as $faq) : ?>
              <div class="blog-faq-item">

                <button class="blog-faq-question">
                  <?php echo esc_html($faq['question']); ?>
                </button>

                <div class="blog-faq-answer">
                  <?php echo wp_kses_post($faq['answer']); ?>
                </div>

              </div>
            <?php endforeach; ?>

          </div>
        </section>
      <?php endif; ?>

      <?php
      $related = new WP_Query([
        'post_type'      => 'blog',
        'posts_per_page' => 3,
        'post__not_in'   => [get_the_ID()],
      ]);
      ?>

      <?php if ($related->have_posts()) : ?>
        <section class="related-posts">
          <h3>Related Posts</h3>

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