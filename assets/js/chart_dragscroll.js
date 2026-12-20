// Drag a large chart with the mouse, like a map. Scrollbars keep working.
// Only for elements with class "chart-dragscroll" (descendant, ancestor
// and hourglass charts), not for the whole website.
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.chart-dragscroll').forEach(function (chart) {
        chart.style.cursor = 'grab';
        let startX = 0, startY = 0, lastX = 0, lastY = 0, startScrollX = 0, startScrollY = 0;
        let dragging = false, moved = false;

        chart.addEventListener('pointerdown', function (event) {
            if (event.pointerType !== 'mouse' || event.button !== 0) return;
            if (event.target.closest('input, select, textarea, button, label')) return;
            // Links may start a drag too; a short click still opens the person.
            dragging = true;
            moved = false;
            startX = lastX = event.clientX;
            startY = lastY = event.clientY;
            startScrollX = chart.scrollLeft;
            startScrollY = chart.scrollTop;
        });

        chart.addEventListener('pointermove', function (event) {
            if (!dragging) return;
            const dx = event.clientX - startX;
            const dy = event.clientY - startY;
            if (!moved && Math.abs(dx) < 4 && Math.abs(dy) < 4) return;
            moved = true;
            chart.setPointerCapture(event.pointerId);
            chart.style.cursor = 'grabbing';
            // Scroll the chart itself if it really can (overflow auto/scroll),
            // otherwise the page. A chart with overflow visible reports a
            // large scrollWidth but does not scroll itself.
            const style = getComputedStyle(chart);
            const canScrollX = (style.overflowX === 'auto' || style.overflowX === 'scroll') && chart.scrollWidth > chart.clientWidth;
            const canScrollY = (style.overflowY === 'auto' || style.overflowY === 'scroll') && chart.scrollHeight > chart.clientHeight;
            if (canScrollX) chart.scrollLeft = startScrollX - dx;
            else document.scrollingElement.scrollLeft += lastX - event.clientX;
            if (canScrollY) chart.scrollTop = startScrollY - dy;
            else document.scrollingElement.scrollTop += lastY - event.clientY;
            lastX = event.clientX;
            lastY = event.clientY;
            event.preventDefault();
        });

        function stop() {
            dragging = false;
            chart.style.cursor = 'grab';
        }
        chart.addEventListener('pointerup', stop);
        chart.addEventListener('pointercancel', stop);

        // No native drag ghost (red circle) or text selection while dragging.
        chart.addEventListener('dragstart', function (event) { event.preventDefault(); });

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
