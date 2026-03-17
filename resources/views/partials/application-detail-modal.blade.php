<div id="application-detail-modal" class="modal">
    <div class="modal-content" style="max-width: 800px;">
        <span class="close" onclick="closeApplicationDetail()">&times;</span>
        <h2>Детали заявки №<span id="detail-application-id"></span></h2>

        <div class="progress-container">
            <div class="progress-bar" id="application-progress-bar" style="width: 0%">0%</div>
        </div>

        <div class="progress-steps">
            <div class="progress-step">
                <div class="step-circle" id="step-1-circle">1</div>
                <div class="step-label">Подана</div>
            </div>
            <div class="progress-step">
                <div class="step-circle" id="step-2-circle">2</div>
                <div class="step-label">Назначена</div>
            </div>
            <div class="progress-step">
                <div class="step-circle" id="step-3-circle">3</div>
                <div class="step-label">В работе</div>
            </div>
            <div class="progress-step">
                <div class="step-circle" id="step-4-circle">4</div>
                <div class="step-label">Выполнена</div>
            </div>
        </div>

        <div class="application-details">
            <div class="detail-section">
                <h4>Основная информация</h4>
                <p><strong>Тип аварии:</strong> <span id="detail-type"></span></p>
                <p><strong>Приоритет:</strong> <span id="detail-priority"></span></p>
                <p><strong>Статус:</strong> <span id="detail-status"></span></p>
                <p><strong>Дата подачи:</strong> <span id="detail-created"></span></p>
            </div>

            <div class="detail-section">
                <h4>Контактные данные</h4>
                <p><strong>ФИО:</strong> <span id="detail-fio"></span></p>
                <p><strong>Телефон:</strong> <span id="detail-phone"></span></p>
                <p><strong>Email:</strong> <span id="detail-email"></span></p>
            </div>

            <div class="detail-section" style="grid-column: 1 / -1;">
                <h4>Адрес и описание</h4>
                <p><strong>Адрес:</strong> <span id="detail-address"></span></p>
                <p><strong>Описание проблемы:</strong></p>
                <p id="detail-description"></p>
            </div>

            <div class="detail-section" style="grid-column: 1 / -1;">
                <h4>Назначенная бригада</h4>
                <p id="detail-brigade">Не назначена</p>
                <p id="detail-brigade-contacts"></p>
            </div>
        </div>

        <div class="detail-section" style="grid-column: 1 / -1;">
            <h4>Прикрепленные фотографии</h4>
            <div id="detail-photos" class="photo-gallery"></div>
        </div>

        <div class="timeline">
            <h4>История статусов</h4>
            <div id="detail-timeline"></div>
        </div>

        <div class="application-actions">
            <button class="btn btn-danger" onclick="closeApplicationDetail()">❌ Закрыть</button>
        </div>
    </div>
</div>
