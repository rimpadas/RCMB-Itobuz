<?php
/**
 * Program List Shortcodes
 * Get Programs from CPT 'programs'
 */

// Exit if accessed directly
if (!defined('ABSPATH')) exit;

/**
 * Shortcode to display latest 2 programs in descending order
 * Usage: [program_list_latest]
 */
function rcmb_program_list_latest_shortcode($atts) {
    // Parse shortcode attributes
    $atts = shortcode_atts(array(
        'count' => 2,
        'order' => 'DESC',
    ), $atts);

    // Query arguments
    $args = array(
        'post_type' => 'rcmb-programs',
        'posts_per_page' => intval($atts['count']),
        'orderby' => 'date',
        'order' => $atts['order'],
        'post_status' => 'publish',
    );

    $query = new WP_Query($args);

    // Start output buffering
    ob_start();

    if ($query->have_posts()) {
        echo '<div class="program-list-latest">';
        
        while ($query->have_posts()) {
            $query->the_post();
            $post_tags = get_the_tags();
            ?>
            <article class="program-item">
                <?php if (has_post_thumbnail()) : ?>
                    <div class="program-thumbnail">
                        
                        <a href="<?php echo esc_url(get_field('redirect_url')); ?>">
                            <?php the_post_thumbnail('medium'); ?>
                        </a>
                    </div>
                <?php endif; ?>
                
                <div class="program-content">
                    <?php if (get_field('programs_duration')) : ?>
                        <div class="program-duration">
                            <span>Duration - <?php echo esc_html(get_field('programs_duration')); ?></span>
                        </div>
                    <?php endif; ?>
                    <h3 class="program-title">
                        <a href="<?php echo esc_url(get_field('redirect_url')); ?>"><?php the_title(); ?></a>
                    </h3>
                    
                    <div class="program-meta">
                        <?php if ($post_tags) : ?>
                            <span class="program-tags">
                                <?php foreach ($post_tags as $tag) : ?>
                                    <span class="tag"><span class="highlight">/</span> <?php echo esc_html($tag->name); ?></span>
                                <?php endforeach; ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="program-excerpt">
                        <?php the_excerpt(); ?>
                    </div>
                    
                    <div class="program-actions">
                      <a href="https://apply.rcmb.in/lp/enquiry.html" target="_blank" rel="noopener noreferrer" class="btn btn-outline">
                        <span>Enquire Now </span>
                        <span class="arrow">
                          <svg width="15" height="13" viewBox="0 0 15 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M-0.00375011 6L12.2462 6L6.99625 0.75L7.65625 -2.84124e-07L14.1562 6.5L7.65625 13L6.99625 12.25L12.2462 7L-0.00375015 7L-0.00375011 6Z" fill="currentColor"/>
                          </svg>
                        </span>
                      </a>

                      <a href="https://apply.rcmb.in/" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                        <span>Apply Now </span>
                        <span class="arrow">
                          <svg width="15" height="13" viewBox="0 0 15 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M-0.00375011 6L12.2462 6L6.99625 0.75L7.65625 -2.84124e-07L14.1562 6.5L7.65625 13L6.99625 12.25L12.2462 7L-0.00375015 7L-0.00375011 6Z" fill="white"/>
                          </svg>
                        </span>
                      </a>
                    </div>
                </div>
            </article>
            <?php
        }
        
        echo '</div>';
    } else {
        echo '<p class="no-programs">No programs found.</p>';
    }

    wp_reset_postdata();

    return ob_get_clean();
}
add_shortcode('program_list_latest', 'rcmb_program_list_latest_shortcode');

/**
 * Shortcode to display programs filtered by specific tags
 * Usage: [program_list_by_tags tags="tag1,tag2,tag3"]
 * Or: [program_list_by_tags tags="tag1,tag2" count="5" order="ASC"]
 */
function rcmb_program_list_by_tags_shortcode($atts) {
    // Parse shortcode attributes
    $atts = shortcode_atts(array(
        'tags' => '',
        'count' => -1,
        'order' => 'DESC',
        'orderby' => 'date',
    ), $atts);

    // Return early if no tags specified
    if (empty($atts['tags'])) {
        return '<p class="no-tags-specified">Please specify tags parameter.</p>';
    }

    // Convert comma-separated tags to array
    $tags_array = array_map('trim', explode(',', $atts['tags']));

    // Query arguments
    $args = array(
        'post_type' => 'programs',
        'posts_per_page' => intval($atts['count']),
        'orderby' => $atts['orderby'],
        'order' => $atts['order'],
        'post_status' => 'publish',
        'tax_query' => array(
            array(
                'taxonomy' => 'post_tag',
                'field' => 'slug',
                'terms' => $tags_array,
                'operator' => 'IN',
            ),
        ),
    );

    $query = new WP_Query($args);

    // Start output buffering
    ob_start();

    if ($query->have_posts()) {
        echo '<div class="program-list-by-tags">';
        
        while ($query->have_posts()) {
            $query->the_post();
            $post_tags = get_the_tags();
            ?>
            <article class="program-item">
                <?php if (has_post_thumbnail()) : ?>
                    <div class="program-thumbnail">
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail('medium'); ?>
                        </a>
                    </div>
                <?php endif; ?>
                
                <div class="program-content">
                    <h3 class="program-title">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h3>
                    
                    <div class="program-meta">
                        <?php if ($post_tags) : ?>
                            <span class="program-tags">
                                <?php foreach ($post_tags as $tag) : ?>
                                    <span class="tag"><span class="highlight">/</span> <?php echo esc_html($tag->name); ?></span>
                                <?php endforeach; ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="program-excerpt">
                        <?php the_excerpt(); ?>
                    </div>
                    
                    <div class="program-actions">
                      <a href="https://apply.rcmb.in/lp/enquiry.html" target="_blank" rel="noopener noreferrer" class="btn btn-outline">
                        <span>Enquire Now </span>
                        <span class="arrow">
                          <svg width="15" height="13" viewBox="0 0 15 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M-0.00375011 6L12.2462 6L6.99625 0.75L7.65625 -2.84124e-07L14.1562 6.5L7.65625 13L6.99625 12.25L12.2462 7L-0.00375015 7L-0.00375011 6Z" fill="currentColor"/>
                          </svg>
                        </span>
                      </a>

                      <a href="https://apply.rcmb.in/" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                        <span>Apply Now </span>
                        <span class="arrow">
                          <svg width="15" height="13" viewBox="0 0 15 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M-0.00375011 6L12.2462 6L6.99625 0.75L7.65625 -2.84124e-07L14.1562 6.5L7.65625 13L6.99625 12.25L12.2462 7L-0.00375015 7L-0.00375011 6Z" fill="white"/>
                          </svg>
                        </span>
                      </a>
                    </div>

                </div>
            </article>
            <?php
        }
        
        echo '</div>';
    } else {
        echo '<p class="no-programs">No programs found with the specified tags.</p>';
    }

    wp_reset_postdata();

    return ob_get_clean();
}
add_shortcode('program_list_by_tags', 'rcmb_program_list_by_tags_shortcode');