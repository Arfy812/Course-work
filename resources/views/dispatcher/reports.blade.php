@extends('layouts.dispatcher')

@section('title', 'Отчеты и аналитика')

@section('content')
<div class="container" style="padding: 40px 0;">
    <h1>Отчеты и аналитика</h1>

    <!-- Фильтры -->
    <div class="card" style="margin-bottom: 20px;">
        <div style="display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end;">
            <div style="flex: 1;">
                <label for="period-select">Период</label>
                <select id="period-select" class="form-control" onchange="loadStats()">
                    <option value="day">За день</option>
                    <option value="week" selected>За неделю</option>
                    <option value="month">За месяц</option>
                    <option value="year">За год</option>
                </select>
            </div>
            <div style="flex: 1;">
                <label for="date-from">С</label>
                <input type="date" id="date-from" class="form-control">
            </div>
            <div style="flex: 1;">
                <label for="date-to">По</label>
                <input type="date" id="date-to" class="form-control">
            </div>
            <div>
                <button class="btn btn--primary" onclick="applyCustomDates()">Применить</button>
                <button class="btn btn--outline" onclick="resetDates()">Сбросить</button>
            </div>
        </div>
    </div>

    <!-- Статистика -->
    <div class="dashboard-stats" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px;">
        <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 20px; border-radius: 10px; color: white;">
            <div style="font-size: 14px; opacity: 0.9;">Всего заявок</div>
            <div style="font-size: 36px; font-weight: bold;" id="stat-total">0</div>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); padding: 20px; border-radius: 10px; color: white;">
            <div style="font-size: 14px; opacity: 0.9;">Завершено</div>
            <div style="font-size: 36px; font-weight: bold;" id="stat-completed">0</div>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #ff0844 0%, #ffb199 100%); padding: 20px; border-radius: 10px; color: white;">
            <div style="font-size: 14px; opacity: 0.9;">В работе</div>
            <div style="font-size: 36px; font-weight: bold;" id="stat-progress">0</div>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); padding: 20px; border-radius: 10px; color: white;">
            <div style="font-size: 14px; opacity: 0.9;">Ср. время выполнения</div>
            <div style="font-size: 36px; font-weight: bold;" id="stat-avg-time">0</div>
            <div style="font-size: 12px;">часов</div>
        </div>
    </div>

    <!-- Графики и диаграммы -->
    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 30px;">
        <!-- Статусы заявок -->
        <div class="card">
            <h3>Статусы заявок</h3>
            <div id="status-chart" style="height: 300px; display: flex; align-items: center; justify-content: center;">
                <canvas id="statusCanvas" width="400" height="300"></canvas>
            </div>
        </div>

        <!-- Приоритеты заявок -->
        <div class="card">
            <h3>Приоритеты заявок</h3>
            <div id="priority-chart" style="height: 300px; display: flex; align-items: center; justify-content: center;">
                <canvas id="priorityCanvas" width="400" height="300"></canvas>
            </div>
        </div>
    </div>

    <!-- Динамика по дням -->
    <div class="card" style="margin-bottom: 30px;">
        <h3>Динамика заявок по дням</h3>
        <div id="daily-chart" style="height: 400px;">
            <canvas id="dailyCanvas" width="800" height="400"></canvas>
        </div>
    </div>

    <!-- Детальный отчет -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="margin: 0;">Детальный отчет</h3>
            <div>
                <button class="btn btn--outline" onclick="exportReport('json')">📥 JSON</button>
                <button class="btn btn--outline" onclick="exportReport('csv')">📥 CSV</button>
            </div>
        </div>

        <div id="report-table">
            <div style="text-align: center; padding: 40px;">
                <div class="loading-spinner" style="display: inline-block; width: 40px; height: 40px; border: 3px solid #f3f3f3; border-top: 3px solid var(--primary-color); border-radius: 50%; animation: spin 1s linear infinite;"></div>
                <p style="margin-top: 10px; color: #666;">Загрузка данных...</p>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    canvas {
        max-width: 100%;
        height: auto !important;
    }
</style>

<!-- Подключаем Chart.js для графиков -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@endsection

@push('scripts')
<script>
    const csrfToken = '{{ csrf_token() }}';
    let statusChart = null;
    let priorityChart = null;
    let dailyChart = null;

    document.addEventListener('DOMContentLoaded', function() {
        loadStats();
    });

    // Загрузка статистики
    async function loadStats() {
        try {
            const period = document.getElementById('period-select').value;
            const response = await fetch(`{{ route("dispatcher.reports.stats") }}?period=${period}`);
            const stats = await response.json();

            // Обновляем цифры
            document.getElementById('stat-total').textContent = stats.total;
            document.getElementById('stat-completed').textContent = stats.by_status.completed;
            document.getElementById('stat-progress').textContent = stats.by_status.in_progress;
            document.getElementById('stat-avg-time').textContent = stats.average_completion_time;

            // Обновляем графики
            updateCharts(stats);

            // Загружаем детальный отчет
            loadDetailedReport();
        } catch (error) {
            console.error('Ошибка загрузки статистики:', error);
        }
    }

    // Применить пользовательские даты
    function applyCustomDates() {
        const from = document.getElementById('date-from').value;
        const to = document.getElementById('date-to').value;

        if (!from || !to) {
            alert('Выберите обе даты');
            return;
        }

        loadCustomStats(from, to);
    }

    // Сброс дат
    function resetDates() {
        document.getElementById('date-from').value = '';
        document.getElementById('date-to').value = '';
        document.getElementById('period-select').value = 'week';
        loadStats();
    }

    // Загрузка статистики за пользовательский период
    async function loadCustomStats(from, to) {
        try {
            const response = await fetch(`{{ route("dispatcher.reports.stats") }}?from=${from}&to=${to}`);
            const stats = await response.json();

            document.getElementById('stat-total').textContent = stats.total;
            document.getElementById('stat-completed').textContent = stats.by_status.completed;
            document.getElementById('stat-progress').textContent = stats.by_status.in_progress;
            document.getElementById('stat-avg-time').textContent = stats.average_completion_time;

            updateCharts(stats);
            loadDetailedReport(from, to);
        } catch (error) {
            console.error('Ошибка загрузки статистики:', error);
        }
    }

    // Обновление графиков
    function updateCharts(stats) {
        // Статусы
        const statusCtx = document.getElementById('statusCanvas').getContext('2d');
        if (statusChart) statusChart.destroy();

        statusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Новые', 'Назначенные', 'В работе', 'Завершенные'],
                datasets: [{
                    data: [
                        stats.by_status.new,
                        stats.by_status.assigned,
                        stats.by_status.in_progress,
                        stats.by_status.completed
                    ],
                    backgroundColor: [
                        '#1976d2',
                        '#f57c00',
                        '#856404',
                        '#155724'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Приоритеты
        const priorityCtx = document.getElementById('priorityCanvas').getContext('2d');
        if (priorityChart) priorityChart.destroy();

        priorityChart = new Chart(priorityCtx, {
            type: 'pie',
            data: {
                labels: ['Низкий', 'Средний', 'Высокий'],
                datasets: [{
                    data: [
                        stats.by_priority.low,
                        stats.by_priority.medium,
                        stats.by_priority.high
                    ],
                    backgroundColor: [
                        '#28a745',
                        '#ffc107',
                        '#dc3545'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Динамика по дням
        if (stats.by_day && stats.by_day.length > 0) {
            const dailyCtx = document.getElementById('dailyCanvas').getContext('2d');
            if (dailyChart) dailyChart.destroy();

            const dates = stats.by_day.map(d => d.date);
            const totals = stats.by_day.map(d => d.total);

            dailyChart = new Chart(dailyCtx, {
                type: 'line',
                data: {
                    labels: dates,
                    datasets: [{
                        label: 'Количество заявок',
                        data: totals,
                        borderColor: '#1976d2',
                        backgroundColor: 'rgba(25, 118, 210, 0.1)',
                        tension: 0.1,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        }
    }

    // Загрузка детального отчета
    async function loadDetailedReport(from = null, to = null) {
        try {
            let url = '{{ route("dispatcher.reports.generate") }}';
            if (from && to) {
                url += `?from=${from}&to=${to}`;
            }

            const response = await fetch(url);
            const result = await response.json();

            if (result.success) {
                displayReportTable(result.data);
            }
        } catch (error) {
            console.error('Ошибка загрузки отчета:', error);
        }
    }

    // Отображение таблицы отчета
    function displayReportTable(data) {
        const container = document.getElementById('report-table');

        if (!data || data.length === 0) {
            container.innerHTML = '<p style="text-align: center; padding: 40px; color: #999;">Нет данных за выбранный период</p>';
            return;
        }

        let html = `
            <div class="table-responsive">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8f9fa;">
        `;

        // Заголовки
        Object.keys(data[0]).forEach(key => {
            html += `<th style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6;">${key}</th>`;
        });

        html += `</tr></thead><tbody>`;

        // Данные
        data.forEach(row => {
            html += '<tr style="border-bottom: 1px solid #dee2e6;">';
            Object.values(row).forEach(value => {
                html += `<td style="padding: 12px;">${value}</td>`;
            });
            html += '</tr>';
        });

        html += '</tbody></table></div>';
        container.innerHTML = html;
    }

    // Экспорт отчета
    async function exportReport(format) {
        const from = document.getElementById('date-from').value;
        const to = document.getElementById('date-to').value;

        let url = `{{ route("dispatcher.reports.generate") }}?format=${format}`;
        if (from && to) {
            url += `&from=${from}&to=${to}`;
        }

        window.location.href = url;
    }
</script>
@endpush
