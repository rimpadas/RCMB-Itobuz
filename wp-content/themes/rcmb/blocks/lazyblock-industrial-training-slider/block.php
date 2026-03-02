<?php if ( isset( $attributes['industrial_training_repeater'] ) && is_array( $attributes['industrial_training_repeater'] ) ) : ?>
    <div class="it-slider-container">
        <div class="it-slider-wrapper">
            <?php foreach ( $attributes['industrial_training_repeater'] as $slide ) : ?>
                <div class="it-slide">
                    <?php if ( isset( $slide['industrial_training_image']['url'] ) ) : ?>
                        <div class="it-slide-image">
                            <img src="<?php echo esc_url( $slide['industrial_training_image']['url'] ); ?>" alt="Training Image">
                        </div>
                    <?php endif; ?>
                    
                    <h5 class="it-slide-text">
                        <?php echo wp_kses_post( $slide['industrial_training_text'] ); ?>
                    </h5>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>
