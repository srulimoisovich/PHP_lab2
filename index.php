<?php

$studyDays = 288;
$message = 'Учебный процесс продолжается!';
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Лабораторная работа 2</title>
    <style>
        body { font-family: Verdana, Arial, sans-serif; margin: 32px; line-height: 1.55; color: #24313f; }
        .box { border: 1px solid #7b8da3; padding: 16px; max-width: 720px; background: #f8fbff; }
    </style>
</head>
<body>
    <h1>Лабораторная работа 2. Первая программа на PHP</h1>
    <p><strong>Выполнил:</strong> Bordeniuc Ivan, группа I2402</p>

    <div class="box">
        <?php
        echo 'Привет, мир!';
        echo '<br>';
        echo 'Вывод через echo';
        echo '<br>';
        print 'Вывод через print';
        echo '<br><br>';
        echo 'Days: ' . $studyDays . '<br>';
        echo "Message: $message<br>";
        ?>
    </div>
</body>
</html>
