// Функции для чата

let currentChatApplicationId = null;

// Загрузка списка чатов
async function loadChatList() {
    try {
        const response = await fetch('/dispatcher/chat/active');
        const applications = await response.json();

        const chatList = document.getElementById('chat-list');

        if (applications.length === 0) {
            chatList.innerHTML = '<div style="padding: 20px; text-align: center;">Нет активных чатов</div>';
            return;
        }

        chatList.innerHTML = '';

        applications.forEach(app => {
            const lastMessage = app.messages && app.messages.length > 0 ?
                app.messages[0] : null;

            const div = document.createElement('div');
            div.className = 'chat-list-item';
            div.style.cssText = `
                padding: 15px;
                border-bottom: 1px solid #eee;
                cursor: pointer;
                transition: background 0.3s;
            `;

            div.innerHTML = `
                <div style="display: flex; justify-content: space-between;">
                    <strong>Заявка №${app.id}</strong>
                    <small style="color: #999;">${formatDateShort(app.created_at)}</small>
                </div>
                <div style="font-size: 13px; color: #666;">${app.contact_fio}</div>
                ${lastMessage ?
                    `<div style="font-size: 12px; margin-top: 5px; color: #999;">
                        ${lastMessage.message.substring(0, 30)}...
                    </div>` :
                    '<div style="font-size: 12px; margin-top: 5px; color: #999;">Нет сообщений</div>'
                }
            `;

            div.onmouseover = () => div.style.backgroundColor = '#f5f5f5';
            div.onmouseout = () => div.style.backgroundColor = '';
            div.onclick = () => openChat(app.id);

            chatList.appendChild(div);
        });
    } catch (error) {
        console.error('Ошибка загрузки чатов:', error);
    }
}

// Открыть чат
function openChat(applicationId) {
    currentChatApplicationId = applicationId;

    fetch(`/applications/${applicationId}`)
        .then(response => response.json())
        .then(application => {
            const chatHeader = document.getElementById('current-chat-header');
            chatHeader.innerHTML = `
                <h4>Чат по заявке №${application.id}</h4>
                <div style="font-size: 14px; color: #666;">
                    ${application.contact_fio} - ${application.address}
                </div>
            `;

            document.getElementById('message-input').disabled = false;
            document.getElementById('send-message').disabled = false;

            loadChatMessages(applicationId);
        })
        .catch(error => console.error('Ошибка:', error));
}

// Загрузка сообщений чата
async function loadChatMessages(applicationId) {
    try {
        const response = await fetch(`/chat/${applicationId}`);
        const messages = await response.json();

        const container = document.getElementById('chat-messages');
        container.innerHTML = '';

        messages.forEach(msg => {
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${msg.user_id === currentUserId ? 'user' : 'dispatcher'}`;
            messageDiv.innerHTML = `
                <div>${msg.message}</div>
                <div class="message-time">${formatDate(msg.created_at)}</div>
            `;
            container.appendChild(messageDiv);
        });

        container.scrollTop = container.scrollHeight;

        // Отмечаем сообщения как прочитанные
        await fetch(`/chat/read/${applicationId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': getCsrfToken()
            }
        });
    } catch (error) {
        console.error('Ошибка загрузки сообщений:', error);
    }
}

// Отправка сообщения
async function sendMessage() {
    const input = document.getElementById('message-input');
    const text = input.value.trim();

    if (!text || !currentChatApplicationId) return;

    try {
        const response = await fetch('/chat/send', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            },
            body: JSON.stringify({
                application_id: currentChatApplicationId,
                message: text
            })
        });

        const data = await response.json();

        if (response.ok) {
            input.value = '';
            loadChatMessages(currentChatApplicationId);
        }
    } catch (error) {
        console.error('Ошибка отправки:', error);
        showNotification('Ошибка отправки сообщения', 'error');
    }
}

// Отправка сообщения из заявки
async function sendApplicationMessage() {
    const input = document.getElementById('application-message-input');
    const text = input.value.trim();
    const applicationId = parseInt(document.getElementById('detail-application-id').textContent);

    if (!text) return;

    try {
        const response = await fetch('/chat/send', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            },
            body: JSON.stringify({
                application_id: applicationId,
                message: text
            })
        });

        const data = await response.json();

        if (response.ok) {
            input.value = '';
            loadApplicationChat(applicationId);
        }
    } catch (error) {
        console.error('Ошибка отправки:', error);
        showNotification('Ошибка отправки сообщения', 'error');
    }
}

// Загрузка чата для конкретной заявки
async function loadApplicationChat(applicationId) {
    try {
        const response = await fetch(`/chat/${applicationId}`);
        const messages = await response.json();

        const container = document.getElementById('application-chat-messages');
        container.innerHTML = '';

        messages.forEach(msg => {
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${msg.user_id === currentUserId ? 'user' : 'dispatcher'}`;
            messageDiv.innerHTML = `
                <div>${msg.message}</div>
                <div class="message-time">${formatDate(msg.created_at)}</div>
            `;
            container.appendChild(messageDiv);
        });

        container.scrollTop = container.scrollHeight;
    } catch (error) {
        console.error('Ошибка загрузки чата:', error);
    }
}
