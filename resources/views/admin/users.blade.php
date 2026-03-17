@extends('layouts.admin')

@section('title', 'Управление пользователями')

@section('content')
<div class="container" style="padding: 40px 0;">
    <h1>Управление пользователями</h1>

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
            <h2 style="margin: 0;">Список пользователей</h2>
            <button class="btn btn--primary" onclick="showAddUserForm()">+ Добавить пользователя</button>
        </div>

        <div class="filters" style="margin-bottom: 20px;">
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <input type="text" id="user-search" placeholder="Поиск по имени, логину, email, телефону..." style="flex: 1; min-width: 200px; padding: 10px; border: 1px solid var(--gray-color); border-radius: 4px;">

                <select id="role-filter" style="padding: 10px; border: 1px solid var(--gray-color); border-radius: 4px;">
                    <option value="">Все роли</option>
                    <option value="admin">Администратор</option>
                    <option value="dispatcher">Диспетчер</option>
                    <option value="user">Пользователь</option>
                </select>

                <select id="status-filter" style="padding: 10px; border: 1px solid var(--gray-color); border-radius: 4px;">
                    <option value="">Все статусы</option>
                    <option value="active">Активные</option>
                    <option value="inactive">Неактивные</option>
                </select>

                <button class="btn btn--outline" onclick="filterUsers()">Применить фильтры</button>
                <button class="btn btn--outline" onclick="resetFilters()">Сбросить</button>
            </div>
        </div>

        <div id="user-list">
            <div style="text-align: center; padding: 40px;">
                <div class="loading-spinner" style="display: inline-block; width: 40px; height: 40px; border: 3px solid #f3f3f3; border-top: 3px solid var(--primary-color); border-radius: 50%; animation: spin 1s linear infinite;"></div>
                <p style="margin-top: 10px; color: #666;">Загрузка пользователей...</p>
            </div>
        </div>
    </div>
</div>

<!-- Модальное окно добавления/редактирования пользователя -->
<div id="user-modal" class="modal">
    <div class="modal-content" style="max-width: 500px;">
        <span class="close" onclick="closeUserModal()">&times;</span>
        <h2 id="user-modal-title">Добавление пользователя</h2>

        <form id="user-form" onsubmit="event.preventDefault(); saveUser();">
            @csrf
            <input type="hidden" id="user-id">

            <div class="form-group">
                <label for="user-fio">ФИО *</label>
                <input type="text" id="user-fio" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="user-username">Логин *</label>
                <input type="text" id="user-username" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="user-password">Пароль</label>
                <input type="password" id="user-password" class="form-control">
                <small style="color: #666; display: block; margin-top: 5px;">Оставьте пустым, если не хотите менять пароль</small>
            </div>

            <div class="form-group">
                <label for="user-role">Роль *</label>
                <select id="user-role" class="form-control" required>
                    <option value="user">Пользователь</option>
                    <option value="dispatcher">Диспетчер</option>
                    <option value="admin">Администратор</option>
                </select>
            </div>

            <div class="form-group">
                <label for="user-phone">Телефон *</label>
                <input type="tel" id="user-phone" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="user-email">Email</label>
                <input type="email" id="user-email" class="form-control">
            </div>

            <div class="form-group">
                <label for="user-status">Статус *</label>
                <select id="user-status" class="form-control" required>
                    <option value="active">Активный</option>
                    <option value="inactive">Неактивный</option>
                </select>
            </div>

            <div class="form-navigation" style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" class="btn btn--outline" onclick="closeUserModal()">Отмена</button>
                <button type="submit" class="btn btn--primary">Сохранить</button>
            </div>
        </form>
    </div>
</div>

<!-- Модальное окно просмотра пользователя -->
<div id="view-user-modal" class="modal">
    <div class="modal-content" style="max-width: 500px;">
        <span class="close" onclick="closeViewUserModal()">&times;</span>
        <h2>Информация о пользователе</h2>

        <div id="user-details" style="margin: 20px 0;">
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 10px; margin-bottom: 10px;">
                <strong>ID:</strong> <span id="view-user-id"></span>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 10px; margin-bottom: 10px;">
                <strong>ФИО:</strong> <span id="view-user-fio"></span>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 10px; margin-bottom: 10px;">
                <strong>Логин:</strong> <span id="view-user-username"></span>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 10px; margin-bottom: 10px;">
                <strong>Роль:</strong> <span id="view-user-role"></span>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 10px; margin-bottom: 10px;">
                <strong>Телефон:</strong> <span id="view-user-phone"></span>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 10px; margin-bottom: 10px;">
                <strong>Email:</strong> <span id="view-user-email"></span>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 10px; margin-bottom: 10px;">
                <strong>Статус:</strong> <span id="view-user-status"></span>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 10px; margin-bottom: 10px;">
                <strong>Дата регистрации:</strong> <span id="view-user-created"></span>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 10px; margin-bottom: 10px;">
                <strong>Количество заявок:</strong> <span id="view-user-applications"></span>
            </div>
        </div>

        <div class="form-navigation" style="display: flex; gap: 10px; justify-content: flex-end;">
            <button class="btn btn--outline" onclick="editUserFromView()">Редактировать</button>
            <button class="btn btn--outline" onclick="closeViewUserModal()">Закрыть</button>
        </div>
    </div>
</div>

<style>
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Стили для статусов */
    .status-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-completed {
        background-color: #d4edda;
        color: #155724;
    }

    .status-new {
        background-color: #f8d7da;
        color: #721c24;
    }

    .status-in-progress {
        background-color: #fff3cd;
        color: #856404;
    }

    /* Стили для кнопок */
    .btn {
        display: inline-block;
        padding: 8px 16px;
        border-radius: 4px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s ease;
        cursor: pointer;
        border: 2px solid transparent;
        font-size: 14px;
    }

    .btn--primary {
        background: var(--primary-color, #1a73e8);
        border-color: var(--primary-color, #1a73e8);
        color: white;
    }

    .btn--primary:hover {
        background: #0d62d9;
        border-color: #0d62d9;
    }

    .btn--outline {
        background: transparent;
        border-color: var(--primary-color, #1a73e8);
        color: var(--primary-color, #1a73e8);
    }

    .btn--outline:hover {
        background: var(--primary-color, #1a73e8);
        color: white;
    }

    .btn--small {
        padding: 4px 8px;
        font-size: 12px;
    }

    /* Стили для модальных окон */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.5);
    }

    .modal-content {
        background-color: white;
        margin: 5% auto;
        padding: 20px;
        border-radius: 8px;
        width: 90%;
        max-width: 500px;
        max-height: 80vh;
        overflow-y: auto;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    }

    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
    }

    .close:hover {
        color: #dc3545;
    }

    /* Стили для форм */
    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: 500;
        color: #333;
    }

    .form-control {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
        transition: border-color 0.3s;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary-color, #1a73e8);
        box-shadow: 0 0 0 3px rgba(26,115,232,0.1);
    }

    .form-navigation {
        margin-top: 20px;
    }

    /* Стили для таблицы */
    .table-responsive {
        overflow-x: auto;
        width: 100%;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background-color: #f8f9fa;
        font-weight: 600;
        color: #333;
    }

    td, th {
        padding: 12px;
        border-bottom: 1px solid #dee2e6;
    }

    tr:hover {
        background-color: #f8f9fa;
    }

    /* Стили для карточки */
    .card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        padding: 20px;
        margin-bottom: 20px;
    }

    /* Адаптивность */
    @media (max-width: 768px) {
        .filters > div {
            flex-direction: column;
        }

        .filters input,
        .filters select {
            width: 100%;
        }

        td, th {
            padding: 8px;
            font-size: 13px;
        }

        .btn {
            padding: 6px 12px;
            font-size: 13px;
        }

        .modal-content {
            margin: 10% auto;
            width: 95%;
        }
    }

    @media (max-width: 480px) {
        h1 {
            font-size: 24px;
        }

        h2 {
            font-size: 20px;
        }

        .card {
            padding: 15px;
        }
    }
</style>
@endsection

@push('scripts')
<script>
    const csrfToken = '{{ csrf_token() }}';
    let currentEditingUserId = null;

    document.addEventListener('DOMContentLoaded', function() {
        loadUsers();

        // Добавляем обработчики для фильтров
        document.getElementById('user-search').addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                filterUsers();
            }
        });

        document.getElementById('role-filter').addEventListener('change', filterUsers);
        document.getElementById('status-filter').addEventListener('change', filterUsers);
    });

    // Загрузка пользователей
    async function loadUsers() {
        try {
            const response = await fetch('{{ route("admin.users.list") }}');
            const result = await response.json();

            // Проверяем структуру ответа
            const usersData = result.data || result;

            if (!usersData || usersData.length === 0) {
                displayEmptyState();
            } else {
                displayUsers(usersData);
            }
        } catch (error) {
            console.error('Ошибка загрузки пользователей:', error);
            displayErrorState();
        }
    }

    // Отображение пустого состояния
    function displayEmptyState() {
        document.getElementById('user-list').innerHTML = `
            <div style="text-align: center; padding: 40px;">
                <div style="font-size: 48px; margin-bottom: 20px;">👥</div>
                <h3>Нет пользователей</h3>
                <p>Нажмите кнопку "Добавить пользователя" чтобы создать первого пользователя</p>
                <button class="btn btn--primary" onclick="showAddUserForm()" style="margin-top: 20px;">+ Добавить пользователя</button>
            </div>
        `;
    }

    // Отображение ошибки
    function displayErrorState() {
        document.getElementById('user-list').innerHTML = `
            <div style="text-align: center; padding: 40px; color: #dc3545;">
                <div style="font-size: 48px; margin-bottom: 20px;">❌</div>
                <h3>Ошибка загрузки пользователей</h3>
                <p>Пожалуйста, попробуйте обновить страницу</p>
                <button class="btn btn--primary" onclick="loadUsers()" style="margin-top: 20px;">Повторить</button>
            </div>
        `;
    }

    // Отображение пользователей
    function displayUsers(users) {
        const container = document.getElementById('user-list');

        let html = `
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>ФИО</th>
                            <th>Логин</th>
                            <th>Роль</th>
                            <th>Телефон</th>
                            <th>Email</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        users.forEach(user => {
            const roleText = {
                'admin': 'Администратор',
                'dispatcher': 'Диспетчер',
                'user': 'Пользователь'
            }[user.role] || user.role;

            const statusBadge = user.status === 'active' ?
                '<span class="status-badge status-completed">Активный</span>' :
                '<span class="status-badge status-new">Неактивный</span>';

            html += `
                <tr>
                    <td>${user.id}</td>
                    <td>${user.fio}</td>
                    <td>${user.username}</td>
                    <td>${roleText}</td>
                    <td>${user.phone}</td>
                    <td>${user.email || '-'}</td>
                    <td>${statusBadge}</td>
                    <td>
                        <button class="btn btn--small btn--outline" onclick="viewUser(${user.id})" style="margin-right: 5px;" title="Просмотр">👁️</button>
                        <button class="btn btn--small btn--outline" onclick="editUser(${user.id})" style="margin-right: 5px;" title="Редактировать">✏️</button>
                        <button class="btn btn--small btn--outline" onclick="deleteUser(${user.id})" style="background-color: #dc3545; color: white; border-color: #dc3545;" title="Удалить">🗑️</button>
                    </td>
                </tr>
            `;
        });

        html += '</tbody></table></div>';
        container.innerHTML = html;
    }

    // Фильтрация пользователей
    function filterUsers() {
        const search = document.getElementById('user-search').value.toLowerCase();
        const role = document.getElementById('role-filter').value;
        const status = document.getElementById('status-filter').value;

        const rows = document.querySelectorAll('#user-list table tbody tr');

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const roleCell = row.cells[3].textContent.toLowerCase();
            const statusCell = row.cells[6].textContent.toLowerCase();

            const matchesSearch = search === '' || text.includes(search);
            const matchesRole = role === '' ||
                (role === 'admin' && roleCell.includes('администратор')) ||
                (role === 'dispatcher' && roleCell.includes('диспетчер')) ||
                (role === 'user' && roleCell.includes('пользователь'));
            const matchesStatus = status === '' ||
                (status === 'active' && statusCell.includes('активный')) ||
                (status === 'inactive' && statusCell.includes('неактивный'));

            row.style.display = matchesSearch && matchesRole && matchesStatus ? '' : 'none';
        });
    }

    // Сброс фильтров
    function resetFilters() {
        document.getElementById('user-search').value = '';
        document.getElementById('role-filter').value = '';
        document.getElementById('status-filter').value = '';

        const rows = document.querySelectorAll('#user-list table tbody tr');
        rows.forEach(row => row.style.display = '');
    }

    // Показать форму добавления пользователя
    function showAddUserForm() {
        currentEditingUserId = null;
        document.getElementById('user-modal-title').textContent = 'Добавление пользователя';
        document.getElementById('user-id').value = '';
        document.getElementById('user-fio').value = '';
        document.getElementById('user-username').value = '';
        document.getElementById('user-password').value = '';
        document.getElementById('user-password').required = true;
        document.getElementById('user-role').value = 'user';
        document.getElementById('user-phone').value = '';
        document.getElementById('user-email').value = '';
        document.getElementById('user-status').value = 'active';
        document.getElementById('user-modal').style.display = 'block';
    }

    // Просмотр пользователя
    async function viewUser(id) {
        try {
            const response = await fetch(`/admin/users/${id}`);
            const result = await response.json();

            if (result.success) {
                const user = result.data;

                document.getElementById('view-user-id').textContent = user.id;
                document.getElementById('view-user-fio').textContent = user.fio;
                document.getElementById('view-user-username').textContent = user.username;

                const roleText = {
                    'admin': 'Администратор',
                    'dispatcher': 'Диспетчер',
                    'user': 'Пользователь'
                }[user.role] || user.role;
                document.getElementById('view-user-role').textContent = roleText;

                document.getElementById('view-user-phone').textContent = user.phone;
                document.getElementById('view-user-email').textContent = user.email || '-';

                const statusText = user.status === 'active' ? 'Активный' : 'Неактивный';
                document.getElementById('view-user-status').textContent = statusText;

                document.getElementById('view-user-created').textContent = new Date(user.created_at).toLocaleString('ru-RU');

                // Получаем количество заявок
                try {
                    const appsResponse = await fetch(`/user/applications?user_id=${user.id}`);
                    const appsResult = await appsResponse.json();
                    const appsCount = appsResult.data ? appsResult.data.length : (appsResult.length || 0);
                    document.getElementById('view-user-applications').textContent = appsCount;
                } catch (e) {
                    document.getElementById('view-user-applications').textContent = '0';
                }

                document.getElementById('view-user-modal').style.display = 'block';
                currentEditingUserId = user.id;
            }
        } catch (error) {
            console.error('Ошибка загрузки пользователя:', error);
            alert('Ошибка загрузки данных пользователя');
        }
    }

    // Редактирование пользователя
    async function editUser(id) {
        try {
            const response = await fetch(`/admin/users/${id}`);
            const result = await response.json();

            if (result.success) {
                const user = result.data;

                currentEditingUserId = id;
                document.getElementById('user-modal-title').textContent = 'Редактирование пользователя';
                document.getElementById('user-id').value = user.id;
                document.getElementById('user-fio').value = user.fio;
                document.getElementById('user-username').value = user.username;
                document.getElementById('user-password').value = '';
                document.getElementById('user-password').required = false;
                document.getElementById('user-role').value = user.role;
                document.getElementById('user-phone').value = user.phone;
                document.getElementById('user-email').value = user.email || '';
                document.getElementById('user-status').value = user.status;

                document.getElementById('user-modal').style.display = 'block';
            }
        } catch (error) {
            console.error('Ошибка загрузки пользователя:', error);
            alert('Ошибка загрузки данных пользователя');
        }
    }

    // Редактирование из окна просмотра
    function editUserFromView() {
        closeViewUserModal();
        if (currentEditingUserId) {
            editUser(currentEditingUserId);
        }
    }

    // Сохранение пользователя
    async function saveUser() {
        const formData = {
            fio: document.getElementById('user-fio').value,
            username: document.getElementById('user-username').value,
            phone: document.getElementById('user-phone').value,
            email: document.getElementById('user-email').value || null,
            role: document.getElementById('user-role').value,
            status: document.getElementById('user-status').value,
        };

        const password = document.getElementById('user-password').value;
        if (password) {
            formData.password = password;
        }

        const url = currentEditingUserId
            ? `/admin/users/${currentEditingUserId}`
            : '/admin/users';

        const method = currentEditingUserId ? 'PUT' : 'POST';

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
                alert(result.message);
                closeUserModal();
                loadUsers();
            } else {
                alert(result.message || 'Ошибка сохранения');
            }
        } catch (error) {
            console.error('Ошибка сохранения:', error);
            alert('Ошибка при сохранении');
        }
    }

    // Удаление пользователя
    async function deleteUser(id) {
        if (!confirm('Вы уверены, что хотите удалить этого пользователя? Это действие нельзя отменить.')) {
            return;
        }

        try {
            const response = await fetch(`/admin/users/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            const result = await response.json();

            if (result.success) {
                alert(result.message);
                loadUsers();
            } else {
                alert(result.message || 'Ошибка удаления');
            }
        } catch (error) {
            console.error('Ошибка удаления:', error);
            alert('Ошибка при удалении');
        }
    }

    // Закрытие модальных окон
    function closeUserModal() {
        document.getElementById('user-modal').style.display = 'none';
    }

    function closeViewUserModal() {
        document.getElementById('view-user-modal').style.display = 'none';
    }

    // Закрытие модальных окон при клике вне их
    window.addEventListener('click', function(event) {
        const userModal = document.getElementById('user-modal');
        const viewModal = document.getElementById('view-user-modal');

        if (event.target === userModal) {
            closeUserModal();
        }
        if (event.target === viewModal) {
            closeViewUserModal();
        }
    });
</script>
@endpush
