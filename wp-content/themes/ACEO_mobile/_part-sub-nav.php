            <?php 
            global $wp_query;
            $the_id = $wp_query->post->ID;

            if($post->ancestors){
                $post_ancestors = get_post_ancestors($post);
                $ancestors = end($post_ancestors);
                $children = wp_list_pages("exclude=&title_li=&child_of=".$ancestors."&echo=0&depth=1");
            } else {
                $children = wp_list_pages("exclude=&title_li=&child_of=".$the_id."&echo=0&depth=1");
            }
            ?>

            <?php if ($children) { ?>
                <div id="submenu">
                    <nav class="sub dragscroll">
                        <ul>
                            <?php echo $children; ?>
                        </ul>
                    </nav>
                </div>
            <?php } ?>
