$ = jQuery;
import { disableBodyScroll, enableBodyScroll } from 'body-scroll-lock';

const body = $( 'body' );

// partners tabs

const partnerTab = $( '.partners-nav-items li a' );
const partnerContent = $( '.partners-content' );

partnerTab.on('click', function(){

    partnerTab.parent().removeClass('current_page_item');

    $(this).parent().addClass('current_page_item');

    const currentTab = $(this).data('partner');

    partnerContent.removeClass('active-content');

    $( '#partner' + currentTab ).addClass('active-content');

});


// Lightbox Partners

const brand = $( '.partners-content-brand .brand_logo' );
const closeBrand = $( '.partners-content-brand-lightbox-box svg' );

const targetElement = document.querySelector('.partners-content-brand-lightbox');

closeBrand.on('click', function() {

    if ($(this).data("id")==="the_close_button") {

        brand.parent().removeClass('active');

        function disableScroll() {

            const screenWidth = window.matchMedia('(max-width: 1024px)');

            if (!screenWidth.matches) {

                enableBodyScroll(targetElement);

            }

        }

        disableScroll();

        $(window).on('resize', function () {
            disableScroll();
        });
    }
});

brand.on('click', function() {

    brand.parent().removeClass('active');

    $(this).parent().addClass('active');

    function disableScroll() {

        const screenWidth = window.matchMedia('(max-width: 1024px)');

        if( ! screenWidth.matches) {

            disableBodyScroll(targetElement);

        }

    }

    disableScroll();

    $(window).on('resize', function(){ disableScroll(); });

});

// Lightbox About

const person = $( '.about-leadership-item img' );
const closePerson = $( '.about-leadership-item-content-box svg' );
const personLightbox = $( '.about-leadership-item-content' );

const targetElementAbout = document.querySelector('.about-leadership-item-content-box-con');

person.on('click', function() {

    personLightbox.removeClass('active');

    $(this).parent().find(personLightbox).addClass('active');

    disableBodyScroll(targetElementAbout);

});

closePerson.on('click', function() {

    personLightbox.removeClass('active');

    enableBodyScroll(targetElementAbout);

});


const lightboxes = document.querySelectorAll('.partners-content-brand-lightbox');

lightboxes.forEach(lightbox => {
    // Click on the outer lightbox
    lightbox.addEventListener('click', function () {
        console.log(this);

        this.parentNode.classList.remove('active');

        function disableScroll() {
            const screenWidth = window.matchMedia('(max-width: 1024px)');
            if (!screenWidth.matches) {
                enableBodyScroll(targetElement); // targetElement must be defined in your context
            }
        }

        disableScroll();
        $(window).on('resize', function () {
            disableScroll();
        });
    });

    // Prevent clicks on inner content from closing the lightbox
    const innerContent = lightbox.querySelector('.partners-content-brand-lightbox-box');
    if (innerContent) {
        innerContent.addEventListener('click', function (event) {
            event.stopPropagation();
        });
        innerContent.querySelectorAll('*').forEach(el => {
            el.addEventListener('click', function (event) {
                event.stopPropagation();
            });
        });
    }
});

//active menu 

if ( body.hasClass( 'page-template-membership-content' ) ) {

    $('.membership-menu').addClass('current-menu-item');

}

if ( body.hasClass( 'page-template-about' ) || body.hasClass( 'page-template-about-leadership' ) ) {

    $('.about-menu').addClass('current-menu-item');

}

if ( body.hasClass( 'single-post' ) ) {

    $('.news-menu').addClass('current-menu-item');

}