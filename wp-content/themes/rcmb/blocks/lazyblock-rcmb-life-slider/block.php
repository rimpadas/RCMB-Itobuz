<!-- Slider main container -->
<div class="swiper rcmb-life-swiper-slider"
     data-slides="<?php echo esc_attr( $attributes['slides_per_view'] ?? '5.5' ); ?>"
     data-slides-tablet="<?php echo esc_attr( $attributes['slides_tablet'] ?? '3.5' ); ?>"
     data-slides-mobile="<?php echo esc_attr( $attributes['slides_mobile'] ?? '2.5' ); ?>"

     <?php if ( ! empty( $attributes['scroll_direction'] ) && $attributes['scroll_direction'] === 'rtl' ) : ?>
       dir="rtl"
     <?php endif; ?>>

  <div class="swiper-wrapper">
    <?php foreach ( $attributes['slider'] as $item ) : ?>
      <div class="swiper-slide">
        <?php if ( isset( $item['slider_image'] ) ) : ?>
          <img
            src="<?php echo esc_url( $item['slider_image']['url'] ); ?>"
            alt="<?php echo esc_attr( $item['slider_image']['alt'] ); ?>"
            loading="lazy">
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>

</div>
