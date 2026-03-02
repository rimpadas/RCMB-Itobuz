jQuery(document).ready(function($){

    $(".feature-slider").each(function(){

        var $slider = $(this);
        var $imageTrack = $slider.find(".fs-image-track");
        var $textTrack = $slider.find(".fs-text-track");
        var $textItems = $slider.find(".fs-text-item");

        var total = $textItems.length;
        var index = 0;
        var imageHeight = $slider.find(".fs-image-item").outerHeight();

        $textItems.eq(0).addClass("active");

        setInterval(function(){

            index++;
            if(index >= total){
                index = 0;
            }

            // Vertical Image Slide
            $imageTrack.css("transform", "translateY(-" + (index * imageHeight) + "px)");

            // Horizontal Text Slide
            $textTrack.css("transform", "translateX(-" + (index * 100) + "%)");

            $textItems.removeClass("active");
            $textItems.eq(index).addClass("active");

        }, 2000);

    });

});