<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Менеджер задач (безопасная версия)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" id="authBlock">
        <h2>Регистрация / Вход</h2>
        <input type="text" id="regUsername" placeholder="Имя пользователя">
        <input type="password" id="regPassword" placeholder="Пароль">
        <button id="registerBtn">Зарегистрироваться</button>
        <hr>
        <input type="text" id="loginUsername" placeholder="Имя пользователя">
        <input type="password" id="loginPassword" placeholder="Пароль">
        <button id="loginBtn">Войти</button>
        <p id="authMessage" class="message"></p>
    </div>

    <div class="container" id="tasksBlock" style="display: none;">
        <h2>Список задач</h2>
        <p>Вы вошли как: <strong id="currentUser"></strong></p>
        <div id="taskControls">
            <input type="text" id="taskInput" placeholder="Новая задача">
            <button id="addTaskBtn">➕ Добавить</button>
        </div>
        <div id="tasks"></div>
        <button id="logoutBtn">Выйти</button>
    </div>

    <script src="script.js"></script>
</body>
</html>