jQuery(document).ready(function($){

    $('#event_live_search').on('keyup', function(){

        let keyword = $(this).val();

        $.ajax({
            url: rcmb_ajax_obj.ajax_url,
            type: 'POST',
            data: {
                action: 'rcmb_event_search',
                keyword: keyword
            },
            success: function(response){
                $('#rcmb-events-container').html(
                    $(response).find('#rcmb-events-container').html()
                );
            }
        });

    });

});

