// Mobile menu: the ☰ button opens and closes the navigation on small screens.
document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.querySelector('.nav-toggle');
    var header = document.querySelector('.site-header');
    if (!toggle || !header) {
        return;
    }

    function setOpen(open) {
        header.classList.toggle('nav-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    toggle.addEventListener('click', function () {
        setOpen(!header.classList.contains('nav-open'));
    });

    // Close with Escape, or when the screen becomes wide enough for the full menu
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            setOpen(false);
        }
    });
    window.matchMedia('(min-width: 960px)').addEventListener('change', function (mq) {
        if (mq.matches) {
            setOpen(false);
        }
    });
});
