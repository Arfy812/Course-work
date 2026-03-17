// Функции для диспетчера

// Загрузка данных для диспетчера
async function loadDispatcherData() {
    await Promise.all([
        loadIncomingApplications(),
        loadCriticalApplications(),
        loadBrigadeStatuses(),
        loadAllApplications(),
        loadStats()
    ]);
}

// Загрузка статистики
async function loadStats() {
    try {
        const [appsResponse, brigadesResponse] = await Promise.all([
            fetch('/dispatcher/applications'),
            fetch('/dispatcher/brigades/status')
        ]);

        const applications = await appsResponse.json();
        const brigades = await brigadesResponse.json();

        document.getElementById('stat-new').textContent = applications.filter(app => app.status === 'new').length;
        document.getElementById('stat-critical').textContent = applications.filter(app => app.priority === 'high' && app.status !== 'completed').length;
        document.getElementById('stat-in-progress').textContent = applications.filter(app => app.status === 'in_progress').length;
        document.getElementById('stat-free-brigades').textContent = brigades.filter(b => b.status === 'free').length;
    } catch (error) {
        console.error('Ошибка загрузки статистики:', error);
    }
}

// Загрузка входящих заявок
async function loadIncomingApplications() {
    try {
        const response = await fetch('/dispatcher/applications');
        const applications = await response.json();

        const incomingApps = applications.filter(app => app.status === 'new');
        const container = document.getElementById('incoming-applications');

        if (incomingApps.length === 0) {
            container.innerHTML = '<p style="text-align: center; color: #666;">Нет новых заявок</p>';
            return;
        }

        let html = '';
        incomingApps.slice(0, 5).forEach(app => {
            html += `
                <div class="application-card priority-${app.priority}">
                    <div style="display: flex; justify-content: space-between;">
                        <strong>Заявка №${app.id}</strong>
                        <span class="priority-badge priority-${app.priority}">
                            ${getPriorityText(app.priority)}
                        </span>
                    </div>
                    <div>${app.type}</div>
                    <div style="font-size: 14px; color: #666;">${app.address}</div>
                    <div class="application-meta">
                        <span>👤 ${app.contact_fio}</span>
                        <span>📅 ${formatDate(app.created_at)}</span>
                    </div>
                    <button class="btn btn-small" onclick="assignBrigade(${app.id})" style="margin-top: 10px; width: 100%;">
                        Назначить бригаду
                    </button>
                </div>
            `;
        });

        container.innerHTML = html;
    } catch (error) {
        console.error('Ошибка:', error);
        document.getElementById('incoming-applications').innerHTML = '<p style="color: red;">Ошибка загрузки</p>';
    }
}

// Загрузка критических заявок
async function loadCriticalApplications() {
    try {
        const response = await fetch('/dispatcher/applications/critical');
        const applications = await response.json();

        const container = document.getElementById('critical-applications');

        if (applications.length === 0) {
            container.innerHTML = '<p style="text-align: center; color: #666;">Нет критических заявок</p>';
            return;
        }

        let html = '';
        applications.slice(0, 5).forEach(app => {
            const timeDiff = Math.floor((new Date() - new Date(app.created_at)) / (1000 * 60));

            html += `
                <div class="application-card priority-high" style="border-left-color: #dc3545; background-color: #fff5f5;">
                    <div style="display: flex; justify-content: space-between;">
                        <strong>Заявка №${app.id}</strong>
                        <span class="badge badge-danger">КРИТИЧЕСКАЯ</span>
                    </div>
                    <div>${app.type}</div>
                    <div style="font-size: 14px; color: #666;">${app.address}</div>
                    <div class="application-meta">
                        <span>⏱ ${timeDiff} мин назад</span>
                        <span>📞 ${app.contact_phone}</span>
                    </div>
                    <button class="btn btn-danger btn-small" onclick="assignBrigade(${app.id})" style="margin-top: 10px; width: 100%;">
                        СРОЧНО НАЗНАЧИТЬ
                    </button>
                </div>
            `;
        });

        container.innerHTML = html;
    } catch (error) {
        console.error('Ошибка:', error);
        document.getElementById('critical-applications').innerHTML = '<p style="color: red;">Ошибка загрузки</p>';
    }
}

// Загрузка статусов бригад
async function loadBrigadeStatuses() {
    try {
        const response = await fetch('/dispatcher/brigades/status');
        const brigades = await response.json();

        const container = document.getElementById('brigade-statuses');

        if (brigades.length === 0) {
            container.innerHTML = '<p style="text-align: center; color: #666;">Нет созданных бригад</p>';
            return;
        }

        let html = '';
        brigades.forEach(brigade => {
            let statusText = {
                'free': 'Свободна',
                'busy': 'Занята',
                'on_way': 'В пути',
                'on_site': 'На объекте'
            }[brigade.status] || brigade.status;

            html += `
                <div class="brigade-status">
                    <div class="status-indicator status-${brigade.status}"></div>
                    <div style="flex: 1;">
                        <strong>${brigade.name}</strong>
                        <div style="font-size: 12px; color: #666;">${brigade.specialization}</div>
                    </div>
                    <div style="text-align: right;">
                        <span class="status-badge status-${brigade.status}">${statusText}</span>
                    </div>
                </div>
            `;
        });

        container.innerHTML = html;
    } catch (error) {
        console.error('Ошибка:', error);
        document.getElementById('brigade-statuses').innerHTML = '<p style="color: red;">Ошибка загрузки</p>';
    }
}

// Загрузка всех заявок
async function loadAllApplications() {
    try {
        const response = await fetch('/dispatcher/applications');
        const applications = await response.json();

        const activeApps = applications.filter(app => app.status !== 'completed');
        const container = document.getElementById('all-applications');

        if (activeApps.length === 0) {
            container.innerHTML = '<p style="text-align: center; color: #666;">Нет активных заявок</p>';
            return;
        }

        let html = `
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>№</th>
                            <th>Тип</th>
                            <th>Адрес</th>
                            <th>Приоритет</th>
                            <th>Статус</th>
                            <th>Дата</th>
                            <th>Бригада</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        activeApps.forEach(app => {
            html += `
                <tr>
                    <td>${app.id}</td>
                    <td>${app.type}</td>
                    <td>${app.address.substring(0, 30)}...</td>
                    <td class="${getPriorityClass(app.priority)}">${getPriorityText(app.priority)}</td>
                    <td><span class="status-badge ${getStatusClass(app.status)}">${getStatusText(app.status)}</span></td>
                    <td>${formatDateShort(app.created_at)}</td>
                    <td>${app.assigned_brigade_id ? `Бригада №${app.assigned_brigade_id}` : 'Не назначена'}</td>
                    <td>
                        <button class="btn btn-small" onclick="viewApplicationDetails(${app.id})">👁️</button>
                        ${app.status === 'new' ?
                            `<button class="btn btn-small btn-primary" onclick="assignBrigade(${app.id})">Назначить</button>` :
                            ''}
                    </td>
                </tr>
            `;
        });

        html += '</tbody></table></div>';
        container.innerHTML = html;
    } catch (error) {
        console.error('Ошибка:', error);
        document.getElementById('all-applications').innerHTML = '<p style="color: red;">Ошибка загрузки</p>';
    }
}

// Назначение бригады
async function assignBrigade(applicationId) {
    try {
        const response = await fetch('/api/brigades/free');
        const brigades = await response.json();

        if (brigades.length === 0) {
            showNotification('Нет свободных бригад в данный момент', 'error');
            return;
        }

        // Создаем модальное окно для выбора бригады
        const modal = document.createElement('div');
        modal.className = 'modal';
        modal.style.display = 'flex';

        let brigadeOptions = brigades.map(b =>
            `<option value="${b.id}">${b.name} (${b.specialization})</option>`
        ).join('');

        modal.innerHTML = `
            <div class="modal-content" style="max-width: 400px;">
                <span class="close" onclick="this.closest('.modal').remove()">&times;</span>
                <h3>Назначение бригады на заявку №${applicationId}</h3>
                <div class="form-group">
                    <label>Выберите бригаду:</label>
                    <select id="brigade-select" class="form-control">
                        ${brigadeOptions}
                    </select>
                </div>
                <div class="form-navigation">
                    <button class="btn" onclick="this.closest('.modal').remove()">Отмена</button>
                    <button class="btn btn-primary" onclick="confirmAssignBrigade(${applicationId})">Назначить</button>
                </div>
            </div>
        `;

        document.body.appendChild(modal);
    } catch (error) {
        console.error('Ошибка загрузки бригад:', error);
        showNotification('Ошибка загрузки бригад', 'error');
    }
}

// Подтверждение назначения бригады
async function confirmAssignBrigade(applicationId) {
    const brigadeId = document.getElementById('brigade-select').value;

    try {
        const response = await fetch(`/dispatcher/applications/${applicationId}/assign`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            },
            body: JSON.stringify({ brigade_id: brigadeId })
        });

        const data = await response.json();

        if (response.ok) {
            showNotification('Бригада успешно назначена');
            document.querySelector('.modal').remove();
            loadDispatcherData();
        } else {
            showNotification(data.message || 'Ошибка назначения', 'error');
        }
    } catch (error) {
        console.error('Ошибка:', error);
        showNotification('Ошибка соединения', 'error');
    }
}
