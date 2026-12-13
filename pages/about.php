<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    $validate = isLoggedIn();

?>
<?php pageStart('About', 'about'); ?>
<?php pageHeader('About us', 'Results you expect, at a price you can afford.', 'Bull Power Gym'); ?>
<section class="section">
    <div class="container split">
        <div class="split-text prose">
            <h2 class="section-title">Welcome to Bull Power</h2>
            <p>Bull Power makes you feel welcome and gives you the results you expect at an affordable price. We have plenty of room and a great atmosphere. Unlike other Gold Coast gyms, we won't make you feel self-conscious or out of place. Our friendly staff, personal trainers and members are what make us one of the best health clubs around.</p>
            <p>We specialise in weight loss, body shaping, body building and general fitness. Enjoy our fully equipped gym in air-conditioned comfort and beautiful natural light, with state-of-the-art equipment and plenty of group fitness classes to choose from.</p>
        </div>
        <img class="split-img" src="../images/about_section.jpg" alt="A woman training on a machine at Bull Power Gym" width="500" height="333">
    </div>
</section>
<section class="section section-alt">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Equipment</p>
            <h2 class="section-title">Something for every fitness level</h2>
            <p class="lead-dark">We provide the latest strength and functional fitness machines, with a broad selection of easy-to-use equipment.</p>
        </div>
        <div class="card-grid card-grid-3">
            <div class="card feature-card"><?php echo icon('dumbbell'); ?><h3>Strength</h3><p>The latest strength and functional fitness machines, plus free weights.</p></div>
            <div class="card feature-card"><?php echo icon('heart'); ?><h3>Cardio zone</h3><p>Soft-deck treadmills, cross trainers, steppers, rowers, and seated and upright bikes.</p></div>
            <div class="card feature-card"><?php echo icon('users'); ?><h3>All lifestyles</h3><p>Whatever your goal and experience, we cater for every lifestyle and fitness level.</p></div>
        </div>
    </div>
</section>
<?php pageEnd(); ?>
