@extends('layouts.app')

@section('title', 'Заявка №' . $application->id)

@push('styles')
<style>
    .progress-container {
        width: 100%;
        background-color: #f0f0f0;
        border-radius: 10px;
        margin: 20px 0;
        height: 30px;
        position: relative;
    }
    .progress-bar {
        height: 100%;
        background-color: #4CAF50;
        border-radius: 10px;
        text-align: center;
        line-height: 30px;
        color: white;
        transition: width 0.3s ease;
    }
    .progress-steps {
        display: flex;
        justify-content: space-between;
        margin: 20px 0;
        position: relative;
    }
    .progress-step {
        text-align: center;
        flex: 1;
    }
    .step-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #f0f0f0;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        border: 2px solid #ddd;
        font-weight: bold;
    }
    .step-circle.active {
        background-color: #4CAF50;
        color: white;
        border-color: #4CAF50;
    }
    .step-circle.completed {
        background-color: #4CAF50;
        color: white;
        border-color: #4CAF50;
    }
    .application-details {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin: 20px 0;
    }
    .detail-section {
        padding: 15px;
        background-color: #f9f9f9;
        border-radius: 5px;
    }
    .photo-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 10px;
        margin-top: 10px;
    }
    .photo-item {
        position: relative;
        width: 150px;
        height: 150px;
        border: 1px solid #ddd;
        border-radius: 4px;
        overflow: hidden;
        cursor: pointer;
    }
    .photo-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .chat-container {
        border: 1px solid #ddd;
        border-radius: 5px;
        margin-top: 10px;
    }
    .chat-messages {
        height: 300px;
        overflow-y: auto;
        padding: 15px;
        background-color: #f9f9f9;
    }
    .message {
        margin-bottom: 10px;
        padding: 10px;
        border-radius: 5px;
        max-width: 80%;
    }
    .message.user {
        background-color: #e3f2fd;
        margin-left: auto;
    }
    .message.dispatcher {
        background-color: #e8f5e8;
        margin-right: auto;
    }
    .message-time {
        font-size: 11px;
        color: #666;
        margin-top: 5px;
    }
    .chat-input {
        display: flex;
        padding: 10px;
        gap: 10px;
    }
    .timeline {
        margin: 20px 0;
    }
    .timeline-item {
        padding: 10px;
        border-left: 2px solid #4CAF50;
        margin-left: 20px;
        margin-bottom: 10px;
    }
    .timeline-date {
        font-size: 12px;
        color: #666;
    }
    .timeline-content {
        margin-top: 5px;
    }
    .map-container {
        height: 300px;
        width: 100%;
        margin: 20px 0;
    }
</style>
@endpush

@section('content')
<div class="container" style="padding: 40px 0;">
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2>Заявка №{{ $application->id }}</h2>
            <a href="{{ route('user.profile') }}" class="btn">← Назад к списку</a>
        </div>

        <!-- Прогресс-бар -->
        <div class="progress-container">
            @php
                $progress = 0;
                if ($application->status == 'new') $progress = 25;
                elseif ($application->status == 'assigned') $progress = 50;
                elseif ($application->status == 'in_progress') $progress = 75;
                elseif ($application->status == 'completed') $progress = 100;
            @endphp
            <div class="progress-bar" style="width: {{ $progress }}%">{{ $progress }}%</div>
        </div>

        <!-- Визуальные шаги прогресса -->
        <div class="progress-steps">
            @php
                $steps = [
                    ['status' => 'new', 'label' => 'Подана'],
                    ['status' => 'assigned', 'label' => 'Назначена'],
                    ['status' => 'in_progress', 'label' => 'В работе'],
                    ['status' => 'completed', 'label' => 'Выполнена']
                ];
            @endphp

            @foreach($steps as $index => $step)
                @php
                    $isCompleted = false;
                    $isActive = false;

                    if ($application->status == 'new') {
                        $isActive = $index == 0;
                    } elseif ($application->status == 'assigned') {
                        $isCompleted = $index == 0;
                        $isActive = $index == 1;
                    } elseif ($application->status == 'in_progress') {
                        $isCompleted = $index <= 1;
                        $isActive = $index == 2;
                    } elseif ($application->status == 'completed') {
                        $isCompleted = $index <= 2;
                        $isActive = $index == 3;
                    }
                @endphp
                <div class="progress-step">
                    <div class="step-circle {{ $isCompleted ? 'completed' : '' }} {{ $isActive ? 'active' : '' }}">
                        {{ $index + 1 }}
                    </div>
                    <div class="step-label">{{ $step['label'] }}</div>
                </div>
            @endforeach
        </div>

        <!-- Детали заявки -->
        <div class="application-details">
            <div class="detail-section">
                <h4>Основная информация</h4>
                <p><strong>Тип аварии:</strong> {{ $application->type }}</p>
                <p><strong>Приоритет:</strong>
                    @if($application->priority == 'high')
                        <span class="priority-high">Высокий</span>
                    @elseif($application->priority == 'medium')
                        <span class="priority-medium">Средний</span>
                    @else
                        <span class="priority-low">Низкий</span>
                    @endif
                </p>
                <p><strong>Статус:</strong>
                    @if($application->status == 'new')
                        <span class="status-badge status-new">Новая</span>
                    @elseif($application->status == 'assigned')
                        <span class="status-badge status-assigned">Назначена</span>
                    @elseif($application->status == 'in_progress')
                        <span class="status-badge status-in-progress">В работе</span>
                    @else
                        <span class="status-badge status-completed">Выполнена</span>
                    @endif
                </p>
                <p><strong>Дата подачи:</strong> {{ $application->created_at->format('d.m.Y H:i') }}</p>
            </div>

            <div class="detail-section">
                <h4>Контактные данные</h4>
                <p><strong>ФИО:</strong> {{ $application->contact_fio }}</p>
                <p><strong>Телефон:</strong> {{ $application->contact_phone }}</p>
                <p><strong>Email:</strong> {{ $application->contact_email ?? 'Не указан' }}</p>
            </div>

            <div class="detail-section" style="grid-column: 1 / -1;">
                <h4>Адрес и описание</h4>
                <p><strong>Адрес:</strong> {{ $application->address }}</p>
                <p><strong>Описание проблемы:</strong></p>
                <p>{{ $application->description ?? 'Описание отсутствует' }}</p>
            </div>

            <div class="detail-section" style="grid-column: 1 / -1;">
                <h4>Назначенная бригада</h4>
                @if($application->brigade)
                    <p><strong>{{ $application->brigade->name }}</strong></p>
                    <p>Контакты: {{ $application->brigade->contacts }}</p>
                    <p>Состав: {{ implode(', ', $application->brigade->members) }}</p>
                @else
                    <p>Не назначена</p>
                @endif
            </div>
        </div>

        <!-- Прикрепленные фотографии -->
        @if($application->photos && count($application->photos) > 0)
            <div class="detail-section" style="grid-column: 1 / -1;">
                <h4>Прикрепленные фотографии</h4>
                <div class="photo-gallery">
                    @foreach($application->photos as $index => $photo)
                        <div class="photo-item" onclick="openPhoto('{{ asset('storage/' . $photo) }}')">
                            <img src="{{ asset('storage/' . $photo) }}" alt="Фото заявки {{ $index + 1 }}">
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Карта -->
        <div class="detail-section" style="grid-column: 1 / -1;">
            <h4>Местоположение</h4>
            <div class="map-container">
                <div id="application-map"></div>
            </div>
        </div>

        <!-- Чат -->
        <div class="detail-section" style="grid-column: 1 / -1;">
            <h4>Чат с диспетчером</h4>
            <div class="chat-container">
                <div class="chat-messages" id="chat-messages">
                    @foreach($application->messages as $message)
                        <div class="message {{ $message->user_id == auth()->id() ? 'user' : 'dispatcher' }}">
                            <div>{{ $message->message }}</div>
                            <div class="message-time">{{ $message->created_at->format('d.m.Y H:i') }}</div>
                        </div>
                    @endforeach
                </div>
                <div class="chat-input">
                    <input type="text" id="message-input" class="form-control" placeholder="Введите сообщение...">
                    <button class="btn" onclick="sendMessage({{ $application->id }})">Отправить</button>
                </div>
            </div>
        </div>

        <!-- Временная шкала -->
        @if($application->status_history)
            <div class="timeline">
                <h4>История статусов</h4>
                @foreach($application->status_history as $event)
                    <div class="timeline-item">
                        <div class="timeline-date">{{ \Carbon\Carbon::parse($event['timestamp'])->format('d.m.Y H:i') }}</div>
                        <div class="timeline-content">
                            <strong>
                                @if($event['status'] == 'new') Новая
                                @elseif($event['status'] == 'assigned') Назначена
                                @elseif($event['status'] == 'in_progress') В работе
                                @elseif($event['status'] == 'completed') Выполнена
                                @endif
                            </strong>
                            @if(isset($event['brigade_id']))
                                <br><small>Бригада №{{ $event['brigade_id'] }}</small>
                            @endif
                            @if(isset($event['comment']))
                                <br><small>{{ $event['comment'] }}</small>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Действия -->
        @if(auth()->user()->role != 'user' && $application->status != 'completed')
            <div class="application-actions" style="margin-top: 20px; text-align: right;">
                <button class="btn btn-warning" onclick="updateApplicationStatus({{ $application->id }})">✏️ Обновить статус</button>
            </div>
        @endif
    </div>
</div>

@csrf
@endsection

@push('scripts')
<script src="https://api-maps.yandex.ru/2.1/?apikey={{ env('YANDEX_MAPS_API_KEY', 'test') }}&lang=ru_RU" type="text/javascript"></script>
<script>
    const applicationData = @json($application);
    const currentUser = @json(auth()->user());
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
</script>
<script src="{{ asset('js/maps.js') }}"></script>
<script>
    // Инициализация карты
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(() => {
            initApplicationMap(applicationData.latitude, applicationData.longitude);
        }, 100);
    });

    // Функция отправки сообщения
    function sendMessage(applicationId) {
        const input = document.getElementById('message-input');
        const text = input.value.trim();

        if (!text) return;

        fetch('{{ route("chat.send") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                application_id: applicationId,
                message: text
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Добавляем сообщение в чат
                const messagesContainer = document.getElementById('chat-messages');
                const messageDiv = document.createElement('div');
                messageDiv.className = 'message user';
                messageDiv.innerHTML = `
                    <div>${text}</div>
                    <div class="message-time">${new Date().toLocaleString()}</div>
                `;
                messagesContainer.appendChild(messageDiv);
                messagesContainer.scrollTop = messagesContainer.scrollHeight;

                input.value = '';
            }
        })
        .catch(error => console.error('Ошибка:', error));
    }

    // Функция обновления статуса
    function updateApplicationStatus(applicationId) {
        // Создаем диалог выбора статуса
        const statuses = [
            { value: 'new', label: 'Новая' },
            { value: 'assigned', label: 'Назначена' },
            { value: 'in_progress', label: 'В работе' },
            { value: 'completed', label: 'Выполнена' }
        ];

        const selectHTML = statuses.map(s =>
            `<option value="${s.value}" ${applicationData.status === s.value ? 'selected' : ''}>${s.label}</option>`
        ).join('');

        const modal = document.createElement('div');
        modal.className = 'modal';
        modal.style.display = 'flex';
        modal.innerHTML = `
            <div class="modal-content" style="max-width: 400px;">
                <h3>Обновление статуса заявки №${applicationId}</h3>
                <div class="form-group">
                    <label>Выберите новый статус:</label>
                    <select id="status-select" class="form-control">${selectHTML}</select>
                </div>
                <div class="form-group" id="completion-notes" style="display: none;">
                    <label>Примечания по завершению:</label>
                    <textarea id="completion-comment" class="form-control" placeholder="Опишите выполненные работы..."></textarea>
                </div>
                <div class="form-navigation">
                    <button class="btn" onclick="this.closest('.modal').remove()">Отмена</button>
                    <button class="btn btn-primary" onclick="saveApplicationStatus(${applicationId})">Сохранить</button>
                </div>
            </div>
        `;
        document.body.appendChild(modal);

        // Показываем поле для примечаний при выборе статуса "Завершена"
        document.getElementById('status-select').addEventListener('change', function() {
            document.getElementById('completion-notes').style.display =
                this.value === 'completed' ? 'block' : 'none';
        });
    }

    // Сохранение статуса
    function saveApplicationStatus(applicationId) {
        const status = document.getElementById('status-select').value;
        const comment = document.getElementById('completion-comment')?.value;

        fetch(`/applications/${applicationId}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ status, comment })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Статус успешно обновлен');
                window.location.reload();
            }
        })
        .catch(error => console.error('Ошибка:', error));
    }

    // Функция открытия фото
    function openPhoto(url) {
        const modal = document.createElement('div');
        modal.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.9);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 10000;
            cursor: pointer;
        `;
        modal.innerHTML = `
            <img src="${url}" style="max-width: 90%; max-height: 90%; object-fit: contain;">
            <div style="position: absolute; top: 20px; right: 20px; color: white; font-size: 30px;">×</div>
        `;
        modal.onclick = () => document.body.removeChild(modal);
        document.body.appendChild(modal);
    }
</script>
@endpush
