<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <title>КП №6 - Результат (Акордеон)</title>
  <link rel="stylesheet" href="styles.css">
  <style>
      /* --- СТИЛІ ДЛЯ АКОРДЕОНУ (Handmade) --- */
      /* Це замість Bootstrap, щоб виконати умову завдання */
      
      .my-accordion {
          border: 1px solid #ddd;
          border-radius: 5px;
          overflow: hidden;
      }

      .acc-item {
          border-bottom: 1px solid #ddd;
      }
      .acc-item:last-child {
          border-bottom: none;
      }

      /* Заголовок (Кнопка) */
      .acc-header {
          background-color: #f1f1f1;
          color: #333;
          cursor: pointer;
          padding: 15px;
          width: 100%;
          border: none;
          text-align: left;
          outline: none;
          font-size: 16px;
          font-weight: bold;
          transition: 0.3s;
          display: flex;
          justify-content: space-between;
          align-items: center;
      }

      /* Ефект при наведенні */
      .acc-header:hover, .acc-header.active {
          background-color: #e2e2e2;
          color: #000;
      }

      /* Плюсик/Мінус справа */
      .acc-header::after {
          content: '+'; 
          font-size: 20px;
          color: #777;
          float: right;
      }
      
      .acc-header.active::after {
          content: '-'; /* Міняємо на мінус, коли відкрито */
      }

      /* Контент (Текст) - спочатку схований */
      .acc-body {
          padding: 0 15px;
          background-color: white;
          max-height: 0; /* Сховано */
          overflow: hidden;
          transition: max-height 0.3s ease-out; /* Плавна анімація */
      }
      
      .acc-body p {
          padding: 15px 0;
          margin: 0;
          line-height: 1.5;
      }
  </style>
</head>
<body>

  <div class="grid-container">

    <div class="box b1">
        <div style="display: flex; justify-content: center; align-items: center; width: 100%; position: relative;">
            <h3 style="margin: 0; position: absolute; left: 0;">КП №6 (User)</h3>
            <nav style="display: flex; gap: 15px; align-items: center;">
                <div class="site-nav">
                    <a href="page1.php">Стор. 1 (Admin)</a>
                    <a href="#">Стор. 2</a>
                </div>
            </nav>
        </div>
    </div>

    <div class="box b2"><h3>Головна — блок 2</h3><p>Інфо...</p></div>
    <div class="box b3"><h3>Головна — блок 3</h3><p>Інфо...</p></div>
    <div class="box b4"><h3>Головна — блок 4</h3><p>Інфо...</p></div>

    <div class="box b5">
        <h3>Акордеон (Результат)</h3>
        <p style="font-size: 12px; color: grey;">Дані завантажуються з сервера автоматично.</p>
        <hr>
        
        <div id="accordionContainer">Завантаження...</div>
    </div>

    <div class="box b6"><h3>Головна — блок 6</h3><p>Інфо...</p></div>
    <div class="box b7"><div>© 2025</div><h3>КП №6</h3></div>

  </div>

  <script>
    // --- ГОЛОВНА МАГІЯ (AJAX + DOM) ---

    // Функція, яка завантажує дані з data.json
    async function loadData() {
        try {
            // Робимо запит на server.php (метод GET)
            let response = await fetch('server.php');
            
            if (response.ok) {
                let data = await response.json();
                renderAccordion(data);
            }
        } catch (err) {
            console.error("Помилка завантаження:", err);
        }
    }

    // Функція, яка малює HTML
    function renderAccordion(items) {
        const container = document.getElementById('accordionContainer');
        
        // Якщо даних немає
        if (items.length === 0) {
            container.innerHTML = "<p>Поки немає записів.</p>";
            return;
        }

        // Щоб акордеон не "миготів" при оновленні, перевіримо, чи змінилися дані,
        // але для простоти будемо просто перемальовувати контент, 
        // якщо користувач зараз нічого не клікає.
        // Для цієї лаби найпростіше: очистити і намалювати заново.
        
        // (Але є нюанс: якщо ми просто очистимо, закриється те, що користувач читав.
        // Тому ми будемо оновлювати тільки якщо змінилася кількість пунктів або це перше завантаження).
        
        // Спрощений варіант для лаби:
        // Ми просто будуємо HTML рядок
        let html = '<div class="my-accordion">';
        
        items.forEach((item, index) => {
            html += `
                <div class="acc-item">
                    <button class="acc-header" onclick="toggleAccordion(this)">
                        ${item.title}
                    </button>
                    <div class="acc-body">
                        <p>${item.content}</p>
                    </div>
                </div>
            `;
        });
        html += '</div>';

        // Вставляємо тільки якщо контент змінився (щоб не збивати відкриті вкладки)
        // Це проста перевірка на довжину тексту
        if (container.innerHTML !== html && !document.querySelector('.acc-header.active')) {
             container.innerHTML = html;
        } else if (!container.hasChildNodes()) {
             container.innerHTML = html;
        }
    }

    // Функція відкривання/закривання (Логіка Акордеону)
    window.toggleAccordion = function(btn) {
        // Перемикаємо клас active на кнопці
        btn.classList.toggle("active");
        
        // Знаходимо сусідній блок з текстом
        var panel = btn.nextElementSibling;
        
        // Якщо відкрито - закриваємо, і навпаки
        if (panel.style.maxHeight) {
            panel.style.maxHeight = null;
        } else {
            // Закрити інші (якщо треба "справжній" акордеон, де тільки 1 відкритий)
            // document.querySelectorAll('.acc-body').forEach(el => el.style.maxHeight = null);
            // document.querySelectorAll('.acc-header').forEach(el => el.classList.remove('active'));
            // (Вище 2 рядки можна розкоментувати, якщо треба строгий акордеон)
            
            // Відкриваємо поточний
            // btn.classList.add("active"); // Повертаємо клас
            panel.style.maxHeight = panel.scrollHeight + "px";
        }
    }

    // Запускаємо завантаження одразу
    loadData();

    // І запускаємо "слухача" кожні 2 секунди (пункт "е" завдання)
    setInterval(loadData, 2000);

  </script>

</body>
</html>