<?php
include 'config.php';

echo "<h2>Отладка пользователей в базе данных:</h2>";

$result = $conn->query("SELECT id, login, email, password, LENGTH(password) as pass_length FROM users");
if ($result->num_rows > 0) {
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Логин</th><th>Email</th><th>Пароль (первые 20 символов)</th><th>Длина пароля</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['login'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td>" . substr($row['password'], 0, 20) . "...</td>";
        echo "<td>" . $row['pass_length'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Нет пользователей в базе данных";
}

// Проверка хэширования
echo "<h3>Проверка хэширования:</h3>";
$test_password = "123456";
$test_hash = password_hash($test_password, PASSWORD_DEFAULT);
echo "Пароль '123456' хэшируется в: " . $test_hash . "<br>";
echo "Длина хэша: " . strlen($test_hash);
?>