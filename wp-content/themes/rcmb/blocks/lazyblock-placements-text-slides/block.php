<div class="animation-container">
    <?php 
    $items = isset($attributes['scrolling_texts']) ? $attributes['scrolling_texts'] : []; 
    if ( ! empty( $items ) ) : 
    ?>
    <div class="dual-scroll-wrapper">
        <!-- নরমাল টেক্সট কলাম -->
        <div class="text-column normal-col">
            <?php foreach ( $items as $item ) : ?>
                <div class="scroll-item smallText"><?php echo esc_html( $item['normal_txt'] ); ?></div>
            <?php endforeach; ?>
        </div>

        <!-- বোল্ড টেক্সট কলাম -->
        <div class="text-column bold-col">
            <?php foreach ( $items as $item ) : ?>
                <div class="scroll-item blodText"><strong><?php echo esc_html( $item['bold_txt'] ); ?></strong></div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
