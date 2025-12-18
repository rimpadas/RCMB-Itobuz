// campusLifeSection

jQuery(document).ready(function($) {
    // Check if the campus life section exists
    if ($('.campusLifeSection').length) {
        $('.campusLifeSection figure a').each(function() {
            $(this).attr('data-lightbox', 'gallary 1');
        });

        lightbox.option({
            'resizeDuration': 200,
            'wrapAround': true
        })
    }
});