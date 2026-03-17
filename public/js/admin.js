// Функции для администратора

// Загрузка дашборда администратора
async function loadAdminDashboard() {
    await Promise.all([
        loadSystemStats(),
        loadRecentActions(),
        loadSystemOverview()
    ]);
}

// Загрузка статистики системы
async function loadSystemStats() {
    try {
        const [usersRes, appsRes, brigadesRes] = await Promise.all([
            fetch('/admin/users/list'),
            fetch('/dispatcher/applications'),
            fetch('/dispatcher/brigades/status')
        ]);

        const users = await usersRes.json();
        const applications = await appsRes.json();
        const brigades = await brigadesRes.json();

        const totalUsers = users.length;
        const totalApplications = applications.length;
        const totalBrigades = brigades.length;
        const activeApplications = applications.filter(app => app.status !== 'completed').length;

        const statsHTML = `
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <div class="stat-box" style="background: #e3f2fd;">
                    <div class="stat-value">${totalUsers}</div>
                    <div>Пользователей</div>
                </div>
                <div class="stat-box" style="background: #e8f5e8;">
                    <div class="stat-value">${totalApplications}</div>
                    <div>Заявок</div>
                </div>
                <div class="stat-box" style="background: #fff3e0;">
                    <div class="stat-value">${totalBrigades}</div>
                    <div>Бригад</div>
                </div>
                <div class="stat-box" style="background: #ffebee;">
                    <div class="stat-value">${activeApplications}</div>
                    <div>Активных заявок</div>
                </div>
            </div>
        `;

        document.getElementById('system-stats').innerHTML = statsHTML;
    } catch (error) {
        console.error('Ошибка загрузки статистики:', error);
    }
}

// Загрузка последних действий
async function loadRecentActions() {
    try {
        const response = await fetch('/dispatcher/applications');
        const applications = await response.json();

        const recentApps = applications
            .sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
            .slice(0, 5);

        let actionsHTML = '';

        if (recentApps.length === 0) {
            actionsHTML = '<p>Нет последних действий</p>';
        } else {
            recentApps.forEach(app => {
                actionsHTML += `
                    <div class="action-item">
                        <div><strong>Заявка №${app.id}</strong> - ${app.type}</div>
                        <div class="action-time">${formatDate(app.created_at)}</div>
                        <div class="action-status">Статус: ${getStatusText(app.status)}</div>
                    </div>
                `;
            });
        }

        document.getElementById('recent-actions').innerHTML = actionsHTML;
    } catch (error) {
        console.error('Ошибка загрузки действий:', error);
    }
}

// Загрузка обзора системы
async function loadSystemOverview() {
    try {
        const [usersRes, appsRes, brigadesRes] = await Promise.all([
            fetch('/admin/users/list'),
            fetch('/dispatcher/applications'),
            fetch('/dispatcher/brigades/status')
        ]);

        const users = await usersRes.json();
        const applications = await appsRes.json();
        const brigades = await brigadesRes.json();

        // Пользователи по ролям
        const adminUsers = users.filter(u => u.role === 'admin').length;
        const dispatcherUsers = users.filter(u => u.role === 'dispatcher').length;
        const regularUsers = users.filter(u => u.role === 'user').length;

        document.getElementById('users-overview').innerHTML = `
            <p>Администраторы: ${adminUsers}</p>
            <p>Диспетчеры: ${dispatcherUsers}</p>
            <p>Пользователи: ${regularUsers}</p>
            <p>Всего: ${users.length}</p>
        `;

        // Заявки по статусам
        const newApps = applications.filter(app => app.status === 'new').length;
        const inProgressApps = applications.filter(app => app.status === 'in_progress').length;
        const completedApps = applications.filter(app => app.status === 'completed').length;

        document.getElementById('applications-overview').innerHTML = `
            <p>Новые: ${newApps}</p>
            <p>В работе: ${inProgressApps}</p>
            <p>Выполненные: ${completedApps}</p>
            <p>Всего: ${applications.length}</p>
        `;

        // Бригады по статусам
        const freeBrigades = brigades.filter(b => b.status === 'free').length;
        const busyBrigades = brigades.filter(b => b.status === 'busy').length;

        document.getElementById('brigades-overview').innerHTML = `
            <p>Свободные: ${freeBrigades}</p>
            <p>Занятые: ${busyBrigades}</p>
            <p>Всего: ${brigades.length}</p>
        `;
    } catch (error) {
        console.error('Ошибка загрузки обзора:', error);
    }
}

// Генерация системного отчета
async function generateSystemReport() {
    try {
        const [users, applications, brigades] = await Promise.all([
            fetch('/admin/users/list').then(r => r.json()),
            fetch('/dispatcher/applications').then(r => r.json()),
            fetch('/dispatcher/brigades/status').then(r => r.json())
        ]);

        const report = {
            generatedAt: new Date().toISOString(),
            summary: {
                totalUsers: users.length,
                totalApplications: applications.length,
                totalBrigades: brigades.length
            },
            usersByRole: {
                admin: users.filter(u => u.role === 'admin').length,
                dispatcher: users.filter(u => u.role === 'dispatcher').length,
                user: users.filter(u => u.role === 'user').length
            },
            applicationsByStatus: {
                new: applications.filter(app => app.status === 'new').length,
                inProgress: applications.filter(app => app.status === 'in_progress').length,
                completed: applications.filter(app => app.status === 'completed').length
            },
            recentApplications: applications
                .sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
                .slice(0, 10)
                .map(app => ({
                    id: app.id,
                    type: app.type,
                    status: app.status,
                    createdAt: app.created_at
                }))
        };

        // Создаем и скачиваем файл
        const blob = new Blob([JSON.stringify(report, null, 2)], { type: 'application/json' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `system-report-${new Date().toISOString().slice(0,10)}.json`;
        a.click();

        showNotification('Отчет сгенерирован и скачан');
    } catch (error) {
        console.error('Ошибка генерации отчета:', error);
        showNotification('Ошибка генерации отчета', 'error');
    }
}
