$ = jQuery;

const body = $( 'body' );

if ( body.hasClass( 'page-template-membership-content' ) ) {

    $('.membership-faq').accordion({
        active: false,
        collapsible: true,
        heightStyle: '.membership-faq-container',
        header: '.membership-faq-header'
    });

}