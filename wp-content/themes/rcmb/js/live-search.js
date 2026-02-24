// jQuery(document).ready(function($){

//     let typingTimer;
//     const delay = 300;

//     $('#live-search').on('keyup', function(){

//         clearTimeout(typingTimer);

//         let keyword = $(this).val().trim();

//             // If only spaces → clear input
//             if(keyword.length === 0){
//                 $(this).val('');
//                 return;
//             }

//         typingTimer = setTimeout(function(){

//             $.ajax({
//                 url: blog_ajax.ajax_url,
//                 type: 'POST',
//                 data: {
//                     action: 'live_blog_search',
//                     keyword: keyword
//                 },
//                 beforeSend: function() {
//                     $('#blog-results').html('<p>Loading...</p>');
//                 },
//                 success: function(response) {

//                     $('#blog-results').html(response);

//                     if(keyword.length > 0){
//                         $('#pagination-section').fadeOut(200);
//                     } else {
//                         $('#pagination-section').fadeIn(200);
//                     }

//                 }
//             });

//         }, delay);

//     });

// });


jQuery(document).ready(function($){

    let typingTimer;
    const delay = 300;

    $('#live-search').on('input', function(){

        clearTimeout(typingTimer);

        let rawValue = $(this).val();
        let keyword = rawValue.trim();
        if(rawValue.length > 0 && keyword.length === 0){
            $(this).val('');
            return;
        }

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

                    // Hide pagination when searching
                    if(keyword.length > 0){
                        $('#pagination-section').fadeOut(200);
                    } else {
                        $('#pagination-section').fadeIn(200);
                    }
                }
            });

        }, delay);

    });

});