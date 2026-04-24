// main.js

// ==========================
// Sticky Header
// ==========================
const header = document.querySelector(".main-header");

window.addEventListener("scroll", () => {
  if (window.scrollY > 50) {
    header.classList.add("is-sticky"); // Add when scrollY > 50
  } else {
    header.classList.remove("is-sticky"); // Remove only at top
  }
});
const hamburgerBtn = document.getElementById('hamburgerBtn');
const overlayMenu = document.getElementById('overlayMenu');
const closeOverlay = document.getElementById('closeOverlay');

hamburgerBtn.addEventListener('click', () => {
    overlayMenu.classList.add('active');
});

closeOverlay.addEventListener('click', () => {
    overlayMenu.classList.remove('active');
});

// ==========================
// Enquire Form Popup
// ==========================

// document.addEventListener("DOMContentLoaded", function () {
//     const modalElement = document.getElementById('enquiryModal');
//     const enquiryModal = new bootstrap.Modal(modalElement);

//     // Show after 10 seconds
//     setTimeout(() => {
//         enquiryModal.show();
//     }, 15000);
// });


// ==========================
// Placement Video
// ==========================

// const videoModal = document.getElementById('videoModal');
// const videoFrame = document.getElementById('videoFrame');

// videoModal.addEventListener('show.bs.modal', function () {
// videoFrame.src = "https://www.youtube.com/embed/Ad4OVFeChh8?rel=0&autoplay=1";
// });

// videoModal.addEventListener('hidden.bs.modal', function () {
// videoFrame.src = "";
// });

// ==========================
// CTA Video
// ==========================

const ctavideoModal = document.getElementById('ctavideoModal');
const ctavideoFrame = document.getElementById('ctavideoFrame');

ctavideoModal.addEventListener('show.bs.modal', function () {
ctavideoFrame.src = "https://www.youtube.com/embed/fEyPrJwZO90?rel=0&autoplay=1";
});

ctavideoModal.addEventListener('hidden.bs.modal', function () {
ctavideoFrame.src = "";
});


// ==========================
// Swiper Sliders Initialization
// ==========================
document.addEventListener("DOMContentLoaded", function () {
    
    function initSwiper(selector, customConfig = {}) {
        return new Swiper(selector, {
            slidesPerView: 1, // Default
            spaceBetween: 20,
            loop: true,
            freeMode: true,
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: selector + ' .swiper-button-next',
                prevEl: selector + ' .swiper-button-prev',
            },
            breakpoints: {
                768: { slidesPerView: 2 },
                992: { slidesPerView: 2 },
                1200: { slidesPerView: 3 },
            },
            ...customConfig, // allow overrides
        });
    }   

    // Initialize sliders
    // initSwiper('.new_events__slider');
    // initSwiper('.faculty__slider');
    // initSwiper('.international_faculty__slider');
    // initSwiper('.student_testimonial__slider');
    // initSwiper('.tent_night_events__slider', {
    //     slidesPerView: 1,
    //     breakpoints: {
    //         576: { slidesPerView: 1 },
    //         768: { slidesPerView: 2 },
    //         992: { slidesPerView: 2 },
    //         1200: { slidesPerView: 2 },
    //     },
    // });
    // initSwiper('.hill_chill_events__slider', {
    //     slidesPerView: 1,
    //     breakpoints: {
    //         576: { slidesPerView: 1 },
    //         768: { slidesPerView: 2 },
    //         992: { slidesPerView: 2 },
    //         1200: { slidesPerView: 2 },
    //     },
    // });
    initSwiper('.students_top_company_slider', {
        slidesPerView: 1,
        breakpoints: {
            576: { slidesPerView: 1 },
            768: { slidesPerView: 3 },
            992: { slidesPerView: 4 },
            1200: { slidesPerView: 4 },
        },
    });
    const infraSwiper = initSwiper('.infrastructure_slider', {
        slidesPerView: 3,
        breakpoints: {
            576: { slidesPerView: 3 },
            768: { slidesPerView: 3 },
            992: { slidesPerView: 3 },
            1200: { slidesPerView: 3 },
        },
    });
    
    // Select the main image element
    const mainImage = document.getElementById('mainInfraImage');
    
    // Function to change image with fade animation
    function changeMainImage(newSrc) {
        mainImage.style.opacity = 0;
        setTimeout(() => {
            mainImage.src = newSrc;
            mainImage.style.opacity = 1;
        }, 200);
    }
    
    // Update main image when slide changes
    infraSwiper.on('slideChange', function () {
        const activeSlide = infraSwiper.slides[infraSwiper.activeIndex];
        const img = activeSlide.querySelector('img');
        if (img && img.dataset.full) {
            changeMainImage(img.dataset.full);
        }
    });
    
    // Update main image when user clicks a thumbnail
    document.querySelectorAll('.infrastructure_slider .swiper-slide img').forEach(img => {
        img.addEventListener('click', () => {
            if (img.dataset.full) {
                changeMainImage(img.dataset.full);
            }
        });
    });    
});