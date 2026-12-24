const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const marigold = '#ffb000';


// 1. Price history chart

const canvas = document.getElementById('price-chart');

if (canvas) {
    // PHP puts the prices in the data-chart attribute of the canvas
    const data = JSON.parse(canvas.dataset.chart);

    Chart.defaults.font.family = 'Anek Latin';
    Chart.defaults.font.size = 14;
    Chart.defaults.color = 'white';

    const chart = new Chart(canvas, {
        type: 'line',
        data: {
            labels: data.months,
            datasets: [{
                data: data.prices,
                borderColor: marigold,
                borderWidth: 6,
                tension: 0.4,
                pointRadius: 6,
                pointHoverRadius: 9,
                pointBackgroundColor: 'white',
                pointBorderColor: marigold,
                pointBorderWidth: 4,
            }],
        },
        options: {
            maintainAspectRatio: false,
            animation: false,
            onResize: (chart) => setTimeout(() => connectString(chart)),
            layout: { padding: { left: 60, right: 10 } },
            plugins: {
                legend: { display: false },
                tooltip: { displayColors: false, callbacks: { label: (point) => formatPrice(point.raw) } },
            },
            scales: {
                x: { position: 'top', offset: true, grid: { display: false }, border: { display: false } },
                y: {
                    position: 'right',
                    grace: '15%',
                    border: { display: false },
                    grid: { color: '#1b4f48' },
                    ticks: { maxTicksLimit: 4, callback: formatPrice },
                },
            },
        },
    });
    connectString(chart);

    // Draw the labels again once our font has loaded
    document.fonts.load('14px "Anek Latin"').then(() => {
        chart.update();
        connectString(chart);
    });
}

function formatPrice(price) {
    return 'NPR ' + price.toLocaleString('en-US');
}

// Joins the string to the first point of the chart, and hangs the
// "Lowest today" tag from the last point.
function connectString(chart) {
    const points = chart.getDatasetMeta(0).data;
    const first = points[0];
    const last = points[points.length - 1];
    if (!first) return;

    const section = canvas.closest('.price-history').getBoundingClientRect();
    const box = canvas.getBoundingClientRect();
    const page = document.querySelector('.price-history .page-width').getBoundingClientRect();

    const left = page.left - section.left + 36;
    const x = box.left - section.left + first.x;
    const y = box.top - section.top + first.y;
    document.querySelector('.lead-in path').setAttribute(
        'd', `M${left},0 V${y - 120} C${left},${y - 30} ${left + 30},${y} ${x},${y}`
    );

    const tag = document.querySelector('.chart-tag');
    tag.style.left = last.x - 92 + 'px';
    tag.style.top = last.y + 28 + 'px';
}


// 2. The string draws itself while you scroll.
// Trick: make the line one long dash, then slide that dash into view.

const strings = document.querySelectorAll('.string');

function drawStrings() {
    strings.forEach((path) => {
        const box = path.closest('svg').getBoundingClientRect();
        if (box.height === 0) return;   // hidden at this screen size

        // 0 when the top of the drawing enters the screen, 1 when its end is well in view
        const progress = (window.innerHeight * 0.85 - box.top) / box.height;
        const visible = Math.min(1, Math.max(0, progress));

        const length = path.getTotalLength() * 1.5;   // a bit extra, because the drawing can be stretched
        path.style.strokeDasharray = length;
        path.style.strokeDashoffset = length * (1 - visible);
    });
}

if (!reduceMotion) {
    window.addEventListener('scroll', drawStrings, { passive: true });
    window.addEventListener('resize', drawStrings);
    drawStrings();
}
