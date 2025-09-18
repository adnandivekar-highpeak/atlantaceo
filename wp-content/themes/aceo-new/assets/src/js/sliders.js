import Swiper from 'swiper/swiper-bundle';
$ = jQuery;

const body = $( 'body' );

if( body.hasClass('home') ) {

    const membershipSlider = new Swiper('.home-membership-slider', {
        slidesPerView: 1,
        slidesPerGroup: 1,
        simulateTouch: false,
        spaceBetween: 30,
        speed: 1500,
        loop: true,

        navigation: {
            nextEl: '.home-membership-slider .right',
            prevEl: '.home-membership-slider .left',
        },

        breakpoints: {

            450: {
                slidesPerView: 2,
            },

            650: {
                slidesPerView: 3,
                spaceBetween: 80,
            },

            950: {
                slidesPerView: 4,
                slidesPerGroup: 2,
                spaceBetween: 80,
            },

            1024: {
                slidesPerView: 5,
                spaceBetween: 80,
            },

            1350: {
                slidesPerView: 6,
                slidesPerGroup: 3,
                spaceBetween: 80,
            }

        }
    });

}

if ( body.hasClass( 'page-template-about' ) ) {

    const gallerySlider = new Swiper('.about-gallery-slider', {
        slidesPerView: 1,
        slidesPerGroup: 1,
        simulateTouch: true,
        spaceBetween: 5,
        speed: 1500,
        loop: true,

        navigation: {
            nextEl: '.about-gallery .right',
            prevEl: '.about-gallery .left',
        },

        breakpoints: {

            1024: {
                simulateTouch: false,
            },
        },

        pagination: {
            el: '.about-gallery .swiper-pagination',
            clickable: true
        },
    });

    const commService = new Swiper('.about-communityservice-slider', {
        slidesPerView: 1,
        slidesPerGroup: 1,
        simulateTouch: true,
        spaceBetween: 5,
        speed: 1500,
        loop: true,

        navigation: {
            nextEl: '.about-communityservice .right',
            prevEl: '.about-communityservice .left',
        },

        breakpoints: {

            1024: {
                simulateTouch: false,
            },
        },

        pagination: {
            el: '.about-communityservice .swiper-pagination',
            clickable: true
        },
    });

}

if ( body.hasClass( 'single-post' ) ) {

    const gallerySlider = new Swiper('.article-content-gallery-slider', {
        slidesPerView: 1,
        slidesPerGroup: 1,
        simulateTouch: false,
        spaceBetween: 5,
        speed: 1500,
        loop: true,

        navigation: {
            nextEl: '.article-content-gallery .right',
            prevEl: '.article-content-gallery .left',
        },

        pagination: {
            el: '.article-content-gallery .swiper-pagination',
            clickable: true
        },
    });

}

if ( body.hasClass( 'page-template-events' ) ) {

    var sliders = [];

    // creates a slider each time a new 'item' is created

    $('.swiper-container').each(function(index, element){

        $(this).addClass('s'+index);

        var slider = new Swiper('.s' + index, {
            slidesPerView: 1,
            slidesPerGroup: 1,
            simulateTouch: true,
            spaceBetween: 5,
            speed: 1500,
            loop: true,

            autoplay: {
                delay: 3000,
            },

            navigation: {
                nextEl: '#s' + index + ' .right',
                prevEl: '#s' + index + ' .left',
            },

            pagination: {
                el: '#s' + index + ' .swiper-pagination',
                clickable: true
            },

        });
        sliders.push(slider);

    });

}

const companiesSlider = new Swiper('.companiespart', {
    slidesPerView: 1,
    slidesPerGroup: 1,
    centeredSlides: true,
    spaceBetween: 50,
    speed: 1500,
    loop: true,

    autoplay: {
        delay: 3000,
    },

    breakpoints: {

        330: {
            slidesPerView: 2.2,
            slidesPerGroup: 1,
            centeredSlides: true,
        },

        768: {
            slidesPerView: 3.2,
            slidesPerGroup: 1,
        },

        1024: {
            slidesPerView: 4,
            slidesPerGroup: 1,
        },

        1150: {
            slidesPerView: 5,
            slidesPerGroup: 1,
        }
    }
});
