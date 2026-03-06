jQuery(document).ready(function($){

    $(".award-slider").each(function(){

        var $slider = $(this);
        var $imageTrack = $slider.find(".image-track");
        var $textTrack = $slider.find(".text-track");
        var $textItems = $slider.find(".text-item");

        var total = $textItems.length;
        var index = 0;
        var imageHeight = $slider.find(".image-item").outerHeight();

        $textItems.eq(0).addClass("active");

        setInterval(function(){

            index++;
            if(index >= total){
                index = 0;
            }

            // Vertical image slide
            $imageTrack.css("transform", "translateY(-" + (index * imageHeight) + "px)");

            // Horizontal text slide
            $textTrack.css("transform", "translateX(-" + (index * 100) + "%)");

            $textItems.removeClass("active");
            $textItems.eq(index).addClass("active");

        }, 3000);

    });

});