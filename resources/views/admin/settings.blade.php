@extends('layouts.admin')

@section('title', 'Настройки системы')

@section('content')
<div class="container" style="padding: 40px 0;">
    <h1>Настройки системы</h1>

    <div class="card">
        <h2>Основные настройки</h2>
        <form id="system-settings-form">
            @csrf
            <div class="form-group">
                <label for="system-name">Название системы</label>
                <input type="text" id="system-name" value="МУП «Водоканал» Сергиев Посад" required>
            </div>

            <div class="form-group">
                <label for="system-email">Email для уведомлений</label>
                <input type="email" id="system-email" value="notifications@spvodokanal.ru">
            </div>

            <div class="form-group">
                <label for="system-phone">Контактный телефон</label>
                <input type="tel" id="system-phone" value="+7 (496) 540-00-00" required>
            </div>

            <button type="submit" class="btn">Сохранить настройки</button>
        </form>
    </div>

    <div class="card">
        <h2>Системные операции</h2>
        <div style="display: flex; flex-direction: column; gap: 10px;">
            <button class="btn" onclick="createBackup()">Создать резервную копию</button>
            <button class="btn" onclick="clearCache()">Очистить кэш</button>
        </div>
    </div>

    <div class="card">
        <h2>Логи системы</h2>
        <div id="system-logs" style="max-height: 300px; overflow-y: auto; background: #f5f5f5; padding: 15px; border-radius: 5px; font-family: monospace; font-size: 12px;">
            Загрузка...
        </div>
        <button class="btn" style="margin-top: 10px;" onclick="loadSystemLogs()">Обновить логи</button>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const csrfToken = '{{ csrf_token() }}';

    document.addEventListener('DOMContentLoaded', function() {
        loadSystemLogs();
    });

    async function loadSystemLogs() {
        try {
            const response = await fetch('{{ route("admin.system.logs") }}');
            const data = await response.json();

            const logs = data.logs || [];
            document.getElementById('system-logs').innerHTML = logs.join('<br>');
        } catch (error) {
            document.getElementById('system-logs').innerHTML = 'Ошибка загрузки логов';
        }
    }

    async function createBackup() {
        try {
            const response = await fetch('{{ route("admin.system.backup") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                }
            });
            const data = await response.json();
            alert(data.message);
        } catch (error) {
            alert('Ошибка создания резервной копии');
        }
    }

    async function clearCache() {
        try {
            const response = await fetch('{{ route("admin.system.clear-cache") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                }
            });
            const data = await response.json();
            alert(data.message);
        } catch (error) {
            alert('Ошибка очистки кэша');
        }
    }

    document.getElementById('system-settings-form').addEventListener('submit', async function(e) {
        e.preventDefault();
        alert('Настройки сохранены');
    });
</script>
@endpush
