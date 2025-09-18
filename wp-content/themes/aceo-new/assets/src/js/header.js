$ = jQuery;
import { disableBodyScroll, enableBodyScroll } from 'body-scroll-lock';

const header = $( '.header' );
const body = $( 'body' );
const hamburger = $( '.hamburger' );
const nav = $( '.header-content' );

// $( window ).scroll( function() {

//     let lastScroll = 0;

//     scroll = $( window ).scrollTop();

//     if ( scroll > lastScroll && scroll > 100 ) {

//         header.addClass( 'hidden' );

//     }else if ( scroll < lastScroll && scroll > 0 ) {

//         header.removeClass('hidden').addClass('active');

//     } else {

//         header.removeClass( 'hidden' );
//         header.removeClass( 'active' );

//     }

//     lastScroll = scroll;

// } );


const targetElement = document.querySelector('.header-content');
let scrollEnabled = true;

hamburger.on('click', function() {

    hamburger.toggleClass('is-active');
    $( '.header-logo' ).toggleClass( 'active-logo' );
    nav.toggleClass('opened');

    if ( scrollEnabled ) {

        disableBodyScroll(targetElement);
        scrollEnabled = false;

    } else {

        enableBodyScroll(targetElement);
        scrollEnabled = true;

    }

});


function hamburgerClose(e) {

    let key = e.which || e.keyCode;

    if ( key === 27 ) {

        hamburger.toggleClass('is-active');
        nav.toggleClass('opened');
        enableBodyScroll(targetElement);
        scrollEnabled = true;

    }

}

$(document).keydown(hamburgerClose);