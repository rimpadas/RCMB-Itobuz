jQuery(document).ready(function($){

    let typingTimer;
    const delay = 400;

    $('#live-search').on('keyup', function(){

        clearTimeout(typingTimer);

        const keyword = $(this).val();

        typingTimer = setTimeout(function(){

            $.ajax({
                url: blog_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'live_blog_search',
                    keyword: keyword
                },
                beforeSend: function() {
                    $('#blog-results').html('<p>Loading...</p>');
                },
                success: function(response) {

                    $('#blog-results').html(response);

                    if(keyword.length > 0){
                        $('#featured-section').fadeOut(200);
                        $('#pagination-section').fadeOut(200);
                    } else {
                        $('#featured-section').fadeIn(200);
                        $('#pagination-section').fadeIn(200);
                    }

                }
            });

        }, delay);

    });

});
