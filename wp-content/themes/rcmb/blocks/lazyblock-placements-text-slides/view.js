jQuery(document).ready(function($) {
    var itemsCount = $('.normal-col .scroll-item').length;
    var currentIndex = 0;

    function startDualAnimation() {
        var nextIndex = (currentIndex + 1) % itemsCount;

        $('.normal-col .scroll-item').eq(currentIndex).fadeOut(500);
        $('.normal-col .scroll-item').eq(nextIndex).css({top: '-50px', display: 'block'})
            .animate({top: '0px'}, 600);

        $('.bold-col .scroll-item').eq(currentIndex).fadeOut(500);
        $('.bold-col .scroll-item').eq(nextIndex).css({top: '50px', display: 'block'})
            .animate({top: '0px'}, 600);

        currentIndex = nextIndex;
    }

    $('.normal-col .scroll-item').eq(0).show();
    $('.bold-col .scroll-item').eq(0).show();
    setInterval(startDualAnimation, 3000);
});
