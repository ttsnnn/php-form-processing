<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    echo "<h2>Клієнт успішно зареєструвався</h2><br>Дані клієнта:<br><br>";

    foreach ($_POST as $key => $value) {
        echo "<b>$key</b>: $value <br>";
    }

    echo "<h2>Результат функцій для обробки масивів</h2>";

    $data = $_POST;

    // Функція 1: array_key_exists - Перевіряє, чи присутній в масиві вказаний ключ або індекс
    if(array_key_exists('user_name', $data)){
        echo "1. <b>array_key_exists</b>: Ключ знайдено.<br>";
    }

    // Функція 2: array_keys - Повертає всі або деяку підмножину ключів масиву
    $func_2 = array_keys($data);
    echo "2. <b>array_keys</b>: Назви полів форми: " . implode(", ", $func_2) . "<br>";

    // Функція 3: count - Підраховує кількість елементів масиву або щось в об'єкті
    $func_3 = count($data);
    echo "3. <b>count</b>: Всього елементів: $func_3<br>";

    // Функція 4: array_values - Вибирає всі значення масиву
    $func_4 = array_values($data);
    echo "4. <b>array_values</b>: Список значень без ключів: " . implode(", ", $func_4) . "<br>";

    // Функція 5: asort - Сортує масив, зберігаючи ключі
    asort($data);
    echo "5. <b>asort</b>: Масив відсортовано за значеннями<br>";
    echo "<h4>Структура масиву після сортування:</h4>";
    echo "<pre>";
    print_r($data);
    echo "</pre>";

    echo "<h2>Результат функцій для обробки рядків</h2>";

    $name = $_POST['user_name'];
    $email = $_POST['user_email'];

    // Функція 1: trim Видаляє початкові і кінцеві пробіли з рядка
    $name_trim = trim($name);
    echo "1. <b>trim</b>: Очищений рядок: $name_trim<br>";

    // Функція 2: mb_strtoupper Перетворює у "ВЕРХНІЙ РЕГІСТР"
    $change_word = mb_strtoupper($name);
    echo "2. <b>mb_strtoupper</b>: Перетворений рядок: $change_word<br>";

    // Функція 3: mb_strtolower Перетворює у "НИЖНІЙ РЕГІСТР"
    $change_word_2 = mb_strtolower($email);
    echo "3. <b>mb_strtolower</b>: Перетворений рядок: $change_word_2<br>";

    // Функція 4: str_word_count Підраховує кількість слів у рядку
    $count_words = str_word_count($name);
    echo "4. <b>str_word_count</b>: Кількість слів: $count_words<br>";

    // Функція 5: str_pad Доповнює рядок до заданої довжини інший рядком
    $new_name = str_pad($name, 20, "0", STR_PAD_RIGHT);
    echo "5. <b>str_pad</b>: Нова назва: $new_name";

    echo "<h2>Результат перевірки регулярними виразами</h2>";

    // Шаблон 1: Перевірка ПІБ
    $name_pattern = "/^[a-zA-Zа-яА-ЯіїєІЇЄ\s]+$/u";
    if (preg_match($name_pattern, $_POST['user_name'])) {
        echo "1. <b>ПІБ</b>: Формат правильний (тільки літери).<br>";
    } else {
        echo "1. <b>ПІБ</b>: Помилка! Дозволені лише літери.<br>";
    }

    // Шаблон 2: Перевірка номеру телефону (+380 або 0...)
    $phone_pattern = "/^\+?3?8?0\d{9}$/";
    if (preg_match($phone_pattern, $_POST['user_phone'])) {
        echo "2. <b>Телефон</b>: Номер відповідає формату.<br>";
    } else {
        echo "2. <b>Телефон</b>: Неправильний формат номера.<br>";
    }

    // Шаблон 3: Складність пароля (перевірка, чи є в паролі хоча б одна цифра)
    $pass_pattern = "/\d/";
    if (preg_match($pass_pattern, $_POST['user_pass'])) {
        echo "3. <b>Пароль</b>: Надійний (містить цифри).<br>";
    } else {
        echo "3. <b>Пароль</b>: Порада: додайте хоча б одну цифру.<br>";
    }

    echo "<hr>";
}
?>
<!DOCTYPE html>
<html lang="uk">

<head>
    <title>Registration Page</title>

    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="form-container">
        <h2>Реєстрація</h2>

        <form action="" method="POST">
            <label>Ім'я та Прізвище</label><br>
            <input type="text" name="user_name" placeholder="Введіть ваш ім'я" required><br><br>

            <label>Пошта</label><br>
            <input type="email" name="user_email" placeholder="Введіть вашу пошту" required><br><br>

            <label>Пароль</label><br>
            <input type="password" name="user_pass" placeholder="Введіть ваш пароль" minlength="8" required><br><br>

            <label>Номер телефону</label><br>
            <input type="tel" name="user_phone" placeholder="Введіть ваш номер телефону" required><br><br>

            <label>Ваша роль</label><br>
            <select name="user_role" placeholder="Роль..." required>
                <option value="visitor">Відвідувач</option>
                <option value="author">Автор</option>
                <option value="buyer">Покупець</option>
                <option value="admin">Адміністратор</option>
            </select><br><br>

            <button type="submit">Зареєструватися</button>
        </form>
    </div>
</body>

</html>
<!-- http://localhost/Lab4/registration.php -->