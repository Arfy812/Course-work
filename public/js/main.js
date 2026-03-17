// Основные функции для работы с заявками

let currentStatusModal = null;

// Просмотр деталей заявки
// Просмотр деталей заявки
async function viewApplicationDetails(appId) {
    try {
        console.log('Загрузка заявки ID:', appId);

        const response = await fetch(`/api/applications/${appId}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        console.log('Статус ответа:', response.status);

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const result = await response.json();
        console.log('Полученные данные:', result);

        if (!result.success) {
            throw new Error(result.message || 'Ошибка загрузки заявки');
        }

        const application = result.data;

        // Заполняем модальное окно
        document.getElementById('detail-application-id').textContent = application.id;
        document.getElementById('detail-type').textContent = application.type;
        document.getElementById('detail-priority').textContent = getPriorityText(application.priority);
        document.getElementById('detail-status').textContent = getStatusText(application.status);
        document.getElementById('detail-created').textContent = formatDate(application.created_at);
        document.getElementById('detail-fio').textContent = application.contact_fio;
        document.getElementById('detail-phone').textContent = application.contact_phone;
        document.getElementById('detail-email').textContent = application.contact_email || 'Не указан';
        document.getElementById('detail-address').textContent = application.address;
        document.getElementById('detail-description').textContent = application.description || 'Описание отсутствует';

        // Информация о бригаде
        if (application.assigned_brigade) {
            document.getElementById('detail-brigade').textContent = application.assigned_brigade.name;
            document.getElementById('detail-brigade-contacts').textContent = `Контакты: ${application.assigned_brigade.contacts}`;
        } else {
            document.getElementById('detail-brigade').textContent = 'Не назначена';
            document.getElementById('detail-brigade-contacts').textContent = '';
        }

        // Фотографии
        const photosContainer = document.getElementById('detail-photos');
        photosContainer.innerHTML = '';
        if (application.photos && application.photos.length > 0) {
            application.photos.forEach((photo, index) => {
                const photoItem = document.createElement('div');
                photoItem.className = 'photo-item';
                photoItem.innerHTML = `<img src="/storage/${photo}" alt="Фото ${index + 1}" onclick="openPhoto('/storage/${photo}')">`;
                photosContainer.appendChild(photoItem);
            });
        } else {
            photosContainer.innerHTML = '<p>Фотографии не прикреплены</p>';
        }

        // Инициализация карты
        setTimeout(() => {
            initApplicationMap(application.latitude, application.longitude);
        }, 100);

        // Загружаем чат
        if (typeof loadApplicationChat === 'function') {
            loadApplicationChat(application.id);
        }

        // Обновляем прогресс
        updateProgressBar(application.status);

        // Заполняем временную шкалу
        updateTimeline(application.status_history);

        // Показываем модальное окно
        document.getElementById('application-detail-modal').style.display = 'block';

    } catch (error) {
        console.error('Ошибка загрузки заявки:', error);
        showNotification('Ошибка загрузки заявки: ' + error.message, 'error');
    }
}

// Обновление прогресс-бара
function updateProgressBar(status) {
    let progress = 0;
    const steps = [1, 2, 3, 4];

    switch(status) {
        case 'new': progress = 25; break;
        case 'assigned': progress = 50; break;
        case 'in_progress': progress = 75; break;
        case 'completed': progress = 100; break;
    }

    const progressBar = document.getElementById('application-progress-bar');
    if (progressBar) {
        progressBar.style.width = progress + '%';
        progressBar.textContent = progress + '%';
    }

    steps.forEach(step => {
        const circle = document.getElementById(`step-${step}-circle`);
        if (circle) {
            if (step * 25 <= progress) {
                circle.classList.add('completed');
            } else {
                circle.classList.remove('completed');
            }
        }
    });
}

// Обновление временной шкалы
function updateTimeline(timeline) {
    const container = document.getElementById('detail-timeline');
    if (!container) return;

    container.innerHTML = '';

    if (!timeline || timeline.length === 0) {
        container.innerHTML = '<p>История статусов отсутствует</p>';
        return;
    }

    timeline.forEach(event => {
        const item = document.createElement('div');
        item.className = 'timeline-item';

        item.innerHTML = `
            <div class="timeline-date">${formatDate(event.timestamp)}</div>
            <div class="timeline-content">
                <strong>${getStatusText(event.status)}</strong>
                ${event.brigade_id ? `<br><small>Бригада №${event.brigade_id}</small>` : ''}
                ${event.comment ? `<br><small>${event.comment}</small>` : ''}
            </div>
        `;

        container.appendChild(item);
    });
}

// Обновление статуса заявки
function updateApplicationStatus(applicationId) {
    const modal = document.createElement('div');
    modal.className = 'modal';
    modal.style.display = 'flex';

    modal.innerHTML = `
        <div class="modal-content" style="max-width: 400px;">
            <span class="close" onclick="this.closest('.modal').remove()">&times;</span>
            <h3>Обновление статуса заявки №${applicationId}</h3>
            <div class="form-group">
                <label>Новый статус:</label>
                <select id="status-select" class="form-control">
                    <option value="new">Новая</option>
                    <option value="assigned">Назначена</option>
                    <option value="in_progress">В работе</option>
                    <option value="completed">Выполнена</option>
                </select>
            </div>
            <div class="form-group" id="completion-notes" style="display: none;">
                <label>Примечания:</label>
                <textarea id="completion-comment" class="form-control" rows="3"></textarea>
            </div>
            <div class="form-navigation">
                <button class="btn" onclick="this.closest('.modal').remove()">Отмена</button>
                <button class="btn btn-primary" onclick="saveApplicationStatus(${applicationId})">Сохранить</button>
            </div>
        </div>
    `;

    document.body.appendChild(modal);

    document.getElementById('status-select').addEventListener('change', function() {
        document.getElementById('completion-notes').style.display =
            this.value === 'completed' ? 'block' : 'none';
    });
}

// Сохранение статуса заявки
async function saveApplicationStatus(applicationId) {
    const status = document.getElementById('status-select').value;
    const comment = document.getElementById('completion-comment')?.value;

    try {
        const response = await fetch(`/applications/${applicationId}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            },
            body: JSON.stringify({ status, comment })
        });

        const data = await response.json();

        if (response.ok) {
            showNotification('Статус успешно обновлен');
            document.querySelector('.modal').remove();
            document.getElementById('application-detail-modal').style.display = 'none';

            // Обновляем страницу
            if (typeof loadUserApplications === 'function') {
                loadUserApplications();
            }
            if (typeof loadDispatcherData === 'function') {
                loadDispatcherData();
            }
        } else {
            showNotification(data.message || 'Ошибка обновления', 'error');
        }
    } catch (error) {
        console.error('Ошибка:', error);
        showNotification('Ошибка соединения', 'error');
    }
}

// Закрытие модального окна заявки
function closeApplicationDetail() {
    document.getElementById('application-detail-modal').style.display = 'none';
}

// Закрытие модальных окон при клике вне их
window.addEventListener('click', function(event) {
    const modal = document.getElementById('application-detail-modal');
    if (event.target === modal) {
        closeApplicationDetail();
    }
});
