var expanded = false;
var slideshow_on = false;
var slide_interval;

$(document).ready(function() {
    // set_sizes();

    $('.eq_h').matchHeight();


    $('.lnk_lightbox').magnificPopup({
        type: 'inline',
        removalDelay: 500,
        callbacks: {
            beforeOpen: function() {
                this.st.mainClass = this.st.el.attr('data-effect');
            }
        },
        midClick: true
    });


    $('#play_btn').click(function(event) {
        event.preventDefault();
        show_video();
    });


    $('#btn_video_close').click(function(event) {
        event.preventDefault();
        hide_video();
    });

});


// Load ------------------------------------------------------------------------------------------------------
$(window).load(function() {
    set_sizes();
});


// Resize ------------------------------------------------------------------------------------------------------
$(window).on('resize', function() {
    set_sizes();
});


// Utils ------------------------------------------------------------------------------------------------------
function set_sizes() {
    if ($(window).height() <= 550) {
        $("main.home").height(550);
        $("#content_home").height(551);
        $("#content_home section.col").height(551);

        $("#sidebar_menu").height(551);
        $("#sidebar_partners").height(551);
        $("#main_content").css("min-height", "552px");
    } else if ($(window).height() > 550 && $(window).height() <= 900) {
        $("main.home").height($(window).height());
        $("#content_home").height($(window).height() + 1);
        $("#content_home section.col").height($(window).height() + 1);

        $("#sidebar_menu").height($(window).height() + 1);
        $("#sidebar_partners").height($(window).height() + 1);
        $("#main_content").css("min-height", ($(window).height() + 2) + "px");
    } else {
        $("main.home").height(900);
        $("#content_home").height(901);
        $("#content_home section.col").height(901);

        $("#sidebar_menu").height(901);
        $("#sidebar_partners").height(901);
        $("#main_content").css("min-height", "902px");
    }

    if (expanded) {
        if ($('#col_partners').is(":visible")) {
            w_expanded = $('#col_partners').offset().left - $('#col_video').offset().left - 1;
        } else {
            w_expanded = ($('#col_history').offset().left + $('#col_history').outerWidth()) - $('#col_video').offset().left - 1;
        }

        $('#col_video_inner').width(w_expanded);
    }

    build_slideshow();
}

// ------------------------------------------------------------------------------------------------------

function is_in_view(container, elem, partial) {
    var contHeight = $(container).height();
    var contTop = $(container).scrollTop();
    var contBottom = contTop + contHeight;

    var elemTop = $(elem).offset().top - $(container).offset().top;
    var elemBottom = elemTop + $(elem).height();

    var isTotal = (elemTop >= 0 && elemBottom + 30 <= contHeight);

    return isTotal;
}

// ------------------------------------------------------------------------------------------------------

function show_video() {
    $('#play_btn').addClass('fade');
    $('#col_video .section_content').addClass('fade');

    if ($('#col_partners').is(":visible")) {
        w_expanded = $('#col_partners').offset().left - $('#col_video').offset().left - 1;
    } else {
        w_expanded = $(window).width() - $('#col_video').offset().left - 1;
    }

    $('#col_video_inner').delay(260).animate({
        width: w_expanded,
        'background-position-x': '15%'
    }, 1100, 'easeInOutQuint', function() {
        $('#video_player').addClass('display');
        $('#video_player .wrapper_video .overlay').delay(37).animate({
            width: "100%"
        }, 740, 'easeOutQuint', function() {
            $(video_embed_code).appendTo('#video_player .wrapper_video');

            expanded = true;
        });

        $('#video_info').removeClass('no_delay');
        $('#video_info').removeClass('no_delay');

        $('#video_info').addClass('display');
        $('#btn_video_close').addClass('display');
    });
}

// ------------------------------------------------------------------------------------------------------

function hide_video() {
    if (expanded) {
        $('#video_info').addClass('no_delay');
        $('#video_info').removeClass('display');

        $('#btn_video_close').addClass('no_delay');
        $('#btn_video_close').removeClass('display');

        $('#video_player').removeClass('display');

        $('#video_clip').remove();

        $('#col_video_inner').delay(155).animate({
            width: '100%',
            'background-position-x': '89.5%'
        }, 1100, 'easeInOutQuint', function() {
            $('#video_player .wrapper_video .overlay').width(0);
            $('#play_btn').removeClass('fade');
            $('#col_video .section_content').removeClass('fade');

            expanded = false;
        });
    }
}

// ------------------------------------------------------------------------------------------------------

function build_slideshow() {

    var elem_per_set = 0;
    var sets = 0;
    var remaining_elems = 0;
    var total_elems = $(".col_partners img").length;


    if (slideshow_on) {
        $('.col_partners div').contents().unwrap();
        console.log("removing divs");
        slideshow_on = false;
    }

    $(".col_partners img").css("visibility", "visible");

    $.each($(".col_partners img"), function(i, e) {
        if (is_in_view($(e).parent(), $(e), false) == false) {
            elem_per_set = i;
            console.log("per set:" + elem_per_set);
            return false;
        }
    });

    if (elem_per_set != 0) {
        sets = Math.floor(total_elems / elem_per_set);
        remaining_elems = total_elems % elem_per_set;

        console.log("sets:" + sets);
        console.log("remaining:" + remaining_elems);

        for (i = 0; i < sets; i++) {
            $(".col_partners > img").slice(0, elem_per_set).wrapAll("<div></div>");
        }

        $(".col_partners > img").wrapAll("<div></div>");

        $('.col_partners > div:first').fadeIn(400, function() {
            clearInterval(slide_interval);
            slide_interval = setInterval("next_slide()", 6000);
            console.log("interval:" + slide_interval);
        });

        slideshow_on = true;
    }

}

// ------------------------------------------------------------------------------------------------------

function next_slide() {
    console.log("next slide");

    var $active = $('.col_partners > div:visible');
    var $next = $active.next().length ? $active.next() : $('.col_partners > div:first');

    $active.fadeOut(400, function() {
        $next.fadeIn(400);
    });

}
