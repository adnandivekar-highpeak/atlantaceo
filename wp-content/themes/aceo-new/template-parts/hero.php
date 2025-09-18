<?php 

$title = get_field( 'title_hero' );
$description = get_field( 'description_hero' );

if ( is_page_template( 'templates/events.php' ) ) {

    $description_second = get_field( 'under_description_hero' );

}

?>

<div class="hero">

    <h1 class="title36"><?php echo $title; ?></h1>

    <p class="para20"><?php echo $description; ?></p>

    <?php if ( is_page_template( 'templates/events.php' ) ) { ?>

        <p class="para20 ud"><?php echo $description_second; ?></p>

    <?php } ?>

</div>