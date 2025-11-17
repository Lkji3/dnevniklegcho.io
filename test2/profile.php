<?php
include 'config.php';
if (!isLoggedIn()) {
    header("Location: auth.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Получение данных пользователя
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Обновление профиля
if (isset($_POST['action']) && $_POST['action'] == 'update_profile') {
    $email = trim($_POST['email']);
    $birth_date = $_POST['birth_date'];
    
    // Обработка аватарки
    $avatar = $user['avatar'];
    if ($_FILES['avatar']['error'] == UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $extension = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
        $avatar = uniqid() . '.' . $extension;
        move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadDir . $avatar);
    }
    
    $stmt = $conn->prepare("UPDATE users SET email = ?, birth_date = ?, avatar = ? WHERE id = ?");
    $stmt->bind_param("sssi", $email, $birth_date, $avatar, $user_id);
    $stmt->execute();
    
    // Обновление пароля если нужно
    if (!empty($_POST['new_password'])) {
        $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $new_password, $user_id);
        $stmt->execute();
    }
    
    $_SESSION['success'] = "Профиль успешно обновлен!";
    header("Location: profile.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мой дневник - Профиль</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>📖 Мой личный дневник</h1>
            <nav>
                <a href="diary.php" class="nav-link">Дневник</a>
                <a href="profile.php" class="nav-link active">Профиль</a>
                <a href="logout.php" class="nav-link">Выход</a>
            </nav>
        </header>

        <main class="profile-content">
            <h2>Мой профиль</h2>
            
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>

            <div class="profile-form">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="update_profile">
                    
                    <div class="avatar-section">
                        <img src="uploads/<?php echo $user['avatar']; ?>" alt="Аватар" class="avatar" onerror="this.src='default_avatar.jpg'">
                        <input type="file" name="avatar" accept="image/*">
                    </div>
                    
                    <div class="form-group">
                        <label>Логин:</label>
                        <input type="text" value="<?php echo htmlspecialchars($user['login']); ?>" disabled>
                    </div>
                    
                    <div class="form-group">
                        <label>Email:</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Дата рождения:</label>
                        <input type="date" name="birth_date" value="<?php echo $user['birth_date']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Дата регистрации:</label>
                        <input type="text" value="<?php echo date('d.m.Y H:i', strtotime($user['registration_date'])); ?>" disabled>
                    </div>
                    
                    <div class="form-group">
                        <label>Новый пароль (оставьте пустым, если не хотите менять):</label>
                        <input type="password" name="new_password">
                    </div>
                    
                    <button type="submit" class="btn-primary">Обновить профиль</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>