<?php
/**
 * Blog Listing Shortcode
 * Get Posts from CPT 'post'
 */

// Exit if accessed directly
if (!defined('ABSPATH')) exit;

function astra_blogs_shortcode() {
  ob_start();

 $paged = max(1, get_query_var('paged'), get_query_var('page'));
  $current_cat = isset($_GET['cat']) ? intval($_GET['cat']) : 0;
  ?>

  <div class="blog-archive">

    <!-- =====================
         HEADER
    ====================== -->
    <div class="blog-container">
      <div class="blog-header">
        <div>
          <h5 class="blog-breadcrumb"><span>/</span> BLOG</h5>
          <h1 class="blog-title">Latest News</h1>
          <p class="blog-description">
            Stay updated with the latest happenings at our university
          </p>
        </div>

        <form class="archive-search" onsubmit="return false;">
          <input type="search"
            name="s"
            id="live-search"
            value="<?php echo get_search_query(); ?>"
            placeholder="Search news articles..."
            autocomplete="off">
        </form>
      </div>
    </div>
    <!-- post more than one -->
        <?php
    $base_args = [
      'post_type' => 'blog',
            'posts_per_page' => 1,
            'post_status'    => 'publish',
            'meta_key'       => 'featured',
            'meta_value'     => '1',
      's'         => get_search_query(),
    ];

    if ($current_cat) {
      $base_args['cat'] = $current_cat;
    }

    /* Count total posts after filter */
    $count_query = new WP_Query(array_merge($base_args, [
      'posts_per_page' => -1,
    ]));

    $total_posts = $count_query->found_posts;
    wp_reset_postdata();
    $featured_post_id = 0;
    ?>

    <?php if ($total_posts > 1) : ?>
    <!-- =====================
         FEATURED POST
    ====================== -->
   <?php
      $featured_cat = get_category_by_slug('featured-story');
      $featured_post_id = 0;

      if ($featured_cat) {

        $featured = new WP_Query([
          'post_type' => 'post',
          'posts_per_page' => 1,
          'cat' => $featured_cat->term_id,
          'ignore_sticky_posts' => 1,
        ]);

      } else {
        $featured = new WP_Query();
      }

      if ($featured->have_posts()) :
        while ($featured->have_posts()) : $featured->the_post();
          $featured_post_id = get_the_ID();
    ?> 
    
    <div class="featured-post-wrapper">
      <div class="blog-container">
        <div class="featured-post" id="featured-section">
          <div class="featured-image">
            <?php the_post_thumbnail('large'); ?>
            <span class="card-badge featured-badge">
              <?php
                $cats = get_the_category();
                if (!empty($cats)) {
                    echo esc_html($cats[0]->name);
                }
              ?>
            </span>
          </div>

          <div class="featured-content">
            <p class="featured-meta">
              <span class="research">Research</span> <span class="date-time"><?php echo get_the_date(); ?></span>
          </p>
            <h2><?php the_title(); ?></h2>
            <p><?php echo wp_trim_words(get_the_excerpt(), 28); ?></p>
            <a href="<?php the_permalink(); ?>" class="btn-register btn-learn-more">
              <span>Read Now</span>
            </a>
          </div>
        </div>
      </div>
    </div>

    <?php endwhile; wp_reset_postdata(); endif; ?>

    <?php endif; ?>
    <div class="blog-content-box">
      <div class="blog-container">
      <h5><span>/</span> Latest News</h5>
        <!-- =====================
            CATEGORY FILTERS
        ====================== -->
        <div class="archive-filters">
          <a href="?<?php echo esc_attr(remove_query_arg('cat')); ?>"
            class="<?php echo !$current_cat ? 'active' : ''; ?>">
            All News
          </a>

          <?php
          $categories = get_categories();

          foreach ($categories as $cat) :

            // 👇 Skip Featured Story category
            if ($cat->slug === 'featured-story') {
                continue;
            }

            $active = ($current_cat === $cat->term_id) ? 'active' : '';
          ?>
            <a href="?cat=<?php echo esc_attr($cat->term_id); ?>"
              class="<?php echo esc_attr($active); ?>">
              <?php echo esc_html($cat->name); ?>
            </a>
          <?php endforeach; ?>
        </div>
        <!-- =====================
            BLOG GRID
        ====================== -->
        <div class="archive-grid" id="blog-results">
          <?php
          $args = [
            'post_type' => 'post',
            'posts_per_page' => 6,
            'ignore_sticky_posts' => 1,
            'paged' => $paged,
            's' => get_search_query(),
            'post__not_in' => [$featured_post_id], // 👈 ADD THIS
          ];

          if ($current_cat) {
            $args['cat'] = $current_cat;
          }

          $query = new WP_Query($args);

          if ($query->have_posts()) :
            while ($query->have_posts()) : $query->the_post();
          ?>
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
          <?php endwhile; else: ?>
            <!-- <p>No posts found.</p> -->
          <?php endif; wp_reset_postdata(); ?>
        </div>

        <!-- =====================
            PAGINATION
        ====================== -->
        <div class="blog-pagination" id="pagination-section">
          <?php
          echo paginate_links([
            'total' => $query->max_num_pages,
            'current' => $paged,
          ]);
          ?>
        </div>
        </div>
      </div>

    </div>

  <?php
  return ob_get_clean();
}
add_shortcode('blogs_list', 'astra_blogs_shortcode');
