<?php
// server.php - наш "мозок"

// 1. Вказуємо файл, де будуть жити дані
$filename = 'data.json';

// 2. Якщо прийшов запит на ОТРИМАННЯ даних (для Сторінки 2)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (file_exists($filename)) {
        echo file_get_contents($filename);
    } else {
        echo "[]"; // Якщо файлу ще немає, віддаємо порожній список
    }
    exit;
}

// 3. Якщо прийшов запит на ЗБЕРЕЖЕННЯ даних (зі Сторінки 1)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Отримуємо "сирі" дані, які прислав JS
    $json = file_get_contents('php://input');
    
    // Перевіряємо, чи дані нормальні
    $data = json_decode($json);
    
    if ($data) {
        // Записуємо їх у файл data.json
        file_put_contents($filename, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        echo json_encode(["status" => "success", "message" => "Дані збережено!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Помилка даних"]);
    }
    exit;
}
?>