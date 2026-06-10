<?php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = (int)$_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$isAdminUser = isAdmin();

// Получение заявок пользователя
$requests = [];
$result = $conn->query("SELECT * FROM requests WHERE user_id = $user_id OR name = '$user_name' ORDER BY created_at DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $requests[] = $row;
    }
}

// Получение результатов IQ-теста
$iqResult = null;
$result = $conn->query("SELECT * FROM iq_results WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 1");
if ($result && $result->num_rows > 0) {
    $iqResult = $result->fetch_assoc();
}

function getStatusText($status) {
    $statuses = ['new' => 'Новая', 'processing' => 'В обработке', 'completed' => 'Выполнена', 'cancelled' => 'Отменена'];
    return $statuses[$status] ?? $status;
}

function getStatusClass($status) {
    $classes = ['new' => 'warning', 'processing' => 'info', 'completed' => 'success', 'cancelled' => 'danger'];
    return $classes[$status] ?? 'secondary';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет - SmartService</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
         background-color: #bbbfc4 !important;
            padding-top: 76px;
        }
        .navbar {
            background-color: rgba(42, 92, 157, 0.95);
        }
        .navbar-brand, .nav-link {
            color: white !important;
        }
        .btn-orange {
            background-color: #FF6B00;
            color: white;
            border-radius: 30px;
            padding: 10px 25px;
            transition: all 0.3s;
        }
        .btn-orange:hover {
            background-color: #e05d00;
            transform: translateY(-2px);
            color: white;
        }
        .btn-outline-orange {
            border: 2px solid #FF6B00;
            color: #FF6B00;
            background: transparent;
            border-radius: 30px;
            padding: 8px 25px;
            transition: all 0.3s;
        }
        .btn-outline-orange:hover {
            background-color: #FF6B00;
            color: white;
        }
        .welcome-card {
            background: linear-gradient(135deg, #2A5C9D, #1a3a5c);
            border-radius: 20px;
            padding: 30px;
            color: white;
            margin-bottom: 30px;
        }
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s;
            height: 100%;
        }
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.30);
        }
        .stats-number {
            font-size: 2rem;
            font-weight: bold;
            color: #FF6B00;
        }
        .table-custom {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.30);
        }
        .table-custom th {
            background: #2A5C9D;
            color: white;
            font-weight: 600;
        }
        
        /* ===== КРАСИВЫЙ БЛОК IQ ТЕСТА ===== */
        .iq-block {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            margin-top: 30px;
            position: relative;
            overflow: hidden;
        }
        .iq-block::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 4s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.1); opacity: 0.8; }
        }
        .iq-block-content {
            position: relative;
            z-index: 1;
            padding: 30px;
        }
        .iq-title {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }
        .iq-title i {
            font-size: 2.5rem;
            animation: brainPulse 2s ease-in-out infinite;
        }
        @keyframes brainPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        .iq-title h3 {
            margin: 0;
            color: white;
        }
        .iq-button {
            background: rgba(255,255,255,0.2);
            border: 2px solid rgba(255,255,255,0.5);
            color: white;
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s;
            cursor: pointer;
        }
        .iq-button:hover {
            background: white;
            color: #764ba2;
            transform: scale(1.05);
        }
        .iq-result-card {
            background: rgba(255,255,255,0.95);
            border-radius: 15px;
            padding: 20px;
            margin-top: 20px;
        }
        .iq-result-card .discount {
            font-size: 2rem;
            font-weight: bold;
            color: #FF6B00;
        }
        
        /* Модальное окно для IQ теста */
        .iq-modal .modal-content {
            border-radius: 20px;
            overflow: hidden;
        }
        .iq-modal .modal-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
        }
        .progress-bar-custom {
            height: 8px;
            background: #e0e0e0;
            border-radius: 4px;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #FF6B00, #FF8F3C);
            width: 0%;
            transition: width 0.3s ease;
        }
        .iq-option {
            padding: 10px 15px;
            margin: 8px 0;
            background: #f8f9fa;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .iq-option:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }
        .iq-option.selected {
            background: linear-gradient(135deg, #FF6B00, #FF8F3C);
            color: white;
        }
        footer {
            background-color: #1a1a1a;
            color: white;
            padding: 30px 0 20px;
            margin-top: 50px;
        }
        * {
            cursor: default;
        }

        /* Возвращаем пальчик на кликабельные элементы */
        a, button, .btn, select, .nav-link, .navbar-brand, 
        input[type="submit"], input[type="button"], input[type="reset"],
        [role="button"], .slider-dot, .iq-option, .floating-iq-content,
        [data-bs-toggle="modal"], .modal .btn-close {
            cursor: pointer !important;
        }

        /* Поля ввода — палочка для текста (это правильно) */
        input:not([type="submit"]):not([type="button"]):not([type="reset"]), 
        textarea {
            cursor: text !important;
        }
       
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-tools"></i> SmartService
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Главная</a></li>
                <li class="nav-item"><a class="nav-link" href="services.php">Услуги</a></li>
                <li class="nav-item"><a class="nav-link" href="testimonials.php">Отзывы</a></li>
                <li class="nav-item"><a class="nav-link" href="contacts.php">Контакты</a></li>
                <?php if ($isAdminUser): ?>
                    <li class="nav-item"><a class="nav-link btn btn-danger text-white px-3 mx-2" href="admin.php">Админ</a></li>
                <?php endif; ?>
                <li class="nav-item"><a class="nav-link" href="logout.php" style="color:#FF6B00 !important;">Выйти</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-4">
    <!-- Приветственная карточка -->
    <div class="welcome-card">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="mb-2">Добро пожаловать, <?= h($user_name) ?>!</h1>
                <p class="mb-0 opacity-75">Здесь вы можете отслеживать статус ваших заявок и историю обращений.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="index.php#form" class="btn btn-orange">
                    <i class="fas fa-plus me-2"></i>Новая заявка
                </a>
            </div>
        </div>
    </div>

    <!-- Статистика -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stats-card">
                <i class="fas fa-clipboard-list fa-2x mb-3" style="color: #FF6B00;"></i>
                <div class="stats-number"><?= count($requests) ?></div>
                <div class="text-muted">Всего заявок</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <i class="fas fa-check-circle fa-2x mb-3" style="color: #28a745;"></i>
                <div class="stats-number"><?= count(array_filter($requests, fn($r) => $r['status'] == 'completed')) ?></div>
                <div class="text-muted">Выполнено</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <i class="fas fa-clock fa-2x mb-3" style="color: #ffc107;"></i>
                <div class="stats-number"><?= count(array_filter($requests, fn($r) => $r['status'] == 'processing')) ?></div>
                <div class="text-muted">В обработке</div>
            </div>
        </div>
    </div>

    <!-- Таблица заявок -->
    <h2 class="mb-4" style="color: #2A5C9D;">Мои заявки</h2>
    
    <?php if (count($requests) > 0): ?>
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Телефон</th>
                        <th>Проблема</th>
                        <th>Статус</th>
                        <th>Дата</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($requests as $req): ?>
                    <tr>
                        <td>#<?= $req['id'] ?></td>
                        <td><?= h($req['phone']) ?></td>
                        <td><?= h($req['problem']) ?></td>
                        <td>
                            <span class="badge bg-<?= getStatusClass($req['status']) ?>">
                                <?= getStatusText($req['status']) ?>
                            </span>
                        </td>
                        <td><?= date('d.m.Y H:i', strtotime($req['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="text-center py-5 bg-white rounded shadow-sm">
            <i class="fas fa-inbox fa-4x mb-3 text-muted"></i>
            <h4 class="text-muted">У вас пока нет заявок</h4>
            <p class="mb-0">Создайте свою первую заявку на ремонт!</p>
            <a href="index.php#form" class="btn btn-orange mt-3">Создать заявку</a>
        </div>
    <?php endif; ?>

    <!-- КРАСИВЫЙ БЛОК IQ ТЕСТА -->
    <div class="iq-block" id="iq-test">
        <div class="iq-block-content">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <div class="iq-title">
                        <i class="fas fa-brain"></i>
                        <h3>Проверьте свой IQ!</h3>
                    </div>
                    <p style="color: rgba(255,255,255,0.9);">Пройдите короткий тест из 5 вопросов и получите скидку до 30% на ремонт!</p>
                    <?php if ($iqResult): ?>
                        <div class="iq-result-card">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <small>Ваша скидка</small>
                                    <div class="discount"><?= $iqResult['discount'] ?>%</div>
                                </div>
                                <div class="col-6">
                                    <small>Правильных ответов</small>
                                    <div class="fw-bold"><?= $iqResult['score'] ?> из 5</div>
                                </div>
                            </div>
                            <small class="text-muted">Дата: <?= date('d.m.Y', strtotime($iqResult['created_at'])) ?></small>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-5 text-center">
                    <button class="iq-button" id="openIqModalBtn">
                        <i class="fas fa-play me-2"></i>
                        <?= $iqResult ? 'Пройти заново' : 'Начать тест' ?>
                        <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Модальное окно IQ теста -->
<div class="modal fade iq-modal" id="iqModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-brain me-2"></i> IQ-тест на скидку</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <div class="badge bg-warning text-dark px-3 py-2 mb-2">IQ ТЕСТ</div>
                    <p class="text-muted">Ответьте на 5 вопросов и получите скидку до 30%</p>
                </div>
                
                <!-- Прогресс-бар -->
                <div class="progress-bar-custom mb-4">
                    <div id="testProgress" class="progress-fill"></div>
                </div>
                
                <!-- Счетчик вопросов -->
                <div class="text-center mb-3">
                    <span id="questionCounter" class="badge bg-secondary">Вопрос 1 из 5</span>
                </div>
                
                <!-- Контейнер для вопросов -->
                <div id="questionsContainer">
                    <div id="question1" class="question-item">
                        <div class="bg-light p-3 rounded-3 mb-3" data-correct="2">
                            <div class="fw-bold mb-3">1️⃣ Сколько бит в 1 байте?</div>
                            <div class="iq-option mb-2" data-value="1" data-question="1">4</div>
                            <div class="iq-option mb-2" data-value="2" data-question="1">8</div>
                            <div class="iq-option mb-2" data-value="3" data-question="1">16</div>
                        </div>
                    </div>
                    <div id="question2" class="question-item" style="display: none;">
                        <div class="bg-light p-3 rounded-3 mb-3" data-correct="3">
                            <div class="fw-bold mb-3">2️⃣ Какой компонент отвечает за охлаждение процессора?</div>
                            <div class="iq-option mb-2" data-value="1" data-question="2">Видеокарта</div>
                            <div class="iq-option mb-2" data-value="2" data-question="2">Блок питания</div>
                            <div class="iq-option mb-2" data-value="3" data-question="2">Кулер</div>
                        </div>
                    </div>
                    <div id="question3" class="question-item" style="display: none;">
                        <div class="bg-light p-3 rounded-3 mb-3" data-correct="2">
                            <div class="fw-bold mb-3">3️⃣ Если 5 компьютеров чинятся за 5 часов, сколько нужно времени для 10 компьютеров?</div>
                            <div class="iq-option mb-2" data-value="1" data-question="3">10 часов</div>
                            <div class="iq-option mb-2" data-value="2" data-question="3">5 часов</div>
                            <div class="iq-option mb-2" data-value="3" data-question="3">2.5 часа</div>
                        </div>
                    </div>
                    <div id="question4" class="question-item" style="display: none;">
                        <div class="bg-light p-3 rounded-3 mb-3" data-correct="1">
                            <div class="fw-bold mb-3">4️⃣ Какая клавиша открывает «Диспетчер задач»?</div>
                            <div class="iq-option mb-2" data-value="1" data-question="4">Ctrl + Alt + Del</div>
                            <div class="iq-option mb-2" data-value="2" data-question="4">Win + R</div>
                            <div class="iq-option mb-2" data-value="3" data-question="4">Shift + Esc</div>
                        </div>
                    </div>
                    <div id="question5" class="question-item" style="display: none;">
                        <div class="bg-light p-3 rounded-3 mb-3" data-correct="3">
                            <div class="fw-bold mb-3">5️⃣ Какой формат файла является образом диска?</div>
                            <div class="iq-option mb-2" data-value="1" data-question="5">.TXT</div>
                            <div class="iq-option mb-2" data-value="2" data-question="5">.EXE</div>
                            <div class="iq-option mb-2" data-value="3" data-question="5">.ISO</div>
                        </div>
                    </div>
                </div>
                
                <button class="btn btn-orange w-100 mt-3" id="showResultBtn" style="display: none;">Узнать результат</button>
                
                <div id="testResultModal" style="display: none;" class="mt-3 text-center p-3 bg-success bg-opacity-10 rounded-3">
                    <h5>Ваш результат:</h5>
                    <h2 class="text-orange" id="discountValueModal">0%</h2>
                    <p id="resultDescriptionModal"></p>
                    <p class="small text-muted">Назовите этот результат менеджеру при заказе!</p>
                </div>
                <div class="small text-muted text-center mt-3">* Скидка действует 3 дня. Не суммируется с другими акциями.</div>
            </div>
        </div>
    </div>
</div>

<footer>
    <div class="container text-center">
        <p class="mb-0">© 2026 SmartService. Все права защищены.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    // ===== IQ ТЕСТ ПОШАГОВЫЙ =====
    const iqModal = new bootstrap.Modal(document.getElementById('iqModal'));
    const openBtn = document.getElementById('openIqModalBtn');
    
    if (openBtn) {
        openBtn.addEventListener('click', () => {
            resetTest();
            iqModal.show();
        });
    }
    
    // Переменные для хранения ответов
    let userAnswers = {1: null, 2: null, 3: null, 4: null, 5: null};
    let currentQuestion = 1;
    const totalQuestions = 5;
    
    function resetTest() {
        userAnswers = {1: null, 2: null, 3: null, 4: null, 5: null};
        currentQuestion = 1;
        
        for (let i = 1; i <= totalQuestions; i++) {
            const q = document.getElementById('question' + i);
            if (q) q.style.display = 'none';
            const options = document.querySelectorAll('#question' + i + ' .iq-option');
            options.forEach(opt => opt.classList.remove('selected'));
        }
        
        const firstQuestion = document.getElementById('question1');
        if (firstQuestion) firstQuestion.style.display = 'block';
        
        updateProgress();
        
        const showResultBtn = document.getElementById('showResultBtn');
        const testResult = document.getElementById('testResultModal');
        const questionsContainer = document.getElementById('questionsContainer');
        
        if (showResultBtn) showResultBtn.style.display = 'none';
        if (testResult) testResult.style.display = 'none';
        if (questionsContainer) questionsContainer.style.display = 'block';
    }
    
    function updateProgress() {
        const progress = (currentQuestion - 1) / totalQuestions * 100;
        const progressBar = document.getElementById('testProgress');
        if (progressBar) progressBar.style.width = progress + '%';
        
        const counter = document.getElementById('questionCounter');
        if (counter) counter.innerText = `Вопрос ${currentQuestion} из ${totalQuestions}`;
    }
    
    function goToNextQuestion() {
        if (currentQuestion < totalQuestions) {
            const currentQ = document.getElementById('question' + currentQuestion);
            if (currentQ) currentQ.style.display = 'none';
            
            currentQuestion++;
            const nextQ = document.getElementById('question' + currentQuestion);
            if (nextQ) nextQ.style.display = 'block';
            
            updateProgress();
        }
        
        if (currentQuestion === totalQuestions) {
            const showResultBtn = document.getElementById('showResultBtn');
            if (showResultBtn) showResultBtn.style.display = 'block';
        }
    }
    
    document.querySelectorAll('.iq-option').forEach(opt => {
        opt.addEventListener('click', function() {
            const questionNum = parseInt(this.dataset.question);
            const selectedValue = this.dataset.value;
            const parentDiv = this.closest('.bg-light');
            
            parentDiv.querySelectorAll('.iq-option').forEach(o => {
                o.classList.remove('selected');
            });
            this.classList.add('selected');
            userAnswers[questionNum] = selectedValue;
            
            if (questionNum < totalQuestions) {
                setTimeout(() => goToNextQuestion(), 300);
            } else if (questionNum === totalQuestions) {
                const showResultBtn = document.getElementById('showResultBtn');
                if (showResultBtn) showResultBtn.style.display = 'block';
            }
        });
    });
    
    const showResultBtn = document.getElementById('showResultBtn');
    if (showResultBtn) {
        showResultBtn.addEventListener('click', () => {
            let correct = 0;
            
            for (let i = 1; i <= totalQuestions; i++) {
                const questionDiv = document.getElementById('question' + i);
                const correctAnswer = questionDiv.querySelector('.bg-light').dataset.correct;
                if (userAnswers[i] === correctAnswer) correct++;
            }
            
            const discount = [0, 5, 10, 15, 20, 30][correct];
            
            document.getElementById('discountValueModal').innerHTML = discount + '%';
            document.getElementById('resultDescriptionModal').innerHTML = `Вы ответили правильно на ${correct} из ${totalQuestions} вопросов`;
            document.getElementById('testResultModal').style.display = 'block';
            document.getElementById('questionsContainer').style.display = 'none';
            showResultBtn.style.display = 'none';
            
            fetch('save_iq_result.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ score: correct, discount: discount })
            }).then(() => {
                setTimeout(() => location.reload(), 1500);
            });
        });
    }
});
</script>
</body>
</html>