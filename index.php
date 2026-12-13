<?php
    session_start();
    include_once('functions/functions.php');
    $dbConnect = dbLink();

    $validate = isLoggedIn();

?>
<?php pageStart('Home', 'home'); ?>
<section class="hero">
    <div class="container hero-inner">
        <p class="eyebrow">Gold Coast &middot; Open 24/7</p>
        <h1>Build your body</h1>
        <p class="lead">The best gym on the Gold Coast. Affordable memberships, a friendly vibe, free group fitness classes and heaps of new equipment.</p>
        <div class="hero-actions">
            <a class="btn btn-primary btn-lg" href="pages/contact.php">Join from $9.95/week <?php echo icon('arrow'); ?></a>
            <a class="btn btn-light btn-lg" href="pages/time_table.php">View timetable</a>
        </div>
    </div>
</section>

<section class="stats" aria-label="Highlights">
    <div class="container stats-grid">
        <div class="stat"><?php echo icon('clock'); ?><strong>24/7</strong><span>Open every day</span></div>
        <div class="stat"><?php echo icon('tag'); ?><strong>$9.95</strong><span>Per week</span></div>
        <div class="stat"><?php echo icon('users'); ?><strong>Free</strong><span>Group fitness classes</span></div>
        <div class="stat"><?php echo icon('parking'); ?><strong>Free</strong><span>Parking at the door</span></div>
    </div>
</section>

<section class="section">
    <div class="container split">
        <div class="split-text">
            <p class="eyebrow">Why Bull Power</p>
            <h2 class="section-title">A gym where everyone feels welcome</h2>
            <p>Bull Power gives you the results you expect at an affordable price. We have plenty of room and a great atmosphere, and we won't make you feel self-conscious or out of place.</p>
            <ul class="check-list">
                <li><?php echo icon('check'); ?>Friendly staff and personal trainers</li>
                <li><?php echo icon('check'); ?>Weight loss, body shaping and body building</li>
                <li><?php echo icon('check'); ?>Air-conditioned, with lots of natural light</li>
            </ul>
            <a class="btn btn-outline" href="pages/about.php">More about us <?php echo icon('arrow'); ?></a>
        </div>
        <img class="split-img" src="images/peck-deck-5.jpg" alt="A member training on the pec deck machine" width="500" height="333" loading="lazy">
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Group fitness</p>
            <h2 class="section-title">Classes included in your membership</h2>
        </div>
        <div class="card-grid card-grid-4">
            <a class="card class-card" href="pages/time_table.php#fitblast"><h3>Fitblast</h3><p>Stations that target shoulders, core and glutes for maximum burn in minimum time.</p></a>
            <a class="card class-card" href="pages/time_table.php#zumba"><h3>Zumba</h3><p>A Latin-inspired cardio-dance workout with a real party atmosphere.</p></a>
            <a class="card class-card" href="pages/time_table.php#hiit"><h3>HIIT &amp; Slim</h3><p>Short, intense intervals that build endurance and speed when you're short on time.</p></a>
            <a class="card class-card" href="pages/time_table.php#yoga"><h3>Yoga</h3><p>Postures, breathing and relaxation for body and mind.</p></a>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container cta-inner">
        <div>
            <h2>Ready to start?</h2>
            <p>Memberships from $9.95 per week. Come and see us, any time of day.</p>
        </div>
        <a class="btn btn-primary btn-lg" href="pages/contact.php">Get in touch <?php echo icon('arrow'); ?></a>
    </div>
</section>
<?php pageEnd(); ?>
