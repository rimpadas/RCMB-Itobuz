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

// start faq section
jQuery(document).ready(function ($) {

  const $searchInput = $('input[type="search"], input[placeholder*="Search"]');
  const $faqItems = $('.wp-block-accordion-item');
  const $noData = $('.faq-no-data');

  if (!$searchInput.length || !$faqItems.length) return;

    // 🚫 Prevent form submit on Enter
  $searchInput.closest('form').on('submit', function (e) {
    e.preventDefault();
  });

  // 🚫 Extra safety: prevent Enter key
  $searchInput.on('keydown', function (e) {
    if (e.key === 'Enter') {
      e.preventDefault();
      return false;
    }
  });

  $searchInput.on('keyup', function () {
    const value = $(this).val().toLowerCase();
    let visibleCount = 0;

    $faqItems.each(function () {
      const text = $(this).text().toLowerCase();
      const isMatch = text.indexOf(value) > -1;

      $(this).toggle(isMatch);

      if (isMatch) visibleCount++;
    });

    // Show / hide "No data found"
    visibleCount === 0
      ? $noData.fadeIn(150)
      : $noData.fadeOut(150);
  });

});
// end faq section

