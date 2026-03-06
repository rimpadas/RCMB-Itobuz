<div class="swiper profile-swiper">
    <div class="swiper-wrapper">
        <?php foreach( $attributes['profiles'] as $profile ): ?>
            <div class="swiper-slide">
                <div class="profile-card">
                    <div class="profile-left">
                        <img src="<?php echo esc_url($profile['profile-photo']['url']); ?>" class="avatar" alt="">
                        <div class="profile-info">
                            <h3><?php echo esc_html($profile['profile-name']); ?></h3>
                            <p><?php echo esc_html($profile['company-name']); ?></p>
                        </div>
                    </div>
                    <div class="profile-right">
                        <img src="<?php echo esc_url($profile['company-logo']['url']); ?>" class="brand-logo" alt="">
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
