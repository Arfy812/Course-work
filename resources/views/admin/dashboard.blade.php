@extends('layouts.admin')

@section('title', 'Административная панель')

@section('content')
<div class="page">
        <nav class="navbar">
            <div class="container nav-container">
                <div class="logo">
                    <img src="{{ asset('images/logot.png') }}" alt="">
                    <p>МУП «Водоканал» Сергиев Посад</p>
                </div>
                <div class="nav-links">
                    <a href="{{ route('admin.dashboard') }}">Дашборд</a>
                    <a href="{{ route('admin.users') }}">Управление пользователями</a>
                    <a href="{{ route('admin.settings') }}">Настройки системы</a>
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Выйти</a>
                </div>
                <div class="burger-menu" onclick="toggleMobileMenu()">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
            <div class="mobile-menu">
                <a href="{{ route('admin.dashboard') }}">Дашборд</a>
                <a href="{{ route('admin.users') }}">Управление пользователями</a>
                <a href="{{ route('admin.settings') }}">Настройки системы</a>
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Выйти</a>
            </div>
        </nav>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>

        <main>
            @yield('content')
        </main>
    </div>
<div class="container" style="padding: 40px 0;">
    <h1>Административная панель</h1>

    <!-- Статистика -->
    <div class="dashboard-stats" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px;">
        <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 20px; border-radius: 10px; color: white;">
            <div style="font-size: 14px; opacity: 0.9;">Пользователей</div>
            <div style="font-size: 36px; font-weight: bold;">{{ $stats['total_users'] }}</div>
            <div style="font-size: 12px; margin-top: 5px;">Админов: {{ $stats['admin_users'] }} | Диспетчеров: {{ $stats['dispatcher_users'] }} | Пользователей: {{ $stats['regular_users'] }}</div>
        </div>

        <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); padding: 20px; border-radius: 10px; color: white;">
            <div style="font-size: 14px; opacity: 0.9;">Заявок</div>
            <div style="font-size: 36px; font-weight: bold;">{{ $stats['total_applications'] }}</div>
            <div style="font-size: 12px; margin-top: 5px;">Новых: {{ $stats['new_applications'] }} | В работе: {{ $stats['in_progress_applications'] }} | Завершено: {{ $stats['completed_applications'] }}</div>
        </div>

        <div class="stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); padding: 20px; border-radius: 10px; color: white;">
            <div style="font-size: 14px; opacity: 0.9;">Бригад</div>
            <div style="font-size: 36px; font-weight: bold;">{{ $stats['total_brigades'] }}</div>
            <div style="font-size: 12px; margin-top: 5px;">Активных заявок: {{ $stats['active_applications'] }}</div>
        </div>

        <div class="stat-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); padding: 20px; border-radius: 10px; color: white;">
            <div style="font-size: 14px; opacity: 0.9;">Система</div>
            <div style="font-size: 36px; font-weight: bold;">{{ round(memory_get_usage() / 1024 / 1024, 1) }} MB</div>
            <div style="font-size: 12px; margin-top: 5px;">Laravel {{ app()->version() }} | PHP {{ phpversion() }}</div>
        </div>
    </div>

    <div class="dashboard-grid">
        <!-- Последние заявки -->
        <div class="widget">
            <h3>Последние заявки</h3>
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
                        {{ $app->created_at->format('d.m.Y H:i') }} | {{ $app->user->fio ?? 'Неизвестно' }}
                    </div>
                </div>
                @empty
                <p>Нет заявок</p>
                @endforelse
            </div>
            <div style="margin-top: 15px; text-align: right;">
                <a href="#" onclick="showAllApplications()" class="btn btn-small">Все заявки →</a>
            </div>
        </div>

        <!-- Последние пользователи -->
        <div class="widget">
            <h3>Новые пользователи</h3>
            <div id="recent-users">
                @forelse($recentUsers as $user)
                <div class="user-item" style="padding: 10px; border-bottom: 1px solid #eee;">
                    <div style="display: flex; justify-content: space-between;">
                        <strong>{{ $user->fio }}</strong>
                        <span class="status-badge status-{{ $user->status }}">{{ $user->status === 'active' ? 'Активен' : 'Неактивен' }}</span>
                    </div>
                    <div style="font-size: 13px; color: #666;">{{ $user->email ?? 'Нет email' }} | {{ $user->phone }}</div>
                    <div style="font-size: 12px; color: #999; margin-top: 5px;">Роль: {{ $user->role }} | {{ $user->created_at->format('d.m.Y') }}</div>
                </div>
                @empty
                <p>Нет пользователей</p>
                @endforelse
            </div>
            <div style="margin-top: 15px; text-align: right;">
                <a href="{{ route('admin.users') }}" class="btn btn-small">Все пользователи →</a>
            </div>
        </div>

        <!-- Быстрые действия -->
        <div class="widget">
            <h3>Быстрые действия</h3>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                <a href="{{ route('admin.users') }}" class="btn">👥 Управление пользователями</a>
                <a href="{{ route('admin.settings') }}" class="btn">⚙️ Настройки системы</a>
                <button class="btn" onclick="showReportGenerator()">📊 Сформировать отчет</button>
                <button class="btn" onclick="showApplicationFilters()">🔍 Фильтр заявок</button>
                <button class="btn btn-danger" onclick="clearSystemCache()">🗑️ Очистить кэш</button>
            </div>
        </div>
    </div>
</div>

<!-- Модальное окно просмотра заявки -->
<div id="application-modal" class="modal">
    <div class="modal-content" style="max-width: 700px;">
        <span class="close" onclick="closeApplicationModal()">&times;</span>
        <h2>Детали заявки №<span id="app-id"></span></h2>

        <div id="application-details" style="margin: 20px 0;">
            <div class="detail-group" style="margin-bottom: 15px;">
                <label style="font-weight: bold;">Тип аварии:</label>
                <span id="app-type"></span>
            </div>
            <div class="detail-group" style="margin-bottom:
