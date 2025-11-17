<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мой дневник - Главная</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>📖 Мой личный дневник</h1>
            <nav>
                <a href="index.php" class="nav-link active">Главная</a>
                <?php if(isLoggedIn()): ?>
                    <a href="diary.php" class="nav-link">Дневник</a>
                    <a href="profile.php" class="nav-link">Профиль</a>
                    <a href="logout.php" class="nav-link">Выход</a>
                <?php else: ?>
                    <a href="auth.php" class="nav-link">Войти</a>
                <?php endif; ?>
            </nav>
        </header>

        <main class="main-content">
            <div class="welcome-section">
                <h2>Добро пожаловать в ваш цифровой дневник!</h2>
                <div class="features">
                    <div class="feature-card">
                        <h3>💭 Записывайте мысли</h3>
                        <p>Сохраняйте свои мысли и идеи с тематической организацией</p>
                    </div>
                    <div class="feature-card">
                        <h3>🏆 Отслеживайте достижения</h3>
                        <p>Фиксируйте свои успехи и празднуйте победы</p>
                    </div>
                    <div class="feature-card">
                        <h3>🎯 Ставьте цели</h3>
                        <p>Планируйте будущее и отслеживайте прогресс</p>
                    </div>
                    <div class="feature-card">
                        <h3>📊 Анализируйте активность</h3>
                        <p>Следите за своей продуктивностью и привычками</p>
                    </div>
                </div>
                
                <?php if(!isLoggedIn()): ?>
                <div class="auth-promo">
                    <p>Присоединяйтесь к сообществу самосовершенствования!</p>
                    <a href="auth.php" class="btn-primary">Начать вести дневник</a>
                </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>