<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <title>КП №6 - Адмінка</title>
  <link rel="stylesheet" href="styles.css">
  <style>
      /* Стилі спеціально для Адмін-панелі в блоці 5 */
      .accordion-input-item {
          background: #f9f9f9;
          border: 1px solid #ddd;
          padding: 10px;
          margin-bottom: 10px;
          border-radius: 5px;
      }
      .accordion-input-item input, 
      .accordion-input-item textarea {
          width: 100%;
          box-sizing: border-box;
          margin-bottom: 5px;
          padding: 8px;
          border: 1px solid #ccc;
          border-radius: 4px;
      }
      .btn {
          padding: 8px 15px;
          border: none;
          border-radius: 4px;
          cursor: pointer;
          font-weight: bold;
          color: white;
      }
      .btn-add { background-color: #4CAF50; }
      .btn-save { background-color: #2196F3; }
      .btn-del { background-color: #f44336; font-size: 12px; }
      
      .btn:hover { opacity: 0.9; }
  </style>
</head>
<body>

  <div class="grid-container">

    <div class="box b1">
        <div style="display: flex; justify-content: center; align-items: center; width: 100%; position: relative;">
            <h3 style="margin: 0; position: absolute; left: 0;">КП №6 (Admin)</h3>
            
            <nav style="display: flex; gap: 15px; align-items: center;">
                <div class="site-nav">
                    <a href="#">Стор. 1</a>
                    <a href="page2.php">Стор. 2 (Результат)</a>
                </div>
            </nav>
        </div>
    </div>

    <div class="box b2">
      <h3>Головна — блок 2</h3>
      <p>Тут багато тексту про цю сторінку.</p>
    </div>

    <div class="box b3"><h3>Головна — блок 3</h3><p>Текст про цю сторінку.</p></div>
    <div class="box b4"><h3>Головна — блок 4</h3><p>Текст...</p></div>

    <div class="box b5">
        <h3>Створення Акордеону (Admin)</h3>
        <p style="font-size: 12px; color: grey;">Додайте пункти та натисніть "Зберегти", щоб відправити їх на сервер.</p>
        
        <hr style="margin: 10px 0; border: 0; border-top: 1px solid #eee;">

        <div id="itemsContainer"></div>

        <div style="margin-top: 15px; display: flex; gap: 10px; flex-wrap: wrap;">
            <button onclick="addNewItem()" class="btn btn-add">+ Додати пункт</button>
            <button onclick="saveToServer()" class="btn btn-save">ЗБЕРЕГТИ НА СЕРВЕР</button>
        </div>
        
        <p id="statusMsg" style="margin-top: 10px; font-weight: bold;"></p>
    </div>

    <div class="box b6"><h3>Головна — блок 6</h3><p>Текст...</p></div>

    <div class="box b7">
      <div>© 2025</div>
      <h3>Комп'ютерний практикум №6</h3>
    </div>

  </div>

  <script>
    // 1. Функція додавання нового рядка (HTML)
    function addNewItem() {
        const container = document.getElementById('itemsContainer');
        const div = document.createElement('div');
        div.className = "accordion-input-item";
        
        div.innerHTML = `
            <input type="text" placeholder="Заголовок (напр. Питання 1)" class="acc-title">
            <textarea placeholder="Текст відповіді..." class="acc-content" rows="3"></textarea>
            <button onclick="this.parentElement.remove()" class="btn btn-del">Видалити цей пункт</button>
        `;
        container.appendChild(div);
    }

    // 2. Функція відправки на server.php
    function saveToServer() {
        const items = [];
        const blocks = document.querySelectorAll('.accordion-input-item');
        
        if (blocks.length === 0) {
            alert("Додайте хоча б один пункт!");
            return;
        }

        // Збираємо дані з полів
        blocks.forEach(div => {
            const title = div.querySelector('.acc-title').value.trim();
            const content = div.querySelector('.acc-content').value.trim();
            
            if(title && content) {
                items.push({ title: title, content: content });
            }
        });

        // Відправляємо
        fetch('server.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(items)
        })
        .then(res => res.json())
        .then(data => {
            const msgBox = document.getElementById('statusMsg');
            msgBox.innerText = data.message;
            
            if (data.status === 'success') {
                msgBox.style.color = 'green';
            } else {
                msgBox.style.color = 'red';
            }
        })
        .catch(err => {
            console.error(err);
            alert("Помилка з'єднання з сервером! Перевірте, чи запущено XAMPP.");
        });
    }
    
    // Додаємо один порожній пункт при запуску
    addNewItem();
  </script>

</body>
</html>