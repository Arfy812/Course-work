@extends('layouts.dispatcher')

@section('title', 'Просмотр заявки')

@section('content')
<div class="container" style="padding: 40px 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1>Заявка №{{ $application->id }}</h1>
        <div>
            <a href="{{ route('dispatcher.dashboard') }}" class="btn btn--outline">← Назад к панели</a>
        </div>
    </div>

    <!-- Информация о заявке -->
    <div class="card" style="margin-bottom: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
            <h2 style="margin: 0;">Информация о заявке</h2>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                @if($application->status !== 'completed')
                <select id="status-select" class="form-control" style="width: 150px;">
                    <option value="new" {{ $application->status == 'new' ? 'selected' : '' }}>Новая</option>
                    <option value="assigned" {{ $application->status == 'assigned' ? 'selected' : '' }}>Назначена</option>
                    <option value="in_progress" {{ $application->status == 'in_progress' ? 'selected' : '' }}>В работе</option>
                </select>
                <button class="btn btn--primary" onclick="updateStatus()">Обновить статус</button>
                <button class="btn btn--success" onclick="showCompleteModal()">✓ Завершить заявку</button>
                @else
                <span class="status-badge status-completed" style="padding: 8px 16px; font-size: 14px;">✓ Заявка выполнена</span>
                @endif
            </div>
        </div>

        <!-- Статус заявки -->
        <div style="margin-bottom: 20px;">
            <span class="status-badge status-{{ $application->status }}" style="padding: 8px 16px; font-size: 14px;">
                @if($application->status == 'new') 🔵 Новая
                @elseif($application->status == 'assigned') 🟠 Назначена
                @elseif($application->status == 'in_progress') 🟡 В работе
                @elseif($application->status == 'completed') ✅ Выполнена
                @endif
            </span>

            @if($application->priority == 'high')
                <span class="status-badge" style="background-color: #dc3545; color: white; padding: 8px 16px; font-size: 14px; margin-left: 10px;">⚠️ Высокий приоритет</span>
            @elseif($application->priority == 'medium')
                <span class="status-badge" style="background-color: #ffc107; color: black; padding: 8px 16px; font-size: 14px; margin-left: 10px;">📊 Средний приоритет</span>
            @else
                <span class="status-badge" style="background-color: #28a745; color: white; padding: 8px 16px; font-size: 14px; margin-left: 10px;">📉 Низкий приоритет</span>
            @endif
        </div>

        <!-- Детали заявки -->
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
            <div style="background: #f8f9fa; padding: 15px; border-radius: 5px;">
                <label style="font-weight: bold; color: #666; display: block; margin-bottom: 5px;">Тип аварии:</label>
                <p style="margin: 0; font-size: 16px;">{{ $application->type }}</p>
            </div>
            <div style="background: #f8f9fa; padding: 15px; border-radius: 5px;">
                <label style="font-weight: bold; color: #666; display: block; margin-bottom: 5px;">Дата создания:</label>
                <p style="margin: 0; font-size: 16px;">{{ $application->created_at->format('d.m.Y H:i') }}</p>
            </div>
            <div style="background: #f8f9fa; padding: 15px; border-radius: 5px;">
                <label style="font-weight: bold; color: #666; display: block; margin-bottom: 5px;">Время в работе:</label>
                <p style="margin: 0; font-size: 16px;">
                    @php
                        $start = $application->created_at;
                        $end = $application->completed_at ?? now();
                        $diff = $start->diff($end);
                        echo $diff->format('%d дн %h ч %i мин');
                    @endphp
                </p>
            </div>
            <div style="grid-column: span 3; background: #f8f9fa; padding: 15px; border-radius: 5px;">
                <label style="font-weight: bold; color: #666; display: block; margin-bottom: 5px;">Адрес:</label>
                <p style="margin: 0; font-size: 16px;">{{ $application->address }}</p>
            </div>
            <div style="grid-column: span 3; background: #f8f9fa; padding: 15px; border-radius: 5px;">
                <label style="font-weight: bold; color: #666; display: block; margin-bottom: 5px;">Описание проблемы:</label>
                <p style="margin: 0; font-size: 16px;">{{ $application->description ?: 'Описание отсутствует' }}</p>
            </div>
            @if($application->status == 'completed' && $application->work_description)
            <div style="grid-column: span 3; background: #d4edda; padding: 15px; border-radius: 5px;">
                <label style="font-weight: bold; color: #155724; display: block; margin-bottom: 5px;">✅ Выполненные работы:</label>
                <p style="margin: 0; font-size: 16px; color: #155724;">{{ $application->work_description }}</p>
                @if($application->completion_comment)
                <p style="margin: 10px 0 0 0; font-size: 14px; color: #155724;"><strong>Комментарий:</strong> {{ $application->completion_comment }}</p>
                @endif
                @if($application->completed_at)
                <p style="margin: 5px 0 0 0; font-size: 14px; color: #155724;"><strong>Завершена:</strong> {{ \Carbon\Carbon::parse($application->completed_at)->format('d.m.Y H:i') }}</p>
                @endif
            </div>
            @endif
        </div>
    </div>

    <!-- Контактные данные -->
    <div class="card" style="margin-bottom: 20px;">
        <h2>Контактные данные</h2>
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
            <div style="background: #f8f9fa; padding: 15px; border-radius: 5px;">
                <label style="font-weight: bold; color: #666; display: block; margin-bottom: 5px;">ФИО:</label>
                <p style="margin: 0;">{{ $application->contact_fio }}</p>
            </div>
            <div style="background: #f8f9fa; padding: 15px; border-radius: 5px;">
                <label style="font-weight: bold; color: #666; display: block; margin-bottom: 5px;">Телефон:</label>
                <p style="margin: 0;">{{ $application->contact_phone }}</p>
            </div>
            <div style="background: #f8f9fa; padding: 15px; border-radius: 5px;">
                <label style="font-weight: bold; color: #666; display: block; margin-bottom: 5px;">Email:</label>
                <p style="margin: 0;">{{ $application->contact_email ?: 'Не указан' }}</p>
            </div>
        </div>
    </div>

    <!-- Назначение бригады -->
    <div class="card" style="margin-bottom: 20px;">
        <h2>Назначение бригады</h2>

        @if($application->assigned_brigade_id)
            <div style="background: #d4edda; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                <h3 style="margin: 0 0 10px 0; color: #155724;">Назначенная бригада</h3>
                <p><strong>Название:</strong> {{ $application->brigade->name }}</p>
                <p><strong>Специализация:</strong> {{ $application->brigade->specialization }}</p>
                <p><strong>Контакты:</strong> {{ $application->brigade->contacts }}</p>
                <p><strong>Состав:</strong> {{ implode(', ', $application->brigade->members ?? []) }}</p>
                @if($application->status !== 'completed')
                <button class="btn btn--outline" onclick="unassignBrigade()" style="margin-top: 10px;">Отменить назначение</button>
                @endif
            </div>
        @endif

        @if($application->status !== 'completed')
        <div style="display: flex; gap: 20px; align-items: flex-end;">
            <div style="flex: 1;">
                <label for="brigade-select">Выберите бригаду</label>
                <select id="brigade-select" class="form-control">
                    <option value="">-- Выберите бригаду --</option>
                    @foreach($brigades as $brigade)
                        <option value="{{ $brigade->id }}" {{ $application->assigned_brigade_id == $brigade->id ? 'selected' : '' }}>
                            {{ $brigade->name }} ({{ $brigade->specialization }}) -
                            @if($brigade->status == 'free') Свободна
                            @elseif($brigade->status == 'busy') Занята
                            @elseif($brigade->status == 'on_way') В пути
                            @else На объекте
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn--primary" onclick="assignBrigade()">Назначить бригаду</button>
        </div>
        @endif
    </div>

    <!-- Фотографии -->
    @if($application->photos && count($application->photos) > 0)
    <div class="card" style="margin-bottom: 20px;">
        <h2>Фотографии</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px;">
            @foreach($application->photos as $photo)
            <div style="position: relative; border-radius: 5px; overflow: hidden; cursor: pointer;" onclick="openPhoto('{{ asset('storage/'.$photo) }}')">
                <img src="{{ asset('storage/'.$photo) }}" alt="Фото" style="width: 100%; height: 150px; object-fit: cover;">
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- История статусов -->
    @if($application->status_history)
    <div class="card">
        <h2>История статусов</h2>
        <div style="position: relative; padding-left: 20px;">
            @foreach($application->status_history as $history)
            <div style="position: relative; padding: 10px 0 10px 20px; border-left: 2px solid #007bff; margin-left: 15px;">
                <div style="position: absolute; left: -8px; top: 15px; width: 12px; height: 12px; border-radius: 50%; background-color: #007bff;"></div>
                <div style="font-size: 12px; color: #666;">{{ \Carbon\Carbon::parse($history['timestamp'])->format('d.m.Y H:i') }}</div>
                <div style="margin-top: 5px;">
                    <strong>
                        @if($history['status'] == 'new') 🔵 Новая
                        @elseif($history['status'] == 'assigned') 🟠 Назначена
                        @elseif($history['status'] == 'in_progress') 🟡 В работе
                        @elseif($history['status'] == 'completed') ✅ Выполнена
                        @endif
                    </strong>
                    @if(isset($history['comment']))
                        <br><small>{{ $history['comment'] }}</small>
                    @endif
                    @if(isset($history['work_description']) && $history['status'] == 'completed')
                        <br><small><strong>Выполненные работы:</strong> {{ $history['work_description'] }}</small>
                    @endif
                    <br><small style="color: #999;">{{ $history['user'] ?? 'Система' }}</small>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<!-- Модальное окно завершения заявки -->
<div id="complete-modal" class="modal" style="display: none;">
    <div class="modal-content" style="max-width: 500px;">
        <span class="close" onclick="closeCompleteModal()">&times;</span>
        <h2>✓ Завершение заявки</h2>

        <form id="complete-form" onsubmit="event.preventDefault(); completeApplication();">
            <div class="form-group">
                <label for="work-description">Выполненные работы *</label>
                <textarea id="work-description" class="form-control" rows="4" placeholder="Опишите, какие работы были выполнены..." required></textarea>
            </div>

            <div class="form-group">
                <label for="completion-comment">Комментарий (необязательно)</label>
                <textarea id="completion-comment" class="form-control" rows="2" placeholder="Дополнительные комментарии..."></textarea>
            </div>

            <div class="form-group">
                <label for="completion-time">Время завершения</label>
                <input type="datetime-local" id="completion-time" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}">
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                <button type="button" class="btn btn--outline" onclick="closeCompleteModal()">Отмена</button>
                <button type="submit" class="btn btn--success">✓ Завершить заявку</button>
            </div>
        </form>
    </div>
</div>

<style>
    .card {
        background: white;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .form-control {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
    }

    .btn {
        padding: 8px 16px;
        border-radius: 4px;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s;
        border: 2px solid transparent;
        text-decoration: none;
        display: inline-block;
    }

    .btn--primary {
        background: #007bff;
        color: white;
    }

    .btn--primary:hover {
        background: #0056b3;
    }

    .btn--success {
        background: #28a745;
        color: white;
    }

    .btn--success:hover {
        background: #218838;
    }

    .btn--outline {
        background: transparent;
        border-color: #007bff;
        color: #007bff;
    }

    .btn--outline:hover {
        background: #007bff;
        color: white;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-new { background-color: #e3f2fd; color: #1976d2; }
    .status-assigned { background-color: #fff3e0; color: #f57c00; }
    .status-in_progress { background-color: #fff3cd; color: #856404; }
    .status-completed { background-color: #d4edda; color: #155724; }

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
</style>
@endsection

@push('scripts')
<script>
    const csrfToken = '{{ csrf_token() }}';
    const applicationId = {{ $application->id }};

    // Обновление статуса
    async function updateStatus() {
        const status = document.getElementById('status-select').value;

        try {
            const response = await fetch(`/dispatcher/applications/${applicationId}/status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ status })
            });

            const result = await response.json();

            if (result.success) {
                alert('Статус успешно обновлен');
                location.reload();
            } else {
                alert(result.message || 'Ошибка обновления статуса');
            }
        } catch (error) {
            console.error('Ошибка:', error);
            alert('Ошибка обновления статуса');
        }
    }

    // Назначение бригады
    async function assignBrigade() {
        const brigadeId = document.getElementById('brigade-select').value;

        if (!brigadeId) {
            alert('Выберите бригаду');
            return;
        }

        try {
            const response = await fetch(`/dispatcher/applications/${applicationId}/assign`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ brigade_id: brigadeId })
            });

            const result = await response.json();

            if (result.success) {
                alert('Бригада успешно назначена');
                location.reload();
            } else {
                alert(result.message || 'Ошибка назначения бригады');
            }
        } catch (error) {
            console.error('Ошибка:', error);
            alert('Ошибка назначения бригады');
        }
    }

    // Отмена назначения бригады
    async function unassignBrigade() {
        if (!confirm('Вы уверены, что хотите отменить назначение бригады?')) {
            return;
        }

        try {
            const response = await fetch(`/dispatcher/applications/${applicationId}/unassign`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({})
            });

            const result = await response.json();

            if (result.success) {
                alert('Назначение бригады отменено');
                location.reload();
            } else {
                alert(result.message || 'Ошибка отмены назначения');
            }
        } catch (error) {
            console.error('Ошибка:', error);
            alert('Ошибка отмены назначения');
        }
    }

    // Показать модальное окно завершения
    function showCompleteModal() {
        document.getElementById('complete-modal').style.display = 'block';
    }

    // Закрыть модальное окно завершения
    function closeCompleteModal() {
        document.getElementById('complete-modal').style.display = 'none';
    }

    // Завершить заявку
    async function completeApplication() {
        const workDescription = document.getElementById('work-description').value;
        const completionComment = document.getElementById('completion-comment').value;
        const completionTime = document.getElementById('completion-time').value;

        if (!workDescription) {
            alert('Введите описание выполненных работ');
            return;
        }

        try {
            const response = await fetch(`/dispatcher/applications/${applicationId}/complete`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    work_description: workDescription,
                    completion_comment: completionComment,
                    completion_time: completionTime
                })
            });

            const result = await response.json();

            if (result.success) {
                alert('✅ Заявка успешно завершена');
                location.reload();
            } else {
                alert(result.message || 'Ошибка завершения заявки');
            }
        } catch (error) {
            console.error('Ошибка:', error);
            alert('Ошибка завершения заявки');
        }
    }

    // Открыть фото
    function openPhoto(url) {
        const modal = document.createElement('div');
        modal.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.9);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 10000;
            cursor: pointer;
        `;
        modal.innerHTML = `<img src="${url}" style="max-width: 90%; max-height: 90%; object-fit: contain;">`;
        modal.onclick = () => document.body.removeChild(modal);
        document.body.appendChild(modal);
    }

    // Закрытие модального окна при клике вне его
    window.addEventListener('click', function(event) {
        const modal = document.getElementById('complete-modal');
        if (event.target === modal) {
            closeCompleteModal();
        }
    });
</script>
@endpush
