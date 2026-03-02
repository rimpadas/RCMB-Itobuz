jQuery(document).ready(function($) {
    var itemsCount = $('.normal-col .scroll-item').length;
    var currentIndex = 0;

    function startDualAnimation() {
        var nextIndex = (currentIndex + 1) % itemsCount;

        // ১. নরমাল টেক্সট: ওপর থেকে নিচে নামবে
        $('.normal-col .scroll-item').eq(currentIndex).fadeOut(500);
        $('.normal-col .scroll-item').eq(nextIndex).css({top: '-50px', display: 'block'})
            .animate({top: '0px'}, 600);

        // ২. বোল্ড টেক্সট: নিচ থেকে ওপরে উঠবে
        $('.bold-col .scroll-item').eq(currentIndex).fadeOut(500);
        $('.bold-col .scroll-item').eq(nextIndex).css({top: '50px', display: 'block'})
            .animate({top: '0px'}, 600);

        currentIndex = nextIndex;
    }

    // প্রথম আইটেমগুলো দেখানো
    $('.normal-col .scroll-item').eq(0).show();
    $('.bold-col .scroll-item').eq(0).show();

    // প্রতি ৩ সেকেন্ড পর পর অ্যানিমেশন চলবে
    setInterval(startDualAnimation, 3000);
});
