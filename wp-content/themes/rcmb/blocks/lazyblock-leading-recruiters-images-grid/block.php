<?php
/**
 * Lazy Block: Leading Recruiters Images Grid
 */

$images = $attributes['logo-image'] ?? [];

if ( empty( $images ) ) {
    echo '<p style="opacity:.5;">No logos selected</p>';
    return;
}
?>

<div class="logo-grid">
    <?php foreach ( $images as $image ) : ?>
        <div class="logo-item">
            <img
                src="<?php echo esc_url( $image['url'] ); ?>"
                alt="<?php echo esc_attr( $image['alt'] ?? '' ); ?>"
                loading="lazy"
            >
        </div>
    <?php endforeach; ?>
    <div class="logo-item">
      <p>And many<br> more...</p>
    </div>
</div>
