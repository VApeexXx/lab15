<?php
session_start();
header('Content-Type: application/json');

// Файлы данных
$usersFile = 'users.json';
$tasksFile = 'tasks.json';

// Инициализация файлов
if (!file_exists($usersFile)) file_put_contents($usersFile, json_encode([]));
if (!file_exists($tasksFile)) file_put_contents($tasksFile, json_encode([]));

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

// ========== ПУБЛИЧНЫЕ ДЕЙСТВИЯ (регистрация, вход) ==========
if ($action === 'register') {
    $username = trim($input['username'] ?? '');
    $password = $input['password'] ?? '';

    // Валидация
    if ($username === '' || $password === '') {
        echo json_encode(['status' => 'error', 'message' => 'Имя и пароль не могут быть пустыми']);
        exit;
    }

    $users = json_decode(file_get_contents($usersFile), true);
    foreach ($users as $user) {
        if ($user['username'] === $username) {
            echo json_encode(['status' => 'error', 'message' => 'Пользователь уже существует']);
            exit;
        }
    }

    // Хеширование пароля
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $users[] = ['username' => $username, 'password' => $hash];
    file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT));

    echo json_encode(['status' => 'success', 'message' => 'Регистрация успешна']);
    exit;
}

if ($action === 'login') {
    $username = trim($input['username'] ?? '');
    $password = $input['password'] ?? '';

    $users = json_decode(file_get_contents($usersFile), true);
    foreach ($users as $user) {
        if ($user['username'] === $username && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $username;
            echo json_encode(['status' => 'success', 'user' => $username]);
            exit;
        }
    }

    echo json_encode(['status' => 'error', 'message' => 'Неверное имя или пароль']);
    exit;
}

// ========== ЗАЩИЩЁННЫЕ ДЕЙСТВИЯ (только для авторизованных) ==========
if (!isset($_SESSION['user'])) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Доступ запрещён']);
    exit;
}

$currentUser = $_SESSION['user'];
$tasks = json_decode(file_get_contents($tasksFile), true);

// Получить список задач (только свои)
if ($action === 'list') {
    $userTasks = array_filter($tasks, fn($t) => $t['user'] === $currentUser);
    echo json_encode(['status' => 'success', 'tasks' => array_values($userTasks)]);
    exit;
}

// Добавить задачу
if ($action === 'add') {
    $text = trim($input['text'] ?? '');
    if ($text === '') {
        echo json_encode(['status' => 'error', 'message' => 'Текст задачи не может быть пустым']);
        exit;
    }

    // Защита от XSS
    $safeText = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');

    $newTask = [
        'id' => time() . rand(10, 99),
        'text' => $safeText,
        'user' => $currentUser
    ];
    $tasks[] = $newTask;
    file_put_contents($tasksFile, json_encode($tasks, JSON_PRETTY_PRINT));

    // Возвращаем только задачи текущего пользователя
    $userTasks = array_filter($tasks, fn($t) => $t['user'] === $currentUser);
    echo json_encode(['status' => 'success', 'tasks' => array_values($userTasks)]);
    exit;
}

// Удалить задачу (с проверкой прав)
if ($action === 'delete') {
    $id = $input['id'] ?? '';
    $found = false;
    $newTasks = [];

    foreach ($tasks as $task) {
        if ($task['id'] == $id) {
            if ($task['user'] !== $currentUser) {
                echo json_encode(['status' => 'error', 'message' => 'Нельзя удалить чужую задачу']);
                exit;
            }
            $found = true; // пропускаем (удаляем)
            continue;
        }
        $newTasks[] = $task;
    }

    if (!$found) {
        echo json_encode(['status' => 'error', 'message' => 'Задача не найдена']);
        exit;
    }

    file_put_contents($tasksFile, json_encode($newTasks, JSON_PRETTY_PRINT));
    $userTasks = array_filter($newTasks, fn($t) => $t['user'] === $currentUser);
    echo json_encode(['status' => 'success', 'tasks' => array_values($userTasks)]);
    exit;
}

// Неизвестное действие
echo json_encode(['status' => 'error', 'message' => 'Неизвестное действие']);
?>