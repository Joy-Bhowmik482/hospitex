@props([
    'chartId',
    'title',
    'data',
    'type' => 'line',
    'height' => 400,
])

<div class="report-chart-card bg-white rounded-xl shadow-sm border border-slate-200 p-6">
    <h3 class="text-lg font-semibold text-slate-900 mb-6">{{ $title }}</h3>
    <div style="position: relative; height: {{ (int) $height }}px; width: 100%;">
        <canvas id="chart-{{ $chartId }}" data-type="{{ $type }}" role="img" aria-label="{{ $title }} chart">
            {{ $title }} chart
        </canvas>
        <p id="chart-unavailable-{{ $chartId }}" class="chart-unavailable" role="status" hidden>
            The interactive chart could not load. Try reloading the page.
        </p>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const canvas = document.getElementById('chart-{{ $chartId }}');
        const fallback = document.getElementById('chart-unavailable-{{ $chartId }}');
        const data = @js($data);

        if (!canvas) {
            return;
        }

        if (typeof Chart === 'undefined') {
            if (fallback) {
                fallback.hidden = false;
            }
            return;
        }

        new Chart(canvas, {
            type: canvas.getAttribute('data-type'),
            data: data,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            usePointStyle: true,
                            padding: 15,
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(18, 59, 53, 0.08)',
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                        }
                    }
                }
            }
        });
    });
</script>
