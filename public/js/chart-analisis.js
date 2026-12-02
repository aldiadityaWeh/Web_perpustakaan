document.addEventListener('DOMContentLoaded', () => {
    if (typeof window.analisisData === 'undefined' || typeof Chart === 'undefined') return;

    Chart.defaults.font.family = "'Inter', sans-serif";

    const renderAllCharts = () => {
        const theme = getChartTheme();
        Chart.defaults.color = theme.text;
        renderLineChart(window.analisisData, theme);
        renderDonutChart(window.analisisData, theme);
    };

    renderAllCharts();

    let lastDark = document.documentElement.classList.contains('dark');
    new MutationObserver(() => {
        const currentDark = document.documentElement.classList.contains('dark');
        if (currentDark !== lastDark) {
            lastDark = currentDark;
            renderAllCharts();
        }
    }).observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['class'],
    });
});

function getChartTheme() {
    const isDark = document.documentElement.classList.contains('dark');
    return {
        text: isDark ? '#94a3b8' : '#64748b',
        grid: isDark ? 'rgba(148, 163, 184, 0.12)' : 'rgba(156, 163, 175, 0.2)',
        pointBg: isDark ? '#1e293b' : '#ffffff',
        tooltipBg: isDark ? '#0f172a' : '#1e293b',
        tooltipText: '#f8fafc',
    };
}

function renderLineChart(data, theme) {
    const canvas = document.getElementById('lineChartPeminjaman');
    if (!canvas) return;

    Chart.getChart(canvas)?.destroy();

    const labels = Array.isArray(data.chartDates) ? data.chartDates : [];
    const values = Array.isArray(data.chartData) ? data.chartData : [];

    const gradient = canvas.getContext('2d').createLinearGradient(0, 0, 0, 170);
    gradient.addColorStop(0, 'rgba(139, 92, 246, 0.4)');
    gradient.addColorStop(1, 'rgba(139, 92, 246, 0.05)');

    new Chart(canvas, {
        type: 'line',
        data: {
            labels,
            datasets: [{
                label: 'Peminjaman',
                data: values,
                borderColor: '#8b5cf6',
                backgroundColor: gradient,
                borderWidth: 2,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: theme.pointBg,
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
                    backgroundColor: theme.tooltipBg,
                    titleColor: theme.tooltipText,
                    bodyColor: theme.tooltipText,
                    callbacks: {
                        label: (ctx) => ` ${ctx.parsed.y} Buku Dipinjam`,
                    },
                },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0, color: theme.text, font: { size: 10 } },
                    border: { dash: [4, 4] },
                    grid: { color: theme.grid },
                },
                x: {
                    ticks: { color: theme.text, font: { size: 10 } },
                    grid: { display: false },
                },
            },
        },
    });
}

function renderDonutChart(data, theme) {
    const canvas = document.getElementById('donutChartKategori');
    if (!canvas) return;

    const labels = Array.isArray(data.labelKategori) ? data.labelKategori : [];
    const values = Array.isArray(data.dataKategori) ? data.dataKategori : [];
    if (values.length === 0) return;

    Chart.getChart(canvas)?.destroy();

    const colors = [
        '#8b5cf6', '#3b82f6', '#10b981', '#f59e0b', '#ef4444',
        '#ec4899', '#06b6d4', '#6366f1', '#14b8a6', '#f97316',
    ];

    new Chart(canvas, {
        type: 'doughnut',
        data: {
            labels,
            datasets: [{
                data: values,
                backgroundColor: values.map((_, i) => colors[i % colors.length]),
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
                        color: theme.text,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        boxWidth: 8,
                        padding: 8,
                        font: { size: 10 },
                    },
                },
                tooltip: {
                    backgroundColor: theme.tooltipBg,
                    titleColor: theme.tooltipText,
                    bodyColor: theme.tooltipText,
                    callbacks: {
                        label: (ctx) => ` ${ctx.label}: ${ctx.parsed} Judul`,
                    },
                },
            },
        },
    });
}
