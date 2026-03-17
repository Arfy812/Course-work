@extends('layouts.app')

@section('title', 'Подача заявки')

@push('styles')
<style>
    .step-form .step {
        display: none;
    }
    .step-form .step.active {
        display: block;
    }
    .emergency-types {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
        margin: 30px 0;
    }
    .emergency-type {
        text-align: center;
        padding: 20px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
    }
    .emergency-type:hover {
        border-color: #0066cc;
        background-color: #f5f9ff;
    }
    .emergency-type.selected {
        background-color: #e3f2fd;
        border-color: #0066cc;
    }
    .emergency-icon {
        font-size: 32px;
        margin-bottom: 10px;
    }
    .photo-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
        gap: 10px;
        margin-top: 10px;
    }
    .photo-item {
        position: relative;
        width: 100px;
        height: 100px;
        border: 1px solid #ddd;
        border-radius: 4px;
        overflow: hidden;
    }
    .photo-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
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
    <div class="step-form">
        <div class="card">
            <h2 style="text-align: center;">Подача заявки</h2>

            <div id="step-1" class="step active">
                <h3>Тип аварии</h3>
                <p>Выберите тип аварии из предложенных вариантов</p>

                <div class="emergency-types" id="emergency-types-container">
                    @php
                        $emergencyTypes = [
                            ['id' => 'pipe-burst', 'name' => 'Прорыв трубы', 'icon' => '💥'],
                            ['id' => 'no-water', 'name' => 'Нет воды', 'icon' => '🚱'],
                            ['id' => 'bad-quality', 'name' => 'Плохое качество воды', 'icon' => '🌊'],
                            ['id' => 'clog', 'name' => 'Засор', 'icon' => '🚽'],
                            ['id' => 'leak', 'name' => 'Протечка', 'icon' => '💧'],
                            ['id' => 'other', 'name' => 'Другое', 'icon' => '❓']
                        ];
                    @endphp

                    @foreach($emergencyTypes as $type)
                        <div class="emergency-type" data-type="{{ $type['id'] }}" onclick="selectEmergencyType('{{ $type['id'] }}', this)">
                            <div class="emergency-icon">{{ $type['icon'] }}</div>
                            <div>{{ $type['name'] }}</div>
                        </div>
                    @endforeach
                </div>

                <div class="form-navigation">
                    <a href="{{ route('user.profile') }}" class="btn">Отмена</a>
                    <button class="btn" onclick="nextStep(2)">Далее</button>
                </div>
            </div>

            <div id="step-2" class="step">
                <h3>Адрес аварии</h3>
                <p>Укажите точный адрес места аварии</p>

                <div class="form-group">
                    <label for="address">Адрес</label>
                    <input type="text" id="address" class="form-control" placeholder="Начните вводить адрес..." oninput="searchAddress(this.value)">
                    <div id="address-suggestions" class="suggestions-box"></div>
                </div>

                <div class="map-container">
                    <div id="address-map"></div>
                </div>

                <div class="form-navigation">
                    <button class="btn" onclick="prevStep(1)">Назад</button>
                    <button class="btn" onclick="nextStep(3)">Далее</button>
                </div>
            </div>

            <div id="step-3" class="step">
                <h3>Контактные данные</h3>
                <p>Укажите ваши контактные данные для связи</p>

                <div class="form-group">
                    <label for="contact-fio">ФИО *</label>
                    <input type="text" id="contact-fio" class="form-control" value="{{ auth()->user()->fio }}" required>
                </div>

                <div class="form-group">
                    <label for="contact-phone">Телефон *</label>
                    <input type="tel" id="contact-phone" class="form-control" value="{{ auth()->user()->phone }}" required>
                </div>

                <div class="form-group">
                    <label for="contact-email">Email (необязательно)</label>
                    <input type="email" id="contact-email" class="form-control" value="{{ auth()->user()->email }}">
                </div>

                <div class="form-navigation">
                    <button class="btn" onclick="prevStep(2)">Назад</button>
                    <button class="btn" onclick="nextStep(4)">Далее</button>
                </div>
            </div>

            <div id="step-4" class="step">
                <h3>Детали проблемы</h3>
                <p>Опишите подробно проблему и при необходимости прикрепите фото или видео</p>

                <div class="form-group">
                    <label for="problem-description">Подробное описание проблемы</label>
                    <textarea id="problem-description" class="form-control" rows="5" placeholder="Опишите проблему подробно..."></textarea>
                </div>

                <div class="form-group">
                    <label for="file-upload">Прикрепить фото/видео (до 5 файлов)</label>
                    <input type="file" id="file-upload" class="form-control" multiple accept="image/*,video/*" onchange="previewFiles(this.files)">
                    <div id="file-preview" class="photo-gallery"></div>
                </div>

                <div class="form-navigation">
                    <button class="btn" onclick="prevStep(3)">Назад</button>
                    <button class="btn" onclick="nextStep(5)">Далее</button>
                </div>
            </div>

            <div id="step-5" class="step">
                <h3>Подтверждение заявки</h3>
                <p>Проверьте правильность введенных данных перед отправкой</p>

                <div class="card" style="background-color: #f9f9f9;">
                    <h4>Сводка заявки</h4>
                    <div id="application-summary"></div>
                    <div id="photos-summary"></div>
                </div>

                <div class="form-navigation">
                    <button class="btn" onclick="prevStep(4)">Назад</button>
                    <button class="btn btn-primary" onclick="submitApplication()">Отправить заявку</button>
                </div>
            </div>
        </div>
    </div>
</div>

@csrf
@endsection

@push('scripts')
<script>
    const currentUserId = {{ auth()->id() }};
    const csrfToken = '{{ csrf_token() }}';
</script>
<script src="https://api-maps.yandex.ru/2.1/?apikey={{ env('YANDEX_MAPS_API_KEY', 'test') }}&lang=ru_RU"></script>
<script src="{{ asset('js/application.js') }}"></script>
<script src="{{ asset('js/maps.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(initAddressMap, 100);
    });
</script>
@endpush
