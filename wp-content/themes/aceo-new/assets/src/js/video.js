$ = jQuery;

const body = $( 'body' );
const playClick = $( '.home-intro-video-img svg' );
const containerImg = $( '.home-intro-video-img' );
const video = $( '.video' );

if ( body.hasClass( 'home' ) ) {

    playClick.on( 'click', function() {

        containerImg.hide('slow');
        video.show('slow');

        const symbol = $("#video_clip")[0].src.indexOf("?") > -1 ? "&" : "?";
        
        $("#video_clip")[0].src += symbol + "autoplay=1";

    });

}

if ( body.hasClass( 'page-template-membership-content' ) ) {

    const playClick = $( '.membership-videos-item-video-img svg' );

    playClick.on( 'click', function() {

        $(this).parent().hide('slow');
        $(this).parent().parent().find('.video').show('slow');

    });

}