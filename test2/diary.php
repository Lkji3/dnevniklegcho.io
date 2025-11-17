<?php
include 'config.php';
if (!isLoggedIn()) {
    header("Location: auth.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Добавление мысли
if (isset($_POST['action']) && $_POST['action'] == 'add_thought') {
    $theme = trim($_POST['theme']);
    $text = trim($_POST['text']);
    
    $stmt = $conn->prepare("INSERT INTO thoughts (user_id, theme, text) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $theme, $text);
    $stmt->execute();
}

// Добавление достижения
if (isset($_POST['action']) && $_POST['action'] == 'add_achievement') {
    $theme = trim($_POST['theme']);
    $description = trim($_POST['description']);
    
    $stmt = $conn->prepare("INSERT INTO achievements (user_id, theme, description) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $theme, $description);
    $stmt->execute();
}

// Добавление/обновление цели
if (isset($_POST['action']) && $_POST['action'] == 'add_goal') {
    $goal = trim($_POST['goal']);
    $deadline = $_POST['deadline'] ?: null;
    
    $stmt = $conn->prepare("INSERT INTO goals (user_id, goal, deadline) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $goal, $deadline);
    $stmt->execute();
}

$stats = getUserStats($conn, $user_id);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мой дневник - Дневник</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
</div>
    <div class="container">
        <header>
            <h1>📖 Мой личный дневник</h1>
            <nav>
                <a href="diary.php" class="nav-link active">Дневник</a>
                <a href="history.php" class="nav-link">История</a>
                <a href="profile.php" class="nav-link">Профиль</a>
                <a href="logout.php" class="nav-link">Выход</a>
            </nav>
        </header>

        <div class="stats">
            <div class="stat-card">
                <h3>Дней ведения</h3>
                <p><?php echo $stats['days']; ?></p>
            </div>
            <div class="stat-card">
                <h3>Макс. серия</h3>
                <p><?php echo $stats['max_streak']; ?> дней</p>
            </div>
            <div class="stat-card">
                <h3>Символов</h3>
                <p><?php echo $stats['chars']; ?></p>
            </div>
        </div>

        <div class="diary-sections">
            <!-- Мысли -->
            <section class="section">
                <h2>💭 Добавить мысль</h2>
                <form method="POST" class="thought-form">
                    <input type="hidden" name="action" value="add_thought">
                    <input type="text" name="theme" placeholder="Тема мысли" required>
                    <textarea name="text" placeholder="Ваша мысль..." required></textarea>
                    <button type="submit" class="btn-primary">Добавить мысль</button>
                </form>
                <div style="text-align: center; margin-top: 1rem;">
                    <a href="history.php?type=thoughts" class="btn-secondary">Посмотреть все мысли</a>
                </div>
            </section>

            <!-- Достижения -->
            <section class="section">
                <h2>🏆 Добавить достижение</h2>
                <form method="POST" class="achievement-form">
                    <input type="hidden" name="action" value="add_achievement">
                    <input type="text" name="theme" placeholder="Тема достижения" required>
                    <textarea name="description" placeholder="Описание достижения..." required></textarea>
                    <button type="submit" class="btn-primary">Добавить достижение</button>
                </form>
                <div style="text-align: center; margin-top: 1rem;">
                    <a href="history.php?type=achievements" class="btn-secondary">Посмотреть все достижения</a>
                </div>
            </section>

            <!-- Цели -->
            <section class="section">
                <h2>🎯 Добавить цель</h2>
                <form method="POST" class="goal-form">
                    <input type="hidden" name="action" value="add_goal">
                    <textarea name="goal" placeholder="Ваша цель..." required></textarea>
                    <input type="datetime-local" name="deadline">
                    <button type="submit" class="btn-primary">Добавить цель</button>
                </form>
                <div style="text-align: center; margin-top: 1rem;">
                    <a href="history.php?type=goals" class="btn-secondary">Посмотреть все цели</a>
                </div>
            </section>
        </div>
    </div>
    <script src="animations.js"></script>
</body>
</html>