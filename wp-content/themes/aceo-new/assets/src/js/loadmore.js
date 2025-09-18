jQuery(function($){

    const loadmore = $( '.loadmorebtn' )

    loadmore.on('click', function() {

        const button = $(this),
		    data = {
			'action': 'loadmore',
			'query': misha_loadmore_params.posts,
			'page' : misha_loadmore_params.current_page
		};
 
		$.ajax({
			url : misha_loadmore_params.ajaxurl,
			data : data,
			type : 'POST',
			beforeSend : function ( xhr ) {

				button.text('Loading...');
                
			},
			success : function( data ) {

				if ( data ) { 

                    $(data).appendTo('.articles-main-items');

                    button.text( 'View more' )
                    
					misha_loadmore_params.current_page++;
 
					if ( misha_loadmore_params.current_page == misha_loadmore_params.max_page ) 

						button.remove();
 
				} else {
					button.remove();
				}
			}
		});

    });

});