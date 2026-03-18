<?php
if (!defined('ABSPATH')) exit;

function photo_stack_shortcode() {

    $base_url = trailingslashit(get_stylesheet_directory_uri()) . 'images/';

    // Image list
    $images = [
        'trip-img-1.png',
        'trip-img-2.png',
        'trip-img-3.png',
        'trip-img-4.png',
        'trip-img-5.png',
    ];

    ob_start();
    ?>

    <div class="photo-stack-container">

        <!-- Photo Stack -->
        <div class="photo-stack">
            <?php foreach ($images as $index => $img): ?>
                <img 
                    src="<?php echo esc_url($base_url . $img); ?>" 
                    alt="<?php echo esc_attr('Trip Image ' . ($index + 1)); ?>" 
                    loading="lazy"
                >
            <?php endforeach; ?>
        </div>

        <!-- Explore Button -->
        <div class="exploreButtonContainer">
            <button class="exploreBtn" type="button" aria-label="Explore images">

                <span class="explore-icon">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path 
                            class="rays"
                            d="M1 10H4 
                               M10 1V4 
                               M5.8 5.8L3.6 3.6 
                               M14.2 5.8L16.4 3.6 
                               M5.8 14.2L3.6 16.4"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                        <path 
                            d="M10 10L19 13L15 15L13 19L10 10Z"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />

                    </svg>
                </span>

                <span>Click to explore</span>
            </button>
        </div>

    </div>

    <?php
    return ob_get_clean();
}

add_shortcode('photo_stack', 'photo_stack_shortcode');