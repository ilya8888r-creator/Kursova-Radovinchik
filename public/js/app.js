// Додаємо обробник події, який спрацьовує, коли документ повністю завантажений
document.addEventListener('DOMContentLoaded', function () {
    // Отримуємо елементи вводу та списку підказок з HTML
    const searchInput = document.getElementById('search-input');
    const suggestionsList = document.getElementById('suggestions');

    // Додаємо обробник події для введення тексту в поле пошуку
    searchInput.addEventListener('input', function () {
        const query = this.value.trim(); // Отримуємо значення з поля вводу та видаляємо пробіли

        // Перевіряємо, чи довжина запиту більше 1 символа
        if (query.length > 1) {
            // Надсилаємо запит на сервер для отримання підказок
            fetch(`/search-suggestions?query=${encodeURIComponent(query)}`)
                .then(response => {
                    // Перевіряємо, чи запит успішний
                    if (!response.ok) throw new Error('Помилка під час отримання даних');
                    return response.json(); // Повертаємо дані у форматі JSON
                })
                .then(data => {
                    // Очищення попередніх підказок
                    suggestionsList.innerHTML = '';

                    // Якщо немає підказок, відображаємо повідомлення
                    if (data.length === 0) {
                        suggestionsList.innerHTML = '<li>Нічого не знайдено</li>';
                        return;
                    }

                    // Додаємо нові підказки до списку
                    data.forEach(suggestion => {
                        const li = document.createElement('li'); // Створюємо новий елемент списку
                        li.textContent = suggestion; // Встановлюємо текст підказки
                        // Додаємо обробник події для кліку на підказку
                        li.addEventListener('click', function () {
                            searchInput.value = suggestion; // Вставка вибраної підказки в поле вводу
                            suggestionsList.innerHTML = ''; // Приховати підказки
                        });
                        suggestionsList.appendChild(li); // Додаємо елемент до списку
                    });
                })
                .catch(error => {
                    console.error('Помилка:', error); // Логування помилки в консолі
                });
        } else {
            // Очистити список, якщо введення занадто коротке
            suggestionsList.innerHTML = '';
        }
    });

    // Додаємо обробник події для кліку поза списком підказок — приховати їх
    document.addEventListener('click', function (e) {
        if (!suggestionsList.contains(e.target) && e.target !== searchInput) {
            suggestionsList.innerHTML = ''; // Очищення списку підказок
        }
    });
});