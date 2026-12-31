/**
 * Automatically opens and closes Bootstrap dropdowns on hover.
 * Aug. 2025 added by Huub.
 */
document.querySelectorAll('.dropdown').forEach(function (drop) {
    let closeTimer = null;

    drop.addEventListener('mouseenter', function () {
        clearTimeout(closeTimer);
        let btn = drop.querySelector('[data-bs-toggle="dropdown"]');
        let menu = drop.querySelector('.dropdown-menu');
        // *** Don't click again if the menu is still open, that would close it ***
        if (btn && !(menu && menu.classList.contains('show'))) btn.click();
    });
    drop.addEventListener('mouseleave', function () {
        // *** Wait a moment, so the mouse can cross the space between button and menu ***
        closeTimer = setTimeout(function () {
            let btn = drop.querySelector('[data-bs-toggle="dropdown"]');
            let menu = drop.querySelector('.dropdown-menu');
            if (btn && menu && menu.classList.contains('show')) btn.click();
        }, 400);
    });
});
