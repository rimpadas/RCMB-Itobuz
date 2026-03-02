jQuery(document).ready(function($) {
    var currentIndex = 0;
    var slides = $('.it-slide');
    var totalSlides = slides.length;

    function showSlide(index) {
        if (index >= totalSlides) currentIndex = 0;
        else if (index < 0) currentIndex = totalSlides - 1;
        else currentIndex = index;

        var offset = -currentIndex * 100 + '%';
        $('.it-slider-wrapper').css('transform', 'translateX(' + offset + ')');
    }

    setInterval(function() {
        showSlide(currentIndex + 1);
    }, 5000); 
});
