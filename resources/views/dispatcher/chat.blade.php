@extends('layouts.dispatcher')

@section('title', 'Чат с пользователями')

@section('content')
<div class="container" style="padding: 40px 0;">
    <h1>Чат с пользователями</h1>

    <div class="card" style="padding: 0;">
        <div class="chat-layout" style="display: grid; grid-template-columns: 300px 1fr; min-height: 600px;">
            <!-- Список чатов -->
            <div class="chat-sidebar" style="border-right: 1px solid #dee2e6; background: #f8f9fa;">
                <div style="padding: 15px; border-bottom: 1px solid #dee2e6;">
                    <h3 style="margin: 0;">Активные чаты</h3>
                </div>
                <div id="chat-list" class="chat-list" style="overflow-y: auto; max-height: 550px;">
                    <div style="text-align: center; padding: 40px;">
                        <div class="loading-spinner" style="display: inline-block; width: 30px; height: 30px; border: 3px solid #f3f3f3; border-top: 3px solid var(--primary-color); border-radius: 50%; animation: spin 1s linear infinite;"></div>
                        <p style="margin-top: 10px; color: #666;">Загрузка чатов...</p>
                    </div>
                </div>
            </div>

            <!-- Окно чата -->
            <div class="chat-window" style="display: flex; flex-direction: column;">
                <div id="chat-header" class="chat-header" style="padding: 15px; border-bottom: 1px solid #dee2e6; background: white;">
                    <h3 style="margin: 0; color: #666;">Выберите чат для общения</h3>
                </div>

                <div id="chat-messages" class="chat-messages" style="flex: 1; overflow-y: auto; padding: 20px; background: #f8f9fa; min-height: 400px;">
                    <div class="no-chat-selected" style="text-align: center; padding: 50px; color: #999;">
                        <div style="font-size: 48px; margin-bottom: 20px;">💬</div>
                        <h3>Выберите чат из списка слева</h3>
                    </div>
                </div>

                <div class="chat-input" style="padding: 15px; border-top: 1px solid #dee2e6; background: white; display: flex; gap: 10px;">
                    <input type="text" id="message-input" class="form-control" placeholder="Введите сообщение..." disabled>
                    <button id="send-button" class="btn btn--primary" onclick="sendMessage()" disabled>Отправить</button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .chat-list-item {
        padding: 15px;
        border-bottom: 1px solid #dee2e6;
        cursor: pointer;
        transition: background 0.3s;
    }

    .chat-list-item:hover {
        background: #e9ecef;
    }

    .chat-list-item.active {
        background: #e3f2fd;
        border-left: 3px solid var(--primary-color);
    }

    .chat-list-item .badge {
        background: #dc3545;
        color: white;
        border-radius: 50%;
        padding: 2px 6px;
        font-size: 11px;
        margin-left: 5px;
    }

    .message {
        margin-bottom: 15px;
        max-width: 70%;
        clear: both;
    }

    .message.dispatcher {
        float: right;
    }

    .message.user {
        float: left;
        border: 1px solid #dee2e6;
        background-color: white;
    }

    .message-content {
        padding: 10px 15px;
        border-radius: 18px;
        position: relative;
        word-wrap: break-word;
    }

    .message.dispatcher .message-content {
        background: var(--primary-color);
        color: white;
        border-bottom-right-radius: 4px;
    }

    .message.user .message-content {
        background: #1a73e8;
        border: 1px solid #dee2e6;
        border-bottom-left-radius: 4px;
    }

    .message-time {
        font-size: 11px;
        color: #999;
        margin-top: 5px;
        text-align: right;
    }

    .message.dispatcher .message-time {
        color: rgba(255,255,255,0.7);
    }

    .message-status {
        font-size: 10px;
        color: #999;
        margin-left: 5px;
    }

    .unread-badge {
        background: #dc3545;
        color: white;
        border-radius: 12px;
        padding: 2px 8px;
        font-size: 11px;
        margin-left: 8px;
    }
</style>
@endsection

@push('scripts')
<script>
    const csrfToken = '{{ csrf_token() }}';
    const currentUserId = {{ auth()->id() }};
    let currentChatId = null;
    let refreshInterval = null;

    document.addEventListener('DOMContentLoaded', function() {
        loadChatList();
        // Обновление списка чатов каждые 10 секунд
        refreshInterval = setInterval(loadChatList, 10000);
    });

    // Загрузка списка чатов
    async function loadChatList() {
        try {
            const response = await fetch('{{ route("dispatcher.chat.active") }}');
            const applications = await response.json();

            const container = document.getElementById('chat-list');

            if (applications.length === 0) {
                container.innerHTML = '<div style="text-align: center; padding: 40px; color: #999;">Нет активных чатов</div>';
                return;
            }

            let html = '';
            applications.forEach(app => {
                const lastMessage = app.messages && app.messages.length > 0 ? app.messages[0] : null;
                const unreadCount = app.messages ? app.messages.filter(m => m.user_id !== currentUserId && !m.is_read).length : 0;

                html += `
                    <div class="chat-list-item ${currentChatId === app.id ? 'active' : ''}" onclick="openChat(${app.id})">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
                            <strong>Заявка №${app.id}</strong>
                            ${unreadCount > 0 ? `<span class="unread-badge">${unreadCount}</span>` : ''}
                        </div>
                        <div style="font-size: 13px; color: #666;">${app.contact_fio}</div>
                        <div style="font-size: 12px; color: #999;">${app.address.substring(0, 30)}...</div>
                        ${lastMessage ? `
                            <div style="font-size: 12px; margin-top: 8px; padding: 5px; background: ${lastMessage.user_id === currentUserId ? '#e3f2fd' : '#fff3cd'}; border-radius: 4px;">
                                <strong>${lastMessage.user_id === currentUserId ? 'Вы' : 'Пользователь'}:</strong> ${lastMessage.message.substring(0, 30)}...
                            </div>
                        ` : ''}
                    </div>
                `;
            });

            container.innerHTML = html;
        } catch (error) {
            console.error('Ошибка загрузки чатов:', error);
        }
    }

    // Открыть чат
    async function openChat(applicationId) {
        currentChatId = applicationId;

        // Активируем поле ввода
        document.getElementById('message-input').disabled = false;
        document.getElementById('send-button').disabled = false;

        // Загружаем сообщения
        await loadChatMessages(applicationId);

        // Загружаем информацию о заявке для заголовка
        try {
            const response = await fetch(`/dispatcher/applications/${applicationId}`);
            const result = await response.json();

            if (result.success) {
                const app = result.data;
                document.getElementById('chat-header').innerHTML = `
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <h3 style="margin: 0;">Чат по заявке №${app.id}</h3>
                            <div style="font-size: 13px; color: #666; margin-top: 5px;">
                                ${app.contact_fio} | ${app.address}
                            </div>
                        </div>
                        <button class="btn btn--small btn--outline" onclick="viewApplication(${app.id})">Просмотреть заявку</button>
                    </div>
                `;
            }
        } catch (error) {
            console.error('Ошибка загрузки информации о заявке:', error);
        }

        // Обновляем список чатов, чтобы убрать индикатор непрочитанных
        loadChatList();
    }

    // Загрузка сообщений чата
    async function loadChatMessages(applicationId) {
        try {
            const response = await fetch(`/dispatcher/chat/${applicationId}/messages`);
            const messages = await response.json();

            const container = document.getElementById('chat-messages');
            container.innerHTML = '';

            if (messages.length === 0) {
                container.innerHTML = '<div style="text-align: center; padding: 50px; color: #999;">Нет сообщений. Напишите первое сообщение!</div>';
                return;
            }

            messages.forEach(msg => {
                const messageDiv = document.createElement('div');
                messageDiv.className = `message ${msg.user_id === currentUserId ? 'dispatcher' : 'user'}`;

                const time = new Date(msg.created_at).toLocaleString('ru-RU', {
                    hour: '2-digit',
                    minute: '2-digit',
                    day: '2-digit',
                    month: '2-digit'
                });

                messageDiv.innerHTML = `
                    <div class="message-content">
                        ${msg.message}
                        <div class="message-time">
                            ${time}
                            ${msg.user_id === currentUserId && !msg.is_read ? '<span class="message-status">(не прочитано)</span>' : ''}
                        </div>
                    </div>
                `;

                container.appendChild(messageDiv);
            });

            // Прокрутка вниз
            container.scrollTop = container.scrollHeight;
        } catch (error) {
            console.error('Ошибка загрузки сообщений:', error);
        }
    }

    // Отправка сообщения
    async function sendMessage() {
        const input = document.getElementById('message-input');
        const message = input.value.trim();

        if (!message || !currentChatId) return;

        try {
            const response = await fetch('{{ route("dispatcher.chat.send") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    application_id: currentChatId,
                    message: message
                })
            });

            const result = await response.json();

            if (result.success) {
                input.value = '';
                await loadChatMessages(currentChatId);
                loadChatList(); // Обновляем список чатов
            } else {
                alert(result.message || 'Ошибка отправки сообщения');
            }
        } catch (error) {
            console.error('Ошибка отправки:', error);
            alert('Ошибка отправки сообщения');
        }
    }

    // Отправка по Enter
    document.getElementById('message-input').addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });

    // Просмотр заявки
    function viewApplication(applicationId) {
        window.location.href = `/dispatcher/applications/${applicationId}`;
    }

    // Очистка интервала при уходе со страницы
    window.addEventListener('beforeunload', function() {
        if (refreshInterval) {
            clearInterval(refreshInterval);
        }
    });
</script>
@endpush
