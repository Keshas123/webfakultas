// @ts-nocheck
const ctx = document.getElementById('visitorChart').getContext('2d');
if (typeof Chart !== 'undefined') {
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($visitor_labels); ?>,
            datasets: [{
                label: 'Jumlah Kunjungan',
                data: <?php echo json_encode($visitor_values); ?>,
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 4,
                pointBackgroundColor: '#3b82f6'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f3f4f6' }
                },
                x: { grid: { display: false } }
            }
        }
    });
}