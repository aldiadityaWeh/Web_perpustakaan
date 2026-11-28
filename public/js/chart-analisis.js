document.addEventListener('DOMContentLoaded', () => {
    if (typeof window.analisisData === 'undefined') return;

    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.color = '#9ca3af';

    renderLineChart(window.analisisData);
    renderDonutChart(window.analisisData);
});

// 1. Line Chart: Tren Peminjaman
function renderLineChart(data) {
    const canvas = document.getElementById('lineChartPeminjaman');
    if (!canvas) return;

    Chart.getChart(canvas)?.destroy();

    const gradient = canvas.getContext('2d').createLinearGradient(0, 0, 0, 170);
    gradient.addColorStop(0, 'rgba(139, 92, 246, 0.4)');
    gradient.addColorStop(1, 'rgba(139, 92, 246, 0.05)');

    new Chart(canvas, {
        type: 'line',
        data: {
            labels: data.chartDates,
            datasets: [{
                label: 'Peminjaman',
                data: data.chartData,
                borderColor: '#8b5cf6',
                backgroundColor: gradient,
                borderWidth: 2,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#8b5cf6',
                pointBorderWidth: 2,
                pointRadius: 3,
                pointHoverRadius: 5,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (ctx) => ` ${ctx.parsed.y} Buku Dipinjam`,
                    },
                },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, precision: 0, font: { size: 10 } },
                    border: { dash: [4, 4] },
                    grid: { color: 'rgba(156, 163, 175, 0.15)' },
                },
                x: {
                    ticks: { font: { size: 10 } },
                    grid: { display: false },
                },
            },
        },
    });
}

// 2. Donut Chart: Distribusi Kategori DDC (000 - 900)
function renderDonutChart(data) {
    const canvas = document.getElementById('donutChartKategori');
    if (!canvas) return;

    Chart.getChart(canvas)?.destroy();

    const colors = [
        '#8b5cf6', '#3b82f6', '#10b981', '#f59e0b', '#ef4444',
        '#ec4899', '#06b6d4', '#6366f1', '#14b8a6', '#f97316',
    ];

    new Chart(canvas, {
        type: 'doughnut',
        data: {
            labels: data.labelKategori,
            datasets: [{
                data: data.dataKategori,
                backgroundColor: data.dataKategori.map((_, i) => colors[i % colors.length]),
                borderWidth: 0,
                hoverOffset: 4,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        boxWidth: 8,
                        padding: 8,
                        font: { size: 10 },
                    },
                },
                tooltip: {
                    callbacks: {
                        label: (ctx) => ` ${ctx.label}: ${ctx.parsed} Judul`,
                    },
                },
            },
        },
    });
}
