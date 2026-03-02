<?php if ( ! empty( $attributes['awards'] ) ) : 
    $count = count( $attributes['awards'] );
?>

<div class="award-slider" data-count="<?php echo esc_attr($count); ?>">

    <div class="award-images">
        <div class="image-track">
            <?php foreach ( $attributes['awards'] as $item ) : 
                $image = $item['award_image'];
                if ( ! empty( $image['url'] ) ) :
            ?>
                <div class="image-item">
                    <img
                        src="<?php echo esc_url( $image['url'] ); ?>"
                        alt="<?php echo esc_attr( $image['alt'] ?? '' ); ?>"
                        loading="lazy"
                    >
                </div>
            <?php endif; endforeach; ?>
        </div>
    </div>

    <div class="award-texts">
        <div class="text-track">
            <?php foreach ( $attributes['awards'] as $item ) : ?>
                <div class="text-item">
                    <?php echo esc_html( $item['award_text'] ); ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

</div>

<?php endif; ?>