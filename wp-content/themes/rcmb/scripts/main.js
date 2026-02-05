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

// faq section

jQuery(document).ready(function ($) {
  $('.faq-search').on('keyup', function () {
    let value = $(this).val().toLowerCase();

    $('.wp-block-accordion').each(function () {
      let question = $(this).find('.wp-block-accordion-item').text().toLowerCase();
      $(this).toggle(question.indexOf(value) !== -1);
    });
  });
});
