// Функции для работы с заявками

let applicationUploadedFiles = [];
let selectedEmergencyType = null;

// Выбор типа аварии
function selectEmergencyType(type, element) {
    // Снимаем выделение со всех элементов
    document.querySelectorAll('.emergency-type').forEach(el => {
        el.classList.remove('selected');
        el.style.backgroundColor = '';
        el.style.borderColor = '';
    });

    // Добавляем выделение к выбранному элементу
    element.classList.add('selected');
    element.style.backgroundColor = '#e3f2fd';
    element.style.borderColor = '#0066cc';

    selectedEmergencyType = type;
}

// Переход к следующему шагу
function nextStep(stepNumber) {
    // Проверяем, выбран ли тип аварии на первом шаге
    if (stepNumber === 2 && !selectedEmergencyType) {
        showNotification('Пожалуйста, выберите тип аварии', 'error');
        return;
    }

    // Переключаем шаги
    document.querySelectorAll('.step').forEach(step => {
        step.classList.remove('active');
    });

    document.getElementById(`step-${stepNumber}`).classList.add('active');

    // Обновляем сводку на последнем шаге
    if (stepNumber === 5) {
        updateApplicationSummary();
    }
}

// Переход к предыдущему шагу
function prevStep(stepNumber) {
    document.querySelectorAll('.step').forEach(step => {
        step.classList.remove('active');
    });
    document.getElementById(`step-${stepNumber}`).classList.add('active');
}

// Обновление сводки заявки
function updateApplicationSummary() {
    const address = document.getElementById('address').value;
    const fio = document.getElementById('contact-fio').value;
    const phone = document.getElementById('contact-phone').value;
    const email = document.getElementById('contact-email').value;
    const description = document.getElementById('problem-description').value;

    let summaryHTML = `
        <p><strong>Тип аварии:</strong> ${selectedEmergencyType || 'Не выбран'}</p>
        <p><strong>Адрес:</strong> ${address || 'Не указан'}</p>
        <p><strong>ФИО:</strong> ${fio || 'Не указано'}</p>
        <p><strong>Телефон:</strong> ${phone || 'Не указан'}</p>
        <p><strong>Email:</strong> ${email || 'Не указан'}</p>
        <p><strong>Описание проблемы:</strong> ${description || 'Не указано'}</p>
    `;

    document.getElementById('application-summary').innerHTML = summaryHTML;

    const photosSummary = document.getElementById('photos-summary');
    if (applicationUploadedFiles.length > 0) {
        photosSummary.innerHTML = `<p><strong>Прикрепленные файлы:</strong> ${applicationUploadedFiles.length} файл(ов)</p>`;
    } else {
        photosSummary.innerHTML = '';
    }
}

// Отправка заявки
async function submitApplication() {
    const address = document.getElementById('address').value;
    const fio = document.getElementById('contact-fio').value;
    const phone = document.getElementById('contact-phone').value;
    const email = document.getElementById('contact-email').value;
    const description = document.getElementById('problem-description').value;

    if (!selectedEmergencyType || !address || !fio || !phone) {
        showNotification('Пожалуйста, заполните все обязательные поля', 'error');
        return;
    }

    const formData = new FormData();
    formData.append('type', selectedEmergencyType);
    formData.append('address', address);
    formData.append('contact_fio', fio);
    formData.append('contact_phone', phone);
    formData.append('contact_email', email);
    formData.append('description', description);

    // Добавляем фотографии
    applicationUploadedFiles.forEach((file, index) => {
        formData.append(`photos[${index}]`, file);
    });

    try {
        const response = await fetch('/applications', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': getCsrfToken()
            },
            body: formData
        });

        const data = await response.json();

        if (response.ok) {
            showNotification('Заявка успешно создана!');
            setTimeout(() => {
                window.location.href = '/user/profile';
            }, 1500);
        } else {
            showNotification(data.message || 'Ошибка создания заявки', 'error');
        }
    } catch (error) {
        console.error('Ошибка:', error);
        showNotification('Ошибка соединения', 'error');
    }
}

// Предпросмотр файлов
function previewFiles(files) {
    const preview = document.getElementById('file-preview');
    preview.innerHTML = '';
    applicationUploadedFiles = Array.from(files);

    for (let i = 0; i < files.length; i++) {
        const file = files[i];

        // Проверяем размер файла (максимум 5MB)
        if (file.size > 5 * 1024 * 1024) {
            showNotification(`Файл "${file.name}" слишком большой. Максимальный размер: 5MB`, 'error');
            continue;
        }

        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'photo-item';
                div.innerHTML = `
                    <img src="${e.target.result}" alt="Preview">
                    <div class="remove-photo" onclick="removeFile(${i})">×</div>
                `;
                preview.appendChild(div);
            };
            reader.readAsDataURL(file);
        } else {
            showNotification(`Файл "${file.name}" не является изображением`, 'error');
        }
    }
}

// Удаление файла
function removeFile(index) {
    applicationUploadedFiles.splice(index, 1);
    // Перерисовываем превью
    const preview = document.getElementById('file-preview');
    preview.innerHTML = '';

    applicationUploadedFiles.forEach((file, i) => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const div = document.createElement('div');
            div.className = 'photo-item';
            div.innerHTML = `
                <img src="${e.target.result}" alt="Preview">
                <div class="remove-photo" onclick="removeFile(${i})">×</div>
            `;
            preview.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
}
