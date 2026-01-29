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

jQuery(document).ready(function ($) {

  // Faculty search
  function initFacultySearch(sectionSelector) {
    $(sectionSelector).each(function () {
      const $section = $(this);
      const $searchInput = $section.find('.wp-block-search__input');
      const $cards = $section.find('.facultyTeamMember');
      const $noDataBlock = $section.find('.noDataFound');

      $noDataBlock.hide();

      if (!$searchInput.length) return;

       // Stop WordPress search redirect
    const $form = $searchInput.closest('form');
    if ($form.length) {
      $form.on('submit', function (e) {
        e.preventDefault();
      });
    }

      $searchInput.on('input', function () {
        const value = $(this).val().toLowerCase().trim();
        let matchCount = 0;

        $cards.each(function () {
          const isMatch = $(this).text().toLowerCase().includes(value);
          $(this).toggle(isMatch);
          if (isMatch) matchCount++;
        });

        if (value !== '' && matchCount === 0) {
          $noDataBlock.show();
        } else {
          $noDataBlock.hide();
        }
      });
    });
  }

  initFacultySearch('.regularFaculty');
  initFacultySearch('.corporateFaculty');
  initFacultySearch('.guestFaculty');
  initFacultySearch('.internationalFaculty');

});



