@extends('layouts.dispatcher')

@section('title', 'Управление бригадами')

@section('content')
<div class="container" style="padding: 40px 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1>Управление бригадами</h1>
        <button class="btn btn--primary" onclick="showBrigadeForm()">+ Добавить бригаду</button>
    </div>

    <!-- Фильтры -->
    <div class="card" style="margin-bottom: 20px;">
        <div style="display: flex; gap: 15px; flex-wrap: wrap;">
            <div style="flex: 1;">
                <input type="text" id="search-input" class="form-control" placeholder="Поиск по названию, специализации..." onkeyup="filterBrigades()">
            </div>
            <div style="width: 200px;">
                <select id="status-filter" class="form-control" onchange="filterBrigades()">
                    <option value="">Все статусы</option>
                    <option value="free">Свободны</option>
                    <option value="busy">Заняты</option>
                    <option value="on_way">В пути</option>
                    <option value="on_site">На объекте</option>
                </select>
            </div>
            <div style="width: 200px;">
                <select id="specialization-filter" class="form-control" onchange="filterBrigades()">
                    <option value="">Все специализации</option>
                    <option value="Водопровод">Водопровод</option>
                    <option value="Канализация">Канализация</option>
                    <option value="Электрика">Электрика</option>
                    <option value="Общие работы">Общие работы</option>
                    <option value="Экстренные работы">Экстренные работы</option>
                </select>
            </div>
            <button class="btn btn--outline" onclick="resetFilters()">Сбросить</button>
        </div>
    </div>

    <!-- Список бригад -->
    <div id="brigade-list">
        <div style="text-align: center; padding: 40px;">
            <div class="loading-spinner" style="display: inline-block; width: 40px; height: 40px; border: 3px solid #f3f3f3; border-top: 3px solid var(--primary-color); border-radius: 50%; animation: spin 1s linear infinite;"></div>
            <p style="margin-top: 10px; color: #666;">Загрузка бригад...</p>
        </div>
    </div>
</div>

<!-- Модальное окно для бригад -->
<div id="brigade-modal" class="modal">
    <div class="modal-content" style="max-width: 600px;">
        <span class="close" onclick="closeBrigadeModal()">&times;</span>
        <h2 id="brigade-modal-title">Добавление бригады</h2>

        <form id="brigade-form" onsubmit="event.preventDefault(); saveBrigade();">
            @csrf
            <input type="hidden" id="brigade-id">

            <div class="form-group">
                <label for="brigade-name">Название бригады *</label>
                <input type="text" id="brigade-name" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="brigade-specialization">Специализация *</label>
                <select id="brigade-specialization" class="form-control" required>
                    <option value="">Выберите специализацию</option>
                    <option value="Водопровод">Водопровод</option>
                    <option value="Канализация">Канализация</option>
                    <option value="Электрика">Электрика</option>
                    <option value="Общие работы">Общие работы</option>
                    <option value="Экстренные работы">Экстренные работы</option>
                </select>
            </div>

            <div class="form-group">
                <label for="brigade-qualification">Квалификация *</label>
                <select id="brigade-qualification" class="form-control" required>
                    <option value="">Выберите квалификацию</option>
                    <option value="Высшая">Высшая</option>
                    <option value="Средняя">Средняя</option>
                    <option value="Базовая">Базовая</option>
                </select>
            </div>

            <div class="form-group">
                <label for="brigade-status">Статус *</label>
                <select id="brigade-status" class="form-control" required>
                    <option value="free">Свободна</option>
                    <option value="busy">Занята</option>
                    <option value="on_way">В пути</option>
                    <option value="on_site">На объекте</option>
                </select>
            </div>

            <div class="form-group">
                <label for="brigade-contacts">Контакты *</label>
                <input type="text" id="brigade-contacts" class="form-control" placeholder="Телефон, email" required>
            </div>

            <div class="form-group">
                <label for="brigade-location">Местоположение</label>
                <input type="text" id="brigade-location" class="form-control" placeholder="Текущее местоположение">
            </div>

            <div class="form-group">
                <label>Состав бригады *</label>
                <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                    <input type="text" id="member-input" class="form-control" placeholder="ФИО члена бригады" style="flex: 1;">
                    <button type="button" class="btn btn--outline" onclick="addMember()">Добавить</button>
                </div>
                <div id="members-list" class="members-list" style="display: flex; flex-wrap: wrap; gap: 8px;"></div>
            </div>

            <div class="form-navigation" style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" class="btn btn--outline" onclick="closeBrigadeModal()">Отмена</button>
                <button type="submit" class="btn btn--primary">Сохранить</button>
            </div>
        </form>
    </div>
</div>

<!-- Модальное окно просмотра бригады -->
<div id="view-brigade-modal" class="modal">
    <div class="modal-content" style="max-width: 500px;">
        <span class="close" onclick="closeViewBrigadeModal()">&times;</span>
        <h2>Информация о бригаде</h2>

        <div id="brigade-details" style="margin: 20px 0;">
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 10px; margin-bottom: 10px;">
                <strong>Название:</strong> <span id="view-brigade-name"></span>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 10px; margin-bottom: 10px;">
                <strong>Специализация:</strong> <span id="view-brigade-specialization"></span>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 10px; margin-bottom: 10px;">
                <strong>Квалификация:</strong> <span id="view-brigade-qualification"></span>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 10px; margin-bottom: 10px;">
                <strong>Статус:</strong> <span id="view-brigade-status"></span>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 10px; margin-bottom: 10px;">
                <strong>Контакты:</strong> <span id="view-brigade-contacts"></span>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 10px; margin-bottom: 10px;">
                <strong>Местоположение:</strong> <span id="view-brigade-location"></span>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 10px; margin-bottom: 10px;">
                <strong>Состав:</strong> <span id="view-brigade-members"></span>
            </div>
        </div>

        <div class="form-navigation" style="display: flex; gap: 10px; justify-content: flex-end;">
            <button class="btn btn--outline" onclick="editBrigadeFromView()">Редактировать</button>
            <button class="btn btn--outline" onclick="closeViewBrigadeModal()">Закрыть</button>
        </div>
    </div>
</div>

<style>
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .member-tag {
        background: #e3f2fd;
        padding: 5px 10px;
        border-radius: 15px;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .member-tag .remove {
        cursor: pointer;
        color: #666;
        font-weight: bold;
    }

    .member-tag .remove:hover {
        color: #dc3545;
    }

    .brigade-card {
        background: white;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 15px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        border-left: 4px solid #ddd;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .brigade-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.15);
    }

    .brigade-card.status-free { border-left-color: #28a745; }
    .brigade-card.status-busy { border-left-color: #dc3545; }
    .brigade-card.status-on_way { border-left-color: #ffc107; }
    .brigade-card.status-on_site { border-left-color: #17a2b8; }
</style>
@endsection

@push('scripts')
<script>
    const csrfToken = '{{ csrf_token() }}';
    let currentEditingBrigadeId = null;

    document.addEventListener('DOMContentLoaded', function() {
        loadBrigades();
    });

    // Загрузка бригад
    async function loadBrigades() {
        try {
            const response = await fetch('{{ route("dispatcher.brigades.list") }}');
            const result = await response.json();

            if (result.success) {
                displayBrigades(result.data);
            } else {
                showError('Ошибка загрузки бригад');
            }
        } catch (error) {
            console.error('Ошибка:', error);
            showError('Ошибка загрузки данных');
        }
    }

    // Отображение бригад
    function displayBrigades(brigades) {
        const container = document.getElementById('brigade-list');

        if (!brigades || brigades.length === 0) {
            container.innerHTML = `
                <div style="text-align: center; padding: 40px;">
                    <div style="font-size: 48px; margin-bottom: 20px;">🚑</div>
                    <h3>Нет созданных бригад</h3>
                    <p>Нажмите кнопку "Добавить бригаду" чтобы создать первую бригаду</p>
                </div>
            `;
            return;
        }

        let html = '';
        brigades.forEach(brigade => {
            const statusText = {
                'free': 'Свободна',
                'busy': 'Занята',
                'on_way': 'В пути',
                'on_site': 'На объекте'
            }[brigade.status] || brigade.status;

            const members = brigade.members ? brigade.members.join(', ') : 'Не указан';

            html += `
                <div class="brigade-card status-${brigade.status}" data-brigade-id="${brigade.id}">
                    <div style="display: flex; justify-content: space-between; align-items: start;">
                        <div>
                            <h3 style="margin: 0 0 10px 0;">${brigade.name}</h3>
                            <div style="display: flex; gap: 15px; margin-bottom: 10px; flex-wrap: wrap;">
                                <span class="status-badge status-${brigade.status}">${statusText}</span>
                                <span style="color: #666;">🔧 ${brigade.specialization}</span>
                                <span style="color: #666;">⭐ ${brigade.qualification}</span>
                            </div>
                        </div>
                        <div style="display: flex; gap: 8px;">
                            <button class="btn btn--small btn--outline" onclick="viewBrigade(${brigade.id})" title="Просмотр">👁️</button>
                            <button class="btn btn--small btn--outline" onclick="editBrigade(${brigade.id})" title="Редактировать">✏️</button>
                            <button class="btn btn--small btn--outline" onclick="deleteBrigade(${brigade.id})" style="background-color: #dc3545; color: white; border-color: #dc3545;" title="Удалить">🗑️</button>
                        </div>
                    </div>

                    <div style="margin: 15px 0;">
                        <strong style="color: #666;">Состав бригады:</strong>
                        <div style="margin-top: 5px;">${members}</div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; font-size: 14px; background: #f8f9fa; padding: 10px; border-radius: 5px;">
                        <div><strong>📞 Контакты:</strong> ${brigade.contacts}</div>
                        <div><strong>📍 Местоположение:</strong> ${brigade.location || 'Не указано'}</div>
                    </div>

                    ${brigade.current_application ? `
                        <div style="margin-top: 10px; padding: 10px; background: #fff3cd; border-radius: 4px;">
                            <strong>⚠️ Текущая заявка:</strong> №${brigade.current_application.id} - ${brigade.current_application.address}
                        </div>
                    ` : ''}
                </div>
            `;
        });

        container.innerHTML = html;
    }

    // Фильтрация бригад
    function filterBrigades() {
        const searchTerm = document.getElementById('search-input').value.toLowerCase();
        const statusFilter = document.getElementById('status-filter').value;
        const specializationFilter = document.getElementById('specialization-filter').value;

        const cards = document.querySelectorAll('.brigade-card');

        cards.forEach(card => {
            const text = card.textContent.toLowerCase();
            const status = card.classList.contains(`status-${statusFilter}`);
            const specialization = specializationFilter === '' || text.includes(specializationFilter.toLowerCase());

            const matchesSearch = searchTerm === '' || text.includes(searchTerm);
            const matchesStatus = statusFilter === '' || status;

            card.style.display = matchesSearch && matchesStatus && specialization ? 'block' : 'none';
        });
    }

    // Сброс фильтров
    function resetFilters() {
        document.getElementById('search-input').value = '';
        document.getElementById('status-filter').value = '';
        document.getElementById('specialization-filter').value = '';
        filterBrigades();
    }

    // Показать форму добавления бригады
    function showBrigadeForm() {
        currentEditingBrigadeId = null;
        document.getElementById('brigade-modal-title').textContent = 'Добавление бригады';
        document.getElementById('brigade-id').value = '';
        document.getElementById('brigade-name').value = '';
        document.getElementById('brigade-specialization').value = '';
        document.getElementById('brigade-qualification').value = '';
        document.getElementById('brigade-status').value = 'free';
        document.getElementById('brigade-contacts').value = '';
        document.getElementById('brigade-location').value = '';
        document.getElementById('members-list').innerHTML = '';
        document.getElementById('brigade-modal').style.display = 'block';
    }

    // Просмотр бригады
    async function viewBrigade(id) {
        try {
            const response = await fetch(`/dispatcher/brigades/${id}`);
            const result = await response.json();

            if (result.success) {
                const brigade = result.data;

                document.getElementById('view-brigade-name').textContent = brigade.name;
                document.getElementById('view-brigade-specialization').textContent = brigade.specialization;
                document.getElementById('view-brigade-qualification').textContent = brigade.qualification;

                const statusText = {
                    'free': 'Свободна',
                    'busy': 'Занята',
                    'on_way': 'В пути',
                    'on_site': 'На объекте'
                }[brigade.status] || brigade.status;
                document.getElementById('view-brigade-status').textContent = statusText;

                document.getElementById('view-brigade-contacts').textContent = brigade.contacts;
                document.getElementById('view-brigade-location').textContent = brigade.location || 'Не указано';
                document.getElementById('view-brigade-members').textContent = brigade.members ? brigade.members.join(', ') : 'Не указан';

                document.getElementById('view-brigade-modal').style.display = 'block';
                currentEditingBrigadeId = brigade.id;
            }
        } catch (error) {
            console.error('Ошибка:', error);
            alert('Ошибка загрузки данных бригады');
        }
    }

    // Редактирование бригады
    async function editBrigade(id) {
        try {
            const response = await fetch(`/dispatcher/brigades/${id}`);
            const result = await response.json();

            if (result.success) {
                const brigade = result.data;

                currentEditingBrigadeId = id;
                document.getElementById('brigade-modal-title').textContent = 'Редактирование бригады';
                document.getElementById('brigade-id').value = brigade.id;
                document.getElementById('brigade-name').value = brigade.name;
                document.getElementById('brigade-specialization').value = brigade.specialization;
                document.getElementById('brigade-qualification').value = brigade.qualification;
                document.getElementById('brigade-status').value = brigade.status;
                document.getElementById('brigade-contacts').value = brigade.contacts;
                document.getElementById('brigade-location').value = brigade.location || '';

                const membersList = document.getElementById('members-list');
                membersList.innerHTML = '';
                if (brigade.members) {
                    brigade.members.forEach(member => {
                        addMemberToList(member);
                    });
                }

                document.getElementById('brigade-modal').style.display = 'block';
            }
        } catch (error) {
            console.error('Ошибка:', error);
            alert('Ошибка загрузки данных бригады');
        }
    }

    // Редактирование из окна просмотра
    function editBrigadeFromView() {
        closeViewBrigadeModal();
        if (currentEditingBrigadeId) {
            editBrigade(currentEditingBrigadeId);
        }
    }

    // Добавление члена бригады
    function addMember() {
        const input = document.getElementById('member-input');
        const name = input.value.trim();

        if (!name) {
            alert('Введите ФИО члена бригады');
            return;
        }

        addMemberToList(name);
        input.value = '';
    }

    // Добавление члена в список
    function addMemberToList(name) {
        const membersList = document.getElementById('members-list');
        const tag = document.createElement('span');
        tag.className = 'member-tag';
        tag.innerHTML = `${name} <span class="remove" onclick="this.parentElement.remove()">×</span>`;
        membersList.appendChild(tag);
    }

    // Сохранение бригады
    async function saveBrigade() {
        const members = Array.from(document.querySelectorAll('#members-list .member-tag'))
            .map(tag => tag.textContent.replace('×', '').trim());

        if (members.length === 0) {
            alert('Добавьте хотя бы одного члена бригады');
            return;
        }

        const formData = {
            name: document.getElementById('brigade-name').value,
            members: members,
            contacts: document.getElementById('brigade-contacts').value,
            qualification: document.getElementById('brigade-qualification').value,
            specialization: document.getElementById('brigade-specialization').value,
            status: document.getElementById('brigade-status').value,
            location: document.getElementById('brigade-location').value
        };

        const url = currentEditingBrigadeId
            ? `/dispatcher/brigades/${currentEditingBrigadeId}`
            : '/dispatcher/brigades';

        const method = currentEditingBrigadeId ? 'PUT' : 'POST';

        try {
            const response = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(formData)
            });

            const result = await response.json();

            if (result.success) {
                alert('Бригада успешно сохранена');
                closeBrigadeModal();
                loadBrigades();
            } else {
                alert(result.message || 'Ошибка сохранения');
            }
        } catch (error) {
            console.error('Ошибка:', error);
            alert('Ошибка при сохранении');
        }
    }

    // Удаление бригады
    async function deleteBrigade(id) {
        if (!confirm('Вы уверены, что хотите удалить эту бригаду?')) {
            return;
        }

        try {
            const response = await fetch(`/dispatcher/brigades/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            const result = await response.json();

            if (result.success) {
                alert('Бригада удалена');
                loadBrigades();
            } else {
                alert(result.message || 'Ошибка удаления');
            }
        } catch (error) {
            console.error('Ошибка:', error);
            alert('Ошибка при удалении');
        }
    }

    // Закрытие модальных окон
    function closeBrigadeModal() {
        document.getElementById('brigade-modal').style.display = 'none';
    }

    function closeViewBrigadeModal() {
        document.getElementById('view-brigade-modal').style.display = 'none';
    }

    // Показать ошибку
    function showError(message) {
        document.getElementById('brigade-list').innerHTML = `
            <div style="text-align: center; padding: 40px; color: #dc3545;">
                <div style="font-size: 48px; margin-bottom: 20px;">❌</div>
                <h3>${message}</h3>
                <button class="btn btn--primary" onclick="loadBrigades()" style="margin-top: 20px;">Повторить</button>
            </div>
        `;
    }

    // Закрытие модальных окон при клике вне их
    window.addEventListener('click', function(event) {
        const brigadeModal = document.getElementById('brigade-modal');
        const viewModal = document.getElementById('view-brigade-modal');

        if (event.target === brigadeModal) {
            closeBrigadeModal();
        }
        if (event.target === viewModal) {
            closeViewBrigadeModal();
        }
    });
</script>
@endpush
