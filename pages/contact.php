<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    $validate = isLoggedIn();

?>
<?php pageStart('Contact', 'contact'); ?>
<?php pageHeader('Contact us', "Questions about memberships or classes? We'd love to hear from you.", 'Get in touch'); ?>
<section class="section">
    <div class="container split split-top">
        <form class="form-card" action="#" method="POST">
            <h2 class="form-title">Send us a message</h2>
            <div class="field">
                <label for="contact-name">Name</label>
                <input id="contact-name" name="name" type="text" class="input" autocomplete="name" required>
            </div>
            <div class="field">
                <label for="contact-email">Email</label>
                <input id="contact-email" name="email" type="email" class="input" autocomplete="email" required>
            </div>
            <div class="field">
                <label for="contact-message">Message</label>
                <textarea id="contact-message" name="message" class="input" rows="5" required></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><?php echo icon('mail'); ?>Send message</button>
            </div>
        </form>
        <aside class="card info-card">
            <h2 class="form-title">Visit us</h2>
            <ul class="info-list">
                <li><?php echo icon('clock'); ?><div><strong>Open 24/7</strong><span>Train any time, day or night.</span></div></li>
                <li><?php echo icon('pin'); ?><div><strong>Gold Coast, Queensland</strong><span>Free parking 20 metres from the entrance.</span></div></li>
                <li><?php echo icon('tag'); ?><div><strong>From $9.95 per week</strong><span>Includes free group fitness classes.</span></div></li>
            </ul>
        </aside>
    </div>
</section>
<?php pageEnd(); ?>
