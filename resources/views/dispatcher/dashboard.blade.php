@extends('layouts.dispatcher')

@section('title', 'Панель диспетчера')

@section('content')
<div class="container" style="padding: 40px 0;">
    <h1>Панель диспетчера</h1>

    <!-- Статистика -->
    <div class="dashboard-stats" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px;">
        <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 20px; border-radius: 10px; color: white;">
            <div style="font-size: 14px; opacity: 0.9;">Новые заявки</div>
            <div style="font-size: 36px; font-weight: bold;">{{ $stats['new'] }}</div>
        </div>

        <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); padding: 20px; border-radius: 10px; color: white;">
            <div style="font-size: 14px; opacity: 0.9;">В работе</div>
            <div style="font-size: 36px; font-weight: bold;">{{ $stats['in_progress'] }}</div>
        </div>

        <div class="stat-card" style="background: linear-gradient(135deg, #ff0844 0%, #ffb199 100%); padding: 20px; border-radius: 10px; color: white;">
            <div style="font-size: 14px; opacity: 0.9;">Критические</div>
            <div style="font-size: 36px; font-weight: bold;">{{ $stats['critical'] }}</div>
        </div>

        <div class="stat-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); padding: 20px; border-radius: 10px; color: white;">
            <div style="font-size: 14px; opacity: 0.9;">Свободные бригады</div>
            <div style="font-size: 36px; font-weight: bold;">{{ $stats['free_brigades'] }}</div>
        </div>
    </div>

    <div class="dashboard-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 30px;">
        <!-- Последние заявки -->
        <div class="widget" style="background: white; border-radius: 8px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid #f0f0f0;">Последние заявки</h3>
            <div id="recent-applications">
                @forelse($recentApplications as $app)
                <div class="application-item" style="padding: 10px; border-bottom: 1px solid #eee; cursor: pointer;" onclick="window.location.href='/dispatcher/applications/{{ $app->id }}'">
                    <div style="display: flex; justify-content: space-between;">
                        <strong>#{{ $app->id }} - {{ $app->type }}</strong>
                        <span class="status-badge status-{{ $app->status }}">
                            @switch($app->status)
                                @case('new') Новая @break
                                @case('assigned') Назначена @break
                                @case('in_progress') В работе @break
                                @case('completed') Выполнена @break
                            @endswitch
                        </span>
                    </div>
                    <div style="font-size: 13px; color: #666;">{{ $app->address }}</div>
                    <div style="font-size: 12px; color: #999; margin-top: 5px;">
                        {{ $app->created_at->format('d.m.Y H:i') }} | {{ $app->contact_fio }}
                    </div>
                </div>
                @empty
                <p>Нет заявок</p>
                @endforelse
            </div>
        </div>

        <!-- Статусы бригад -->
        <div class="widget" style="background: white; border-radius: 8px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid #f0f0f0;">Статусы бригад</h3>
            <div id="brigade-statuses">
                @forelse($brigades as $brigade)
                <div class="brigade-item" style="padding: 10px; border-bottom: 1px solid #eee;">
                    <div style="display: flex; justify-content: space-between;">
                        <strong>{{ $brigade->name }}</strong>
                        <span class="status-badge status-{{ $brigade->status }}">
                            @switch($brigade->status)
                                @case('free') Свободна @break
                                @case('busy') Занята @break
                                @case('on_way') В пути @break
                                @case('on_site') На объекте @break
                            @endswitch
                        </span>
                    </div>
                    <div style="font-size: 13px; color: #666;">{{ $brigade->specialization }}</div>
                    <div style="font-size: 12px; color: #999;">{{ $brigade->contacts }}</div>
                </div>
                @empty
                <p>Нет бригад</p>
                @endforelse
            </div>
            <div style="margin-top: 15px; text-align: right;">
                <a href="{{ route('dispatcher.brigades') }}" class="btn btn--small">Управление бригадами →</a>
            </div>
        </div>
    </div>

    <!-- Критические заявки -->
    <div class="card" style="background: white; border-radius: 8px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <h3 style="margin-top: 0; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid #f0f0f0;">⚠️ Критические заявки</h3>
        <div id="critical-applications">
            <div style="text-align: center; padding: 20px;">Загрузка...</div>
        </div>
    </div>
</div>

<style>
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
    .status-free { background-color: #d4edda; color: #155724; }
    .status-busy { background-color: #f8d7da; color: #721c24; }
    .status-on_way { background-color: #fff3cd; color: #856404; }
    .status-on_site { background-color: #cce5ff; color: #004085; }
</style>
@endsection

@push('scripts')
<script>
    const csrfToken = '{{ csrf_token() }}';

    document.addEventListener('DOMContentLoaded', function() {
        loadCriticalApplications();
    });

    async function loadCriticalApplications() {
        try {
            const response = await fetch('{{ route("dispatcher.applications.critical") }}');
            const applications = await response.json();

            const container = document.getElementById('critical-applications');

            if (applications.length === 0) {
                container.innerHTML = '<p style="text-align: center; color: #666;">Нет критических заявок</p>';
                return;
            }

            let html = '';
            applications.forEach(app => {
                const timeDiff = Math.floor((new Date() - new Date(app.created_at)) / (1000 * 60));

                html += `
                    <div class="application-item" style="padding: 15px; border-left: 4px solid #dc3545; background: #fff5f5; margin-bottom: 10px; border-radius: 4px;">
                        <div style="display: flex; justify-content: space-between;">
                            <strong>Заявка №${app.id} - ${app.type}</strong>
                            <span style="color: #dc3545; font-weight: bold;">КРИТИЧЕСКАЯ</span>
                        </div>
                        <div style="margin: 5px 0;">${app.address}</div>
                        <div style="display: flex; gap: 20px; font-size: 13px; color: #666;">
                            <span>⏱ ${timeDiff} мин назад</span>
                            <span>📞 ${app.contact_phone}</span>
                            <span>👤 ${app.contact_fio}</span>
                        </div>
                        <button class="btn btn--danger" onclick="assignBrigade(${app.id})" style="margin-top: 10px;">Срочно назначить бригаду</button>
                    </div>
                `;
            });

            container.innerHTML = html;
        } catch (error) {
            console.error('Ошибка загрузки критических заявок:', error);
            document.getElementById('critical-applications').innerHTML = '<p style="color: red;">Ошибка загрузки</p>';
        }
    }

    function viewApplication(id) {
        alert('Просмотр заявки ' + id);
    }

    function assignBrigade(id) {
        alert('Назначение бригады на заявку ' + id);
    }
</script>
@endpush
