<?php
/**
 * Events Listing Shortcode
 */

if (!defined('ABSPATH')) exit;

function rcmb_events_listing_shortcode() {
    ob_start();

    // Pagination & Search
    $paged  = max(1, get_query_var('paged'), get_query_var('page'));
    $search = isset($_GET['event_search']) ? sanitize_text_field($_GET['event_search']) : '';

    // ACF Options (Fetch once)
    $heading     = get_field('heading', 'option');
    $sub_heading = get_field('sub_heading', 'option');
    $description = get_field('description', 'option');
?>

<div class="rcmb-events-wrapper">

    <!-- HEADER -->
    <div class="blog-header">
        <div>
            <h5 class="blog-breadcrumb">
                <span>/</span> <?php echo esc_html($sub_heading); ?>
            </h5>

            <h1 class="blog-title"><?php echo esc_html($heading); ?></h1>

            <p class="blog-description">
                <?php echo esc_html($description); ?>
            </p>
        </div>

        <form class="rcmb-event-search archive-search" onsubmit="return false;">
            <input type="text" id="event_live_search" placeholder="Search news articles..." autocomplete="off">
        </form>
    </div>

    <div class="blog-content-box event-section" id="rcmb-events-container">

        <?php
        /**
         * FEATURED EVENT
         */
        $featured_args = [
            'post_type'      => 'event',
            'posts_per_page' => 1,
            'post_status'    => 'publish',
            'meta_key'       => 'featured',
            'meta_value'     => '1',
            's'              => $search ?: '',
        ];

        $featured_query = new WP_Query($featured_args);

        if ($featured_query->have_posts()) :
            while ($featured_query->have_posts()) : $featured_query->the_post();

                $event_date   = get_field('event_date');
                $start_time   = get_field('event_time_start');
                $end_time     = get_field('event_time_end');
                $location     = get_field('location');
                $location_url = get_field('location_url');
        ?>

        <div class="featured-event">
            <div class="featured-image-section">
                <?php the_post_thumbnail('large'); ?>
            </div>

            <div class="featured-content">
                <span class="badge">Featured Event</span>

                <h2><?php the_title(); ?></h2>

                <p class="excerpt">
                    <?php echo wp_trim_words(get_the_excerpt(), 28); ?>
                </p>

                <div class="event-meta">
                    <div class="info-grid">
                        <?php if ($event_date): ?>
                            <p class="date"><?php echo date('F j, Y', strtotime($event_date)); ?></p>
                        <?php endif; ?>

                        <?php if ($start_time && $end_time): ?>
                            <p class="time"><?php echo esc_html("$start_time - $end_time"); ?></p>
                        <?php endif; ?>
                    </div>

                    <p class="location">
                        <?php if ($location_url): ?>
                            <a href="<?php echo esc_url($location_url); ?>" target="_blank">
                                <?php echo esc_html($location); ?>
                            </a>
                        <?php else: ?>
                            <?php echo esc_html($location); ?>
                        <?php endif; ?>
                    </p>
                </div>

                <div class="info-grid button-grid">
                    <a href="https://apply.rcmb.in/" target="_blank" class="btn-register">
                        <span>Register Now</span>
                    </a>
                    <a href="<?php the_permalink(); ?>" class="btn-register btn-learn-more">
                        <span>Learn More</span>
                    </a>
                </div>
            </div>
        </div>

        <?php
            endwhile;
            wp_reset_postdata();
        endif;
        ?>

        <!-- EVENTS LIST -->
        <div id="rcmb-events-results">
            <div class="events-grid">

        <?php
        $args = [
            'post_type'      => 'event',
            'posts_per_page' => 2,
            'paged'          => $paged,
            'post_status'    => 'publish',
            's'              => $search ?: '',
            'meta_query'     => [
                'relation' => 'OR',
                [
                    'key'     => 'featured',
                    'compare' => 'NOT EXISTS',
                ],
                [
                    'key'     => 'featured',
                    'value'   => '0',
                ],
            ],
        ];

        $query = new WP_Query($args);

        if ($query->have_posts()) :
            while ($query->have_posts()) : $query->the_post();

                $event_date   = get_field('event_date');
                $start_time   = get_field('event_time_start');
                $end_time     = get_field('event_time_end');
                $location     = get_field('location');
                $location_url = get_field('location_url');
                $terms        = get_the_terms(get_the_ID(), 'event-tag');
        ?>

        <div class="event-card">
            <div class="event-thumb">
                <?php the_post_thumbnail('medium'); ?>
            </div>

            <div class="event-info">

                <div class="caterory-wrap">
                    <?php if ($event_date): ?>
                        <p class="event-date"><?php echo esc_html($event_date); ?></p>
                    <?php endif; ?>

                    <span class="box"></span>

                    <?php if ($terms && !is_wp_error($terms)): ?>
                        <p class="event-date event-category">
                            <?php foreach ($terms as $term): ?>
                                <span class="event-cat-item"><?php echo esc_html($term->name); ?></span>
                            <?php endforeach; ?>
                        </p>
                    <?php endif; ?>
                </div>

                <h3 class="card-title">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h3>

                <p class="event-excerpt">
                    <?php echo wp_trim_words(get_the_excerpt(), 18); ?>
                </p>

                <?php if ($start_time && $end_time): ?>
                    <p class="time"><?php echo esc_html("$start_time - $end_time"); ?></p>
                <?php endif; ?>

                <p class="location">
                    <?php if ($location_url): ?>
                        <a href="<?php echo esc_url($location_url); ?>" target="_blank">
                            <?php echo esc_html($location); ?>
                        </a>
                    <?php else: ?>
                        <?php echo esc_html($location); ?>
                    <?php endif; ?>
                </p>

                <a href="https://apply.rcmb.in/" target="_blank" class="event-link btn-learn-more">
                    Register
                </a>
            </div>
        </div>

        <?php
            endwhile;
            wp_reset_postdata();
        else:
            echo '<div class="blog-no-results"><h3>No events found!</h3></div>';
        endif;
        ?>

        <!-- PAGINATION -->
        <?php if ($query->max_num_pages > 1): ?>
            <div class="rcmb-pagination blog-pagination">
                <?php echo paginate_links([
                    'base'      => add_query_arg('paged','%#%'),
                    'current'   => $paged,
                    'total'     => $query->max_num_pages,
                    'prev_text' => '« Previous',
                    'next_text' => 'Next »',
                ]); ?>
            </div>
        <?php endif; ?>

            </div>
        </div>

    </div>
</div>

<?php
    return ob_get_clean();
}

add_shortcode('rcmb_events', 'rcmb_events_listing_shortcode');