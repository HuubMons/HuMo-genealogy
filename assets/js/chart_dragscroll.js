// Drag a large chart with the mouse, like a map. Scrollbars keep working.
// Only for elements with class "chart-dragscroll" (descendant, ancestor
// and hourglass charts), not for the whole website.
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.chart-dragscroll').forEach(function (chart) {
        chart.style.cursor = 'grab';
        let startX = 0, startY = 0, startScrollX = 0, startScrollY = 0;
        let dragging = false, moved = false;

        chart.addEventListener('pointerdown', function (event) {
            if (event.pointerType !== 'mouse' || event.button !== 0) return;
            if (event.target.closest('a, input, select, textarea, button, label')) return;
            dragging = true;
            moved = false;
            startX = event.clientX;
            startY = event.clientY;
            startScrollX = chart.scrollLeft;
            startScrollY = chart.scrollTop;
            chart.setPointerCapture(event.pointerId);
        });

        chart.addEventListener('pointermove', function (event) {
            if (!dragging) return;
            const dx = event.clientX - startX;
            const dy = event.clientY - startY;
            if (!moved && Math.abs(dx) < 4 && Math.abs(dy) < 4) return;
            moved = true;
            chart.style.cursor = 'grabbing';
            // Scroll the chart itself if it can, otherwise the page.
            if (chart.scrollWidth > chart.clientWidth) chart.scrollLeft = startScrollX - dx;
            else window.scrollBy(-event.movementX, 0);
            if (chart.scrollHeight > chart.clientHeight) chart.scrollTop = startScrollY - dy;
            else window.scrollBy(0, -event.movementY);
            event.preventDefault();
        });

        function stop() {
            dragging = false;
            chart.style.cursor = 'grab';
        }
        chart.addEventListener('pointerup', stop);
        chart.addEventListener('pointercancel', stop);

        // A drag must not end as a click on a person.
        chart.addEventListener('click', function (event) {
            if (moved) {
                event.preventDefault();
                event.stopPropagation();
                moved = false;
            }
        }, true);
    });
});
