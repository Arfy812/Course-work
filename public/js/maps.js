// Функции для работы с картами

let addressMap, applicationMap;

// Инициализация карты для адреса
function initAddressMap() {
    if (typeof ymaps === 'undefined') {
        console.log('Yandex Maps API не загружена');
        return;
    }

    ymaps.ready(function() {
        addressMap = new ymaps.Map('address-map', {
            center: [56.3098, 38.1356], // Координаты Сергиева Посада
            zoom: 13
        });

        // Добавляем поиск
        const searchControl = new ymaps.control.SearchControl({
            options: {
                provider: 'yandex#search',
                noPlacemark: true
            }
        });
        addressMap.controls.add(searchControl);

        // Обработка выбора результата поиска
        searchControl.events.add('resultselect', function(e) {
            const results = searchControl.getResultsArray();
            const selected = results[e.get('index')];
            document.getElementById('address').value = selected.properties.get('name');

            // Добавляем метку
            addressMap.geoObjects.removeAll();
            const placemark = new ymaps.Placemark(selected.geometry.getCoordinates(), {
                balloonContent: selected.properties.get('name')
            });
            addressMap.geoObjects.add(placemark);
            addressMap.setCenter(selected.geometry.getCoordinates(), 16);
        });
    });
}

// Поиск адреса
function searchAddress(query) {
    if (query.length < 3) {
        document.getElementById('address-suggestions').style.display = 'none';
        return;
    }

    if (!addressMap) return;

    // Используем геокодер Яндекса
    ymaps.geocode(query).then(function(res) {
        const suggestions = res.geoObjects.toArray();
        const suggestionsDiv = document.getElementById('address-suggestions');

        suggestionsDiv.innerHTML = '';
        suggestionsDiv.style.display = 'block';

        suggestions.slice(0, 5).forEach(suggestion => {
            const div = document.createElement('div');
            div.style.padding = '8px';
            div.style.cursor = 'pointer';
            div.style.borderBottom = '1px solid #eee';
            div.textContent = suggestion.properties.get('name');

            div.onclick = function() {
                document.getElementById('address').value = suggestion.properties.get('name');
                suggestionsDiv.style.display = 'none';

                const coords = suggestion.geometry.getCoordinates();
                addressMap.setCenter(coords, 16);
                addressMap.geoObjects.removeAll();

                const placemark = new ymaps.Placemark(coords, {
                    balloonContent: suggestion.properties.get('name')
                });
                addressMap.geoObjects.add(placemark);
            };

            suggestionsDiv.appendChild(div);
        });
    });
}

// Инициализация карты для заявки
function initApplicationMap(lat, lng) {
    if (typeof ymaps === 'undefined') {
        console.log('Yandex Maps API не загружена');
        return;
    }

    ymaps.ready(function() {
        if (applicationMap) {
            applicationMap.destroy();
        }

        const mapElement = document.getElementById('application-map');
        if (!mapElement) return;

        applicationMap = new ymaps.Map('application-map', {
            center: [lat || 56.3098, lng || 38.1356],
            zoom: 15
        });

        if (lat && lng) {
            const placemark = new ymaps.Placemark([lat, lng], {
                balloonContent: document.getElementById('detail-address')?.textContent || 'Местоположение'
            });
            applicationMap.geoObjects.add(placemark);
            applicationMap.setCenter([lat, lng], 15);
        }
    });
}
