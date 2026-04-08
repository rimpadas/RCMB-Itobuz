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

      const $searchInput = $section.find('.wp-block-search__input').first();
      if (!$searchInput.length) return;

      // Find the correct wrapper that contains cards
      const $wrapper = $searchInput.closest(sectionSelector);

      const $cards = $wrapper.find('.facultyTeamMember');
      const $noDataBlock = $wrapper.find('.noDataFound');

      $noDataBlock.hide();

      // Prevent form submit
      $searchInput.closest('form').on('submit', function (e) {
        e.preventDefault();
      });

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


// start faq section
jQuery(document).ready(function ($) {
  const $searchInput = $('.faq-search .wp-block-search__input');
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

    let rawValue = $(this).val();

    // If starts with space → make empty
    if (/^\s/.test(rawValue)) {
      $(this).val('');
      $faqItems.show();
      $noData.fadeOut(150);
      return;
    }

    // If only spaces → make empty
    if (rawValue.trim().length === 0) {
      $(this).val('');
      $faqItems.show();
      $noData.fadeOut(150);
      return;
    }

    const value = rawValue.toLowerCase().trim();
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


// slider gap issue
jQuery(document).ready(function ($) {
  new Swiper('.nearby-amenities', {
    spaceBetween: 20,   // 👈 This controls the gap
  });
});

// header apply button open in a new tab
jQuery(document).ready(function ($) {
  $('#menu-item-3570 > a').attr({
    target: '_blank',
    rel: 'noopener noreferrer'
  });
});
// remove image tooltip
jQuery(document).ready(function($){
  $('img').removeAttr('title');
});

// mobile menu submenu toggle
jQuery(document).on('click', '#ast-hf-mobile-menu .menu-item-has-children', function(e){

    if(jQuery(e.target).closest('.sub-menu').length){
        return;
    }
    if(!jQuery(e.target).closest('.ast-menu-toggle').length){
        e.preventDefault();
    }

    var parent = jQuery(this);
    jQuery('#ast-hf-mobile-menu .menu-item-has-children')
        .not(parent)
        .removeClass('submenu-open')
        .children('.sub-menu')
        .slideUp(300);
    parent.toggleClass('submenu-open');
    parent.children('.sub-menu').slideToggle(300);

});

document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll(".photo-stack-container").forEach(container => {
    
    const stack = container.querySelector(".photo-stack");
    const btn = container.querySelector(".exploreBtn");

    function toggleStack() {
      stack.classList.toggle("active");

      // Hide/show button
      if (btn) {
        btn.style.display = stack.classList.contains("active") ? "none" : "block";
      }
    }

    // Button click
    if (btn) btn.addEventListener("click", toggleStack);

    // Image click
    stack.querySelectorAll("img").forEach(img => {
      img.addEventListener("click", toggleStack);
    });

  });
});

// Landing Page - Photo stack
jQuery(document).ready(function ($) {

  const $slider = $('#post-4960 .photo-stack');

  let isDown = false;
  let startX;
  let scrollLeft;

  $slider.on('mousedown', function (e) {
    isDown = true;
    startX = e.pageX;
    scrollLeft = this.scrollLeft;
  });

  $slider.on('mouseleave mouseup', function () {
    isDown = false;
  });

  $slider.on('mousemove', function (e) {
    if (!isDown) return;
    e.preventDefault();
    const walk = (e.pageX - startX) * 1.2;
    this.scrollLeft = scrollLeft - walk;
  });

  // Touch
  let startTouchX = 0;

  $slider.on('touchstart', function (e) {
    startTouchX = e.originalEvent.touches[0].pageX;
  });

  $slider.on('touchmove', function (e) {
    const touchX = e.originalEvent.touches[0].pageX;
    const walk = (touchX - startTouchX);
    this.scrollLeft -= walk;
    startTouchX = touchX;
  });

});

jQuery(document).ready(function ($) {
  $('.studentTestimonialBlock .uagb-post__image a, .studentTestimonialBlock .uagb-post__title a').each(function () {
    var $link = $(this);
    $link.replaceWith($link.contents());
  });
});

// Enquiry form custom structure
jQuery(document).ready(function ($) {
  // ===== STATE + CITY =====
  const stateField = $('input[placeholder="Enter your state"]').closest('.wpforms-field');
  const cityField = $('input[placeholder="Enter your city"]').closest('.wpforms-field');

  if (stateField.length && cityField.length) {
    stateField.addClass('half-field');
    cityField.addClass('half-field');

    stateField.wrapAll('<div class="enquiry-form-row-one"></div>');
    cityField.appendTo('.enquiry-form-row-one');
  }

  // ===== PROGRAM + CAPTCHA =====
  const programField = $('.wpforms-field-select').first();
  const captchaField = $('.wpforms-field-captcha').first();

  if (programField.length && captchaField.length) {
    programField.addClass('half-field');
    captchaField.addClass('half-field');

    programField.wrapAll('<div class="enquiry-form-row-two"></div>');
    captchaField.appendTo('.enquiry-form-row-two');
  }

});

// remove focus from outline buttons after click
jQuery(document).ready(function ($) {
  $(document).on('mouseup touchend', '.outline-btn a', function () {
    this.blur();
  });
});

