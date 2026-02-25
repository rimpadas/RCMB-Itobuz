<?php
/**
 * Program List Shortcodes
 * Get Programs from CPT 'programs'
 */

// Exit if accessed directly
if (!defined('ABSPATH')) exit;

function blog_live_search_scripts() {

    wp_enqueue_script(
        'live-search',
        get_stylesheet_directory_uri() . '/js/live-search.js',
        ['jquery'],
        null,
        true
    );

    wp_localize_script('live-search', 'blog_ajax', [
        'ajax_url' => admin_url('admin-ajax.php')
    ]);
}
add_action('wp_enqueue_scripts', 'blog_live_search_scripts');


add_action('wp_ajax_live_blog_search', 'live_blog_search');
add_action('wp_ajax_nopriv_live_blog_search', 'live_blog_search');

function live_blog_search() {

    $keyword = sanitize_text_field($_POST['keyword']);

    $args = [
      'post_type' => 'post',
      's'         => $keyword,
    ];

    if ( ! empty($keyword) ) {
      // Search
    $args['posts_per_page'] = -1;
    } else {
      // Normal load
      $args['posts_per_page'] = 6;
    }

    $query = new WP_Query($args);

    if ($query->have_posts()) :

        while ($query->have_posts()) : $query->the_post(); ?>

            <article class="blog-card">
              <div class="card-image">
                <a href="<?php the_permalink(); ?>">
                  <?php the_post_thumbnail('medium'); ?>
                </a>
                <span class="card-badge">
                  <?php
                  $cats = get_the_category();
                  echo esc_html($cats[0]->name ?? '');
                  ?>
                </span>
              </div>

              <div class="card-content">
                <span class="card-date"><?php echo get_the_date(); ?></span>
                <h3 class="card-title">
                  <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h3>
                <p class="card-excerpt">
                  <?php echo wp_trim_words(get_the_excerpt(), 18); ?>
                </p>
                <a href="<?php the_permalink(); ?>" class="card-readmore">
                  Read More →
                </a>
              </div>
            </article>

        <?php endwhile;

    else :

        echo '<div class="blog-no-results">
                <h3>No Data Found!</h3>
              </div>';

    endif;

    wp_reset_postdata();
    wp_die();
}