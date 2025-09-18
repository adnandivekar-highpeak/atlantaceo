                        <ul>
                            <?php wp_nav_menu(array( 'menu' => 'main_menu', 'container' => false )); ?>
                        </ul>
		<p class="special_text">
						Together, we stand in the fight against systemic hate and racism. We will learn to be better stewards of equity and justice. We will continue to form local and national partnerships in order to recruit and mentor more of our diverse community. We are stronger together.
						</p>
                        <!-- ———————————————————————————————————————————————————————————————————————————————————————————————— -->

<?php if (get_field('submenu_button_label', 'option')!=''){
	
	?>
                        <a href="<?php the_field('submenu_button_link', 'option'); ?>" class="btn"><?php the_field('submenu_button_label', 'option'); ?></a>
                        <?php };?>