<?php if ( ! empty( $attributes['slides'] ) ) : ?>

<div class="feature-slider">

    <!-- Images -->
    <div class="fs-images">
        <div class="fs-image-track">
            <?php foreach ( $attributes['slides'] as $slide ) :
                $image = $slide['slide_image'];
                if ( ! empty( $image['url'] ) ) :
            ?>
                <div class="fs-image-item">
                    <img 
                        src="<?php echo esc_url( $image['url'] ); ?>"
                        alt="<?php echo esc_attr( $image['alt'] ?? '' ); ?>"
                        loading="lazy"
                    >
                </div>
            <?php endif; endforeach; ?>
        </div>
    </div>

    <!-- Text -->
    <div class="fs-texts">
        <div class="fs-text-track">
            <?php foreach ( $attributes['slides'] as $slide ) : ?>
                <div class="fs-text-item">
                    <?php echo esc_html( $slide['slide_text'] ); ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

</div>

<?php endif; ?>