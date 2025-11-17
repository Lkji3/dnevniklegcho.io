<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['register'])) {
        // Регистрация
        $login = trim($_POST['login']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $email = trim($_POST['email']);
        $birth_date = $_POST['birth_date'];
        
        // Проверяем, не существует ли уже такой логин или email
        $check_stmt = $conn->prepare("SELECT id FROM users WHERE login = ? OR email = ?");
        $check_stmt->bind_param("ss", $login, $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $error = "Пользователь с таким логином или email уже существует";
        } else {
            $stmt = $conn->prepare("INSERT INTO users (login, password, email, birth_date) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $login, $password, $email, $birth_date);
            
            if ($stmt->execute()) {
                $_SESSION['success'] = "Регистрация успешна! Теперь войдите.";
                header("Location: auth.php");
                exit;
            } else {
                $error = "Ошибка регистрации: " . $conn->error;
            }
        }
    } elseif (isset($_POST['login_action'])) { // ИЗМЕНИЛ ИМЯ КНОПКИ
        // Вход
        $login = trim($_POST['login']);
        $password_input = $_POST['password'];
        
        $stmt = $conn->prepare("SELECT * FROM users WHERE login = ?");
        $stmt->bind_param("s", $login);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        
        if ($user) {
            // Отладочная информация
            error_log("Попытка входа: логин=$login, хэш в БД=" . $user['password']);
            
            if (password_verify($password_input, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_login'] = $user['login'];
                header("Location: diary.php");
                exit;
            } else {
                $error = "Неверный логин или пароль";
            }
        } else {
            $error = "Неверный логин или пароль";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мой дневник - Вход</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="auth-container">
            <h1>Мой дневник</h1>
            
            <?php if(isset($error)): ?>
                <div class="alert error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>

            <div class="tabs">
                <button class="tab-btn active" onclick="showTab('login')">Вход</button>
                <button class="tab-btn" onclick="showTab('register')">Регистрация</button>
            </div>

            <div id="login" class="tab-content active">
                <form method="POST">
                    <input type="text" name="login" placeholder="Логин" required>
                    <input type="password" name="password" placeholder="Пароль" required>
                    <button type="submit" name="login_action" class="btn-primary">Войти</button> <!-- ИЗМЕНИЛ ИМЯ -->
                </form>
            </div>

            <div id="register" class="tab-content">
                <form method="POST">
                    <input type="text" name="login" placeholder="Логин" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Пароль" required>
                    <input type="date" name="birth_date" placeholder="Дата рождения" required>
                    <button type="submit" name="register" class="btn-primary">Зарегистрироваться</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            document.getElementById(tabName).classList.add('active');
            event.currentTarget.classList.add('active');
        }
    </script>
</body>
</html>