<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    $validate = isLoggedIn();

?>
<?php pageStart('Timetable', 'timetable'); ?>
<?php pageHeader('Class timetable', 'Free group fitness classes, included in every membership.', 'Group fitness'); ?>
<section class="section">
    <div class="container">
        <div class="timetable-wrap">
            <?php displayTimeTable($dbConnect); ?>
        </div>
    </div>
</section>
<section class="section section-alt">
    <div class="container">
        <div class="section-head">
            <h2 class="section-title">Our classes</h2>
        </div>
        <div class="card-grid card-grid-2">
            <article class="card class-detail" id="fitblast">
                <h3>Fitblast</h3>
                <p>This class focuses on multiple stations dedicated to specific areas of the body (shoulders, core and glutes), giving you maximum burn in a short amount of time.</p>
            </article>
            <article class="card class-detail" id="zumba">
                <h3>Zumba</h3>
                <p>Zumba Fitness is a Latin-inspired cardio-dance workout that uses music and choreographed steps to create a fitness party atmosphere. Classes can also include everything from jazz and African beats to country, hip-hop and pop.</p>
            </article>
            <article class="card class-detail" id="hiit">
                <h3>HIIT &amp; Slim</h3>
                <p>Each exercise in a HIIT workout lasts only four minutes, but they're likely to be some of the longest four minutes you've ever endured.</p>
                <p>HIIT is great when you're short on time, want to switch up your routine, or want to improve endurance and speed.</p>
            </article>
            <article class="card class-detail" id="yoga">
                <h3>Yoga</h3>
                <p>Yoga builds health and wellbeing (physical, emotional, mental and social) through postures and movement, breathing exercises, relaxation, concentration and meditation.</p>
                <p>It's an approach to life that values balance and harmony, within each person and with each other.</p>
            </article>
        </div>
    </div>
</section>
<?php pageEnd(); ?>
