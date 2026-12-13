<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    $validate = isLoggedIn();

?>
<?php pageStart('Equipment', 'equipment'); ?>
<?php pageHeader('Equipment', 'Free weights, racks, functional training and machines.', 'Train your way'); ?>
<section class="section">
    <div class="container card-grid card-grid-3">
        <figure class="card media-card"><img src="../images/equip1.jpg" alt="Barbell, dumbbells and kettlebell in the free weights area" loading="lazy"><figcaption>Free weights</figcaption></figure>
        <figure class="card media-card"><img src="../images/equip2.jpg" alt="Functional training rig" loading="lazy"><figcaption>Functional training rig</figcaption></figure>
        <figure class="card media-card"><img src="../images/equip3.jpg" alt="Member pushing a weighted sled" loading="lazy"><figcaption>Sled and plates</figcaption></figure>
        <figure class="card media-card"><img src="../images/equip4.jpg" alt="Squat rack training with a personal trainer" loading="lazy"><figcaption>Squat racks</figcaption></figure>
        <figure class="card media-card"><img src="../images/equip5.jpg" alt="Strength machine area" loading="lazy"><figcaption>Strength machines</figcaption></figure>
        <figure class="card media-card"><img src="../images/equip6.jpg" alt="Rows of dumbbells on racks" loading="lazy"><figcaption>Dumbbells</figcaption></figure>
    </div>
</section>
<?php pageEnd(); ?>
