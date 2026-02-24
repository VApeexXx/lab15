const API = 'api.php';
let currentUser = null;

const authBlock = document.getElementById('authBlock');
const tasksBlock = document.getElementById('tasksBlock');
const authMessage = document.getElementById('authMessage');
const currentUserSpan = document.getElementById('currentUser');

const registerBtn = document.getElementById('registerBtn');
const loginBtn = document.getElementById('loginBtn');
const logoutBtn = document.getElementById('logoutBtn');
const addTaskBtn = document.getElementById('addTaskBtn');
const taskInput = document.getElementById('taskInput');
const tasksContainer = document.getElementById('tasks');

// Регистрация
registerBtn.addEventListener('click', () => {
    const username = document.getElementById('regUsername').value;
    const password = document.getElementById('regPassword').value;

    fetch(API, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'register', username, password })
    })
    .then(res => res.json())
    .then(data => {
        authMessage.textContent = data.message;
        authMessage.style.color = data.status === 'success' ? 'green' : 'red';
    });
});

// Вход
loginBtn.addEventListener('click', () => {
    const username = document.getElementById('loginUsername').value;
    const password = document.getElementById('loginPassword').value;

    fetch(API, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'login', username, password })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            currentUser = data.user;
            currentUserSpan.textContent = currentUser;
            authBlock.style.display = 'none';
            tasksBlock.style.display = 'block';
            loadTasks();
        } else {
            authMessage.textContent = data.message;
            authMessage.style.color = 'red';
        }
    });
});

// Выход
logoutBtn.addEventListener('click', () => {
    fetch(API, { method: 'POST', body: JSON.stringify({ action: 'logout' }) })
        .finally(() => {
            currentUser = null;
            authBlock.style.display = 'block';
            tasksBlock.style.display = 'none';
            tasksContainer.innerHTML = '';
        });
});

// Загрузка задач
function loadTasks() {
    fetch(API, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'list' })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') renderTasks(data.tasks);
    });
}

// Добавление задачи
addTaskBtn.addEventListener('click', () => {
    const text = taskInput.value.trim();
    if (!text) return;

    fetch(API, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'add', text })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            renderTasks(data.tasks);
            taskInput.value = '';
        } else {
            alert(data.message);
        }
    });
});

// Удаление задачи (делегирование)
tasksContainer.addEventListener('click', (e) => {
    if (e.target.classList.contains('delete-btn')) {
        const id = e.target.dataset.id;

        fetch(API, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'delete', id })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                renderTasks(data.tasks);
            } else {
                alert(data.message);
            }
        });
    }
});

// Рендеринг
function renderTasks(tasks) {
    tasksContainer.innerHTML = '';
    if (tasks.length === 0) {
        tasksContainer.innerHTML = '<p>Задач пока нет</p>';
        return;
    }
    tasks.forEach(task => {
        const taskEl = document.createElement('p');
        taskEl.innerHTML = `<span>${task.text}</span>
            <button class="delete-btn" data-id="${task.id}">✖</button>`;
        tasksContainer.appendChild(taskEl);
    });
}