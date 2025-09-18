<?php
/*
Template Name: Events
*/
?>
<?php get_header(); ?>

<body>
    <div id="bg_int"></div>
    <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
    <div class="wrapper">
        <main class="interior">
            <div id="static">
                <div id="sidebar_menu">
                    <nav class="main">
                        <?php get_template_part('_part-main-nav'); ?>
                    </nav>
                    <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                    <?php get_template_part('_part-section-submenu'); ?>
                </div>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <div id="sidebar_partners" class="col_partners">
                    <?php get_template_part('_part-partners-logos'); ?>
                </div>
            </div>
            <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
            <div id="main_content">
                <a href="<?php echo get_bloginfo('url'); ?>" id="logo_int">Atlanta CEO</a>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
            <div class="rsvp">
	 			
                <p>The Atlanta CEO Council is postponing our events until it is safe for groups to gather. Meanwhile, we are holding virtual gatherings for CEOs, CXOs, entrepreneurs, executives and investors.  Our thoughts, and those of our board of directors and board of advisors, are with each of you as we are all going through similar experiences.<br><br>
					Attendance at ACEO events is by <a href="https://atlantaceo.org/aceo-forums-membership-application/">invitation only</a> for qualified members; however, you must RSVP to attend.</p><p style="text-align:left"><br>We hold two types of events:</p>
				<p style="text-align:left"><b>CEO Dinners</b>
				<br>Our monthly exclusive dinner events are limited to 35 CEOs who run product or recurring revenue companies – an elite peer group ideal for networking and relationship building of some of Atlanta’s newest and coolest restaurants. Invitation only.
				</p>
				<p style="text-align:left"><b>CXO Receptions</b>
				<br>The Atlanta CEO Council convenes a unique group of leaders to collaborate in a curated environment of peers. The format is designed to build relationships and develop the next generation leaders in the metro Atlanta business community.
Attendance at CxO events is by invitation only and complimentary for qualified members:
				<ul><ul><ul><ul>
					<li>CEO of a product startup company with $500k+ in revenue or funding</li>
					<li>CXO of a product startup company with $1MM+ in revenue or funding</li>
					<li>CEO or CXO of a private product or service company with $5MM+ in sales or 50+ employees</li>
					<li>CEO of a public company</li>
					<li>Senior execs of public companies with market caps over $50MM</li>
					<li>Venture capitalists, institutional investors, active angel investors**
<i>(Active angel investors are those who have or are willing to invest a minimum of $50k over a 1-year period)</i></li>
					<li>Representative of a government institution or university faculty</li>
				</ul></ul></ul></ul>

<p style="text-align:left">Because space is limited, you may be placed on a waiting list. We kindly request all attendees please honor our <a href="http://mailchi.mp/3580125b52c5/aceo-council-non-solicitation-policy" target="_">non-solicit clause</a>.
	
				</p>
                <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->
				
				<?php 
                $posts = get_posts(array(
                    'post_type'         => 'event',
                    'posts_per_page'    => -1,
                    'meta_key'          => 'event_date',
                    'orderby'           => 'menu_order',
                    'order'             => 'DESC'
                ));

                if( $posts ): ?>
                    <div id="main_content_blog">
                        <?php foreach( $posts as $post ): 
                                setup_postdata( $post )
                        ?>
                            <?php if( get_field('private_dinner') && false ): ?>
                                    <div class="post">
                                        <div class="post_info"><span class="date"><?php the_field('event_date'); ?> <?php the_field('event_time'); ?></span><span class="loc"><?php the_field('event_location'); ?></span></div>
                                        <div class="post_content private_dinner">
                                                <h1><?php the_title(); ?></h1>
                                                <?php if (get_field('event_image')) { ?>
                                                    <img src="<?php the_field('event_image'); ?>" alt="" class="event_image round desaturate">
                                                <?php } ?>
                                                <div class="post_body">
                                                    <?php the_content(); ?>
                                                </div>
                                                <?php if(get_field('info')){ ?>
                                                    <div class="event_info"><?php the_field('info'); ?></div>
                                            <?php } ?>
                                        </div>
                                    </div>
                            <?php else: ?>
                                    <div class="post" style='padding: 0px;'>
                                        <div class="post_info"><span class="date"><?php //the_field('event_date'); ?> <?php //the_field('event_time'); ?></span><span class="loc"><?php ///the_field('event_location'); ?></span></div>
                                        <div class="post_content" style='padding-bottom: 20px;'>
                                            <a href="<?php the_permalink(); ?>"><h1 style='font-size: 26px;<?php 
												$now       = time() ;
												$user_date = strtotime(get_field('event_date'));

												if (date('Y',$user_date)&1){echo 'color:#e0ac00;
;';} else{ echo 'color:white;';}?>'><?php the_title(); ?></h1></a>
                                                <?php if (get_field('event_image')) { ?>
                                                    <img src="<?php the_field('event_image'); ?>" alt="" class="event_image round desaturate">
                                                <?php } ?>
                                                <?php //the_excerpt(); ?>
                                            <a href="<?php the_permalink(); ?>" class="btn_alt custom_w">Full event info</a>
                                        </div>
                                    </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <?php wp_reset_postdata(); ?>
                    </div>
                <?php else : ?>
                    <div id="main_content_blog">
                        <div class="post single">
                            <div class="post_content">
                                <!--<h1>Not Found</h1>
                                <p>Sorry, but you are looking for something that isn't here.</p>-->
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </main>

<?php get_footer(); ?>