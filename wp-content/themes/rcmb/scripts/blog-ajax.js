jQuery(document).ready(function ($) {

  $(document).on('click', '.ajax-page', function (e) {
    e.preventDefault();

    var page = $(this).data('page');

    $.ajax({
      url: blog_ajax_obj.ajax_url,
      type: 'POST',
      data: {
        action: 'blog_pagination',
        page: page
      },
      beforeSend: function () {
        $('#blog-results').html('<p>Loading...</p>');
      },
      success: function (response) {
        $('#blog-results').html(response);
        $('html, body').animate({
          scrollTop: $('#blog-results').offset().top - 100
        }, 300);
      }
    });

  });

});
