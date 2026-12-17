<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    echo "<h2>Успішно додано книгу до каталогу</h2><br>Дані про книгу:<br><br>";

    foreach ($_POST as $key => $value) {
        echo "<b>$key</b>: $value <br>";
    }

    echo "<h2>Результат функцій для обробки масивів</h2>";

    $data = $_POST;

    // Функція 1: array_change_key_case - Змінює регістр всіх ключів в масиві
    $upper_keys = array_change_key_case($data, CASE_UPPER);
    echo "1. <b>array_change_key_case</b>: Новий масив:<br>";
    echo "<pre>";
    print_r($upper_keys);
    echo "</pre>";

    // Функція 2: array_flip - Міняє місцями ключі з їх значеннями в масиві
    $func_2 = array_flip($data);
    echo "2. <b>array_flip</b>: Новий масив:<br>";
    echo "<pre>";
    print_r($func_2);
    echo "</pre>";

    // Функція 3: array_pop - Витягує останній елемент масиву
    $func_3 = array_pop($data);
    echo "3. <b>array_pop</b>: Останній елемент масиву: $func_3<br>";

    // Функція 4: array_rand - Вибирає одне або кілька випадкових значень з масиву
    $func_4 = array_rand($data);
    echo "4. <b>array_rand</b>: Рандомний елемент/и: $func_4<br>";

    // Функція 5: array_reverse - Повертає масив з елементами в зворотному порядку
    $func_5 = array_reverse($data);
    echo "5. <b>array_reverse</b>: Новий масив:<br>";
    echo "<pre>";
    print_r($func_5);
    echo "</pre>";

    echo "<h2>Результат функцій для обробки рядків</h2>";

    $title = $_POST['book_name'];
    $summary = $_POST['summary'];

    // Функція 1: strip_tags Видаляє з рядка всі HTML-і PHP-теги
    $clean_summary = strip_tags($summary);
    echo "1. <b>strip_tags</b>: Очищений рядок: $clean_summary<br>";

    // Функція 2: mb_convert_case Перетворює першу букву рядка у велику
    $change_letter = mb_convert_case($title, MB_CASE_TITLE, "UTF-8");
    echo "2. <b>mb_convert_case</b>: Перетворений рядок: $change_letter<br>";

    // Функція 3: str_repeat Повторює рядок задану кількість разів
    echo "3. <b>str_repeat</b>: Декор: " . str_repeat("*", 10) . "<br>";

    // Функція 4: str_shuffle Випадковим чином перемішує всі символи в рядку
    $shuffle_edition = str_shuffle($_POST['edition']);
    echo "4. <b>str_shuffle</b>: Перемішаний код видавництва: $shuffle_edition<br>";

    // Функція 5: mb_strlen Повертає довжину рядка
    $length_summary = mb_strlen($summary, "UTF-8");
    echo "5. <b>mb_strlen</b>: Довжина рядка: $length_summary";

    echo "<h2>Результат перевірки регулярними виразами</h2>";

    // Шаблон 1: Перевірка формату пошти 
    $email_pattern = "/^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/i";
    if (preg_match($email_pattern, "test@example.com")) { 
        echo "4. <b>Email шаблон</b>: Працює коректно.<br>";
    }

    // Шаблон 2: Валідація ціни (дозволяє цілі числа або з двома знаками після крапки)
    $price_pattern = "/^\d+(\.\d{1,2})?$/";
    if (preg_match($price_pattern, $_POST['book_price'])) {
        echo "5. <b>Ціна</b>: Формат ціни валідний.<br>";
    } else {
        echo "5. <b>Ціна</b>: Помилка! Введіть число (наприклад 150.50).<br>";
    }

    echo "<hr>";
}
?>
<!DOCTYPE html>
<html lang="uk">

<head>
    <title>Adding Book</title>

    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <section class="form-container">
        <h2>Додавання книги до каталогу</h2>

        <form action="" method="POST">
            <label>Назва книги</label><br>
            <input type="text" name="book_name" placeholder="Назва" required><br><br>

            <label>Ціна (грн)</label><br>
            <input type="number" name="book_price" step="0.01" placeholder="Ціна" required><br><br>

            <label>Дата виходу</label><br>
            <input type="date" name="book_dateout" placeholder="Дата" required><br><br>

            <label>Короткий опис</label><br>
            <textarea name="summary" placeholder="Опис..." rows="4" required></textarea><br><br>

            <label>Видавництво</label><br>
            <select placeholder="Видавництво"name="edition" required>
                <option value="KSD">КСД</option>
                <option value="vivat">Віват</option>
                <option value="stariylev">Видавництво Старого Лева </option>
                <option value="ababagalamaga">А-ба-ба-га-ла-ма-га</option>
            </select><br><br>

            <button type="submit">Додати в каталог</button>
        </form>
    </section>
</body>

</html>
<!-- http://localhost/Lab4/book-add.php -->