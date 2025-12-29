
<!-- Slider main container -->
<div class="swiper rcmb-swiper-slider"  <?php if (  $attributes['scroll_direction'] === 'rtl' ) : ?> dir="rtl" <?php endif; ?>>
  <!-- Additional required wrapper -->
  <div class="swiper-wrapper">
    <!-- Slides -->
     <?php foreach( $attributes['slider'] as $item ): ?>
    <div class="swiper-slide">
      <?php if ( isset( $item['slider_image'] ) ) : ?>
        <img src="<?php echo esc_url( $item['slider_image']['url'] ); ?>"
            alt="<?php echo esc_attr( $item['slider_image']['alt'] ); ?>">
      <?php endif; ?>
    </div>
  <?php endforeach; ?>

    ...
  </div>

</div>