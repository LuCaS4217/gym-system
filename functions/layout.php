<?php
// ---------------------------------------------------------------------------
// SHARED PAGE LAYOUT: <head>, header, footer, page titles, messages and icons.
// Every page calls pageStart() at the top and pageEnd() at the bottom.
// ---------------------------------------------------------------------------

const SITE_NAME = 'Bull Power Gym';

// '' for index.php, '../' for files inside /pages
function basePath(){
    return basename(dirname($_SERVER['SCRIPT_FILENAME'])) === 'pages' ? '../' : '';
}

// Link to a file in /pages, from wherever the current page is
function pageUrl($file){
    return basePath() === '' ? 'pages/' . $file : $file;
}

function homeUrl(){
    return basePath() . 'index.php';
}

function asset($path){
    return basePath() . $path;
}

// ---------- Messages shown once after an action ("User added.", errors) ----------

function flash($message, $type = 'error'){
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function renderFlash(){
    if (empty($_SESSION['flash'])) {
        return;
    }
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $type = $f['type'] === 'success' ? 'success' : 'error';
    echo '<div class="alert alert-' . $type . '" role="' . ($type === 'error' ? 'alert' : 'status') . '">'
        . icon($type === 'success' ? 'check' : 'alert') . '<span>' . e($f['message']) . '</span></div>';
}

// ---------- Icons (simple inline SVG line icons) ----------

function icon($name, $class = 'icon'){
    static $paths = [
        'users'    => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'calendar' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
        'dumbbell' => '<path d="M6.5 6.5v11M17.5 6.5v11M3 9v6M21 9v6M6.5 12h11"/>',
        'image'    => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-5-5L5 21"/>',
        'link'     => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
        'clock'    => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
        'parking'  => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 17V7h4a3 3 0 0 1 0 6H9"/>',
        'tag'      => '<path d="M20.59 13.41 13.42 20.58a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82Z"/><circle cx="7" cy="7" r="1.5"/>',
        'check'    => '<path d="M20 6 9 17l-5-5"/>',
        'alert'    => '<circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/>',
        'plus'     => '<path d="M12 5v14M5 12h14"/>',
        'edit'     => '<path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>',
        'trash'    => '<path d="M3 6h18M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6M10 11v6M14 11v6M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>',
        'pin'      => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
        'arrow'    => '<path d="M5 12h14M12 5l7 7-7 7"/>',
        'logout'   => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
        'login'    => '<path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/>',
        'grid'     => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        'mail'     => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>',
        'heart'    => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>',
    ];
    $p = $paths[$name] ?? '';
    return '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p . '</svg>';
}

// ---------- Page start / end ----------

function pageStart($title, $active = ''){
    $loggedIn = isLoggedIn();
    $links = [
        'home'      => ['Home', homeUrl()],
        'about'     => ['About', pageUrl('about.php')],
        'equipment' => ['Equipment', pageUrl('equipament.php')],
        'timetable' => ['Timetable', pageUrl('time_table.php')],
        'contact'   => ['Contact', pageUrl('contact.php')],
    ];
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title) . ' | ' . SITE_NAME; ?></title>
    <meta name="description" content="Bull Power Gym on the Gold Coast: open 24/7, memberships from $9.95 per week, free group fitness classes and free parking.">
    <meta name="theme-color" content="#0e1117">
    <link rel="icon" type="image/png" href="<?php echo asset('images/logo-header.png'); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Oswald:wght@500;600;700&display=swap">
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
    <script src="<?php echo asset('js/site.js'); ?>" defer></script>
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="<?php echo homeUrl(); ?>">
                <img src="<?php echo asset('images/logo-header.png'); ?>" alt="<?php echo SITE_NAME; ?> home" width="113" height="80">
            </a>
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
                <span class="sr-only">Menu</span><span class="nav-toggle-bar"></span>
            </button>
            <nav id="site-nav" class="site-nav" aria-label="Main">
                <ul>
                    <?php foreach ($links as $key => [$label, $url]): ?>
                        <li><a href="<?php echo $url; ?>"<?php echo $key === $active ? ' class="active" aria-current="page"' : ''; ?>><?php echo $label; ?></a></li>
                    <?php endforeach; ?>
                </ul>
                <div class="nav-actions">
                    <?php if ($loggedIn): ?>
                        <a class="btn btn-ghost btn-sm<?php echo $active === 'dashboard' ? ' active' : ''; ?>" href="<?php echo pageUrl('dashboard.php'); ?>"><?php echo icon('grid'); ?>Dashboard</a>
                        <a class="btn btn-primary btn-sm" href="<?php echo pageUrl('logout.php?logout=logout'); ?>"><?php echo icon('logout'); ?>Logout</a>
                    <?php else: ?>
                        <a class="btn btn-primary btn-sm" href="<?php echo pageUrl('login.php'); ?>"><?php echo icon('login'); ?>Member login</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>
    <main id="main">
<?php
}

// Title band at the top of inner pages, followed by any message
function pageHeader($heading, $subtitle = '', $eyebrow = ''){
    echo '<section class="page-hero"><div class="container">';
    if ($eyebrow !== '') {
        echo '<p class="eyebrow">' . e($eyebrow) . '</p>';
    }
    echo '<h1>' . e($heading) . '</h1>';
    if ($subtitle !== '') {
        echo '<p class="lead">' . e($subtitle) . '</p>';
    }
    echo '</div></section>';
    if (!empty($_SESSION['flash'])) {
        echo '<div class="container flash-wrap">';
        renderFlash();
        echo '</div>';
    }
}

function pageEnd(){
    $year = date('Y');
    ?>
    </main>
    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <img src="<?php echo asset('images/logo-header.png'); ?>" alt="<?php echo SITE_NAME; ?>" width="113" height="80" loading="lazy">
                <p>Affordable memberships from $9.95 per week, a friendly vibe and heaps of equipment. Open 24 hours a day.</p>
            </div>
            <div>
                <h2 class="footer-title">Explore</h2>
                <ul class="footer-links">
                    <li><a href="<?php echo pageUrl('about.php'); ?>">About us</a></li>
                    <li><a href="<?php echo pageUrl('equipament.php'); ?>">Equipment</a></li>
                    <li><a href="<?php echo pageUrl('time_table.php'); ?>">Class timetable</a></li>
                    <li><a href="<?php echo pageUrl('contact.php'); ?>">Contact</a></li>
                    <li><a href="<?php echo pageUrl('login.php'); ?>">Member login</a></li>
                </ul>
            </div>
            <div>
                <h2 class="footer-title">Visit us</h2>
                <ul class="footer-info">
                    <li><?php echo icon('clock'); ?>Open 24 hours, 7 days a week</li>
                    <li><?php echo icon('pin'); ?>Gold Coast, Queensland</li>
                    <li><?php echo icon('parking'); ?>Free parking 20 metres from the entrance</li>
                </ul>
            </div>
        </div>
        <div class="container footer-bottom">
            <p>&copy; <?php echo $year . ' ' . SITE_NAME; ?>. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
<?php
}
